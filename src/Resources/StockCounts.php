<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Inventario: $fiscalisto->stockCounts.
 */
final class StockCounts
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Empezar un conteo físico
     *
     * Un conteo de un almacén (status open) con una línea por producto y lote de lo que el sistema
     * espera ahí: todos los que llevan existencias, o los de products. En un emisor de la API,
     * enciende «Conteos físicos» si estaba apagado; en una empresa se enciende en Inventario ›
     * Configurar inventario (si no, 400 inventory_refused). Otro conteo abierto de los mismos
     * productos en ese almacén: 400 inventory_refused.
     *
     * POST /v1/stock_counts
     *
     * @param array{
     *     issuer?: string,
     *     warehouse: string,
     *     name?: string|null,
     *     products?: list<string>,
     *     blind?: bool,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'stock_count',
     *     issuer: string,
     *     warehouse: string,
     *     name: string,
     *     status: 'open'|'pending_approval'|'applied'|'canceled',
     *     blind: bool,
     *     lines: int,
     *     counted: int,
     *     adjustment: string|null,
     *     created_at: string|null,
     *     applied_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/inventario/create-stock-count
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/stock_counts', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar conteos
     *
     * Los conteos del emisor, los más recientes primero.
     *
     * GET /v1/stock_counts
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     status?: 'open'|'pending_approval'|'applied'|'canceled',
     *     warehouse?: string,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'stock_count', issuer: string, warehouse: string, name: string, status: 'open'|'pending_approval'|'applied'|'canceled', blind: bool, lines: int, counted: int, adjustment: string|null, created_at: string|null, applied_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/inventario/list-stock-counts
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/stock_counts', $params, $options);
    }

    /**
     * Ver un conteo
     *
     * Un conteo: cuántas líneas tiene, cuántas se contaron y su ajuste al aplicarlo.
     *
     * GET /v1/stock_counts/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'stock_count',
     *     issuer: string,
     *     warehouse: string,
     *     name: string,
     *     status: 'open'|'pending_approval'|'applied'|'canceled',
     *     blind: bool,
     *     lines: int,
     *     counted: int,
     *     adjustment: string|null,
     *     created_at: string|null,
     *     applied_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/inventario/get-stock-count
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/stock_counts/' . rawurlencode($id), [], $options);
    }

    /**
     * Listar las líneas de un conteo
     *
     * Lo esperado y lo contado de cada producto y lote, en el orden en que se agregaron.
     *
     * GET /v1/stock_counts/{id}/lines
     *
     * @param string $id
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     show?: 'pending'|'counted'|'differences',
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'stock_count_line', count: string, product: string, lot: string|null, expected: float|int|null, counted: float|int|null, difference: float|int|null, counted_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/inventario/list-stock-count-lines
     */
    public function listLines(string $id, array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/stock_counts/' . rawurlencode($id) . '/lines', $params, $options);
    }

    /**
     * Registrar lo contado
     *
     * Lo que se contó de un producto (y lote): reemplaza lo anterior, o se suma con add: true. Un
     * producto o lote que no se esperaba se agrega con lo esperado en 0. Un conteo cerrado: 400
     * inventory_refused.
     *
     * POST /v1/stock_counts/{id}/lines
     *
     * @param string $id
     * @param array{product: string, lot?: string, counted: float|int, add?: bool} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'stock_count_line',
     *     count: string,
     *     product: string,
     *     lot: string|null,
     *     expected: float|int|null,
     *     counted: float|int|null,
     *     difference: float|int|null,
     *     counted_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/inventario/count-stock-count-line
     */
    public function countLine(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/stock_counts/' . rawurlencode($id) . '/lines', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Aplicar un conteo
     *
     * Las diferencias entre lo contado y lo que hay ahora son un ajuste «Conteo físico» (reason
     * count), que se aplica al momento (status applied, con su adjustment). Sin diferencias, se
     * cierra sin ajuste.
     *
     * POST /v1/stock_counts/{id}/apply
     *
     * @param string $id
     * @param array{uncounted_as_zero?: bool} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'stock_count',
     *     issuer: string,
     *     warehouse: string,
     *     name: string,
     *     status: 'open'|'pending_approval'|'applied'|'canceled',
     *     blind: bool,
     *     lines: int,
     *     counted: int,
     *     adjustment: string|null,
     *     created_at: string|null,
     *     applied_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/inventario/apply-stock-count
     */
    public function apply(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/stock_counts/' . rawurlencode($id) . '/apply', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Cancelar un conteo
     *
     * Un conteo abierto queda cancelado (status canceled): nada se ajusta.
     *
     * POST /v1/stock_counts/{id}/cancel
     *
     * @param string $id
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'stock_count',
     *     issuer: string,
     *     warehouse: string,
     *     name: string,
     *     status: 'open'|'pending_approval'|'applied'|'canceled',
     *     blind: bool,
     *     lines: int,
     *     counted: int,
     *     adjustment: string|null,
     *     created_at: string|null,
     *     applied_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/inventario/cancel-stock-count
     */
    public function cancel(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/stock_counts/' . rawurlencode($id) . '/cancel', ['idempotent' => true], $options);
    }
}
