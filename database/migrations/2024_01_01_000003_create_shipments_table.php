<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->string('shipment_number', 50)->unique();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('carrier_id')->nullable()->constrained('carriers')->nullOnDelete();
            $table->foreignId('origin_location_id')->constrained('locations')->onDelete('restrict');
            $table->foreignId('destination_location_id')->constrained('locations')->onDelete('restrict');
            $table->foreignId('current_location_id')->nullable()->constrained('locations')->nullOnDelete();
            $table->string('cargo_type')->default('CONTAINER_FCL');
            $table->decimal('weight_kg', 12, 2)->default(0);
            $table->decimal('volume_cbm', 10, 2)->default(0);
            $table->dateTime('expected_departure');
            $table->dateTime('expected_arrival');
            $table->dateTime('estimated_arrival');
            $table->dateTime('actual_departure')->nullable();
            $table->dateTime('actual_arrival')->nullable();
            $table->string('current_status', 30)->default('CREATED');
            $table->boolean('is_delayed')->default(false);
            $table->decimal('delay_hours', 8, 2)->default(0);
            $table->string('delay_severity', 20)->default('NONE'); // NONE, LOW, MEDIUM, HIGH
            $table->text('delay_reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('current_status');
            $table->index('is_delayed');
            $table->index(['expected_arrival', 'estimated_arrival']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
