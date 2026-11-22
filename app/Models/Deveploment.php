<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\UUID;

class Deveploment extends Model
{
    use SoftDeletes, UUID;
    protected $fillable = [
        'thumbnail',
        'name',
        'description',
        'person_in_charge',
        'start_date',
        'end_date',
        'amount',
        'status'
    ];
    public function deveplomentApplicants()
    {
        return $this->hasMany(DeveplomentApplicant::class);
    }
}
