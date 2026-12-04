<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Teller per post en per dag voor geopende /s/-links. Alleen aantallen:
 * geen IP, user-agent, cookie of andere persoonsgegevens.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('post_link_opens')) {
            return;
        }

        Schema::create('post_link_opens', function (Blueprint $table) {
            $table->foreignId('post_log_id')->constrained('post_logs')->cascadeOnDelete();
            $table->date('dag');
            $table->unsignedInteger('opens')->default(0);
            $table->primary(['post_log_id', 'dag']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('post_link_opens');
    }
};
