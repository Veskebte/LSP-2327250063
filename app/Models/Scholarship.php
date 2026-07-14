<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
    protected $fillable = [
        'title',
        'category',
        'description',
        'minimum_gpa',
        'quota',
        'registration_start',
        'registration_end',
        'status'
    ];

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}
