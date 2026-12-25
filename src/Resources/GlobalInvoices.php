<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Autofactura: $fiscalisto->globalInvoices.
 */
final class GlobalInvoices
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Generar una factura global
     *
     * Timbra la factura global de los tickets sin facturar de un periodo ya terminado, como
     * «Generar» en Tickets. Con `global_invoice: auto` se timbra sola; úsela cuando canceló una
     * global (sus tickets quedan pendientes, con `global_on_hold: true`, y no vuelven solos a
     * otra) o cuando no quiere esperar a la mañana. Si el SAT la rechaza contesta `422`
     * `global_invoice_failed` y los tickets siguen pendientes. Usa un timbre. Con sucursales, la
     * llave necesita acceso a todas.
     *
     * POST /v1/global_invoices
     *
     * @param array{
     *     issuer?: string,
     *     period_start: string,
     *     periodicity?: '01'|'02'|'04',
     *     currency?: string,
     *     branch?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'global_invoice',
     *     issuer: string,
     *     status: 'stamping'|'stamped'|'failed'|'unknown'|'canceled',
     *     period_start: string,
     *     period_end: string,
     *     periodicity: string,
     *     currency: string,
     *     branch: string|null,
     *     ticket_count: int,
     *     total: float|int,
     *     invoice: string|null,
     *     error: string|null,
     *     created_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/autofactura/create-global-invoice
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/global_invoices', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar facturas globales
     *
     * Las facturas globales de los tickets de un emisor, de la más reciente a la más antigua: las
     * que se timbraron solas y las que pidió, con las rechazadas y su error.
     *
     * GET /v1/global_invoices
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'global_invoice', issuer: string, status: 'stamping'|'stamped'|'failed'|'unknown'|'canceled', period_start: string, period_end: string, periodicity: string, currency: string, branch: string|null, ticket_count: int, total: float|int, invoice: string|null, error: string|null, created_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/autofactura/list-global-invoices
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/global_invoices', $params, $options);
    }

    /**
     * Reintentar una factura global
     *
     * Una factura global en `unknown` se mandó a timbrar y no llegó la respuesta. Reintentar
     * pregunta por ella: si se timbró, la enlaza con sus tickets; si no, contesta `422`
     * `global_invoice_failed` y los tickets quedan pendientes para generar otra. Nunca timbra dos.
     * Cada mañana Fiscalisto lo hace solo.
     *
     * POST /v1/global_invoices/{id}/retry
     *
     * @param string $id
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'global_invoice',
     *     issuer: string,
     *     status: 'stamping'|'stamped'|'failed'|'unknown'|'canceled',
     *     period_start: string,
     *     period_end: string,
     *     periodicity: string,
     *     currency: string,
     *     branch: string|null,
     *     ticket_count: int,
     *     total: float|int,
     *     invoice: string|null,
     *     error: string|null,
     *     created_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/autofactura/retry-global-invoice
     */
    public function retry(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/global_invoices/' . rawurlencode($id) . '/retry', ['idempotent' => true], $options);
    }
}
