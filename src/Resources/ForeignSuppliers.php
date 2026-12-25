<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Contabilidad: $fiscalisto->foreignSuppliers.
 */
final class ForeignSuppliers
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Listar proveedores extranjeros
     *
     * Los proveedores del extranjero, sin CFDI, de los de la DIOT (tipo de tercero 05), por
     * nombre. En una empresa los comparten todos sus RFC. Todos en una página.
     *
     * GET /v1/accounting/foreign_suppliers
     *
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{id: string, livemode: bool, object: 'foreign_supplier', issuer: string, tax_number: string, name: string, country: string, jurisdiction: string|null, operation: 'goods_sale'|'professional_services'|'import', rfc: string|null, digital_services: bool, account: string|null}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/list-foreign-suppliers
     */
    public function list(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/accounting/foreign_suppliers', ['query' => $params], $options);
    }

    /**
     * Crear un proveedor extranjero
     *
     * Un proveedor del extranjero, para capturar lo que se le paga cada mes. No se repite el mismo
     * país con el mismo número fiscal.
     *
     * POST /v1/accounting/foreign_suppliers
     *
     * @param array{
     *     issuer?: string,
     *     tax_number: string,
     *     name: string,
     *     country: string,
     *     jurisdiction?: string|null,
     *     operation: 'goods_sale'|'professional_services'|'import',
     *     rfc?: string|null,
     *     digital_services?: bool,
     *     account?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'foreign_supplier',
     *     issuer: string,
     *     tax_number: string,
     *     name: string,
     *     country: string,
     *     jurisdiction: string|null,
     *     operation: 'goods_sale'|'professional_services'|'import',
     *     rfc: string|null,
     *     digital_services: bool,
     *     account: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/create-foreign-supplier
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/accounting/foreign_suppliers', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Cambiar un proveedor extranjero
     *
     * Cambia solo lo que mande. Su cuenta y digital_services no cambian si tiene operaciones en un
     * mes cerrado.
     *
     * POST /v1/accounting/foreign_suppliers/{id}
     *
     * @param string $id
     * @param array{
     *     tax_number?: string,
     *     name?: string,
     *     country?: string,
     *     jurisdiction?: string|null,
     *     operation?: 'goods_sale'|'professional_services'|'import',
     *     rfc?: string|null,
     *     digital_services?: bool,
     *     account?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'foreign_supplier',
     *     issuer: string,
     *     tax_number: string,
     *     name: string,
     *     country: string,
     *     jurisdiction: string|null,
     *     operation: 'goods_sale'|'professional_services'|'import',
     *     rfc: string|null,
     *     digital_services: bool,
     *     account: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/update-foreign-supplier
     */
    public function update(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/accounting/foreign_suppliers/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Borrar un proveedor extranjero
     *
     * Lo borra con todas sus operaciones, de todos los RFC de la empresa. No se puede si una es de
     * un mes cerrado.
     *
     * DELETE /v1/accounting/foreign_suppliers/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, object: string, deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/delete-foreign-supplier
     */
    public function delete(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/accounting/foreign_suppliers/' . rawurlencode($id), [], $options);
    }
}
