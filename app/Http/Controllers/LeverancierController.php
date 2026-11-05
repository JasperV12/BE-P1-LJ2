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

    public function index(): Response
    {
        $leveranciers = $this->leverancierRepository->getLeveranciersOverzicht();

        return Inertia::render('Leverancier/Overzicht', [
            'leveranciers' => $leveranciers,
        ]);
    }

    public function geleverdeProducten(int $leverancierId): Response|RedirectResponse
    {
        $leverancier = $this->leverancierRepository->getLeverancierById($leverancierId);

        if (! $leverancier) {
            return redirect()->route('leveranciers.index');
        }

        $producten = $this->leverancierRepository->getGeleverdeProducten($leverancierId);

        return Inertia::render('Leverancier/GeleverdeProducten', [
            'leverancier' => [
                'id' => $leverancier['Id'],
                'naam' => $leverancier['Naam'],
                'contactPersoon' => $leverancier['ContactPersoon'] ?? '',
                'leverancierNummer' => $leverancier['LeverancierNummer'] ?? '',
                'mobiel' => $leverancier['Mobiel'] ?? '',
            ],
            'producten' => $producten,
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
