<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CepService
{
    public function buscar(string $cep): ?array
    {
        $cep = preg_replace('/[^0-9]/', '', $cep);

        try {
            // 🔹 Tenta ViaCEP primeiro
            $response = Http::timeout(3)
                ->retry(2, 100)
                ->get("https://viacep.com.br/ws/{$cep}/json/");

            if ($response->ok()) {
                $data = $response->json();

                if (!isset($data['erro'])) {
                    return $data;
                }
            }
        } catch (\Exception $e) {
            // ignora erro e tenta próxima API
        }

        try {
            // 🔹 Fallback para BrasilAPI
            $response = Http::timeout(3)
                ->retry(2, 100)
                ->get("https://brasilapi.com.br/api/cep/v1/{$cep}");

            if (!$response->ok()) {
                return null;
            }

            $data = $response->json();

            return [
                'logradouro' => $data['street'] ?? '',
                'bairro' => $data['neighborhood'] ?? '',
                'localidade' => $data['city'] ?? '',
                'uf' => $data['state'] ?? '',
            ];
        } catch (\Exception $e) {
            return null;
        }
    }
}
