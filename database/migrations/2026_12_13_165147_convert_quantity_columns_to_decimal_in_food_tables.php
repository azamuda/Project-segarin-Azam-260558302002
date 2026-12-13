<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->sanitizeTableQuantities('food_items');
        $this->sanitizeTableQuantities('food_usages');

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE food_items ALTER COLUMN quantity DROP DEFAULT, ALTER COLUMN quantity TYPE NUMERIC(10, 2) USING COALESCE(NULLIF(regexp_replace(replace(quantity::text, ',', '.'), '[^0-9.]', '', 'g'), ''), '1')::numeric(10,2), ALTER COLUMN quantity SET DEFAULT 1.00");
            DB::statement("ALTER TABLE food_usages ALTER COLUMN quantity DROP DEFAULT, ALTER COLUMN quantity TYPE NUMERIC(10, 2) USING COALESCE(NULLIF(regexp_replace(replace(quantity::text, ',', '.'), '[^0-9.]', '', 'g'), ''), '1')::numeric(10,2), ALTER COLUMN quantity SET DEFAULT 1.00");

            return;
        }

        Schema::disableForeignKeyConstraints();

        try {
            Schema::table('food_items', function (Blueprint $table): void {
                $table->decimal('quantity', 10, 2)->default(1)->change();
            });

            Schema::table('food_usages', function (Blueprint $table): void {
                $table->decimal('quantity', 10, 2)->default(1)->change();
            });
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE food_items ALTER COLUMN quantity DROP DEFAULT, ALTER COLUMN quantity TYPE VARCHAR(255) USING quantity::text, ALTER COLUMN quantity SET DEFAULT \'1\'');
            DB::statement('ALTER TABLE food_usages ALTER COLUMN quantity DROP DEFAULT, ALTER COLUMN quantity TYPE VARCHAR(255) USING quantity::text, ALTER COLUMN quantity SET DEFAULT \'1\'');

            return;
        }

        Schema::disableForeignKeyConstraints();

        try {
            Schema::table('food_items', function (Blueprint $table): void {
                $table->string('quantity')->default('1')->change();
            });

            Schema::table('food_usages', function (Blueprint $table): void {
                $table->string('quantity')->default('1')->change();
            });
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }

    /**
     * Normalisasi nilai quantity lama yang masih berbentuk teks bebas menjadi angka desimal valid.
     */
    private function sanitizeTableQuantities(string $table): void
    {
        DB::table($table)
            ->select(['id', 'quantity'])
            ->orderBy('id')
            ->chunkById(200, function ($rows) use ($table): void {
                foreach ($rows as $row) {
                    $normalized = $this->extractNumericValue($row->quantity);

                    if ((string) $row->quantity !== $normalized) {
                        DB::table($table)
                            ->where('id', $row->id)
                            ->update(['quantity' => $normalized]);
                    }
                }
            });
    }

    private function extractNumericValue(mixed $raw): string
    {
        $text = str_replace(',', '.', trim((string) ($raw ?? '')));

        if (preg_match('/^([0-9]+(?:\.[0-9]+)?)/', $text, $matches) === 1) {
            $value = round((float) $matches[1], 2);

            if ($value > 0) {
                return number_format(min($value, 99999999.99), 2, '.', '');
            }
        }

        return '1.00';
    }
};
