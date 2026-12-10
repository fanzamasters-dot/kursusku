<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            // user_id sengaja tanpa foreign key: log tetap ada walaupun akun dihapus
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('user_name', 100);          // contoh: Admin Utama
            $table->string('role', 20);                // admin / operator / visitor
            $table->string('action', 10);              // CREATE / UPDATE / DELETE
            $table->string('module', 30);              // Course / Participant / Enrollment
            $table->unsignedBigInteger('record_id')->nullable();
            $table->text('description');               // contoh: Mengubah Course Laravel Dasar
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent(); // waktu kejadian

            $table->index(['action', 'module']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
