<?php

use Database\Seeders\CountryStateSeeder;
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
        if (!Schema::hasTable('countries')) {
            Schema::create('countries', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->string('code', 10)->unique();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('states')) {
            Schema::create('states', function (Blueprint $table) {
                $table->id();
                $table->foreignId('country_id')->constrained('countries')->onDelete('cascade');
                $table->string('name');
                $table->string('state_code', 20)->nullable();
                $table->timestamps();

                $table->unique(['country_id', 'name']);
            });
        }

        Schema::table('companies', function (Blueprint $table) {
            if (!Schema::hasColumn('companies', 'country_id')) {
                $table->foreignId('country_id')->nullable()->after('pin')->constrained('countries')->nullOnDelete();
            }
            if (!Schema::hasColumn('companies', 'state_id')) {
                $table->foreignId('state_id')->nullable()->after('country_id')->constrained('states')->nullOnDelete();
            }
        });

        // Populate India & Bhutan countries and states automatically on migrate
        (new CountryStateSeeder())->run();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropForeign(['country_id']);
            $table->dropForeign(['state_id']);
            $table->dropColumn(['country_id', 'state_id']);
        });

        Schema::dropIfExists('states');
        Schema::dropIfExists('countries');
    }
};
