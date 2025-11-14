<?php
use Illuminate\Http\Request;
use App\Models\Estado;
use App\Models\Ciudad;

Route::get('/estados', function (Request $request) {
    $pais_id = $request->query('pais_id');
    return Estado::where('id_pais', $pais_id)->get(['id_estado', 'nombre']);
});

Route::get('/ciudades', function (Request $request) {
    $estado_id = $request->query('estado_id');
    return Ciudad::where('id_estado', $estado_id)->get(['id_ciudad', 'nombre']);
});