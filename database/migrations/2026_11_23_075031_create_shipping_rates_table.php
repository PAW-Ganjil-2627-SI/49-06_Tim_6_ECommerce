
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipping_rates', function (Blueprint $table) {
            $table->id();

            $table->foreignId('shipping_service_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('shipping_zone_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->decimal('price', 12, 2);
            $table->unsignedInteger('estimated_days')->nullable();
            $table->timestamps();

            $table->unique(['shipping_service_id', 'shipping_zone_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipping_rates');
    }
};
