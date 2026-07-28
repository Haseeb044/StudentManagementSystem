<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'view admin dashboard',
            'manage students',
            'manage courses',
            'register courses',
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $adminRole = Role::updateOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $studentRole = Role::updateOrCreate([
            'name' => 'student',
            'guard_name' => 'web',
        ]);

        $adminRole->givePermissionTo(Permission::all());
        $studentRole->givePermissionTo(['register courses']);



    }
}
