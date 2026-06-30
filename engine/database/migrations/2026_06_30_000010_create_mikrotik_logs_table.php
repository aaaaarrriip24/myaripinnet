<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mikrotik_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('router_id')->nullable()->constrained('routers')->nullOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('action'); // ppp.add, ppp.disable, hotspot.add, test, sync, ...
            $table->text('request')->nullable();
            $table->text('response')->nullable();
            $table->string('status')->default('success'); // success | failed
            $table->timestamps();

            $table->index(['action', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mikrotik_logs');
    }
};
