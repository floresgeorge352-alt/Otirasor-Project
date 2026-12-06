<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('senior_pwd_status')->nullable()->after('senior_pwd_id_proof');
            $table->text('senior_pwd_rejection_reason')->nullable()->after('senior_pwd_status');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['senior_pwd_status', 'senior_pwd_rejection_reason']);
        });
    }
};