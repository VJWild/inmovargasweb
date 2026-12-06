<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->enum('transaction_type', ['venta', 'alquiler', 'alquiler_vacacional']);
            $table->enum('property_type', ['casa', 'quinta', 'apartamento', 'townhouse', 'penthouse', 'local', 'galpon', 'terreno']);
            $table->decimal('price', 15, 2);
            $table->string('price_note')->nullable();
            $table->integer('bedrooms')->default(0);
            $table->decimal('bathrooms', 4, 1)->default(0); // Permite 2.5 baños
            $table->integer('total_area')->default(0);
            $table->enum('status', ['disponible', 'vendido', 'alquilado', 'no_disponible', 'ajuste_valor'])->default('disponible');
            $table->text('description');
            $table->text('other_features')->nullable();
            $table->string('address');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
