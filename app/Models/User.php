<?php

namespace App\Models;

<<<<<<< HEAD
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
=======
>>>>>>> 7604f517acbcf226082e6a943330c5a7170696d0
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
<<<<<<< HEAD
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
=======
    use HasFactory, Notifiable;

>>>>>>> 7604f517acbcf226082e6a943330c5a7170696d0
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

<<<<<<< HEAD
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
=======
>>>>>>> 7604f517acbcf226082e6a943330c5a7170696d0
    protected $hidden = [
        'password',
        'remember_token',
    ];

<<<<<<< HEAD
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
=======
>>>>>>> 7604f517acbcf226082e6a943330c5a7170696d0
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
<<<<<<< HEAD
}
=======

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }
}
>>>>>>> 7604f517acbcf226082e6a943330c5a7170696d0
