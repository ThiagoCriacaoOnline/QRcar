<?php

namespace App\Services\Scrapers;

interface PlacaScrapperInterface
{
    public function consultar(string $placa): array;
    public function getNomeFonte(): string;
    public function getBaseUrl(): string;
}