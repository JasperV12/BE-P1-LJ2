<?php

use App\Repositories\LeverancierRepository;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

test('legacy suppliers receive contact records and the inactive supplier is blocked from updates', function () {
    Schema::create('Leverancier', function (Blueprint $table): void {
        $table->increments('Id');
        $table->string('Naam');
        $table->string('ContactPersoon');
        $table->string('LeverancierNummer');
        $table->string('Mobiel');
        $table->boolean('IsActief')->default(true);
        $table->string('Opmerking')->nullable();
        $table->dateTime('DatumAangemaakt')->nullable();
        $table->dateTime('DatumGewijzigd')->nullable();
    });

    DB::table('Leverancier')->insert([
        'Id' => 2,
        'Naam' => 'Astra Sweets',
        'ContactPersoon' => 'Jasper del Monte',
        'LeverancierNummer' => 'L1029284315',
        'Mobiel' => '06-39398734',
        'IsActief' => true,
    ]);
    DB::table('Leverancier')->insert([
        'Id' => 5,
        'Naam' => 'De Bron',
        'ContactPersoon' => 'Remco Veenstra',
        'LeverancierNummer' => 'L1023857736',
        'Mobiel' => '06-34291234',
        'IsActief' => true,
    ]);

    $contactsMigration = require database_path('migrations/2026_11_29_000001_add_contact_details_to_suppliers.php');
    $contactsMigration->up();
    $inactiveSupplierMigration = require database_path('migrations/2026_11_29_000002_mark_de_bron_inactive.php');
    $inactiveSupplierMigration->up();

    $supplier = DB::table('Leverancier')->where('Id', 2)->first();
    $contact = DB::table('Contact')->where('Id', $supplier->ContactId)->first();
    $deBron = DB::table('Leverancier')->where('Id', 5)->first();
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

    expect(Schema::hasColumn('Leverancier', 'ContactId'))->toBeTrue()
        ->and($supplier->ContactId)->toBe(2)
        ->and($contact->Straat)->toBe('Den Dolderpad')
        ->and($contact->Huisnummer)->toBe('2')
        ->and($contact->Postcode)->toBe('1067RC')
        ->and($contact->Stad)->toBe('Utrecht')
        ->and((bool) $deBron->IsActief)->toBeFalse()
        ->and($result['success'])->toBeFalse()
        ->and($result['message'])->toBe('Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens.')
        ->and(DB::table('Leverancier')->where('Id', 5)->value('Mobiel'))->toBe('06-34291234');
});
