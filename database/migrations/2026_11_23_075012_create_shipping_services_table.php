
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipping_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('courier_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('name');
            $table->string('code', 30);
            $table->text('description')->nullable();
            $table->unsignedInteger('estimated_days')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['courier_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipping_services');
    }
};
