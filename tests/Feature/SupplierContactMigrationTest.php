<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

test('legacy suppliers receive contact records and a contact relation', function () {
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

    $migration = require database_path('migrations/2026_11_29_000001_add_contact_details_to_suppliers.php');
    $migration->up();

    $supplier = DB::table('Leverancier')->where('Id', 2)->first();
    $contact = DB::table('Contact')->where('Id', $supplier->ContactId)->first();

    expect(Schema::hasColumn('Leverancier', 'ContactId'))->toBeTrue()
        ->and($supplier->ContactId)->toBe(2)
        ->and($contact->Straat)->toBe('Den Dolderpad')
        ->and($contact->Huisnummer)->toBe('2')
        ->and($contact->Postcode)->toBe('1067RC')
        ->and($contact->Stad)->toBe('Utrecht');
});
