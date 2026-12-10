<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // Nama file saja; file disimpan di public/uploads/courses/{covers|icons|videos}
            $table->string('cover')->nullable()->after('description');
            $table->string('icon')->nullable()->after('cover');
            $table->string('video')->nullable()->after('icon');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['cover', 'icon', 'video']);
        });
    }
};
