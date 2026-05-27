<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('location')->nullable();
            $table->timestamps();
        });
        
        \DB::table('warehouses')->insert([
            ['name' => 'Almacén Central', 'location' => 'Potosí', 'created_at' => now()],
            ['name' => 'Almacén Norte', 'location' => 'Sucre', 'created_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('warehouses');
    }
};