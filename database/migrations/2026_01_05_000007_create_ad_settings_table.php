<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ad_settings', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_anuncio')->nullable();
            $table->string('admob_banner_android')->nullable();
            $table->string('admob_banner_ios')->nullable();
            $table->string('admob_interstitial_android')->nullable();
            $table->string('admob_interstitial_ios')->nullable();
            $table->boolean('banner_lista_estaciones')->default(false);
            $table->boolean('banner_lista_categorias')->default(false);
            $table->boolean('banner_detalle_estacion')->default(false);
            $table->integer('interstitial_interval')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_settings');
    }
};
