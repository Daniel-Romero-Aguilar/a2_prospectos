<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

#[Signature('denue:importar')]
#[Description('Descarga un establecimiento por cada una de las 20 entidades de la muestra')]
class ImportDenue extends Command
{
    /** @var array<string|int, array{string, string, float, float}> */
    private const STATES = [
        '01' => ['Aguascalientes', 'Aguascalientes', 21.8823, -102.2826],
        '02' => ['Baja California', 'Mexicali', 32.6245, -115.4523],
        '03' => ['Baja California Sur', 'La Paz', 24.1426, -110.3128],
        '04' => ['Campeche', 'San Francisco de Campeche', 19.845, -90.523],
        '05' => ['Coahuila', 'Saltillo', 25.4232, -100.995],
        '07' => ['Chiapas', 'Tuxtla Gutiérrez', 16.753, -93.115],
        '08' => ['Chihuahua', 'Chihuahua', 28.6353, -106.0889],
        '09' => ['Ciudad de México', 'Ciudad de México', 19.4326, -99.1332],
        '10' => ['Durango', 'Victoria de Durango', 24.0277, -104.6532],
        '11' => ['Guanajuato', 'Guanajuato', 21.019, -101.2574],
        '14' => ['Jalisco', 'Guadalajara', 20.6767, -103.3475],
        '19' => ['Nuevo León', 'Monterrey', 25.6866, -100.3161],
        '20' => ['Oaxaca', 'Oaxaca de Juárez', 17.061, -96.725],
        '21' => ['Puebla', 'Puebla de Zaragoza', 19.0433, -98.2019],
        '23' => ['Quintana Roo', 'Chetumal', 18.5036, -88.3053],
        '25' => ['Sinaloa', 'Culiacán Rosales', 24.8091, -107.394],
        '26' => ['Sonora', 'Hermosillo', 29.073, -110.955],
        '28' => ['Tamaulipas', 'Ciudad Victoria', 23.7369, -99.1411],
        '30' => ['Veracruz', 'Xalapa', 19.5438, -96.9102],
        '31' => ['Yucatán', 'Mérida', 20.9674, -89.5926],
    ];

    public function handle(): int
    {
        $token = config('services.denue.token');
        if (blank($token)) {
            $this->error('Falta DENUE_API en .env.');

            return self::FAILURE;
        }

        $places = [];
        foreach (self::STATES as $code => [$state, $capital, $lat, $lon]) {
            try {
                $response = Http::timeout(20)->withoutRedirecting()->get(
                    "https://www.inegi.org.mx/app/api/denue/v1/consulta/BuscarEntidad/todos/{$code}/1/1/{$token}"
                );
            } catch (ConnectionException) {
                $this->error("No se pudo conectar al DENUE para {$state}.");

                return self::FAILURE;
            }

            $row = $response->json('0');
            if (! $response->ok() || blank($row['Nombre'] ?? null) || empty($row['Id']) || isset($places[$row['Id']])) {
                $this->error("El DENUE no devolvió un registro válido para {$state} (HTTP {$response->status()}).");

                return self::FAILURE;
            }

            $latitude = $row['Latitud'] ?? null;
            $longitude = $row['Longitud'] ?? null;
            $exact = is_numeric($latitude) && is_numeric($longitude)
                && $latitude >= 14 && $latitude <= 33 && $longitude >= -119 && $longitude <= -86;

            $places[$row['Id']] = [
                'name' => trim($row['Nombre']),
                'activity' => $row['Clase_actividad'] ?? '',
                'state' => $state,
                'location' => $row['Ubicacion'] ?? '',
                'address' => implode(' ', array_filter([$row['Tipo_vialidad'] ?? '', $row['Calle'] ?? '', $row['Num_Exterior'] ?? ''])),
                'latitude' => $exact ? (float) $latitude : $lat,
                'longitude' => $exact ? (float) $longitude : $lon,
                'capital' => $exact ? null : $capital,
            ];
        }

        $snapshot = ['date' => now()->format('d/m/Y'), 'places' => array_values($places)];
        if (! Storage::disk('local')->put('denue.json', json_encode($snapshot, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE))) {
            $this->error('No se pudo guardar la muestra del DENUE.');

            return self::FAILURE;
        }

        $this->info(count($places).' establecimientos guardados. Ubicaciones aproximadas: '.collect($places)->whereNotNull('capital')->count());

        return self::SUCCESS;
    }
}
