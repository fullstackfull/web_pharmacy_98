<?php

namespace Tests\Support;

use App\Models\Currency;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** The one currency of a shop, which is asked for whenever an amount is put into words. */
trait BuildsTheCurrenciesTable
{
    private function buildTheCurrenciesTable(): void
    {
        Schema::dropIfExists('currencies');
        Schema::create('currencies', static function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('symbol');
            $table->string('code');
            $table->string('exchange_rate');
            $table->boolean('status')->default(false);
            $table->timestamps();
        });
    }

    /** Needs the settings, which name the shop's currency. */
    private function theShopCountsInDollars(): void
    {
        $dollar = Currency::query()->forceCreate(['name' => 'US Dollar', 'symbol' => '$', 'code' => 'USD', 'exchange_rate' => '1', 'status' => true]);
        DB::table('business_settings')->insert(['type' => 'system_default_currency', 'value' => (string) $dollar->id]);
    }
}
