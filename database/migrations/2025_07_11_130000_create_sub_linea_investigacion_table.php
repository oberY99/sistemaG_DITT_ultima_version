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
        if (!Schema::hasTable('sub_linea_investigacion')) {
            Schema::create('sub_linea_investigacion', function (Blueprint $table) {
                $table->id();
                $table->string('nombre');
                $table->string('descripcion')->nullable();
                $table->boolean('activo')->default(true);
                $table->unsignedBigInteger('id_linea_investigacion');
                $table->timestamps();

                $table->foreign('id_linea_investigacion')
                    ->references('id')->on('lineas_investigacion')
                    ->onDelete('cascade');
            });
        }

        // AÑADIR LA CLAVE FORÁNEA A LA TABLA PROYECTO DESPUÉS DE CREAR LA TABLA REFERENCIADA
        // Esto garantiza que la tabla 'sub_linea_investigacion' existe cuando se crea la FK.
        Schema::table('proyecto', function (Blueprint $table) {
            if (!Schema::hasColumn('proyecto', 'id_sublinea_investigacion')) {
                $table->unsignedBigInteger('id_sublinea_investigacion')->nullable()->after('id_escuela');
                
                $table->foreign('id_sublinea_investigacion')
                    ->references('id')->on('sub_linea_investigacion')
                    ->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revertir los cambios en el orden inverso a su creación
        Schema::table('proyecto', function (Blueprint $table) {
            if (Schema::hasColumn('proyecto', 'id_sublinea_investigacion')) {
                $table->dropForeign(['id_sublinea_investigacion']);
                $table->dropColumn('id_sublinea_investigacion');
            }
        });

        Schema::dropIfExists('sub_linea_investigacion');
    }
};
