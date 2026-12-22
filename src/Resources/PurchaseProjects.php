<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Órdenes de compra: $fiscalisto->purchaseProjects.
 */
final class PurchaseProjects
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Listar los proyectos de compras
     *
     * Los proyectos de la empresa, los en curso primero, con lo pedido, en borrador y recibido de
     * las órdenes de este emisor.
     *
     * GET /v1/purchase_projects
     *
     * @param array{issuer?: string, status?: 'active'|'done'|'canceled'} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{id: string, livemode: bool, object: 'purchase_project', name: string, client: string|null, color: 'blue'|'green'|'yellow'|'red'|'gray', status: 'active'|'done'|'canceled', budget: float|int|null, starts_on: string|null, ends_on: string|null, note: string|null, ordered: float|int|null, draft: float|int|null, received: float|int|null, purchase_orders: int}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/list-purchase-projects
     */
    public function list(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/purchase_projects', ['query' => $params], $options);
    }

    /**
     * Crear un proyecto de compras
     *
     * Un proyecto nuevo (su nombre no se repite en la empresa), para repartirle órdenes con POST
     * /v1/purchase_orders/{id}/projects.
     *
     * POST /v1/purchase_projects
     *
     * @param array{
     *     issuer?: string,
     *     name: string,
     *     client?: string|null,
     *     budget?: float|int|null,
     *     starts_on?: string|null,
     *     ends_on?: string|null,
     *     note?: string|null,
     *     color?: 'blue'|'green'|'yellow'|'red'|'gray',
     *     status?: 'active'|'done'|'canceled',
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'purchase_project',
     *     name: string,
     *     client: string|null,
     *     color: 'blue'|'green'|'yellow'|'red'|'gray',
     *     status: 'active'|'done'|'canceled',
     *     budget: float|int|null,
     *     starts_on: string|null,
     *     ends_on: string|null,
     *     note: string|null,
     *     ordered: float|int|null,
     *     draft: float|int|null,
     *     received: float|int|null,
     *     purchase_orders: int,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/create-purchase-project
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/purchase_projects', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Ver un proyecto de compras
     *
     * Un proyecto con lo pedido, en borrador y recibido de las órdenes de este emisor.
     *
     * GET /v1/purchase_projects/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'purchase_project',
     *     name: string,
     *     client: string|null,
     *     color: 'blue'|'green'|'yellow'|'red'|'gray',
     *     status: 'active'|'done'|'canceled',
     *     budget: float|int|null,
     *     starts_on: string|null,
     *     ends_on: string|null,
     *     note: string|null,
     *     ordered: float|int|null,
     *     draft: float|int|null,
     *     received: float|int|null,
     *     purchase_orders: int,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/get-purchase-project
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/purchase_projects/' . rawurlencode($id), [], $options);
    }

    /**
     * Cambiar un proyecto de compras
     *
     * Lo que mande cambia; lo demás se queda. status done o canceled lo cierra (sus órdenes siguen
     * en él).
     *
     * POST /v1/purchase_projects/{id}
     *
     * @param string $id
     * @param array{
     *     name?: string,
     *     client?: string|null,
     *     budget?: float|int|null,
     *     starts_on?: string|null,
     *     ends_on?: string|null,
     *     note?: string|null,
     *     color?: 'blue'|'green'|'yellow'|'red'|'gray',
     *     status?: 'active'|'done'|'canceled',
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'purchase_project',
     *     name: string,
     *     client: string|null,
     *     color: 'blue'|'green'|'yellow'|'red'|'gray',
     *     status: 'active'|'done'|'canceled',
     *     budget: float|int|null,
     *     starts_on: string|null,
     *     ends_on: string|null,
     *     note: string|null,
     *     ordered: float|int|null,
     *     draft: float|int|null,
     *     received: float|int|null,
     *     purchase_orders: int,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/update-purchase-project
     */
    public function update(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/purchase_projects/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Borrar un proyecto de compras
     *
     * Como «Eliminar proyecto»: sus órdenes se quedan como están, sin él.
     *
     * DELETE /v1/purchase_projects/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, object: string, deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/delete-purchase-project
     */
    public function delete(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/purchase_projects/' . rawurlencode($id), [], $options);
    }
}
