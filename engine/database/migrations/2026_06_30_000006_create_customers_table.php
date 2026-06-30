<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('customer_no')->unique();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('identity_no')->nullable();
            $table->string('type')->default('pppoe'); // pppoe | hotspot
            $table->foreignId('package_id')->nullable()->constrained('service_packages')->nullOnDelete();
            $table->foreignId('router_id')->nullable()->constrained('routers')->nullOnDelete();
            $table->string('pppoe_username')->nullable()->unique();
            $table->text('pppoe_password')->nullable(); // encrypted
            $table->string('ip_address')->nullable();
            $table->string('status')->default('active'); // active | isolated | inactive | suspended
            $table->unsignedTinyInteger('due_day')->default(1); // billing day of month
            $table->date('registered_at')->nullable();
            $table->timestamp('activated_at')->nullable();
            $table->date('next_due_date')->nullable();
            $table->decimal('balance', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
