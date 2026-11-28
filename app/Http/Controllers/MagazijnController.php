<?php

namespace App\Http\Controllers;

use App\Models\Allergeen;
use App\Models\Magazijn;
use App\Models\Product;
use App\Models\ProductPerLeverancier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MagazijnController extends Controller
{
    public function index(Request $request): Response
    {
        $allItems = Magazijn::with(['product.productPerAllergenen'])
            ->get()
            ->map(function ($item): array {
                return [
                    'id' => $item->Id,
                    'productId' => $item->ProductId,
                    'naam' => $item->product->Naam,
                    'barcode' => $item->product->Barcode,
                    'verpakkingsEenheid' => $item->VerpakkingsEenheid,
                    'aantalAanwezig' => $item->AantalAanwezig,
                    'heeftAllergenen' => $item->product->productPerAllergenen->count() > 0,
                ];
            })
            ->sortBy('naam')
            ->values()
            ->all();

        $perPage = 4;
        $total = count($allItems);
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = max(1, min((int) $request->query('page', 1), $lastPage));
        $pagedItems = array_slice($allItems, ($page - 1) * $perPage, $perPage);

        return Inertia::render('Magazijn/Overzicht', [
            'magazijnItems' => $pagedItems,
            'pagination' => [
                'currentPage' => $page,
                'lastPage' => $lastPage,
                'perPage' => $perPage,
                'total' => $total,
            ],
        ]);
    }

    public function leveringsInfo(int $productId): Response|RedirectResponse
    {
        $product = Product::findOrFail($productId);

        $eerstelevering = ProductPerLeverancier::where('ProductId', $productId)->first();

        if (! $eerstelevering) {
            return redirect()->route('magazijn.index');
        }

        $leverancier = $eerstelevering->leverancier;

        $leveringen = ProductPerLeverancier::where('LeverancierId', $leverancier->Id)
            ->with('product')
            ->orderBy('DatumLevering', 'asc')
            ->get()
            ->map(function ($levering): array {
                return [
                    'id' => $levering->Id,
                    'naamProduct' => $levering->product->Naam,
                    'datumLevering' => $levering->DatumLevering?->format('Y-m-d'),
                    'aantal' => $levering->Aantal,
                    'datumEerstVolgendeLevering' => $levering->DatumEerstVolgendeLevering?->format('Y-m-d'),
                ];
            });

        return Inertia::render('Magazijn/LeveringsInfo', [
            'product' => [
                'id' => $product->Id,
                'naam' => $product->Naam,
            ],
            'leverancier' => [
                'naam' => $leverancier->Naam,
                'contactPersoon' => $leverancier->ContactPersoon,
                'leverancierNummer' => $leverancier->LeverancierNummer,
                'mobiel' => $leverancier->Mobiel,
            ],
            'leveringen' => $leveringen,
        ]);
    }

    public function allergeenInfo(int $productId): Response
    {
        $product = Product::with('allergenen')->findOrFail($productId);

        $allergenen = $product->allergenen
            ->toBase()
            ->sortBy('Naam')
            ->values()
            ->map(function (Allergeen $allergeen): array {
                return [
                    'id' => $allergeen->Id,
                    'naam' => $allergeen->Naam,
                    'omschrijving' => $allergeen->Omschrijving,
                ];
            });

        return Inertia::render('Magazijn/AllergeenInfo', [
            'product' => [
                'id' => $product->Id,
                'naam' => $product->Naam,
                'barcode' => $product->Barcode,
            ],
            'allergenen' => $allergenen,
            'heeftAllergenen' => $allergenen->count() > 0,
        ]);
    }
}
