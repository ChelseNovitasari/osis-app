<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OsisEvent extends Model
{
    protected $fillable = [
    'id',
    'uuid',
    'osis_departement_id',
    'event',
    'departement',
    'start_date',
    'end_date',
    'description',
    'location',
    'image',
];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

public function OsisDepartement()
    {
        return $this->belongsTo(OsisDepartement::class, 'osis_departement_id');
    }
}
