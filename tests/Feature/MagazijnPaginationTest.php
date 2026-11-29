<?php

use App\Http\Controllers\MagazijnController;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

beforeEach(function () {
    Schema::create('Product', function (Blueprint $table) {
        $table->increments('Id');
        $table->string('Naam');
        $table->string('Barcode');
    });

    Schema::create('Magazijn', function (Blueprint $table) {
        $table->increments('Id');
        $table->unsignedInteger('ProductId');
        $table->decimal('VerpakkingsEenheid', 4, 1);
        $table->unsignedInteger('AantalAanwezig')->nullable();
    });

    Schema::create('ProductPerAllergeen', function (Blueprint $table) {
        $table->increments('Id');
        $table->unsignedInteger('ProductId');
        $table->unsignedInteger('AllergeenId');
    });

    Schema::create('Allergeen', function (Blueprint $table) {
        $table->increments('Id');
        $table->string('Naam');
        $table->string('Omschrijving');
    });

    Schema::create('Leverancier', function (Blueprint $table) {
        $table->increments('Id');
        $table->string('Naam');
        $table->string('ContactPersoon')->nullable();
        $table->string('LeverancierNummer')->nullable();
        $table->string('Mobiel')->nullable();
    });

    Schema::create('ProductPerLeverancier', function (Blueprint $table) {
        $table->increments('Id');
        $table->unsignedInteger('LeverancierId');
        $table->unsignedInteger('ProductId');
        $table->date('DatumLevering');
        $table->unsignedInteger('Aantal');
        $table->date('DatumEerstVolgendeLevering')->nullable();
    });

    foreach (range(1, 6) as $id) {
        DB::table('Product')->insert([
            'Id' => $id,
            'Naam' => "Product {$id}",
            'Barcode' => sprintf('%03d', $id),
        ]);
        DB::table('Magazijn')->insert([
            'Id' => $id,
            'ProductId' => $id,
            'VerpakkingsEenheid' => 1,
            'AantalAanwezig' => $id * 10,
        ]);
    }

    DB::table('Leverancier')->insert([
        'Id' => 1,
        'Naam' => 'Venco',
        'ContactPersoon' => 'Bert van Linge',
        'LeverancierNummer' => 'L1029384719',
        'Mobiel' => '06-28493827',
    ]);

    foreach (range(1, 6) as $id) {
        DB::table('Allergeen')->insert([
            'Id' => $id,
            'Naam' => "Allergeen {$id}",
            'Omschrijving' => "Omschrijving {$id}",
        ]);
        DB::table('ProductPerAllergeen')->insert([
            'ProductId' => 1,
            'AllergeenId' => $id,
        ]);
        DB::table('ProductPerLeverancier')->insert([
            'Id' => $id,
            'LeverancierId' => 1,
            'ProductId' => $id,
            'DatumLevering' => sprintf('2026-01-%02d', $id),
            'Aantal' => $id * 10,
        ]);
    }
});

it('paginates the warehouse list and keeps server-side sorting across pages', function () {
    $request = Request::create('/magazijn?page=2&sort=barcode&direction=desc');
    $request->headers->set('X-Inertia', 'true');

    $page = app(MagazijnController::class)
        ->index($request)
        ->toResponse($request)
        ->getData(true);

    expect($page['component'])->toBe('Magazijn/Overzicht')
        ->and($page['props']['pagination'])->toMatchArray([
            'currentPage' => 2,
            'lastPage' => 2,
            'perPage' => 4,
            'total' => 6,
        ])
        ->and($page['props']['magazijnItems'])->toHaveCount(2)
        ->and($page['props']['magazijnItems'][0]['naam'])->toBe('Product 2')
        ->and($page['props']['magazijnItems'][1]['naam'])->toBe('Product 1');
});

it('paginates supplier deliveries and retains the supplier route parameter', function () {
    $request = Request::create('/magazijn/leveringsinfo/1?page=2');
    $request->headers->set('X-Inertia', 'true');

    $page = app(MagazijnController::class)
        ->leveringsInfo(1, $request)
        ->toResponse($request)
        ->getData(true);

    expect($page['component'])->toBe('Magazijn/LeveringsInfo')
        ->and($page['props']['pagination'])->toMatchArray([
            'currentPage' => 2,
            'lastPage' => 2,
            'perPage' => 4,
            'total' => 6,
        ])
        ->and($page['props']['leveringen'])->toHaveCount(2)
        ->and($page['props']['leveringen'][0]['id'])->toBe(5)
        ->and($page['props']['leveringen'][1]['id'])->toBe(6);
});

it('paginates allergens without losing the total allergen state', function () {
    $request = Request::create('/magazijn/allergeeninfo/1?page=2');
    $request->headers->set('X-Inertia', 'true');

    $page = app(MagazijnController::class)
        ->allergeenInfo(1, $request)
        ->toResponse($request)
        ->getData(true);

    expect($page['component'])->toBe('Magazijn/AllergeenInfo')
        ->and($page['props']['pagination'])->toMatchArray([
            'currentPage' => 2,
            'lastPage' => 2,
            'perPage' => 4,
            'total' => 6,
        ])
        ->and($page['props']['heeftAllergenen'])->toBeTrue()
        ->and($page['props']['allergenen'])->toHaveCount(2)
        ->and($page['props']['allergenen'][0]['naam'])->toBe('Allergeen 5')
        ->and($page['props']['allergenen'][1]['naam'])->toBe('Allergeen 6');
});
