<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class VehicleRcController extends Controller
{
    public function __invoke(Request $request)
    {
        $input = $request->validate([
            'reg' => ['required', 'string', 'regex:/^(?:[A-Z]{2}\d{1,2}[A-Z]{0,3}\d{4}|\d{2}BH\d{4}[A-Z]{1,2})$/D'],
            'consent' => 'required|accepted',
        ]);
        $token = config('services.attestr.rc_token');
        $username = config('services.regcheck.username');
        if (!$username && !$token) {
            return response()->json(['message' => 'RC lookup is not configured.'], 503);
        }

        $cacheKey = 'rc:'.hash('sha256', json_encode([$username, $input['reg']]));
        if ($username && ($cached = Cache::get($cacheKey))) {
            return response()->json($this->cleanDates($cached), 200, ['Cache-Control' => 'no-store']);
        }

        try {
            $client = Http::withoutRedirecting()->connectTimeout(6)->timeout(35);
            if ($username) {
                if (PHP_OS_FAMILY === 'Windows' && defined('CURLSSLOPT_NATIVE_CA')) {
                    $client->withOptions(['curl' => [CURLOPT_SSL_OPTIONS => CURLSSLOPT_NATIVE_CA]]);
                }
                $response = $client->asForm()->post('https://www.regcheck.org.uk/api/reg.asmx/CheckIndia', [
                    'RegistrationNumber' => $input['reg'], 'username' => $username,
                ]);
                $data = $response->successful() ? $this->regCheckFields($response->body()) : [];
            } else {
                $response = $client->acceptJson()->withToken($token, 'Basic')
                    ->post('https://api.attestr.com/api/v2/public/checkx/rc', ['reg' => $input['reg']]);
                $data = $response->json();
            }
        } catch (ConnectionException $e) {
            $message = str_contains($e->getMessage(), 'cURL error 28')
                ? 'RC lookup timed out. Check provider history before retrying.'
                : 'Could not connect securely to the RC service.';
            return response()->json(['message' => $message], 504);
        }

        if (!$response->successful() || !is_bool($data['valid'] ?? null)) {
            return response()->json(['message' => 'RC service unavailable.'], 502);
        }
        if (!$data['valid']) {
            return response()->json(['message' => 'Registration not found.'], 404);
        }

        // Return only vehicle fields. Never send owner or address data to the form.
        $fields = [];
        foreach (['makerDescription', 'makerModel', 'chassisNumber', 'engineNumber',
                  'fuelType', 'registered', 'insuranceUpto', 'fitnessUpto', 'status',
                  'engineSize', 'location', 'pucc'] as $key) {
            $value = $data[$key] ?? null;
            if (!is_string($value) || !trim($value) || strlen($value) > 255
                || preg_match('/^(?:-+|NA|N\/A|NULL|1800-01-01)$/i', trim($value))) {
                continue;
            }
            if (in_array($key, ['chassisNumber', 'engineNumber'])
                && preg_match('/[*•]|X{3,}|#/i', $value)) {
                continue;
            }
            $fields[$key] = trim($value);
        }

        $fields = $this->cleanDates($fields);
        if (!$fields) {
            return response()->json(['message' => 'No usable vehicle details returned.'], 404);
        }
        if ($username && $fields) {
            Cache::put($cacheKey, $fields, now()->addMinutes(30));
        }
        return response()->json($fields, 200, ['Cache-Control' => 'no-store']);
    }

    private function cleanDates(array $fields): array
    {
        foreach (['registered', 'insuranceUpto', 'fitnessUpto', 'pucc'] as $field) {
            if (preg_match('~^(?:01/01/0001|0001-01-01|0000-00-00|01/01/1800)~', $fields[$field] ?? '')) {
                unset($fields[$field]);
            }
        }
        return $fields;
    }

    private function regCheckFields(string $body): array
    {
        if (stripos($body, '<!DOCTYPE') !== false) {
            return [];
        }
        $xml = @simplexml_load_string($body, \SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOCDATA);
        $car = json_decode((string) ($xml->vehicleJson ?? ''), true);
        if (!is_array($car)) {
            return [];
        }
        $fields = [
            'makerDescription' => $car['CarMake']['CurrentTextValue'] ?? $car['MakeDescription']['CurrentTextValue'] ?? null,
            'makerModel' => $car['CarModel']['CurrentTextValue'] ?? $car['ModelDescription']['CurrentTextValue'] ?? $car['Description'] ?? null,
            // The India API also uses this misspelled key in its documented response.
            'chassisNumber' => $car['VechileIdentificationNumber'] ?? $car['VehicleIdentificationNumber'] ?? $car['VIN'] ?? null,
            'engineNumber' => $car['EngineNumber'] ?? null,
            'fuelType' => $car['FuelType']['CurrentTextValue'] ?? null,
            'registered' => $car['RegistrationDate'] ?? $car['RegistrationYear'] ?? null,
            'insuranceUpto' => $car['Insurance'] ?? null,
            'fitnessUpto' => $car['Fitness'] ?? null,
            'pucc' => $car['PUCC'] ?? null,
            'engineSize' => $car['EngineSize']['CurrentTextValue'] ?? null,
            'location' => $car['Location'] ?? null,
        ];
        return array_filter($fields) ? ['valid' => true] + $fields : [];
    }
}
