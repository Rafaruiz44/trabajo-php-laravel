<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class ReclutaController extends Controller
{
    public function index()
    {
        $url = "https://reclutamiento-dev-procontacto-default-rtdb.firebaseio.com/reclutier.json";
        $data = file_get_contents($url);
        $reclutas = json_decode($data, true);

        return response()->json($reclutas);
    }

    public function store(Request $request)
    {
        // Validaciones iniciales
        $validated = $request->validate([
            'name'           => 'required|string',
            'suraname'       => 'required|string',
            'birthday'       => 'required|date_format:Y/m/d',
            'documentType'   => 'required|in:CUIT,DNI',
            'documentNumber' => 'required|numeric',
        ]);

        // Validar rango de fechas
        $birthday = Carbon::createFromFormat('Y/m/d', $validated['birthday']);
        $minDate  = Carbon::create(1900, 1, 1);
        $today    = Carbon::today();

        if ($birthday->lt($minDate) || $birthday->gt($today)) {
            return response()->json([
                'error' => 'La fecha de nacimiento debe estar entre 1900/01/01 y hoy.'
            ], 400);
        }

        // Normalizar nombre y apellido a Title Case
        $name     = ucwords(strtolower($validated['name']));
        $suraname = ucwords(strtolower($validated['suraname']));

        // Calcular edad
        $age = $birthday->diffInYears($today);

        // Preparar salida
        $payload = [
            'name'           => $name,
            'suraname'       => $suraname,
            'birthday'       => $birthday->format('Y/m/d') . '/', 
            'age'            => $age,
            'documentType'   => $validated['documentType'],
            'documentNumber' => $validated['documentNumber'],
        ];

        // POST a Firebase
        $firebaseUrl = 'https://reclutamiento-dev-procontacto-default-rtdb.firebaseio.com/reclutier.json';

        $response = Http::post($firebaseUrl, $payload);

        if ($response->failed()) {
            return response()->json([
                'error' => 'Error al enviar datos a Firebase',
                'details' => $response->body()
            ], 500);
        }

        return response()->json([
            'message' => 'Recluta registrado y enviado con éxito',
            'data'    => $payload
        ], 201);
    }
}
