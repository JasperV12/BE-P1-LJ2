<?php

namespace App\Repositories;

use App\Models\Allergeen;
use App\Models\Product;
use App\Models\ProductPerAllergeen;
use App\Models\ProductPerLeverancier;
use Illuminate\Support\Facades\DB;
use PDO;

class AllergeenRepository
{
    /**
     * Verkrijg de actieve PDO connectie.
     */
    protected function getPdo(): PDO
    {
        return DB::connection()->getPdo();
    }

    /**
     * Ophalen van alle actieve allergenen voor de keuzelijst.
     *
     * @return array<int, array{id: int, naam: string, omschrijving: string}>
     */
    public function getAllergenenLijst(): array
    {
        try {
            $pdo = $this->getPdo();
            $stmt = $pdo->prepare('CALL spGetAllergenenLijst()');
            $stmt->execute();
            $results = $stmt->fetchAll(PDO::FETCH_OBJ);
            $stmt->closeCursor();

            return array_map(function ($row): array {
                return [
                    'id' => (int) $row->Id,
                    'naam' => (string) $row->Naam,
                    'omschrijving' => (string) ($row->Omschrijving ?? ''),
                ];
            }, $results);
        } catch (\Throwable $e) {
            return Allergeen::where('IsActief', true)
                ->orderBy('Naam', 'asc')
                ->get()
                ->map(function (Allergeen $a): array {
                    return [
                        'id' => $a->Id,
                        'naam' => $a->Naam,
                        'omschrijving' => $a->Omschrijving ?? '',
                    ];
                })
                ->values()
                ->all();
        }
    }

    /**
     * Opdracht 04 - Scenario 01 (Wireframe-02):
     * Server-side gepagineerd overzicht van producten die allergenen bevatten (max 4 per pagina),
     * optioneel gefilterd op AllergeenId, gesorteerd (A-Z) op Naam Product.
     *
     * @return array{data: array<int, array<string, mixed>>, pagination: array<string, int>}
     */
    public function getProductenMetAllergenenPaginated(?int $allergeenId = null, int $page = 1, int $perPage = 4): array
    {
        $page = max(1, $page);
        $offset = ($page - 1) * $perPage;
        $filterId = ($allergeenId !== null && $allergeenId > 0) ? $allergeenId : 0;

        try {
            $pdo = $this->getPdo();
            $stmt = $pdo->prepare('CALL spGetProductenMetAllergenenPaginated(?, ?, ?)');
            $stmt->bindValue(1, $filterId, PDO::PARAM_INT);
            $stmt->bindValue(2, $perPage, PDO::PARAM_INT);
            $stmt->bindValue(3, $offset, PDO::PARAM_INT);
            $stmt->execute();
            $results = $stmt->fetchAll(PDO::FETCH_OBJ);
            $stmt->closeCursor();

            $total = count($results) > 0 ? (int) $results[0]->TotalCount : 0;
            $lastPage = max(1, (int) ceil($total / $perPage));

            $data = array_map(function ($row): array {
                return [
                    'productId' => (int) $row->ProductId,
                    'naamProduct' => (string) $row->NaamProduct,
                    'allergeenId' => (int) $row->AllergeenId,
                    'naamAllergeen' => (string) $row->NaamAllergeen,
                    'omschrijving' => (string) ($row->Omschrijving ?? ''),
                    'aantalAanwezig' => $row->AantalAanwezig !== null ? (int) $row->AantalAanwezig : null,
                ];
            }, $results);

            return [
                'data' => $data,
                'pagination' => [
                    'currentPage' => $page,
                    'lastPage' => $lastPage,
                    'perPage' => $perPage,
                    'total' => $total,
                ],
            ];
        } catch (\Throwable $e) {
            $query = ProductPerAllergeen::with(['product.magazijn', 'allergeen']);

            if ($filterId > 0) {
                $query->where('AllergeenId', $filterId);
            }

            $allItems = $query->get()
                ->filter(fn (ProductPerAllergeen $ppa) => $ppa->product !== null && $ppa->allergeen !== null)
                ->map(function (ProductPerAllergeen $ppa): array {
                    return [
                        'productId' => $ppa->product->Id,
                        'naamProduct' => $ppa->product->Naam,
                        'allergeenId' => $ppa->allergeen->Id,
                        'naamAllergeen' => $ppa->allergeen->Naam,
                        'omschrijving' => $ppa->allergeen->Omschrijving ?? '',
                        'aantalAanwezig' => $ppa->product->magazijn?->AantalAanwezig,
                    ];
                })
                ->sort(function (array $a, array $b): int {
                    $cmp = strcmp($a['naamProduct'], $b['naamProduct']);
                    if ($cmp === 0) {
                        return strcmp($a['naamAllergeen'], $b['naamAllergeen']);
                    }

                    return $cmp;
                })
                ->values();

            $total = $allItems->count();
            $lastPage = max(1, (int) ceil($total / $perPage));
            $page = min($page, $lastPage);
            $offset = ($page - 1) * $perPage;

            return [
                'data' => $allItems->slice($offset, $perPage)->values()->all(),
                'pagination' => [
                    'currentPage' => $page,
                    'lastPage' => $lastPage,
                    'perPage' => $perPage,
                    'total' => $total,
                ],
            ];
        }
    }

    /**
     * Opdracht 04 - Scenario 02 (Wireframe-03) & Scenario 03 (Wireframe-04):
     * Ophalen van leverancier- en contactgegevens behorende bij een product.
     *
     * @return array<string, mixed>|null
     */
    public function getLeverancierByProductId(int $productId): ?array
    {
        try {
            $pdo = $this->getPdo();
            $stmt = $pdo->prepare('CALL spGetLeverancierByProductId(?)');
            $stmt->execute([$productId]);
            $row = $stmt->fetch(PDO::FETCH_OBJ);
            $stmt->closeCursor();

            if (! $row) {
                return null;
            }

            $stad = $row->Stad !== null ? (string) $row->Stad : null;
            $straat = $row->Straat !== null ? (string) $row->Straat : null;
            $huisnummer = $row->Huisnummer !== null ? (string) $row->Huisnummer : null;

            return [
                'productId' => (int) $row->ProductId,
                'productNaam' => (string) $row->ProductNaam,
                'leverancierId' => (int) $row->LeverancierId,
                'naamLeverancier' => (string) $row->NaamLeverancier,
                'contactPersoon' => (string) ($row->ContactPersoon ?? ''),
                'mobiel' => (string) ($row->Mobiel ?? ''),
                'stad' => $stad,
                'straat' => $straat,
                'huisnummer' => $huisnummer,
                'heeftAdresgegevens' => ($stad !== null && $stad !== '')
                    || ($straat !== null && $straat !== '')
                    || ($huisnummer !== null && $huisnummer !== ''),
            ];
        } catch (\Throwable $e) {
            $product = Product::find($productId);
            if (! $product) {
                return null;
            }

            $ppl = ProductPerLeverancier::with(['leverancier.contact'])
                ->where('ProductId', $productId)
                ->first();

            if (! $ppl || ! $ppl->leverancier) {
                return null;
            }

            $leverancier = $ppl->leverancier;
            $contact = $leverancier->contact;

            $stad = $contact?->Stad;
            $straat = $contact?->Straat;
            $huisnummer = $contact?->Huisnummer;

            return [
                'productId' => $product->Id,
                'productNaam' => $product->Naam,
                'leverancierId' => $leverancier->Id,
                'naamLeverancier' => $leverancier->Naam,
                'contactPersoon' => $leverancier->ContactPersoon ?? '',
                'mobiel' => $leverancier->Mobiel ?? '',
                'stad' => $stad,
                'straat' => $straat,
                'huisnummer' => $huisnummer,
                'heeftAdresgegevens' => ($stad !== null && $stad !== '')
                    || ($straat !== null && $straat !== '')
                    || ($huisnummer !== null && $huisnummer !== ''),
            ];
        }
    }
}
