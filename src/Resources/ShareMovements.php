<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Cumplimiento SAT: $fiscalisto->shareMovements.
 */
final class ShareMovements
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Registrar un movimiento de capital
     *
     * Una constitución, aumento, disminución, transmisión de acciones o partes sociales, o el pago
     * de acciones suscritas. Un cambio de socios trae avisos (al RFC en 30 días hábiles, a la
     * Secretaría de Economía): vea duties en GET /v1/company_file.
     *
     * POST /v1/share_movements
     *
     * @param array{
     *     issuer?: string,
     *     type: 'incorporation'|'increase'|'reduction'|'transfer'|'payment',
     *     date: string,
     *     from_party?: string|null,
     *     to_party?: string|null,
     *     share_class?: string,
     *     shares?: int,
     *     amount?: float|int,
     *     paid_amount?: float|int|null,
     *     meeting?: string|null,
     *     note?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'share_movement',
     *     issuer: string,
     *     type: 'incorporation'|'increase'|'reduction'|'transfer'|'payment',
     *     date: string,
     *     from_party: string|null,
     *     from_name: string|null,
     *     to_party: string|null,
     *     to_name: string|null,
     *     share_class: string,
     *     shares: int,
     *     amount: float|int,
     *     paid_amount: float|int,
     *     meeting: string|null,
     *     note: string|null,
     *     created_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/create-share-movement
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/share_movements', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar movimientos de capital
     *
     * Todos los movimientos del capital social, del más antiguo al más reciente: de ellos salen
     * los socios, sus porcentajes y los libros. Una página.
     *
     * GET /v1/share_movements
     *
     * @param array{
     *     issuer?: string,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{id: string, livemode: bool, object: 'share_movement', issuer: string, type: 'incorporation'|'increase'|'reduction'|'transfer'|'payment', date: string, from_party: string|null, from_name: string|null, to_party: string|null, to_name: string|null, share_class: string, shares: int, amount: float|int, paid_amount: float|int, meeting: string|null, note: string|null, created_at: string}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/list-share-movements
     */
    public function list(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/share_movements', ['query' => $params], $options);
    }

    /**
     * Ver un movimiento de capital
     *
     * Un movimiento del capital social.
     *
     * GET /v1/share_movements/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'share_movement',
     *     issuer: string,
     *     type: 'incorporation'|'increase'|'reduction'|'transfer'|'payment',
     *     date: string,
     *     from_party: string|null,
     *     from_name: string|null,
     *     to_party: string|null,
     *     to_name: string|null,
     *     share_class: string,
     *     shares: int,
     *     amount: float|int,
     *     paid_amount: float|int,
     *     meeting: string|null,
     *     note: string|null,
     *     created_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/get-share-movement
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/share_movements/' . rawurlencode($id), [], $options);
    }

    /**
     * Corregir un movimiento de capital
     *
     * Cambia solo lo que manda. No se guarda si después alguien quedaría con menos acciones de las
     * que transmitió.
     *
     * POST /v1/share_movements/{id}
     *
     * @param string $id
     * @param array{
     *     type?: 'incorporation'|'increase'|'reduction'|'transfer'|'payment',
     *     date?: string,
     *     from_party?: string|null,
     *     to_party?: string|null,
     *     share_class?: string,
     *     shares?: int,
     *     amount?: float|int,
     *     paid_amount?: float|int|null,
     *     meeting?: string|null,
     *     note?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'share_movement',
     *     issuer: string,
     *     type: 'incorporation'|'increase'|'reduction'|'transfer'|'payment',
     *     date: string,
     *     from_party: string|null,
     *     from_name: string|null,
     *     to_party: string|null,
     *     to_name: string|null,
     *     share_class: string,
     *     shares: int,
     *     amount: float|int,
     *     paid_amount: float|int,
     *     meeting: string|null,
     *     note: string|null,
     *     created_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/update-share-movement
     */
    public function update(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/share_movements/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Borrar un movimiento de capital
     *
     * Solo si se capturó por error; sus documentos se conservan. No se puede si los movimientos
     * que siguen dejan de cuadrar.
     *
     * DELETE /v1/share_movements/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, object: string, deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/delete-share-movement
     */
    public function delete(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/share_movements/' . rawurlencode($id), [], $options);
    }
}
