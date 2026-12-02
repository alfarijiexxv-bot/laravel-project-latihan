<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $this->buat('Administrator', 'admin1@gmail.com', 'admin1', 'admin');
        $this->buat('User Demo', 'user@example.com', 'password', 'user');
    }

    private function buat(string $name, string $email, string $password, string $role): void
    {
        $u = User::firstOrNew(['email' => $email]);
        $u->name     = $name;
        $u->password = Hash::make($password);
        $u->role     = $role;
        $u->save();
    }
}