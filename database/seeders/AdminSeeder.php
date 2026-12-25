<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = config('admin.email');
        $password = config('admin.password');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || blank($password)) {
            throw new RuntimeException('Configura ADMIN_EMAIL y ADMIN_PASSWORD antes de crear el administrador.');
        }

        DB::transaction(function () use ($email, $password): void {
            $admin = User::firstOrCreate(['email' => $email], [
                'name' => 'Administrador',
                'password' => $password,
            ]);

            if (! $admin->wasRecentlyCreated && ! $admin->hasRole('admin', 'web')) {
                throw new RuntimeException('El correo ya pertenece a una cuenta sin rol de administrador.');
            }

            $admin->assignRole(Role::findOrCreate('admin', 'web'));
        });
    }
}
