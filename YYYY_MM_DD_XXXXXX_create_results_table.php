<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('market_id')->constrained('markets')->onDelete('cascade');
            $table->date('result_date');
            $table->string('open_panna', 3);
            $table->string('jodi', 2);
            $table->string('close_panna', 3);
            $table->timestamps();

            $table->unique(['market_id', 'result_date']);
            $table->index(['market_id', 'result_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('results');
    }
};