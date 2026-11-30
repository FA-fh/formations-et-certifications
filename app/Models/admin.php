<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class admin extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = 'admins';
    protected $fillable = [
        'id',
        'email',
        'username',
        'motdepasse',
    ];

    
    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'motdepasse',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Set the admin's password.
     *
     * @param  string  $value
     * @return void
     */

     public function setMotdepasseAttribute($value)
    {
        $this->attributes['motdepasse'] = Hash::make($value);
    }



    // public function setMotdepasseAttribute($value)
    // {
    //     $this->attributes['motdepasse'] = bcrypt($value);
    // }
}
