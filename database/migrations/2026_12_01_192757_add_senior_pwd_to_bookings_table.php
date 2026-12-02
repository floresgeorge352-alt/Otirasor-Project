<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->boolean('is_senior_pwd')->default(false)->after('promo_code');
            $table->string('senior_pwd_id')->nullable()->after('is_senior_pwd');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['is_senior_pwd', 'senior_pwd_id']);
        });
    }
};