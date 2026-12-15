<?php

namespace App\Policies;

use App\Models\Transaksi;
use App\Models\User;

class TransaksiPolicy
{
    public function view(User $user, Transaksi $transaksi): bool
    {
        return $user->id === $transaksi->user_id;
    }

    public function update(User $user, Transaksi $transaksi): bool
    {
        return $user->id === $transaksi->user_id;
    }

    public function delete(User $user, Transaksi $transaksi): bool
    {
        return $user->id === $transaksi->user_id;
    }
}
