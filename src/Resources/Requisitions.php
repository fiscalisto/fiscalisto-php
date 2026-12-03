<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Órdenes de compra: $fiscalisto->requisitions.
 */
final class Requisitions
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Hacer órdenes de compra de requisiciones
     *
     * Las líneas que esperan de esas requisiciones (todas, o solo lines con lo que Compras cambie)
     * se agrupan por proveedor y almacén: cada grupo es una orden en borrador, cada producto al
     * último precio de su proveedor. Un producto sin proveedor conocido ni supplier se queda fuera
     * (skipped_lines) y su requisición sigue esperando.
     *
     * POST /v1/requisitions/to_orders
     *
     * @param array{
     *     requisitions: list<string>,
     *     lines?: list<array{line: string, quantity?: float|int, supplier?: string|null}>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'requisition_orders_result',
     *     purchase_orders: list<string>,
     *     skipped_lines: list<string>,
     *     requisitions_done: list<string>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/create-orders-from-requisitions
     */
    public function toOrders(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/requisitions/to_orders', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Crear una requisición
     *
     * Lo que un almacén le pide a Compras: productos del catálogo y cuánto (status pending). A
     * Compras le llega el aviso. Se vuelve órdenes de compra con POST /v1/requisitions/to_orders.
     *
     * POST /v1/requisitions
     *
     * @param array{
     *     issuer?: string,
     *     warehouse?: string,
     *     needed_by?: string|null,
     *     note?: string|null,
     *     lines: list<array{product: string, quantity: float|int, note?: string|null}>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'requisition',
     *     issuer: string,
     *     number: string,
     *     status: 'pending'|'ordered'|'rejected'|'canceled',
     *     warehouse: string,
     *     needed_by: string|null,
     *     note: string|null,
     *     lines: list<array{id: string, product: string, description: string|null, quantity: float|int, note: string|null, purchase_order: string|null}>,
     *     purchase_orders: list<string>,
     *     rejection_reason: string|null,
     *     created_at: string|null,
     *     decided_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/create-requisition
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/requisitions', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar requisiciones
     *
     * Las requisiciones del emisor, las más recientes primero.
     *
     * GET /v1/requisitions
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     status?: 'pending'|'ordered'|'rejected'|'canceled',
     *     warehouse?: string,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'requisition', issuer: string, number: string, status: 'pending'|'ordered'|'rejected'|'canceled', warehouse: string, needed_by: string|null, note: string|null, lines: list<array<string, mixed>>, purchase_orders: list<string>, rejection_reason: string|null, created_at: string|null, decided_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/list-requisitions
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/requisitions', $params, $options);
    }

    /**
     * Ver una requisición
     *
     * Una requisición con sus líneas y la orden de compra a la que fue cada una.
     *
     * GET /v1/requisitions/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'requisition',
     *     issuer: string,
     *     number: string,
     *     status: 'pending'|'ordered'|'rejected'|'canceled',
     *     warehouse: string,
     *     needed_by: string|null,
     *     note: string|null,
     *     lines: list<array{id: string, product: string, description: string|null, quantity: float|int, note: string|null, purchase_order: string|null}>,
     *     purchase_orders: list<string>,
     *     rejection_reason: string|null,
     *     created_at: string|null,
     *     decided_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/get-requisition
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/requisitions/' . rawurlencode($id), [], $options);
    }

    /**
     * Cambiar una requisición
     *
     * Mientras espera (pending): lo que no mande se queda como está, y lines reemplaza todas sus
     * líneas. Una ya atendida: 400 inventory_refused.
     *
     * POST /v1/requisitions/{id}
     *
     * @param string $id
     * @param array{
     *     warehouse?: string,
     *     needed_by?: string|null,
     *     note?: string|null,
     *     lines?: list<array{product: string, quantity: float|int, note?: string|null}>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'requisition',
     *     issuer: string,
     *     number: string,
     *     status: 'pending'|'ordered'|'rejected'|'canceled',
     *     warehouse: string,
     *     needed_by: string|null,
     *     note: string|null,
     *     lines: list<array{id: string, product: string, description: string|null, quantity: float|int, note: string|null, purchase_order: string|null}>,
     *     purchase_orders: list<string>,
     *     rejection_reason: string|null,
     *     created_at: string|null,
     *     decided_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/update-requisition
     */
    public function update(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/requisitions/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Rechazar una requisición
     *
     * Compras no la atiende (status rejected), con su reason. Si parte ya fue a una orden, lo
     * demás se descarta y queda ordered.
     *
     * POST /v1/requisitions/{id}/reject
     *
     * @param string $id
     * @param array{reason: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'requisition',
     *     issuer: string,
     *     number: string,
     *     status: 'pending'|'ordered'|'rejected'|'canceled',
     *     warehouse: string,
     *     needed_by: string|null,
     *     note: string|null,
     *     lines: list<array{id: string, product: string, description: string|null, quantity: float|int, note: string|null, purchase_order: string|null}>,
     *     purchase_orders: list<string>,
     *     rejection_reason: string|null,
     *     created_at: string|null,
     *     decided_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/reject-requisition
     */
    public function reject(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/requisitions/' . rawurlencode($id) . '/reject', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Cancelar una requisición
     *
     * Quien la pidió (la misma llave) ya no la necesita (status canceled). Compras la rechaza en
     * vez de cancelarla.
     *
     * POST /v1/requisitions/{id}/cancel
     *
     * @param string $id
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'requisition',
     *     issuer: string,
     *     number: string,
     *     status: 'pending'|'ordered'|'rejected'|'canceled',
     *     warehouse: string,
     *     needed_by: string|null,
     *     note: string|null,
     *     lines: list<array{id: string, product: string, description: string|null, quantity: float|int, note: string|null, purchase_order: string|null}>,
     *     purchase_orders: list<string>,
     *     rejection_reason: string|null,
     *     created_at: string|null,
     *     decided_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/cancel-requisition
     */
    public function cancel(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/requisitions/' . rawurlencode($id) . '/cancel', ['idempotent' => true], $options);
    }
}
