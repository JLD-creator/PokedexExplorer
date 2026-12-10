<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class PokeApiService
{
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(
            config('services.pokeapi.base_url', 'https://pokeapi.co/api/v2'),
            '/'
        );
    }

    /**
     * Realiza una petición GET a PokéAPI.
     */
    public function get(string $endpoint, array $query = []): array
    {
        $response = Http::baseUrl($this->baseUrl)
            ->acceptJson()
            ->timeout(30)
            ->connectTimeout(10)
            ->retry(3, 500)
            ->get(ltrim($endpoint, '/'), $query);

        $response->throw();

        $data = $response->json();

        if (!is_array($data)) {
            throw new RuntimeException(
                'PokéAPI ha devuelto una respuesta no válida.'
            );
        }

        return $data;
    }

    /**
     * Recorre los resultados de un endpoint paginado.
     */
    public function paginate(
        string $endpoint,
        int $pageSize = 100
    ): \Generator {
        if ($pageSize < 1) {
            throw new RuntimeException(
                'El tamaño de página debe ser mayor que cero.'
            );
        }

        $offset = 0;

        do {
            $data = $this->get($endpoint, [
                'limit' => $pageSize,
                'offset' => $offset,
            ]);

            foreach ($data['results'] ?? [] as $result) {
                yield $result;
            }

            $offset += $pageSize;

        } while (!empty($data['next']));
    }
}
