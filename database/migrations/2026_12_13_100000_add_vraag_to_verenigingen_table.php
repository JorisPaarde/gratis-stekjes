<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('verenigingen')) {
            return;
        }

        Schema::table('verenigingen', function (Blueprint $table): void {
            if (! Schema::hasColumn('verenigingen', 'vraag_tekst')) {
                $table->text('vraag_tekst')->nullable()->after('approval_mailed_at');
            }
            if (! Schema::hasColumn('verenigingen', 'vraag_mailed_at')) {
                $table->timestamp('vraag_mailed_at')->nullable()->after('vraag_tekst');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('verenigingen')) {
            return;
        }

        Schema::table('verenigingen', function (Blueprint $table): void {
            if (Schema::hasColumn('verenigingen', 'vraag_mailed_at')) {
                $table->dropColumn('vraag_mailed_at');
            }
            if (Schema::hasColumn('verenigingen', 'vraag_tekst')) {
                $table->dropColumn('vraag_tekst');
            }
        });
    }
};
