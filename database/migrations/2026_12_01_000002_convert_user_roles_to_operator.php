<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Role di sistem sekarang hanya: admin dan operator.
    // Akun lama dengan role 'user' (dari tugas UAS sebelumnya) dijadikan operator.
    public function up(): void
    {
        DB::table('users')->where('role', 'user')->update(['role' => 'operator']);
    }

    public function down(): void
    {
        //
    }
};
