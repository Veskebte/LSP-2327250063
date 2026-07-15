<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [

        'application_id',

        'amount',

        'payment_date',

        'payment_proof',

        'status',

        'rejection_reason',

    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
