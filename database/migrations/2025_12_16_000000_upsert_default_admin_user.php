<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ensure a default admin user exists so a plain `migrate` provides an admin account
        $email = 'admin1@gmail.com';
        $name = 'admin_serbabisa';
        $passwordPlain = 'admin12345';

        // Upsert admin user
        DB::table('users')->updateOrInsert(
            ['email' => $email],
            [
                'name' => $name,
                'role' => 'admin',
                'password' => Hash::make($passwordPlain),
                'email_verified_at' => now(),
                'google_id' => null,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove the seeded default admin if present
        DB::table('users')->where('email', 'admin1@gmail.com')->delete();
    }
};
