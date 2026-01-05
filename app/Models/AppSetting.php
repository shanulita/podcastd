<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppSetting extends Model
{
    protected $fillable = [
        'app_titulo',
        'color_primario',
        'logo',
        'favicon',
        'descripcion',
        'email_contacto'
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
