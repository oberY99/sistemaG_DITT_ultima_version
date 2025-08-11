<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('semillero')) {
            return;
        }

        if (!Schema::hasColumn('semillero', 'id_documento_constitucion')) {
            return;
        }

        // Hacer nullable la columna y ajustar la FK para permitir NULL
        try {
            // Quitar FK si existe
            try {
                DB::statement('ALTER TABLE `semillero` DROP FOREIGN KEY `semillero_id_documento_constitucion_fkey`');
            } catch (\Throwable $e) {
                // Puede no existir con ese nombre; ignorar
            }

            // Alterar columna a NULL (mantener tipo entero)
            try {
                DB::statement('ALTER TABLE `semillero` MODIFY `id_documento_constitucion` INT NULL');
            } catch (\Throwable $e) {
                // Intento alternativo por si el tipo es BIGINT
                try {
                    DB::statement('ALTER TABLE `semillero` MODIFY `id_documento_constitucion` BIGINT NULL');
                } catch (\Throwable $e2) {
                    // último recurso: dejar pasar (algunas BD ya podrían estar en NULL)
                }
            }

            // Volver a crear FK con ON DELETE SET NULL
            try {
                DB::statement('ALTER TABLE `semillero` ADD CONSTRAINT `semillero_id_documento_constitucion_fkey` FOREIGN KEY (`id_documento_constitucion`) REFERENCES `documento`(`id_documento`) ON DELETE SET NULL ON UPDATE NO ACTION');
            } catch (\Throwable $e) {
                // Si no existe tabla documento, ignorar
            }
        } catch (\Throwable $e) {
            // No interrumpir migraciones
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('semillero') || !Schema::hasColumn('semillero', 'id_documento_constitucion')) {
            return;
        }

        // Revertir: dejar NOT NULL y FK sin SET NULL
        try {
            try {
                DB::statement('ALTER TABLE `semillero` DROP FOREIGN KEY `semillero_id_documento_constitucion_fkey`');
            } catch (\Throwable $e) {}

            try {
                DB::statement('ALTER TABLE `semillero` MODIFY `id_documento_constitucion` INT NOT NULL');
            } catch (\Throwable $e) {
                try { DB::statement('ALTER TABLE `semillero` MODIFY `id_documento_constitucion` BIGINT NOT NULL'); } catch (\Throwable $e2) {}
            }

            try {
                DB::statement('ALTER TABLE `semillero` ADD CONSTRAINT `semillero_id_documento_constitucion_fkey` FOREIGN KEY (`id_documento_constitucion`) REFERENCES `documento`(`id_documento`) ON DELETE NO ACTION ON UPDATE NO ACTION');
            } catch (\Throwable $e) {}
        } catch (\Throwable $e) {}
    }
};


