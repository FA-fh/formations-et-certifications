<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class formateur extends Model
{
    use HasFactory;
    use Notifiable;
    protected $fillable = [
        'id',
        'nom',
        'prenom',
        'specialité',
        'email',
        'username',
        'motdepasse',
    ];

    protected $hidden = [
        'motdepasse', 'remember_token',
    ];

    public function getAuthPassword()
    {
        return $this->motdepasse;
    }

    public function formation()
    {
        return $this->hasMany(formations::class);
    }
    

}