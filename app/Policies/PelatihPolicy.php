<?php

namespace App\Policies;

use App\Models\Pelatih;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PelatihPolicy
{
    public function update(User $user, Pelatih $pelatih): bool
    {
    return in_array($user->role, ['admin', 'staff'], true);
    }
    public function delete(User $user, Pelatih $pelatih): bool
    {
    return $user->role === 'admin';
    }
}
