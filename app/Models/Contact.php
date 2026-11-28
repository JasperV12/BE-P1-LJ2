<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $Id
 * @property string $Straat
 * @property string $Huisnummer
 * @property string $Postcode
 * @property string $Stad
 * @property bool $IsActief
 * @property string|null $Opmerking
 * @property-read Leverancier|null $leverancier
 */
class Contact extends Model
{
    protected $table = 'Contact';

    protected $primaryKey = 'Id';

    const CREATED_AT = 'DatumAangemaakt';

    const UPDATED_AT = 'DatumGewijzigd';

    protected $casts = [
        'IsActief' => 'boolean',
    ];

    /** @return HasOne<Leverancier, $this> */
    public function leverancier(): HasOne
    {
        return $this->hasOne(Leverancier::class, 'ContactId', 'Id');
    }
}

