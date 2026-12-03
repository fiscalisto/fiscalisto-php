<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Órdenes de compra: $fiscalisto->supplierPriceRequests.
 */
final class SupplierPriceRequests
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Listar cambios de precio de proveedores
     *
     * Los precios nuevos que sus proveedores proponen en el Portal de proveedores, con el de antes
     * y el de ahora de cada producto, los más recientes primero.
     *
     * GET /v1/supplier_price_requests
     *
     * @param array{
     *     issuer?: string,
     *     supplier?: string,
     *     status?: 'pending'|'approved'|'partial'|'rejected'|'withdrawn',
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{id: string, livemode: bool, object: 'supplier_price_request', issuer: string, supplier: string, status: 'pending'|'approved'|'partial'|'rejected'|'withdrawn', starts_on: string, note: string|null, decision_note: string|null, lines: list<array<string, mixed>>, created_at: string|null, decided_at: string|null}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/list-supplier-price-requests
     */
    public function list(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/supplier_price_requests', ['query' => $params], $options);
    }

    /**
     * Ver un cambio de precio
     *
     * Una propuesta de precios de un proveedor, producto por producto.
     *
     * GET /v1/supplier_price_requests/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'supplier_price_request',
     *     issuer: string,
     *     supplier: string,
     *     status: 'pending'|'approved'|'partial'|'rejected'|'withdrawn',
     *     starts_on: string,
     *     note: string|null,
     *     decision_note: string|null,
     *     lines: list<array{product: string, description: string, supplier_code: string|null, previous_price: float|int|null, price: float|int, change_percent: float|int|null, status: 'pending'|'approved'|'rejected'|'withdrawn'}>,
     *     created_at: string|null,
     *     decided_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/get-supplier-price-request
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/supplier_price_requests/' . rawurlencode($id), [], $options);
    }

    /**
     * Decidir un cambio de precio
     *
     * Aprueba los productos de approve (sus precios entran al catálogo desde starts_on) y rechaza
     * lo demás que espera en la propuesta; al proveedor le llega la respuesta con note. Una ya
     * decidida: 400 inventory_refused.
     *
     * POST /v1/supplier_price_requests/{id}/decide
     *
     * @param string $id
     * @param array{approve: list<string>, note?: string|null} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'supplier_price_request',
     *     issuer: string,
     *     supplier: string,
     *     status: 'pending'|'approved'|'partial'|'rejected'|'withdrawn',
     *     starts_on: string,
     *     note: string|null,
     *     decision_note: string|null,
     *     lines: list<array{product: string, description: string, supplier_code: string|null, previous_price: float|int|null, price: float|int, change_percent: float|int|null, status: 'pending'|'approved'|'rejected'|'withdrawn'}>,
     *     created_at: string|null,
     *     decided_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/decide-supplier-price-request
     */
    public function decide(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/supplier_price_requests/' . rawurlencode($id) . '/decide', ['body' => $params, 'idempotent' => true], $options);
    }
}
