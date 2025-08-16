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
        Schema::create('translation_texts', function (Blueprint $table) {
            $table->id('translation_text_id');
            $table->unsignedBigInteger('translation_id');
            $table->char('language_code', 2);
            $table->text('translated_text');
            $table->boolean('is_approved')->default(false); // Para workflow de aprobación
            $table->unsignedBigInteger('translated_by')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            // Clave única compuesta
            $table->unique(['translation_id', 'language_code']);
            
            // Índices para búsquedas rápidas
            $table->index(['translation_id', 'language_code', 'is_approved']);
            $table->index(['language_code', 'is_approved']);
            
            // Claves foráneas
            $table->foreign('translation_id')->references('translation_id')->on('translations')->onDelete('cascade');
            $table->foreign('language_code')->references('code')->on('languages')->onDelete('cascade');
            $table->foreign('translated_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('translation_texts');
    }
};
