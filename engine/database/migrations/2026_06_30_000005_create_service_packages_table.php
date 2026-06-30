<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type')->default('pppoe'); // pppoe | hotspot
            $table->decimal('price', 15, 2)->default(0);
            // Billing cycle length. unit=month follows the calendar (1 month =
            // same day next month, no overflow); unit=day is a fixed N days.
            $table->unsignedInteger('duration_value')->default(1);
            $table->string('duration_unit')->default('month'); // month | day
            $table->string('mikrotik_profile')->nullable(); // RouterOS profile name
            $table->string('rate_limit')->nullable();        // e.g. 10M/10M
            $table->foreignId('router_id')->nullable()->constrained('routers')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_packages');
    }
};
