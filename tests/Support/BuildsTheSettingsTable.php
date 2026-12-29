<?php

namespace Tests\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** A shop that has saved no setting yet: the table is there and empty, so everything read from it answers its default. */
trait BuildsTheSettingsTable
{
    private function buildTheSettingsTable(): void
    {
        if (Schema::hasTable('business_settings')) {
            return;
        }

        Schema::create('business_settings', static function (Blueprint $table): void {
            $table->id();
            $table->string('type', 50);
            $table->longText('value');
            $table->timestamps();
        });
    }
}
