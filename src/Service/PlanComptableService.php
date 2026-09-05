<?php
// src/Service/PlanComptableService.php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class PlanComptableService
{
    public function __construct(
        private HttpClientInterface $httpClient,
        private TokenStorage $tokenStorage,
        private string $apiBaseUrl
    ) {}

    public function getPlanComptable(): array
    {
        $token = $this->tokenStorage->getToken();

        // Récupérer toutes les classes avec leurs comptes
        $response = $this->httpClient->request('GET', $this->apiBaseUrl . '/classe_comptas', [
            'headers' => ['Authorization' => 'Bearer ' . $token]
        ]);

        $classes = $response->toArray()['member'] ?? [];

        // Pour chaque classe, récupérer les comptes associés
        foreach ($classes as &$classe) {
            $response = $this->httpClient->request('GET', $this->apiBaseUrl . '/comptes_comptas', [
                'headers' => ['Authorization' => 'Bearer ' . $token],
                'query' => ['classeCompta' => $classe['@id']]
            ]);
            $classe['comptes'] = $response->toArray()['member'] ?? [];
        }

        return $classes;
    }

    public function createCompte(array $data): array
    {
        $token = $this->tokenStorage->getToken();
        $response = $this->httpClient->request('POST', $this->apiBaseUrl . '/comptes_comptas', [
            'headers' => ['Authorization' => 'Bearer ' . $token],
            'json' => $data
        ]);
        return $response->toArray();
    }
}