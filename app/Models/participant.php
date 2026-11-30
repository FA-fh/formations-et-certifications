<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;

class participant extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'nom',
        'prenom',
        'datenaissance',
        'pays',
        'email',
        'username',
        'motdepasse',
    ];

    protected $hidden = [
        'motdepasse', 'remember_token',
    ];

    // If you are using a different name for password, define the accessor
    public function getAuthPassword()
    {
        return $this->motdepasse;
    }


    
}
