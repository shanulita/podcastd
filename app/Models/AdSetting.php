<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdSetting extends Model
{
    protected $fillable = [
        'tipo_anuncio',
        'admob_banner_android',
        'admob_banner_ios',
        'admob_interstitial_android',
        'admob_interstitial_ios',
        'banner_lista_estaciones',
        'banner_lista_categorias',
        'banner_detalle_estacion',
        'interstitial_interval'
    ];

    protected static function boot()
    {
        parent::boot();

        static::created(function () {
            self::ensureSingleton();
        });

        static::updated(function () {
            self::ensureSingleton();
        });
    }

    public static function ensureSingleton()
    {
        if (self::count() === 0) {
            self::create();
        } elseif (self::count() > 1) {
            $first = self::first();
            self::where('id', '!=', $first->id)->delete();
        }
    }

    public static function getSettings()
    {
        self::ensureSingleton();
        return self::first();
    }
}
