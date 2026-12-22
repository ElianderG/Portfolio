<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jogadores', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('google_resumo', 64)->unique();
            $table->integer('diamantes')->default(0);
            $table->json('skins');
            $table->unsignedInteger('versao')->default(0);
            $table->json('progresso')->nullable();
            $table->timestamps();
        });

        Schema::create('sessoes_jogador', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('jogador_id')->constrained('jogadores')->cascadeOnDelete();
            $table->string('resumo', 64)->unique();
            $table->timestamp('expira_em');
        });

        Schema::create('pedidos_diamante', function (Blueprint $table) {
            $table->foreignUuid('jogador_id')->constrained('jogadores')->cascadeOnDelete();
            $table->string('pedido', 64);
            $table->string('compra');
            $table->primary(['jogador_id', 'pedido']);
        });

        Schema::create('compras_jogo', function (Blueprint $table) {
            $table->string('transacao')->primary();
            $table->foreignUuid('jogador_id')->nullable()->constrained('jogadores')->nullOnDelete();
            $table->unsignedInteger('diamantes');
            $table->boolean('estornada')->default(false);
        });

        Schema::create('recompensas_google', function (Blueprint $table) {
            $table->string('resumo', 64)->primary();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recompensas_google');
        Schema::dropIfExists('compras_jogo');
        Schema::dropIfExists('pedidos_diamante');
        Schema::dropIfExists('sessoes_jogador');
        Schema::dropIfExists('jogadores');
    }
};
