<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->nullable();      // ex. Energy, Refining…
            $table->string('image')->nullable();         // image principale (chemin dans storage/app/public)
            $table->date('project_date')->nullable();
            $table->string('client')->nullable();
            $table->string('location')->nullable();
            $table->string('service')->nullable();
            $table->text('description')->nullable();     // paragraphes séparés par une ligne vide
            $table->text('quote')->nullable();
            $table->string('quote_author')->nullable();
            $table->json('strengths')->nullable();       // liste de points forts
            $table->json('gallery')->nullable();         // liste de chemins d'images
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
