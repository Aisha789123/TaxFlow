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
        Schema::table('users', function (Blueprint $table) {
            $table->string('klantnummer')->unique()->after('id');
            $table->string('street')->nullable()->after('email');
            $table->string('house_number')->nullable()->after('street');
            $table->string('postal_code')->nullable()->after('house_number');
            $table->string('city')->nullable()->after('postal_code');
            $table->string('iban')->nullable()->after('city');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['klantnummer', 'street', 'house_number', 'postal_code', 'city', 'iban']);
        });
    }
};
