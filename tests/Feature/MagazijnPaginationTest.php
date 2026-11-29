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
