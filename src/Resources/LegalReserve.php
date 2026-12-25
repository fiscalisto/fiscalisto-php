<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Cumplimiento SAT: $fiscalisto->legalReserve.
 */
final class LegalReserve
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Ver la reserva legal
     *
     * Cuánto debe separar la asamblea de la utilidad de un ejercicio para la reserva legal: 5%
     * cada año hasta juntar la quinta parte del capital social (LGSM 20), con lo que dicen sus
     * pólizas, y si las pérdidas impiden repartir dividendos (LGSM 18). Es un cálculo: no crea la
     * póliza.
     *
     * GET /v1/legal_reserve
     *
     * @param array{issuer?: string, year?: int} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'legal_reserve',
     *     livemode: bool,
     *     issuer: string,
     *     year: int,
     *     has_books: bool,
     *     profit: float|int,
     *     share_capital: float|int,
     *     equity: float|int,
     *     reserve: float|int,
     *     target: float|int,
     *     set_aside: float|int,
     *     reason: 'not_required'|'no_capital'|'no_profit'|'complete'|'set_aside',
     *     capital_lost_percent: float|int|null,
     *     blocks_dividends: bool|null,
     *     dissolution_cause: bool|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/get-legal-reserve
     */
    public function get(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/legal_reserve', ['query' => $params], $options);
    }
}
