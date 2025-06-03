<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('edu_admins', function (Blueprint $table) {
            $table->string('name')->nullable()->after('id'); // ✅ Add name
            $table->string('photo')->nullable()->after('email'); // ✅ Add photo
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('edu_admins', function (Blueprint $table) {
            //
        });
    }
};
