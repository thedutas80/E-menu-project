<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubcriptionPayment extends Model
{
    use SoftDeletes;

    protected $fillable = ['subcription_id', 'proof', 'status'];

    public function subcription()
    {
        return $this->belongsTo(Subcription::class);
    }
}
