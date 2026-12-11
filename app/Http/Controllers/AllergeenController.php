<?php

namespace App\Http\Controllers;

use App\Repositories\AllergeenRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AllergeenController extends Controller
{
    protected AllergeenRepository $allergeenRepository;

    public function __construct(AllergeenRepository $allergeenRepository)
    {
        $this->allergeenRepository = $allergeenRepository;
    }

    /**
     * Opdracht 04 - Wireframe-02 (Scenario 01):
     * Overzicht van producten die allergenen bevatten met filter op allergeen
     * en server-side pagination (max 4 records per pagina).
     */
    public function index(Request $request): Response
    {
        $allergeenId = $request->query('allergeenId');
        $selectedAllergeenId = ($allergeenId !== null && $allergeenId !== '' && (int) $allergeenId > 0)
            ? (int) $allergeenId
            : null;

        $page = max(1, (int) $request->query('page', 1));

        $allergenen = $this->allergeenRepository->getAllergenenLijst();
        $result = $this->allergeenRepository->getProductenMetAllergenenPaginated($selectedAllergeenId, $page, 4);

        return Inertia::render('Allergeen/Overzicht', [
            'producten' => $result['data'],
            'pagination' => $result['pagination'],
            'allergenen' => $allergenen,
            'selectedAllergeenId' => $selectedAllergeenId,
        ]);
    }

    /**
     * Opdracht 04 - Wireframe-03 & Wireframe-04 (Scenario 02 & Scenario 03):
     * Overzicht Leverancier gegevens behorende bij een product met een allergeen.
     */
    public function leverancierGegevens(int $productId): Response|RedirectResponse
    {
        $leverancier = $this->allergeenRepository->getLeverancierByProductId($productId);

        if (! $leverancier) {
            return redirect()->route('allergenen.index');
        }

        return Inertia::render('Allergeen/LeverancierGegevens', [
            'leverancier' => $leverancier,
        ]);
    }
}
