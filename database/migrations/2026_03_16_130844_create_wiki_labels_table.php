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
        Schema::create('wiki_labels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wiki_id')->constrained('wikis')->onDelete('cascade');
            $table->string('label_name');
            $table->string('label_active')->default('ja'); // 'ja' of 'nee'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wiki_labels');
    }
};
