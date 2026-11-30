<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class certificat extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'nom',
        'prenom',
        'note', //note maghatbanch wach problem f les donnee? hint momkin n9so nom diyal formateur 
        'formation_id',
        'participant_id',
    ];

    public function formation()
    {
        return $this->belongsTo(formation::class);
    }
    
}