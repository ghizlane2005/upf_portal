<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // On remplace la colonne générée afin d’aligner la formule avec :
        // Note finale = ((CC1 + CC2) / 2 × 0.4) + Examen × 0.6
        DB::statement('ALTER TABLE notes DROP COLUMN moyenne');

        DB::statement("
            ALTER TABLE notes
            ADD COLUMN moyenne DECIMAL(5,2) GENERATED ALWAYS AS (
                CASE
                    WHEN cc1 IS NOT NULL AND cc2 IS NOT NULL AND examen IS NOT NULL THEN
                        ROUND((((cc1 + cc2) / 2) * 0.4) + (examen * 0.6), 2)
                    ELSE NULL
                END
            ) STORED
        ");
    }

    public function down(): void
    {
        // Revenir sur la formule précédente (moyenne de cc1+cc2+examen / 3)
        DB::statement('ALTER TABLE notes DROP COLUMN moyenne');

        DB::statement("
            ALTER TABLE notes
            ADD COLUMN moyenne DECIMAL(5,2) GENERATED ALWAYS AS (
                CASE
                    WHEN cc1 IS NOT NULL AND cc2 IS NOT NULL AND examen IS NOT NULL THEN
                        ROUND((cc1 + cc2 + examen) / 3, 2)
                    ELSE NULL
                END
            ) STORED
        ");
    }
};

