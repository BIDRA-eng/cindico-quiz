<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    // RELATION: User has many scores
    public function scores() {
        return $this->hasMany(Score::class);
    }

    // Check if user is Aymane (Admin)
    public function isAdmin() {
        return $this->email === 'aymaneuniver@gmail.com'; 
    }
}