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
        $sortColumns = [
            'naam' => 'Naam',
            'barcode' => 'Barcode',
        ];
        $sortField = $request->query('sort', 'naam');
        if (! is_string($sortField) || ! array_key_exists($sortField, $sortColumns)) {
            $sortField = 'naam';
        }
        $sortColumn = $sortColumns[$sortField];
        $sortDirection = $request->query('direction') === 'desc' ? 'desc' : 'asc';
        $perPage = 4;

        $query = Magazijn::with(['product.productPerAllergenen'])
            ->orderBy(
                Product::select($sortColumn)
                    ->whereColumn('Product.Id', 'Magazijn.ProductId'),
                $sortDirection
            );
        $total = (clone $query)->count();
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = max(1, min((int) $request->query('page', 1), $lastPage));

        $items = $query
            ->offset(($page - 1) * $perPage)
            ->limit($perPage)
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
            ->values()
            ->all();

        return Inertia::render('Magazijn/Overzicht', [
            'magazijnItems' => $items,
            'pagination' => [
                'currentPage' => $page,
                'lastPage' => $lastPage,
                'perPage' => $perPage,
                'total' => $total,
            ],
            'sort' => $sortField,
            'direction' => $sortDirection,
        ]);
    }

    public function leveringsInfo(int $productId, Request $request): Response|RedirectResponse
    {
        $product = Product::findOrFail($productId);

        $eerstelevering = ProductPerLeverancier::where('ProductId', $productId)->first();

        if (! $eerstelevering) {
            return redirect()->route('magazijn.index');
        }

        $leverancier = $eerstelevering->leverancier;

        $query = ProductPerLeverancier::where('LeverancierId', $leverancier->Id)
            ->with('product')
            ->orderBy('DatumLevering', 'asc')
            ->orderBy('Id', 'asc');
        $perPage = 4;
        $total = (clone $query)->count();
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = max(1, min((int) $request->query('page', 1), $lastPage));

        $leveringen = $query
            ->offset(($page - 1) * $perPage)
            ->limit($perPage)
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
            'pagination' => [
                'currentPage' => $page,
                'lastPage' => $lastPage,
                'perPage' => $perPage,
                'total' => $total,
            ],
        ]);
    }

    public function allergeenInfo(int $productId, Request $request): Response
    {
        $product = Product::findOrFail($productId);
        $allergenenQuery = $product->allergenen()->orderBy('Allergeen.Naam');
        $total = (clone $allergenenQuery)->count();
        $perPage = 4;
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = max(1, min((int) $request->query('page', 1), $lastPage));

        $allergenen = $allergenenQuery
            ->offset(($page - 1) * $perPage)
            ->limit($perPage)
            ->get()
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
            'heeftAllergenen' => $total > 0,
            'pagination' => [
                'currentPage' => $page,
                'lastPage' => $lastPage,
                'perPage' => $perPage,
                'total' => $total,
            ],
        ]);
    }
}
