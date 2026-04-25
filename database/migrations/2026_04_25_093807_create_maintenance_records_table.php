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
    Schema::create('maintenance_records', function (Blueprint $table) {
        $table->id();

        $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');

        $table->string('maintenance_type');
        $table->date('service_date');
        $table->date('next_service_date')->nullable();

        $table->text('description')->nullable();

        $table->decimal('cost', 10, 2)->default(0);

        $table->string('odometer')->nullable();

        $table->string('vendor_name')->nullable();
        $table->string('workshop_name')->nullable();

        $table->enum('status', ['pending', 'in_progress', 'completed', 'cancelled'])
            ->default('completed');

        $table->string('invoice_no')->nullable();

        $table->json('attachments')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_records');
    }
};
