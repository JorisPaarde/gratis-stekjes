<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Aanmelding (niet in data/deelplekken.json): pin ~47 m te noordelijk
 * door afronding op 3 decimalen. Seeder overschrijft deze rij niet.
 */
return new class extends Migration
{
    private const SLUG = 'oost-co-schiedam';

    public function up(): void
    {
        if (! Schema::hasTable('deelplekken')) {
            return;
        }

        DB::table('deelplekken')
            ->where('slug', self::SLUG)
            ->update([
                'lat' => 51.917578,
                'lng' => 4.415965,
                'adres' => 'Lorentzlaan 3, 3112 KE Schiedam',
            ]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('deelplekken')) {
            return;
        }

        DB::table('deelplekken')
            ->where('slug', self::SLUG)
            ->update([
                'lat' => 51.918,
                'lng' => 4.416,
                'adres' => '3112 KE Schiedam',
            ]);
    }
};
