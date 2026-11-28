<?php

namespace App\Repositories;

use App\Models\Contact;
use App\Models\Leverancier;
use App\Models\Magazijn;
use App\Models\Product;
use App\Models\ProductPerLeverancier;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use PDO;

class LeverancierRepository
{
    /**
     * Verkrijg de actieve PDO connectie.
     */
    protected function getPdo(): PDO
    {
        return DB::connection()->getPdo();
    }

    /**
     * User Story 01 - Wireframe-01:
     * Informatieoverzicht van de verschillende leveranciers met het aantal verschillende
     * producten dat zij aan Jamin leveren, gesorteerd op 'Aantal verschillende producten' aflopend.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getLeveranciersOverzicht(): array
    {
        try {
            $pdo = $this->getPdo();
            $stmt = $pdo->prepare('CALL spGetLeveranciersOverzicht()');
            $stmt->execute();
            $results = $stmt->fetchAll(PDO::FETCH_OBJ);
            $stmt->closeCursor();

            return array_map(function ($row): array {
                return [
                    'id' => (int) $row->Id,
                    'naam' => (string) $row->Naam,
                    'contactPersoon' => (string) $row->ContactPersoon,
                    'leverancierNummer' => (string) $row->LeverancierNummer,
                    'mobiel' => (string) $row->Mobiel,
                    'aantalVerschillendeProducten' => (int) $row->AantalVerschillendeProducten,
                ];
            }, $results);
        } catch (\Throwable $e) {
            // Betrouwbare Eloquent / Query Builder fallback voor sqlite of ontbrekende stored procedures
            return Leverancier::with('productPerLeveranciers')
                ->get()
                ->map(function (Leverancier $l): array {
                    $uniqueProductCount = $l->productPerLeveranciers
                        ->pluck('ProductId')
                        ->unique()
                        ->count();

                    return [
                        'id' => $l->Id,
                        'naam' => $l->Naam,
                        'contactPersoon' => $l->ContactPersoon ?? '',
                        'leverancierNummer' => $l->LeverancierNummer ?? '',
                        'mobiel' => $l->Mobiel ?? '',
                        'aantalVerschillendeProducten' => $uniqueProductCount,
                    ];
                })
                ->sort(function (array $a, array $b): int {
                    if ($a['aantalVerschillendeProducten'] === $b['aantalVerschillendeProducten']) {
                        return strcmp($a['naam'], $b['naam']);
                    }

                    return $b['aantalVerschillendeProducten'] <=> $a['aantalVerschillendeProducten'];
                })
                ->values()
                ->all();
        }
    }

    /**
     * Ophalen van een specifieke leverancier.
     */
    /**
     * @return array{Id: int, Naam: string, ContactPersoon: string|null, LeverancierNummer: string|null, Mobiel: string|null}|null
     */
    public function getLeverancierById(int $leverancierId): ?array
    {
        try {
            $pdo = $this->getPdo();
            $stmt = $pdo->prepare('SELECT Id, Naam, ContactPersoon, LeverancierNummer, Mobiel FROM Leverancier WHERE Id = ?');
            $stmt->execute([$leverancierId]);
            $leverancier = $stmt->fetch(PDO::FETCH_OBJ);
            $stmt->closeCursor();

            if ($leverancier) {
                return [
                    'Id' => (int) $leverancier->Id,
                    'Naam' => (string) $leverancier->Naam,
                    'ContactPersoon' => $leverancier->ContactPersoon !== null ? (string) $leverancier->ContactPersoon : null,
                    'LeverancierNummer' => $leverancier->LeverancierNummer !== null ? (string) $leverancier->LeverancierNummer : null,
                    'Mobiel' => $leverancier->Mobiel !== null ? (string) $leverancier->Mobiel : null,
                ];
            }
        } catch (\Throwable $e) {
            // Fallback via Eloquent
            $l = Leverancier::find($leverancierId);
            if ($l) {
                return [
                    'Id' => $l->Id,
                    'Naam' => $l->Naam,
                    'ContactPersoon' => $l->ContactPersoon,
                    'LeverancierNummer' => $l->LeverancierNummer,
                    'Mobiel' => $l->Mobiel,
                ];
            }
        }

        return null;
    }

    /**
     * User Story 01 - Scenario 01 (Wireframe-02) & Scenario 02 (Wireframe-03):
     * Ophalen van geleverde verschillende producten van een leverancier,
     * inclusief voorraad in het magazijn en datum van de laatst geleverde zending,
     * gesorteerd op 'Aantal in Magazijn' aflopend.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getGeleverdeProducten(int $leverancierId): array
    {
        try {
            $pdo = $this->getPdo();
            $stmt = $pdo->prepare('CALL spGetGeleverdeProductenByLeverancier(?)');
            $stmt->execute([$leverancierId]);
            $results = $stmt->fetchAll(PDO::FETCH_OBJ);
            $stmt->closeCursor();

            return array_map(function ($row): array {
                return [
                    'productId' => (int) $row->ProductId,
                    'naamProduct' => (string) $row->NaamProduct,
                    'isActief' => (bool) $row->IsActief,
                    'aantalInMagazijn' => $row->AantalAanwezig !== null ? (int) $row->AantalAanwezig : null,
                    'verpakkingsEenheid' => $row->VerpakkingsEenheid !== null ? (float) $row->VerpakkingsEenheid : null,
                    'laatsteLevering' => $row->LaatsteLevering ? date('d-m-Y', strtotime($row->LaatsteLevering)) : null,
                ];
            }, $results);
        } catch (\Throwable $e) {
            // Fallback via Eloquent / Query Builder
            $leveringen = ProductPerLeverancier::where('LeverancierId', $leverancierId)
                ->with(['product.magazijn'])
                ->get()
                ->groupBy('ProductId')
                ->map(function (Collection $group): array {
                    $first = $group->first();
                    if (! $first) {
                        return [];
                    }

                    $product = $first->product;
                    $magazijn = $product->magazijn;

                    $laatsteLeveringDatum = $group->max(function (ProductPerLeverancier $item): ?Carbon {
                        return $item->DatumLevering;
                    });

                    return [
                        'productId' => $product->Id,
                        'naamProduct' => $product->Naam,
                        'isActief' => (bool) $product->IsActief,
                        'aantalInMagazijn' => $magazijn?->AantalAanwezig,
                        'verpakkingsEenheid' => $magazijn?->VerpakkingsEenheid ? (float) $magazijn->VerpakkingsEenheid : null,
                        'laatsteLevering' => $laatsteLeveringDatum?->format('d-m-Y'),
                    ];
                })
                ->sort(function ($a, $b) {
                    $valA = $a['aantalInMagazijn'] ?? -1;
                    $valB = $b['aantalInMagazijn'] ?? -1;

                    return $valB <=> $valA;
                })
                ->values()
                ->all();

            return $leveringen;
        }
    }

    /**
     * User Story 02 - Wireframe-04:
     * Ophalen details voor het detailscherm 'Levering product'.
     *
     * @return array<string, mixed>|null
     */
    public function getLeveringProductDetails(int $leverancierId, int $productId): ?array
    {
        try {
            $pdo = $this->getPdo();
            $stmt = $pdo->prepare('CALL spGetLeveringProductDetails(?, ?)');
            $stmt->execute([$leverancierId, $productId]);
            $row = $stmt->fetch(PDO::FETCH_OBJ);
            $stmt->closeCursor();

            if (! $row) {
                return null;
            }

            return [
                'productId' => (int) $row->ProductId,
                'productNaam' => (string) $row->ProductNaam,
                'isActief' => (bool) $row->IsActief,
                'leverancierId' => (int) $row->LeverancierId,
                'leverancierNaam' => (string) $row->LeverancierNaam,
                'contactPersoon' => (string) ($row->ContactPersoon ?? ''),
                'mobiel' => (string) ($row->Mobiel ?? ''),
                'aantalAanwezig' => $row->AantalAanwezig !== null ? (int) $row->AantalAanwezig : null,
                'verpakkingsEenheid' => $row->VerpakkingsEenheid !== null ? (float) $row->VerpakkingsEenheid : null,
            ];
        } catch (\Throwable $e) {
            $product = Product::with('magazijn')->find($productId);
            $leverancier = Leverancier::find($leverancierId);

            if (! $product || ! $leverancier) {
                return null;
            }

            return [
                'productId' => $product->Id,
                'productNaam' => $product->Naam,
                'isActief' => (bool) $product->IsActief,
                'leverancierId' => $leverancier->Id,
                'leverancierNaam' => $leverancier->Naam,
                'contactPersoon' => $leverancier->ContactPersoon ?? '',
                'mobiel' => $leverancier->Mobiel ?? '',
                'aantalAanwezig' => $product->magazijn?->AantalAanwezig,
                'verpakkingsEenheid' => $product->magazijn?->VerpakkingsEenheid ? (float) $product->magazijn->VerpakkingsEenheid : null,
            ];
        }
    }

    /**
     * User Story 02 - Scenario 01 & Scenario 02:
     * Toevoegen nieuwe levering en bijwerken van voorraad in Magazijn.
     * Controleert IsActief op het product.
     *
     * @return array{success: bool, message: string}
     */
    public function addProductLevering(int $leverancierId, int $productId, int $aantal, ?string $datumEerstVolgendeLevering): array
    {
        try {
            $pdo = $this->getPdo();
            $stmt = $pdo->prepare('CALL spAddProductLevering(?, ?, ?, ?)');
            $stmt->execute([$leverancierId, $productId, $aantal, $datumEerstVolgendeLevering]);
            $res = $stmt->fetch(PDO::FETCH_OBJ);
            $stmt->closeCursor();

            if ($res) {
                return [
                    'success' => (bool) ($res->Success ?? false),
                    'message' => (string) ($res->Message ?? ''),
                ];
            }
        } catch (\Throwable $e) {
            // Val terug op PDO fallback
        }

        // PDO transaction fallback
        $product = Product::find($productId);
        $leverancier = Leverancier::find($leverancierId);

        if (! $product || ! $leverancier) {
            return [
                'success' => false,
                'message' => 'Product of leverancier niet gevonden',
            ];
        }

        // Scenario 02: Als IsActief op false staat
        if (! $product->IsActief) {
            return [
                'success' => false,
                'message' => "Het product {$product->Naam} van de leverancier {$leverancier->Naam} wordt niet meer geproduceerd",
            ];
        }

        // Scenario 01: Voorraad verhogen en levering toevoegen
        $magazijn = Magazijn::where('ProductId', $productId)->first();
        if ($magazijn) {
            $magazijn->AantalAanwezig = ($magazijn->AantalAanwezig ?? 0) + $aantal;
            $magazijn->save();
        }

        $nieuweLevering = new ProductPerLeverancier;
        $nieuweLevering->LeverancierId = $leverancierId;
        $nieuweLevering->ProductId = $productId;
        $nieuweLevering->DatumLevering = now();
        $nieuweLevering->Aantal = $aantal;
        $nieuweLevering->DatumEerstVolgendeLevering = $datumEerstVolgendeLevering
            ? Carbon::parse($datumEerstVolgendeLevering)
            : null;
        $nieuweLevering->IsActief = true;
        $nieuweLevering->save();

        return [
            'success' => true,
            'message' => 'Levering succesvol toegevoegd',
        ];
    }

    /**
     * BE-opdracht 03 - Wireframe-02:
     * Server-side gepagineerd overzicht van leveranciers (max 4 records per pagina).
     *
     * @return array{data: array<int, array<string, mixed>>, pagination: array<string, int>}
     */
    public function getLeveranciersPaginated(int $page = 1, int $perPage = 4): array
    {
        $page = max(1, $page);
        $offset = ($page - 1) * $perPage;

        try {
            $pdo = $this->getPdo();
            $stmt = $pdo->prepare('CALL spGetLeveranciersWijzigenOverzicht(?, ?)');
            $stmt->bindValue(1, $perPage, PDO::PARAM_INT);
            $stmt->bindValue(2, $offset, PDO::PARAM_INT);
            $stmt->execute();
            $results = $stmt->fetchAll(PDO::FETCH_OBJ);
            $stmt->closeCursor();

            $total = count($results) > 0 ? (int) $results[0]->TotalCount : 0;
            $lastPage = max(1, (int) ceil($total / $perPage));

            $data = array_map(function ($row): array {
                return [
                    'id' => (int) $row->Id,
                    'naam' => (string) $row->Naam,
                    'contactPersoon' => (string) $row->ContactPersoon,
                    'leverancierNummer' => (string) $row->LeverancierNummer,
                    'mobiel' => (string) $row->Mobiel,
                    'isActief' => (bool) $row->IsActief,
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
            // Fallback voor SQLite / omgevingen zonder stored procedure
            $total = Leverancier::count();
            $lastPage = max(1, (int) ceil($total / $perPage));
            $page = min($page, $lastPage);
            $offset = ($page - 1) * $perPage;

            $items = Leverancier::orderBy('Id', 'asc')
                ->offset($offset)
                ->limit($perPage)
                ->get()
                ->map(function (Leverancier $l): array {
                    return [
                        'id' => $l->Id,
                        'naam' => $l->Naam,
                        'contactPersoon' => $l->ContactPersoon ?? '',
                        'leverancierNummer' => $l->LeverancierNummer ?? '',
                        'mobiel' => $l->Mobiel ?? '',
                        'isActief' => (bool) $l->IsActief,
                    ];
                })
                ->values()
                ->all();

            return [
                'data' => $items,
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
     * BE-opdracht 03 - Wireframe-03 & Wireframe-04:
     * Ophalen van alle leverancier- en contactgegevens.
     *
     * @return array<string, mixed>|null
     */
    public function getLeverancierDetails(int $leverancierId): ?array
    {
        try {
            $pdo = $this->getPdo();
            $stmt = $pdo->prepare('CALL spGetLeverancierDetailsById(?)');
            $stmt->execute([$leverancierId]);
            $row = $stmt->fetch(PDO::FETCH_OBJ);
            $stmt->closeCursor();

            if (! $row) {
                return null;
            }

            return [
                'id' => (int) $row->Id,
                'naam' => (string) $row->Naam,
                'contactPersoon' => (string) ($row->ContactPersoon ?? ''),
                'leverancierNummer' => (string) ($row->LeverancierNummer ?? ''),
                'mobiel' => (string) ($row->Mobiel ?? ''),
                'contactId' => $row->ContactId !== null ? (int) $row->ContactId : null,
                'isActief' => (bool) $row->IsActief,
                'straat' => (string) ($row->Straat ?? ''),
                'huisnummer' => (string) ($row->Huisnummer ?? ''),
                'postcode' => (string) ($row->Postcode ?? ''),
                'stad' => (string) ($row->Stad ?? ''),
            ];
        } catch (\Throwable $e) {
            $l = Leverancier::with('contact')->find($leverancierId);
            if (! $l) {
                return null;
            }

            return [
                'id' => $l->Id,
                'naam' => $l->Naam,
                'contactPersoon' => $l->ContactPersoon ?? '',
                'leverancierNummer' => $l->LeverancierNummer ?? '',
                'mobiel' => $l->Mobiel ?? '',
                'contactId' => $l->ContactId,
                'isActief' => (bool) $l->IsActief,
                'straat' => $l->contact?->Straat ?? '',
                'huisnummer' => $l->contact?->Huisnummer ?? '',
                'postcode' => $l->contact?->Postcode ?? '',
                'stad' => $l->contact?->Stad ?? '',
            ];
        }
    }

    /**
     * BE-opdracht 03 - Scenario 01 & Scenario 02:
     * Leverancier- en contactgegevens wijzigen.
     * Controleert IsActief: bij IsActief = 0 wordt een technische storing gemeld.
     *
     * @param  array<string, string>  $data
     * @return array{success: bool, message: string}
     */
    public function updateLeverancierDetails(int $leverancierId, array $data): array
    {
        try {
            $pdo = $this->getPdo();
            $stmt = $pdo->prepare('CALL spUpdateLeverancierDetails(?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                $leverancierId,
                $data['naam'],
                $data['contactPersoon'],
                $data['leverancierNummer'],
                $data['mobiel'],
                $data['straat'],
                $data['huisnummer'],
                $data['postcode'],
                $data['stad'],
            ]);
            $res = $stmt->fetch(PDO::FETCH_OBJ);
            $stmt->closeCursor();

            if ($res) {
                return [
                    'success' => (bool) ($res->Success ?? false),
                    'message' => (string) ($res->Message ?? ''),
                ];
            }
        } catch (\Throwable $e) {
            // Val terug op PDO/Eloquent fallback
        }

        $leverancier = Leverancier::find($leverancierId);
        if (! $leverancier) {
            return [
                'success' => false,
                'message' => 'Leverancier niet gevonden.',
            ];
        }

        // Scenario 02: Technische storing als IsActief op 0/false staat (De Bron)
        if (! $leverancier->IsActief) {
            return [
                'success' => false,
                'message' => 'Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens.',
            ];
        }

        $leverancier->Naam = $data['naam'];
        $leverancier->ContactPersoon = $data['contactPersoon'];
        $leverancier->LeverancierNummer = $data['leverancierNummer'];
        $leverancier->Mobiel = $data['mobiel'];
        $leverancier->save();

        if ($leverancier->ContactId) {
            $contact = Contact::find($leverancier->ContactId);
            if ($contact) {
                $contact->Straat = $data['straat'];
                $contact->Huisnummer = $data['huisnummer'];
                $contact->Postcode = $data['postcode'];
                $contact->Stad = $data['stad'];
                $contact->save();
            }
        }

        return [
            'success' => true,
            'message' => 'De wijzigingen zijn doorgevoerd',
        ];
    }
}
