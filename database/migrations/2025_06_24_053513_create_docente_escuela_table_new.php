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
        // First, check if the table exists
        if (!Schema::hasTable('docente_escuela')) {
            // Create the table if it doesn't exist
            Schema::create('docente_escuela', function (Blueprint $table) {
                $table->id('id_docente_escuela');
                $table->unsignedBigInteger('id_persona');
                $table->unsignedBigInteger('id_escuela');
                $table->string('cargo', 100)->nullable();
                $table->date('fecha_inicio')->useCurrent();
                $table->boolean('activo')->default(true);
                $table->timestamps();
                
                // Add foreign key constraints if the tables exist
                if (Schema::hasTable('persona') && Schema::hasColumn('persona', 'id_persona')) {
                    $table->foreign('id_persona')
                          ->references('id_persona')
                          ->on('persona')
                          ->onDelete('cascade');
                }
                
                if (Schema::hasTable('escuela') && Schema::hasColumn('escuela', 'id_escuela')) {
                    $table->foreign('id_escuela')
                          ->references('id_escuela')
                          ->on('escuela')
                          ->onDelete('cascade');
                }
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
