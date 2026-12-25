<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Cumplimiento SAT: $fiscalisto->ownershipLinks.
 */
final class OwnershipLinks
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Decir quién está detrás de una empresa socia
     *
     * Cuánto tiene una persona (owner) de otra empresa de la cadena (owned), o el control que
     * ejerce sin ser socia de la empresa (owned null y control). Lo que un socio tiene
     * directamente de la empresa va en /v1/share_movements.
     *
     * POST /v1/ownership_links
     *
     * @param array{
     *     issuer?: string,
     *     owner: string,
     *     owned?: string|null,
     *     capital_percent?: float|int|null,
     *     votes_percent?: float|int|null,
     *     control?: 'decisions'|'management'|null,
     *     starts_on?: string|null,
     *     ends_on?: string|null,
     *     note?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'ownership_link',
     *     issuer: string,
     *     owner: string,
     *     owner_name: string|null,
     *     owned: string|null,
     *     owned_name: string|null,
     *     capital_percent: float|int|null,
     *     votes_percent: float|int|null,
     *     control: 'decisions'|'management'|null,
     *     starts_on: string|null,
     *     ends_on: string|null,
     *     note: string|null,
     *     created_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/create-ownership-link
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/ownership_links', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar participaciones de la cadena
     *
     * Quién está detrás de cada empresa o fideicomiso socio, y quién manda sin ser socio. Una
     * página.
     *
     * GET /v1/ownership_links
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
     *     data: list<array{id: string, livemode: bool, object: 'ownership_link', issuer: string, owner: string, owner_name: string|null, owned: string|null, owned_name: string|null, capital_percent: float|int|null, votes_percent: float|int|null, control: 'decisions'|'management'|null, starts_on: string|null, ends_on: string|null, note: string|null, created_at: string}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/list-ownership-links
     */
    public function list(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/ownership_links', ['query' => $params], $options);
    }

    /**
     * Ver una participación
     *
     * Una participación o control de la cadena.
     *
     * GET /v1/ownership_links/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'ownership_link',
     *     issuer: string,
     *     owner: string,
     *     owner_name: string|null,
     *     owned: string|null,
     *     owned_name: string|null,
     *     capital_percent: float|int|null,
     *     votes_percent: float|int|null,
     *     control: 'decisions'|'management'|null,
     *     starts_on: string|null,
     *     ends_on: string|null,
     *     note: string|null,
     *     created_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/get-ownership-link
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/ownership_links/' . rawurlencode($id), [], $options);
    }

    /**
     * Actualizar una participación
     *
     * Cambia solo lo que manda. Si terminó, dé ends_on en vez de borrarla.
     *
     * POST /v1/ownership_links/{id}
     *
     * @param string $id
     * @param array{
     *     owner?: string,
     *     owned?: string|null,
     *     capital_percent?: float|int|null,
     *     votes_percent?: float|int|null,
     *     control?: 'decisions'|'management'|null,
     *     starts_on?: string|null,
     *     ends_on?: string|null,
     *     note?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'ownership_link',
     *     issuer: string,
     *     owner: string,
     *     owner_name: string|null,
     *     owned: string|null,
     *     owned_name: string|null,
     *     capital_percent: float|int|null,
     *     votes_percent: float|int|null,
     *     control: 'decisions'|'management'|null,
     *     starts_on: string|null,
     *     ends_on: string|null,
     *     note: string|null,
     *     created_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/update-ownership-link
     */
    public function update(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/ownership_links/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Borrar una participación
     *
     * Solo si se capturó por error; si terminó, dé ends_on.
     *
     * DELETE /v1/ownership_links/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, object: string, deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/delete-ownership-link
     */
    public function delete(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/ownership_links/' . rawurlencode($id), [], $options);
    }
}
