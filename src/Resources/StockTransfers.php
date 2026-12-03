<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Inventario: $fiscalisto->stockTransfers.
 */
final class StockTransfers
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Crear un traspaso
     *
     * Un traspaso de un almacén a otro del mismo emisor, en borrador (status draft) o mandado de
     * una vez con send: true (status in_transit: sale del origen al costo del emisor). En un
     * emisor de la API, enciende «Varios almacenes por sucursal» si estaba apagado; en una empresa
     * se enciende en Inventario › Configurar inventario (si no, 400 inventory_refused). Entre RFC
     * distintos no es un traspaso: 400 inventory_refused.
     *
     * POST /v1/stock_transfers
     *
     * @param array{
     *     issuer?: string,
     *     from_warehouse: string,
     *     to_warehouse: string,
     *     note?: string|null,
     *     send?: bool,
     *     lines: list<array{product: string, quantity: float|int, lot?: string}>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'stock_transfer',
     *     issuer: string,
     *     number: int,
     *     status: 'draft'|'in_transit'|'received'|'canceled',
     *     from_warehouse: string,
     *     to_warehouse: string,
     *     note: string|null,
     *     lines: list<array{product: string, lot: string|null, quantity: float|int, quantity_received: float|int|null}>,
     *     created_at: string|null,
     *     sent_at: string|null,
     *     received_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/inventario/create-stock-transfer
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/stock_transfers', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar traspasos
     *
     * Los traspasos del emisor, los más recientes primero.
     *
     * GET /v1/stock_transfers
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     status?: 'draft'|'in_transit'|'received'|'canceled',
     *     warehouse?: string,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'stock_transfer', issuer: string, number: int, status: 'draft'|'in_transit'|'received'|'canceled', from_warehouse: string, to_warehouse: string, note: string|null, lines: list<array<string, mixed>>, created_at: string|null, sent_at: string|null, received_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/inventario/list-stock-transfers
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/stock_transfers', $params, $options);
    }

    /**
     * Ver un traspaso
     *
     * Un traspaso con sus líneas: lo que salió y lo que llegó.
     *
     * GET /v1/stock_transfers/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'stock_transfer',
     *     issuer: string,
     *     number: int,
     *     status: 'draft'|'in_transit'|'received'|'canceled',
     *     from_warehouse: string,
     *     to_warehouse: string,
     *     note: string|null,
     *     lines: list<array{product: string, lot: string|null, quantity: float|int, quantity_received: float|int|null}>,
     *     created_at: string|null,
     *     sent_at: string|null,
     *     received_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/inventario/get-stock-transfer
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/stock_transfers/' . rawurlencode($id), [], $options);
    }

    /**
     * Mandar un traspaso
     *
     * Lo de un borrador sale del almacén de origen (status in_transit), cada lote como se eligió.
     * Uno ya mandado: 400 inventory_refused.
     *
     * POST /v1/stock_transfers/{id}/send
     *
     * @param string $id
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'stock_transfer',
     *     issuer: string,
     *     number: int,
     *     status: 'draft'|'in_transit'|'received'|'canceled',
     *     from_warehouse: string,
     *     to_warehouse: string,
     *     note: string|null,
     *     lines: list<array{product: string, lot: string|null, quantity: float|int, quantity_received: float|int|null}>,
     *     created_at: string|null,
     *     sent_at: string|null,
     *     received_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/inventario/send-stock-transfer
     */
    public function send(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/stock_transfers/' . rawurlencode($id) . '/send', ['idempotent' => true], $options);
    }

    /**
     * Recibir un traspaso
     *
     * Lo que viene en camino entra al almacén destino al costo con que salió (status received).
     * Mande lines para lo que de verdad llegó de alguna; lo que falte se perdió en el camino.
     *
     * POST /v1/stock_transfers/{id}/receive
     *
     * @param string $id
     * @param array{
     *     lines?: list<array{product: string, lot?: string, quantity_received: float|int}>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'stock_transfer',
     *     issuer: string,
     *     number: int,
     *     status: 'draft'|'in_transit'|'received'|'canceled',
     *     from_warehouse: string,
     *     to_warehouse: string,
     *     note: string|null,
     *     lines: list<array{product: string, lot: string|null, quantity: float|int, quantity_received: float|int|null}>,
     *     created_at: string|null,
     *     sent_at: string|null,
     *     received_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/inventario/receive-stock-transfer
     */
    public function receive(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/stock_transfers/' . rawurlencode($id) . '/receive', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Cancelar un traspaso
     *
     * Un borrador, o uno en camino (lo que salió regresa al origen), queda cancelado (status
     * canceled). Uno recibido: 400 inventory_refused.
     *
     * POST /v1/stock_transfers/{id}/cancel
     *
     * @param string $id
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'stock_transfer',
     *     issuer: string,
     *     number: int,
     *     status: 'draft'|'in_transit'|'received'|'canceled',
     *     from_warehouse: string,
     *     to_warehouse: string,
     *     note: string|null,
     *     lines: list<array{product: string, lot: string|null, quantity: float|int, quantity_received: float|int|null}>,
     *     created_at: string|null,
     *     sent_at: string|null,
     *     received_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/inventario/cancel-stock-transfer
     */
    public function cancel(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/stock_transfers/' . rawurlencode($id) . '/cancel', ['idempotent' => true], $options);
    }
}
