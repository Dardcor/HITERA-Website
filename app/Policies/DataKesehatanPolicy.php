<?php

namespace App\Policies;

use App\Models\DataKesehatan;
use App\Models\User;

class DataKesehatanPolicy
{
    public function view(User $user, DataKesehatan $dataKesehatan): bool
    {
        return $user->id === $dataKesehatan->user_id;
    }

    public function update(User $user, DataKesehatan $dataKesehatan): bool
    {
        return $user->id === $dataKesehatan->user_id;
    }

    public function delete(User $user, DataKesehatan $dataKesehatan): bool
    {
        return $user->id === $dataKesehatan->user_id;
    }
}
