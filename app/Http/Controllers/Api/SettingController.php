<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;

class SettingController extends Controller
{
    public function index()
    {
        $settings = AppSetting::firstOrCreate([]);

        return response()->json([
            'success' => true,
            'data' => [
                'app_titulo' => $settings->app_titulo,
                'color_primario' => $settings->color_primario,
                'logo' => $settings->logo ? asset('storage/' . $settings->logo) : null,
                'favicon' => $settings->favicon ? asset('storage/' . $settings->favicon) : null,
                'descripcion' => $settings->descripcion,
                'email_contacto' => $settings->email_contacto,
                'updated_at' => $settings->updated_at,
            ],
        ]);
    }
}
