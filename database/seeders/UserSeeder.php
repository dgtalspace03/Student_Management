<?php

namespace Database\Seeders;

use App\Models\Roles;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $student_role = Roles::where('slug', 'student')->firstOrFail();
        $teacher_role = Roles::where('slug', 'teacher')->firstOrFail();
        $admin_role = Roles::where('slug', 'admin')->firstOrFail();

        User::create([
            'name' => 'Student User',
            'email' => 'student@example.com',
            'password' => Hash::make('test@123'),
            'role_id' => $student_role->id,
        ]);

        User::create([
            'name' => 'Teacher User',
            'email' => 'teacher@example.com',
            'password' => Hash::make('test@123'),
            'role_id' => $teacher_role->id,
        ]);

        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('test@123'),
            'role_id' => $admin_role->id,
        ]);
    }
}
