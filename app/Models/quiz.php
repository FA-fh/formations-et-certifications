<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class quiz extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'formation_id',
    ];

    public function formation()
    {
        return $this->belongsTo(formation::class);
    }

    public function questions()
    {
        return $this->hasMany(question::class);
    }

    
}