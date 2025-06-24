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
        if (!Schema::hasTable('docente_escuela')) {
            Schema::create('docente_escuela', function (Blueprint $table) {
                $table->id('id_docente_escuela');
                $table->unsignedBigInteger('id_persona');
                $table->unsignedBigInteger('id_escuela');
                $table->string('cargo', 100)->nullable();
                $table->date('fecha_inicio')->useCurrent();
                $table->boolean('activo')->default(true);
                $table->timestamps();
                
                // Add foreign key constraints with proper MySQL syntax
                $table->foreign('id_persona')
                      ->references('id_persona')
                      ->on('persona')
                      ->onDelete('cascade');
                
                $table->foreign('id_escuela')
                      ->references('id_escuela')
                      ->on('escuela')
                      ->onDelete('cascade');
                      
                // Add index for better performance
                $table->index('id_persona');
                $table->index('id_escuela');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('docente_escuela');
    }
};
