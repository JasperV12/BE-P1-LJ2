<?php

namespace App\Http\Controllers;

use App\Repositories\LeverancierRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LeverancierController extends Controller
{
    protected LeverancierRepository $leverancierRepository;

    public function __construct(LeverancierRepository $leverancierRepository)
    {
        $this->leverancierRepository = $leverancierRepository;
    }

    /**
     * Opdracht 02: Overzicht leveranciers met aantal verschillende producten (server-side pagination, max 4 per pagina).
     */
    public function index(Request $request): Response
    {
        $allLeveranciers = $this->leverancierRepository->getLeveranciersOverzicht();
        $perPage = 4;
        $total = count($allLeveranciers);
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = max(1, min((int) $request->query('page', 1), $lastPage));
        $paged = array_slice($allLeveranciers, ($page - 1) * $perPage, $perPage);

        return Inertia::render('Leverancier/Overzicht', [
            'leveranciers' => $paged,
            'pagination' => [
                'currentPage' => $page,
                'lastPage' => $lastPage,
                'perPage' => $perPage,
                'total' => $total,
            ],
        ]);
    }

    /**
     * Opdracht 03 - Wireframe-02: Overzicht leveranciers voor Wijzigen Leveranciers
     * Server-side pagination met maximaal 4 records per pagina.
     */
    public function wijzigenIndex(Request $request): Response
    {
        $page = max(1, (int) $request->query('page', 1));
        $result = $this->leverancierRepository->getLeveranciersPaginated($page, 4);

        return Inertia::render('Leverancier/WijzigenOverzicht', [
            'leveranciers' => $result['data'],
            'pagination' => $result['pagination'],
        ]);
    }

    /**
     * Opdracht 03 - Wireframe-03: Leverancier Details pagina.
     */
    public function details(int $leverancierId): Response|RedirectResponse
    {
        $leverancier = $this->leverancierRepository->getLeverancierDetails($leverancierId);

        if (! $leverancier) {
            return redirect()->route('leveranciers.wijzigen.index');
        }

        return Inertia::render('Leverancier/Details', [
            'leverancier' => $leverancier,
        ]);
    }

    /**
     * Opdracht 03 - Wireframe-04: Wijzig Leveranciergegevens formulier.
     */
    public function edit(int $leverancierId): Response|RedirectResponse
    {
        $leverancier = $this->leverancierRepository->getLeverancierDetails($leverancierId);

        if (! $leverancier) {
            return redirect()->route('leveranciers.wijzigen.index');
        }

        return Inertia::render('Leverancier/Wijzig', [
            'leverancier' => $leverancier,
        ]);
    }

    /**
     * Opdracht 03 - Scenario 01 & Scenario 02: Opslaan gewijzigde leveranciergegevens.
     */
    public function update(Request $request, int $leverancierId): RedirectResponse
    {
        $validated = $request->validate([
            'naam' => ['required', 'string', 'max:100'],
            'contactPersoon' => ['required', 'string', 'max:100'],
            'leverancierNummer' => ['required', 'string', 'max:20'],
            'mobiel' => ['required', 'string', 'max:15'],
            'straat' => ['required', 'string', 'max:100'],
            'huisnummer' => ['required', 'string', 'max:10'],
            'postcode' => ['required', 'string', 'max:10'],
            'stad' => ['required', 'string', 'max:100'],
        ]);

        $result = $this->leverancierRepository->updateLeverancierDetails($leverancierId, $validated);

        if (! $result['success']) {
            return back()->with('errorMessage', $result['message']);
        }

        return back()->with('successMessage', $result['message']);
    }

    public function geleverdeProducten(int $leverancierId, Request $request): Response|RedirectResponse
    {
        $leverancier = $this->leverancierRepository->getLeverancierById($leverancierId);

        if (! $leverancier) {
            return redirect()->route('leveranciers.index');
        }

        $allProducten = $this->leverancierRepository->getGeleverdeProducten($leverancierId);
        $perPage = 4;
        $total = count($allProducten);
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = max(1, min((int) $request->query('page', 1), $lastPage));
        $pagedProducten = array_slice($allProducten, ($page - 1) * $perPage, $perPage);

        return Inertia::render('Leverancier/GeleverdeProducten', [
            'leverancier' => [
                'id' => $leverancier['Id'],
                'naam' => $leverancier['Naam'],
                'contactPersoon' => $leverancier['ContactPersoon'] ?? '',
                'leverancierNummer' => $leverancier['LeverancierNummer'] ?? '',
                'mobiel' => $leverancier['Mobiel'] ?? '',
            ],
            'producten' => $pagedProducten,
            'pagination' => [
                'currentPage' => $page,
                'lastPage' => $lastPage,
                'perPage' => $perPage,
                'total' => $total,
            ],
        ]);
    }

    public function leveringProductForm(int $leverancierId, int $productId): Response|RedirectResponse
    {
        $details = $this->leverancierRepository->getLeveringProductDetails($leverancierId, $productId);

        if (! $details) {
            return redirect()->route('leveranciers.producten', $leverancierId);
        }

        return Inertia::render('Leverancier/LeveringProduct', [
            'details' => $details,
        ]);
    }

    public function storeLevering(Request $request, int $leverancierId, int $productId): RedirectResponse
    {
        $validated = $request->validate([
            'aantal' => ['required', 'integer', 'min:1'],
            'datumEerstVolgendeLevering' => ['nullable', 'date'],
        ]);

        $result = $this->leverancierRepository->addProductLevering(
            $leverancierId,
            $productId,
            (int) $validated['aantal'],
            $validated['datumEerstVolgendeLevering'] ?? null
        );

        if (! $result['success']) {
            return back()->with('errorMessage', $result['message']);
        }

        return redirect()
            ->route('leveranciers.producten', $leverancierId)
            ->with('successMessage', $result['message']);
    }
}
