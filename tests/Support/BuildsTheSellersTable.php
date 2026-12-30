<?php

namespace Tests\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** The accounts of the sellers, which the money services take hold of before they write into a seller's books. */
trait BuildsTheSellersTable
{
    private function buildTheSellersTable(): void
    {
        Schema::dropIfExists('sellers');
        Schema::create('sellers', static function (Blueprint $table): void {
            $table->id();
            $table->string('status', 15)->default('pending');
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
        });
    }
}
