<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Contabilidad: $fiscalisto->foreignOperations.
 */
final class ForeignOperations
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Listar operaciones con extranjeros
     *
     * Lo que el emisor pagó en un mes a sus proveedores extranjeros. Todas en una página.
     *
     * GET /v1/accounting/foreign_operations
     *
     * @param array{issuer?: string, month?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{id: string, livemode: bool, object: 'foreign_operation', issuer: string, supplier: string, month: string, goods: array<string, mixed>, services: array<string, mixed>, exempt: float|int, not_subject: float|int, currency: string, exchange_rate: float|int|null, paid_on: string|null, original_amounts: array<string, mixed>|null, note: string|null}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/list-foreign-operations
     */
    public function list(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/accounting/foreign_operations', ['query' => $params], $options);
    }

    /**
     * Guardar la operación del mes con un extranjero
     *
     * Lo pagado en el mes a un proveedor extranjero, sin IVA: entra a la DIOT, al IVA, al ISR y a
     * la contabilidad del emisor. Hay una por proveedor y mes: mandarla otra vez la reemplaza. En
     * otra moneda se guarda en pesos con exchange_rate. No en un mes cerrado.
     *
     * POST /v1/accounting/foreign_operations
     *
     * @param array{
     *     issuer?: string,
     *     supplier: string,
     *     month: string,
     *     goods?: array{value: float|int, returns?: float|int, iva?: float|int, iva_not_creditable?: float|int},
     *     services?: array{value: float|int, returns?: float|int, iva?: float|int, iva_not_creditable?: float|int},
     *     exempt?: float|int,
     *     not_subject?: float|int,
     *     currency?: string,
     *     exchange_rate?: float|int,
     *     paid_on?: string,
     *     note?: string,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'foreign_operation',
     *     issuer: string,
     *     supplier: string,
     *     month: string,
     *     goods: array{value: float|int, returns: float|int, iva: float|int, iva_not_creditable: float|int},
     *     services: array{value: float|int, returns: float|int, iva: float|int, iva_not_creditable: float|int},
     *     exempt: float|int,
     *     not_subject: float|int,
     *     currency: string,
     *     exchange_rate: float|int|null,
     *     paid_on: string|null,
     *     original_amounts: array{goods: array<string, mixed>, services: array<string, mixed>, exempt: float|int, not_subject: float|int}|null,
     *     note: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/save-foreign-operation
     */
    public function save(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/accounting/foreign_operations', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Borrar una operación con un extranjero
     *
     * La quita de la DIOT, el IVA, el ISR y la contabilidad. No en un mes cerrado.
     *
     * DELETE /v1/accounting/foreign_operations/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, object: string, deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/delete-foreign-operation
     */
    public function delete(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/accounting/foreign_operations/' . rawurlencode($id), [], $options);
    }
}
