<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class chapitre extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'chapitre',
        'contenu',
        'image',
        'cours_id',
    ];

    public function cours()
    {
        return $this->belongsTo(cours::class);
    }
}