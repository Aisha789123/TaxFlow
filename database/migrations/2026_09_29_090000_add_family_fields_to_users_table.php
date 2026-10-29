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
            $table->date('date_of_birth')->nullable()->after('email');
            $table->unsignedTinyInteger('number_of_children')->default(0)->after('iban');
            $table->decimal('annual_income', 10, 2)->nullable()->after('number_of_children');
            $table->boolean('has_partner')->default(false)->after('annual_income');
            $table->string('partner_name')->nullable()->after('has_partner');
            $table->date('partner_date_of_birth')->nullable()->after('partner_name');
            $table->decimal('partner_income', 10, 2)->nullable()->after('partner_date_of_birth');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'date_of_birth',
                'number_of_children',
                'annual_income',
                'has_partner',
                'partner_name',
                'partner_date_of_birth',
                'partner_income',
            ]);
        });
    }
};
