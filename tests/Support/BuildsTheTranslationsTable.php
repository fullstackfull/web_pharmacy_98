<?php

namespace Tests\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** The words of a shop in its other languages, of which there are none yet: every record that has words of its own asks for them as it is read. */
trait BuildsTheTranslationsTable
{
    private function buildTheTranslationsTable(): void
    {
        Schema::dropIfExists('translations');
        Schema::create('translations', static function (Blueprint $table): void {
            $table->id();
            $table->string('translationable_type');
            $table->unsignedBigInteger('translationable_id');
            $table->string('locale');
            $table->string('key')->nullable();
            $table->longText('value');
        });
    }
}
