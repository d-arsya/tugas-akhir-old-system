<?php

namespace Tests\Support;

use App\Models\User;

trait Superadmin {
    /**
     * Mengambil data superadmin.
     *
     * @return object
     */
    public function superadmin(): object
    {
        return User::where('role', 'superadmin')->first();
    }
}