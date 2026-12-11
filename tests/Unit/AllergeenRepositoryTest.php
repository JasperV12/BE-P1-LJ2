<?php

use App\Models\Allergeen;
use App\Models\Contact;
use App\Models\Leverancier;
use App\Models\Magazijn;
use App\Models\Product;
use App\Models\ProductPerAllergeen;
use App\Models\ProductPerLeverancier;
use App\Repositories\AllergeenRepository;
use Illuminate\Support\Facades\DB;

uses(Tests\TestCase::class);

beforeEach(function () {
    DB::statement('CREATE TABLE IF NOT EXISTS Product (
        Id INTEGER PRIMARY KEY,
        Naam VARCHAR(100),
        Barcode VARCHAR(13),
        IsActief INTEGER DEFAULT 1,
        Opmerking VARCHAR(250),
        DatumAangemaakt DATETIME,
        DatumGewijzigd DATETIME
    )');

    DB::statement('CREATE TABLE IF NOT EXISTS Allergeen (
        Id INTEGER PRIMARY KEY,
        Naam VARCHAR(50),
        Omschrijving VARCHAR(250),
        IsActief INTEGER DEFAULT 1,
        Opmerking VARCHAR(250),
        DatumAangemaakt DATETIME,
        DatumGewijzigd DATETIME
    )');

    DB::statement('CREATE TABLE IF NOT EXISTS Magazijn (
        Id INTEGER PRIMARY KEY,
        ProductId INTEGER,
        VerpakkingsEenheid DECIMAL(4,1),
        AantalAanwezig INTEGER,
        IsActief INTEGER DEFAULT 1,
        Opmerking VARCHAR(250),
        DatumAangemaakt DATETIME,
        DatumGewijzigd DATETIME
    )');

    DB::statement('CREATE TABLE IF NOT EXISTS ProductPerAllergeen (
        Id INTEGER PRIMARY KEY,
        ProductId INTEGER,
        AllergeenId INTEGER,
        IsActief INTEGER DEFAULT 1,
        Opmerking VARCHAR(250),
        DatumAangemaakt DATETIME,
        DatumGewijzigd DATETIME
    )');

    DB::statement('CREATE TABLE IF NOT EXISTS Contact (
        Id INTEGER PRIMARY KEY,
        Straat VARCHAR(100),
        Huisnummer VARCHAR(10),
        Postcode VARCHAR(10),
        Stad VARCHAR(100),
        IsActief INTEGER DEFAULT 1,
        Opmerking VARCHAR(250),
        DatumAangemaakt DATETIME,
        DatumGewijzigd DATETIME
    )');

    DB::statement('CREATE TABLE IF NOT EXISTS Leverancier (
        Id INTEGER PRIMARY KEY,
        Naam VARCHAR(100),
        ContactPersoon VARCHAR(100),
        LeverancierNummer VARCHAR(20),
        Mobiel VARCHAR(15),
        ContactId INTEGER,
        IsActief INTEGER DEFAULT 1,
        Opmerking VARCHAR(250),
        DatumAangemaakt DATETIME,
        DatumGewijzigd DATETIME
    )');

    DB::statement('CREATE TABLE IF NOT EXISTS ProductPerLeverancier (
        Id INTEGER PRIMARY KEY,
        LeverancierId INTEGER,
        ProductId INTEGER,
        DatumLevering DATE,
        Aantal INTEGER,
        DatumEerstVolgendeLevering DATE,
        IsActief INTEGER DEFAULT 1,
        Opmerking VARCHAR(250),
        DatumAangemaakt DATETIME,
        DatumGewijzigd DATETIME
    )');
});

test('getProductenMetAllergenenPaginated filters by allergen and sorts alphabetically with pagination', function () {
    $lactose = new Allergeen;
    $lactose->Id = 4;
    $lactose->Naam = 'Lactose';
    $lactose->Omschrijving = 'Dit product bevat lactose';
    $lactose->IsActief = true;
    $lactose->save();

    $soja = new Allergeen;
    $soja->Id = 5;
    $soja->Naam = 'Soja';
    $soja->Omschrijving = 'Dit product bevat soja';
    $soja->IsActief = true;
    $soja->save();

    $kruisDrop = new Product;
    $kruisDrop->Id = 12;
    $kruisDrop->Naam = 'Kruis Drop';
    $kruisDrop->Barcode = '8719587322265';
    $kruisDrop->IsActief = true;
    $kruisDrop->save();

    $honingdrop = new Product;
    $honingdrop->Id = 3;
    $honingdrop->Naam = 'Honingdrop';
    $honingdrop->Barcode = '8719587327836';
    $honingdrop->IsActief = true;
    $honingdrop->save();

    $dropNinjas = new Product;
    $dropNinjas->Id = 14;
    $dropNinjas->Naam = "Drop ninja's";
    $dropNinjas->Barcode = '8719587323277';
    $dropNinjas->IsActief = true;
    $dropNinjas->save();

    $magazijn = new Magazijn;
    $magazijn->Id = 12;
    $magazijn->ProductId = 12;
    $magazijn->VerpakkingsEenheid = 1.0;
    $magazijn->AantalAanwezig = 467;
    $magazijn->save();

    $ppa1 = new ProductPerAllergeen;
    $ppa1->Id = 4;
    $ppa1->ProductId = 3;
    $ppa1->AllergeenId = 4;
    $ppa1->save();

    $ppa2 = new ProductPerAllergeen;
    $ppa2->Id = 9;
    $ppa2->ProductId = 12;
    $ppa2->AllergeenId = 4;
    $ppa2->save();

    $ppa3 = new ProductPerAllergeen;
    $ppa3->Id = 13;
    $ppa3->ProductId = 14;
    $ppa3->AllergeenId = 5;
    $ppa3->save();

    $result = (new AllergeenRepository)->getProductenMetAllergenenPaginated(4, 1, 4);

    expect($result['data'])->toHaveCount(2)
        ->and($result['data'][0]['naamProduct'])->toBe('Honingdrop')
        ->and($result['data'][1]['naamProduct'])->toBe('Kruis Drop')
        ->and($result['data'][1]['aantalAanwezig'])->toBe(467)
        ->and($result['pagination']['total'])->toBe(2)
        ->and($result['pagination']['perPage'])->toBe(4);
});

test('getLeverancierByProductId returns address presence accurately for Kruis Drop and Drop ninjas', function () {
    $contact = new Contact;
    $contact->Id = 5;
    $contact->Straat = 'Leon van Bonstraat';
    $contact->Huisnummer = '213';
    $contact->Postcode = '145XC';
    $contact->Stad = 'Lunteren';
    $contact->save();

    $deBron = new Leverancier;
    $deBron->Id = 5;
    $deBron->Naam = 'De Bron';
    $deBron->ContactPersoon = 'Remco Veenstra';
    $deBron->LeverancierNummer = 'L1023857736';
    $deBron->Mobiel = '06-34291234';
    $deBron->ContactId = 5;
    $deBron->save();

    $homKen = new Leverancier;
    $homKen->Id = 7;
    $homKen->Naam = 'Hom Ken Food';
    $homKen->ContactPersoon = 'Hom Ken';
    $homKen->LeverancierNummer = 'L1029234599';
    $homKen->Mobiel = '06-23458477';
    $homKen->ContactId = null;
    $homKen->save();

    $kruisDrop = new Product;
    $kruisDrop->Id = 12;
    $kruisDrop->Naam = 'Kruis Drop';
    $kruisDrop->Barcode = '8719587322265';
    $kruisDrop->save();

    $dropNinjas = new Product;
    $dropNinjas->Id = 14;
    $dropNinjas->Naam = "Drop ninja's";
    $dropNinjas->Barcode = '8719587323277';
    $dropNinjas->save();

    $ppl1 = new ProductPerLeverancier;
    $ppl1->Id = 16;
    $ppl1->LeverancierId = 5;
    $ppl1->ProductId = 12;
    $ppl1->DatumLevering = '2023-04-11';
    $ppl1->Aantal = 45;
    $ppl1->save();

    $ppl2 = new ProductPerLeverancier;
    $ppl2->Id = 18;
    $ppl2->LeverancierId = 7;
    $ppl2->ProductId = 14;
    $ppl2->DatumLevering = '2023-04-14';
    $ppl2->Aantal = 20;
    $ppl2->save();

    $repo = new AllergeenRepository;

    $kruisDropLev = $repo->getLeverancierByProductId(12);
    expect($kruisDropLev)->not->toBeNull()
        ->and($kruisDropLev['naamLeverancier'])->toBe('De Bron')
        ->and($kruisDropLev['stad'])->toBe('Lunteren')
        ->and($kruisDropLev['heeftAdresgegevens'])->toBeTrue();

    $dropNinjasLev = $repo->getLeverancierByProductId(14);
    expect($dropNinjasLev)->not->toBeNull()
        ->and($dropNinjasLev['naamLeverancier'])->toBe('Hom Ken Food')
        ->and($dropNinjasLev['stad'])->toBeNull()
        ->and($dropNinjasLev['heeftAdresgegevens'])->toBeFalse();
});
