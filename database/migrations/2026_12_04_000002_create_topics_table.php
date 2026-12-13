<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // CUSTOMIZATION 4: Rename 'topics' and these columns for your project.
        Schema::create('topics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('topic_code');
            $table->string('topic_name');
            $table->string('category');
            $table->date('record_date');
            $table->string('condition');
            $table->unsignedInteger('affected_percent');
            $table->text('record_notes');
            $table->string('follow_up_priority');
            $table->timestamps();
            $table->unique(['topic_code', 'record_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('topics');
    }
};
