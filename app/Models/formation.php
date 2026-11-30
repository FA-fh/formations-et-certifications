<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class formation extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'title',
        'description',
        'picture',
        'statusF',
        'formateur_id',
    ];
    public function formateur()
    {
        return $this->belongsTo(formateur::class);
    }

    public function cours()
    {
        return $this->hasMany(cours::class);
    }

    public function quiz()
    {
        return $this->hasOne(quiz::class);
    }

    public function certificats()
    {
        return $this->hasMany(Certificat::class);
    }
}
