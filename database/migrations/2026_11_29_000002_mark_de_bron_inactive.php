<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('Leverancier') || ! Schema::hasColumn('Leverancier', 'IsActief')) {
            return;
        }

        DB::table('Leverancier')
            ->where('Id', 5)
            ->where('Naam', 'De Bron')
            ->update(['IsActief' => false]);
    }

    public function down(): void
    {
        // Keep De Bron inactive; reactivating it would violate the assignment scenario.
    }
};
