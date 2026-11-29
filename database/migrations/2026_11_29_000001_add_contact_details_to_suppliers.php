<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * @var array<int, array{Straat: string, Huisnummer: string, Postcode: string, Stad: string}>
     */
    private const CONTACTS = [
        1 => ['Straat' => 'Van Gilslaan', 'Huisnummer' => '34', 'Postcode' => '1045CB', 'Stad' => 'Hilvarenbeek'],
        2 => ['Straat' => 'Den Dolderpad', 'Huisnummer' => '2', 'Postcode' => '1067RC', 'Stad' => 'Utrecht'],
        3 => ['Straat' => 'Fredo Raalteweg', 'Huisnummer' => '257', 'Postcode' => '1236OP', 'Stad' => 'Nijmegen'],
        4 => ['Straat' => 'Bertrand Russellhof', 'Huisnummer' => '21', 'Postcode' => '2034AP', 'Stad' => 'Den Haag'],
        5 => ['Straat' => 'Leon van Bonstraat', 'Huisnummer' => '213', 'Postcode' => '145XC', 'Stad' => 'Lunteren'],
        6 => ['Straat' => 'Bea van Lingenlaan', 'Huisnummer' => '234', 'Postcode' => '2197FG', 'Stad' => 'Sint Pancras'],
    ];

    public function up(): void
    {
        if (! Schema::hasTable('Leverancier')) {
            return;
        }

        if (! Schema::hasTable('Contact')) {
            Schema::create('Contact', function (Blueprint $table): void {
                $table->increments('Id');
                $table->string('Straat', 100);
                $table->string('Huisnummer', 10);
                $table->string('Postcode', 10);
                $table->string('Stad', 100);
                $table->boolean('IsActief')->default(true);
                $table->string('Opmerking', 250)->nullable();
                $table->dateTime('DatumAangemaakt', 6)->useCurrent();
                $table->dateTime('DatumGewijzigd', 6)->useCurrent()->useCurrentOnUpdate();
            });
        }

        foreach (self::CONTACTS as $supplierId => $contact) {
            if (! DB::table('Leverancier')->where('Id', $supplierId)->exists()) {
                continue;
            }

            DB::table('Contact')->insertOrIgnore([
                'Id' => $supplierId,
                ...$contact,
                'IsActief' => true,
                'Opmerking' => null,
            ]);
        }

        if (! Schema::hasColumn('Leverancier', 'ContactId')) {
            Schema::table('Leverancier', function (Blueprint $table): void {
                $table->unsignedInteger('ContactId')->nullable();
                $table->foreign('ContactId', 'FK_Leverancier_ContactId_Contact_Id')
                    ->references('Id')
                    ->on('Contact');
            });
        }

        foreach (self::CONTACTS as $supplierId => $_contact) {
            DB::table('Leverancier')
                ->where('Id', $supplierId)
                ->whereNull('ContactId')
                ->update(['ContactId' => $supplierId]);
        }
    }

    public function down(): void
    {
        // Keep this additive migration's data: the schema may have been created by create_script.sql.
    }
};
