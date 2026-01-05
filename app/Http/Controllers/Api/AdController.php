<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AdSetting;

class AdController extends Controller
{
    public function index()
    {
        $settings = AdSetting::firstOrCreate([]);

        return response()->json([
            'success' => true,
            'data' => [
                'tipo_anuncio' => $settings->tipo_anuncio,
                'admob_banner_android' => $settings->admob_banner_android,
                'admob_banner_ios' => $settings->admob_banner_ios,
                'admob_interstitial_android' => $settings->admob_interstitial_android,
                'admob_interstitial_ios' => $settings->admob_interstitial_ios,
                'banner_lista_estaciones' => (bool)$settings->banner_lista_estaciones,
                'banner_lista_categorias' => (bool)$settings->banner_lista_categorias,
                'banner_detalle_estacion' => (bool)$settings->banner_detalle_estacion,
                'interstitial_interval' => $settings->interstitial_interval,
                'updated_at' => $settings->updated_at,
            ],
        ]);
    }
}
