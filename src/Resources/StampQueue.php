<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Facturas: $fiscalisto->stampQueue.
 */
final class StampQueue
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Listar facturas en cola
     *
     * Las facturas «En cola», las más recientes primero (hasta 100): se mandaron a timbrar
     * mientras el PAC no respondía y Fiscalisto las reintenta solas; cada una sale también en GET
     * /v1/invoices con status processing. Al timbrarse llega invoice.stamped.
     *
     * GET /v1/stamp_queue
     *
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{id: string, livemode: bool, object: 'queued_invoice', issuer: string, type: string|null, series: string|null, folio: string|null, customer: array<string, mixed>, total: float|int|null, state: 'waiting'|'discarding', queued_at: string|null, next_attempt_at: string|null, attempts: int, pac_failing_since: string|null, processing_reason?: string}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas/list-stamp-queue
     */
    public function list(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/stamp_queue', ['query' => $params], $options);
    }
}
