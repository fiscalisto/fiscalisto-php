<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Productos: $fiscalisto->products.
 */
final class Products
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Crear un producto
     *
     * Un producto o servicio del catálogo del emisor, con su clave del SAT, su unidad, su precio y
     * sus impuestos, para usarlo en items con product.
     *
     * POST /v1/products
     *
     * @param array{
     *     issuer?: string,
     *     metadata?: array<string, mixed>|null,
     *     name?: string|null,
     *     description: string,
     *     product_key: string,
     *     unit_key?: string,
     *     unit_name?: string|null,
     *     sku?: string|null,
     *     unit_price?: float|int,
     *     open_price?: bool,
     *     taxability?: '01'|'02'|'03'|'04'|'05'|'06'|'07'|'08',
     *     iva?: '0'|'0.16'|'0.08'|'exento',
     *     ieps?: float|int|null,
     *     ieps_factor?: 'Tasa'|'Cuota',
     *     iva_retention?: float|int,
     *     isr_retention?: float|int,
     *     local_taxes?: list<array{retention: bool, name: string, rate: float|int}>,
     *     hydrocarbon?: array{permit_type: string, permit_number: string, subproduct?: string}|null,
     *     track_stock?: bool,
     *     cost?: float|int|null,
     *     barcode?: string|null,
     *     min_stock?: float|int|null,
     *     portal_visible?: bool,
     *     min_order_qty?: float|int|null,
     *     order_step?: float|int|null,
     *     category?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'product',
     *     issuer: string,
     *     name: string|null,
     *     description: string,
     *     product_key: string,
     *     unit_key: string,
     *     unit_name: string|null,
     *     sku: string|null,
     *     category: string|null,
     *     unit_price: float|int,
     *     open_price: bool,
     *     taxability: string,
     *     iva: string,
     *     ieps: float|int|null,
     *     ieps_factor: string|null,
     *     iva_retention: float|int,
     *     isr_retention: float|int,
     *     local_taxes: list<array{retention: bool, name: string, rate: float|int}>,
     *     hydrocarbon: array{permit_type: string, permit_number: string, subproduct: string}|null,
     *     track_stock: bool,
     *     cost: float|int|null,
     *     barcode: string|null,
     *     min_stock: float|int|null,
     *     portal_visible: bool,
     *     min_order_qty: float|int|null,
     *     order_step: float|int|null,
     *     metadata: array<string, mixed>,
     *     created_at: string,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/productos/create-product
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/products', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar productos
     *
     * Los productos del emisor, los más recientes primero. Filtre por sku, product_key o category.
     *
     * GET /v1/products
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     sku?: string,
     *     product_key?: string,
     *     category?: string,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     *     metadata?: array<string, mixed>,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'product', issuer: string, name: string|null, description: string, product_key: string, unit_key: string, unit_name: string|null, sku: string|null, category: string|null, unit_price: float|int, open_price: bool, taxability: string, iva: string, ieps: float|int|null, ieps_factor: string|null, iva_retention: float|int, isr_retention: float|int, local_taxes: list<array<string, mixed>>, hydrocarbon: array<string, mixed>|null, track_stock: bool, cost: float|int|null, barcode: string|null, min_stock: float|int|null, portal_visible: bool, min_order_qty: float|int|null, order_step: float|int|null, metadata: array<string, mixed>, created_at: string, updated_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/productos/list-products
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/products', $params, $options);
    }

    /**
     * Buscar productos
     *
     * Con un lenguaje de búsqueda, como el de Stripe: campo:'valor' (igual, sin importar
     * mayúsculas), campo~'valor' (contiene, 3 caracteres o más), >, >=, < y <= en números y
     * fechas, -campo:'valor' (no) y campo:null; hasta 10 cláusulas unidas con AND o con OR. Se
     * busca por name, description, sku, product_key, unit_key, unit_price, created y metadata
     * (metadata['order_id']:'123', con la llave entre corchetes). Los más recientes primero, por
     * páginas como las listas. Una búsqueda que no se entiende responde search_query_invalid
     * diciendo dónde.
     *
     * GET /v1/products/search
     *
     * @param array{
     *     query: string,
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     *     metadata?: array<string, mixed>,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'product', issuer: string, name: string|null, description: string, product_key: string, unit_key: string, unit_name: string|null, sku: string|null, category: string|null, unit_price: float|int, open_price: bool, taxability: string, iva: string, ieps: float|int|null, ieps_factor: string|null, iva_retention: float|int, isr_retention: float|int, local_taxes: list<array<string, mixed>>, hydrocarbon: array<string, mixed>|null, track_stock: bool, cost: float|int|null, barcode: string|null, min_stock: float|int|null, portal_visible: bool, min_order_qty: float|int|null, order_step: float|int|null, metadata: array<string, mixed>, created_at: string, updated_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/productos/search-products
     */
    public function search(array $params, array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/products/search', $params, $options);
    }

    /**
     * Ver un producto
     *
     * Un producto del catálogo.
     *
     * GET /v1/products/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'product',
     *     issuer: string,
     *     name: string|null,
     *     description: string,
     *     product_key: string,
     *     unit_key: string,
     *     unit_name: string|null,
     *     sku: string|null,
     *     category: string|null,
     *     unit_price: float|int,
     *     open_price: bool,
     *     taxability: string,
     *     iva: string,
     *     ieps: float|int|null,
     *     ieps_factor: string|null,
     *     iva_retention: float|int,
     *     isr_retention: float|int,
     *     local_taxes: list<array{retention: bool, name: string, rate: float|int}>,
     *     hydrocarbon: array{permit_type: string, permit_number: string, subproduct: string}|null,
     *     track_stock: bool,
     *     cost: float|int|null,
     *     barcode: string|null,
     *     min_stock: float|int|null,
     *     portal_visible: bool,
     *     min_order_qty: float|int|null,
     *     order_step: float|int|null,
     *     metadata: array<string, mixed>,
     *     created_at: string,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/productos/get-product
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/products/' . rawurlencode($id), [], $options);
    }

    /**
     * Actualizar un producto
     *
     * Cambia solo los campos que manda. Las facturas ya timbradas no cambian.
     *
     * POST /v1/products/{id}
     *
     * @param string $id
     * @param array{
     *     metadata?: array<string, mixed>|null,
     *     name?: string|null,
     *     description?: string,
     *     product_key?: string,
     *     unit_key?: string,
     *     unit_name?: string|null,
     *     sku?: string|null,
     *     unit_price?: float|int,
     *     open_price?: bool,
     *     taxability?: '01'|'02'|'03'|'04'|'05'|'06'|'07'|'08',
     *     iva?: '0'|'0.16'|'0.08'|'exento',
     *     ieps?: float|int|null,
     *     ieps_factor?: 'Tasa'|'Cuota',
     *     iva_retention?: float|int,
     *     isr_retention?: float|int,
     *     local_taxes?: list<array{retention: bool, name: string, rate: float|int}>,
     *     hydrocarbon?: array{permit_type: string, permit_number: string, subproduct?: string}|null,
     *     track_stock?: bool,
     *     cost?: float|int|null,
     *     barcode?: string|null,
     *     min_stock?: float|int|null,
     *     portal_visible?: bool,
     *     min_order_qty?: float|int|null,
     *     order_step?: float|int|null,
     *     category?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'product',
     *     issuer: string,
     *     name: string|null,
     *     description: string,
     *     product_key: string,
     *     unit_key: string,
     *     unit_name: string|null,
     *     sku: string|null,
     *     category: string|null,
     *     unit_price: float|int,
     *     open_price: bool,
     *     taxability: string,
     *     iva: string,
     *     ieps: float|int|null,
     *     ieps_factor: string|null,
     *     iva_retention: float|int,
     *     isr_retention: float|int,
     *     local_taxes: list<array{retention: bool, name: string, rate: float|int}>,
     *     hydrocarbon: array{permit_type: string, permit_number: string, subproduct: string}|null,
     *     track_stock: bool,
     *     cost: float|int|null,
     *     barcode: string|null,
     *     min_stock: float|int|null,
     *     portal_visible: bool,
     *     min_order_qty: float|int|null,
     *     order_step: float|int|null,
     *     metadata: array<string, mixed>,
     *     created_at: string,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/productos/update-product
     */
    public function update(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/products/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Borrar un producto
     *
     * Lo quita del catálogo. Las facturas que lo usaron siguen igual.
     *
     * DELETE /v1/products/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, object: string, deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/productos/delete-product
     */
    public function delete(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/products/' . rawurlencode($id), [], $options);
    }

    /**
     * Ver las existencias de un producto
     *
     * Lo que hay del producto en cada almacén del emisor (también en 0), apartado por cotizaciones
     * y disponible.
     *
     * GET /v1/products/{id}/stock
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{id: string, livemode: bool, object: 'stock_level', product: string, warehouse: string, on_hand: float|int, reserved: float|int, available: float|int, value: float|int|null, average_cost: float|int|null}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/inventario/get-product-stock
     */
    public function stock(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/products/' . rawurlencode($id) . '/stock', [], $options);
    }
}
