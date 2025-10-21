<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('productos')) {
            Schema::create('productos', function (Blueprint $table) {
                $table->id();
                $table->string('nombre', 120);
                $table->text('descripcion')->nullable();
                $table->decimal('precio', 10, 2)->default(0);
                $table->unsignedInteger('stock')->default(0);
                $table->timestamps();
                $table->index('nombre');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }

};
