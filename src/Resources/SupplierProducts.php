<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Órdenes de compra: $fiscalisto->supplierProducts.
 */
final class SupplierProducts
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Listar productos de proveedores
     *
     * Lo que vende un proveedor (supplier) o quién vende un producto (product), con su último
     * precio, el anterior y sus condiciones: el catálogo de donde las órdenes de compra toman sus
     * precios. Se aprende de sus órdenes y facturas, o se escribe con POST /v1/supplier_products.
     * El preferido primero.
     *
     * GET /v1/supplier_products
     *
     * @param array{issuer?: string, supplier?: string, product?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{object: 'supplier_product', livemode: bool, issuer: string, supplier: string, product: string, description: string|null, sku: string|null, supplier_code: string|null, price: float|int|null, previous_price: float|int|null, currency: string|null, price_date: string|null, min_quantity: float|int|null, lead_days: int|null, preferred: bool, discount_percent: float|int|null, ieps_rate: float|int|null, ieps_quota: float|int|null}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/list-supplier-products
     */
    public function list(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/supplier_products', ['query' => $params], $options);
    }

    /**
     * Guardar un producto de un proveedor
     *
     * Pone un producto en el catálogo de un proveedor, o cambia lo que mande: su código, precio
     * (el anterior queda en previous_price), mínimo, días de entrega, descuento, IEPS o si es el
     * preferido (solo uno por producto).
     *
     * POST /v1/supplier_products
     *
     * @param array{
     *     issuer?: string,
     *     supplier: string,
     *     product: string,
     *     supplier_code?: string|null,
     *     price?: float|int|null,
     *     min_quantity?: float|int|null,
     *     lead_days?: int|null,
     *     preferred?: bool,
     *     discount_percent?: float|int|null,
     *     ieps_rate?: float|int|null,
     *     ieps_quota?: float|int|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'supplier_product',
     *     livemode: bool,
     *     issuer: string,
     *     supplier: string,
     *     product: string,
     *     description: string|null,
     *     sku: string|null,
     *     supplier_code: string|null,
     *     price: float|int|null,
     *     previous_price: float|int|null,
     *     currency: string|null,
     *     price_date: string|null,
     *     min_quantity: float|int|null,
     *     lead_days: int|null,
     *     preferred: bool,
     *     discount_percent: float|int|null,
     *     ieps_rate: float|int|null,
     *     ieps_quota: float|int|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/save-supplier-product
     */
    public function save(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/supplier_products', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Quitar un producto de un proveedor
     *
     * Lo quita de su catálogo; sus órdenes y facturas lo conservan.
     *
     * POST /v1/supplier_products/remove
     *
     * @param array{issuer?: string, supplier: string, product: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'supplier_product',
     *     supplier: string,
     *     product: string,
     *     deleted: true,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/remove-supplier-product
     */
    public function remove(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/supplier_products/remove', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Importar la lista de precios de un proveedor
     *
     * Como «Importar lista de precios» en su página: cada renglón se busca por su código del
     * proveedor, su SKU o código de barras (code) o su descripción, y su precio queda en el
     * catálogo. Lo que no se encuentra vuelve en unmatched, o se crea con create_products.
     *
     * POST /v1/supplier_products/import
     *
     * @param array{
     *     issuer?: string,
     *     supplier: string,
     *     create_products?: bool,
     *     rows: list<array{supplier_code?: string|null, code?: string|null, description?: string|null, price: float|int, unit?: string|null, min_quantity?: float|int|null, lead_days?: int|null}>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'supplier_price_import',
     *     supplier: string,
     *     saved: int,
     *     created: int,
     *     unchanged: int,
     *     unmatched: list<array{row: int, reason: string}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/import-supplier-prices
     */
    public function importPrices(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/supplier_products/import', ['body' => $params, 'idempotent' => true], $options);
    }
}
