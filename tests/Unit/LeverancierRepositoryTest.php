<?php

use App\Models\Contact;
use App\Models\Leverancier;
use App\Repositories\LeverancierRepository;
use Illuminate\Support\Facades\DB;

uses(Tests\TestCase::class);

beforeEach(function () {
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
});

test('updateLeverancierDetails reports technical storing for an inactive supplier', function () {
    $leverancier = new Leverancier;
    $leverancier->Id = 5;
    $leverancier->Naam = 'De Bron';
    $leverancier->ContactPersoon = 'Remco Veenstra';
    $leverancier->LeverancierNummer = 'L1023857736';
    $leverancier->Mobiel = '06-34291234';
    $leverancier->ContactId = null;
    $leverancier->IsActief = false;
    $leverancier->save();

    $result = (new LeverancierRepository)->updateLeverancierDetails(5, [
        'naam' => 'De Bron',
        'contactPersoon' => 'Remco Veenstra',
        'leverancierNummer' => 'L1023857736',
        'mobiel' => '06-39398825',
        'straat' => 'Leon van Bonstraat',
        'huisnummer' => '213',
        'postcode' => '145XC',
        'stad' => 'Lunteren',
    ]);

    expect($result['success'])->toBeFalse()
        ->and($result['message'])->toBe(
            'Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens.'
        );

    expect(Leverancier::find(5)->Mobiel)->toBe('06-34291234');
});

test('updateLeverancierDetails updates active supplier and contact details', function () {
    $contact = new Contact;
    $contact->Id = 2;
    $contact->Straat = 'Den Dolderpad';
    $contact->Huisnummer = '2';
    $contact->Postcode = '1067RC';
    $contact->Stad = 'Utrecht';
    $contact->IsActief = true;
    $contact->save();

    $leverancier = new Leverancier;
    $leverancier->Id = 2;
    $leverancier->Naam = 'Astra Sweets';
    $leverancier->ContactPersoon = 'Jasper del Monte';
    $leverancier->LeverancierNummer = 'L1029284315';
    $leverancier->Mobiel = '06-39398734';
    $leverancier->ContactId = 2;
    $leverancier->IsActief = true;
    $leverancier->save();

    $result = (new LeverancierRepository)->updateLeverancierDetails(2, [
        'naam' => 'Astra Sweets',
        'contactPersoon' => 'Jasper del Monte',
        'leverancierNummer' => 'L1029284315',
        'mobiel' => '06-39398825',
        'straat' => 'Den Dolderlaan',
        'huisnummer' => '2',
        'postcode' => '1067RC',
        'stad' => 'Utrecht',
    ]);

    expect($result['success'])->toBeTrue()
        ->and($result['message'])->toBe('De wijzigingen zijn doorgevoerd');

    expect(Leverancier::find(2)->Mobiel)->toBe('06-39398825');
    expect(Contact::find(2)->Straat)->toBe('Den Dolderlaan');
});
