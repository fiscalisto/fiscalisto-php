<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Cumplimiento SAT: $fiscalisto->companyRoles.
 */
final class CompanyRoles
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Registrar un cargo
     *
     * Administrador único o gerente, miembro del consejo, secretario, comisario o representante
     * legal. Quien administra es el beneficiario controlador cuando no resulta nadie más (regla
     * 2.8.1.20).
     *
     * POST /v1/company_roles
     *
     * @param array{
     *     issuer?: string,
     *     legal_party: string,
     *     role: 'administrator'|'director'|'secretary'|'examiner'|'legal_representative',
     *     starts_on?: string|null,
     *     ends_on?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'company_role',
     *     issuer: string,
     *     legal_party: string,
     *     name: string|null,
     *     role: 'administrator'|'director'|'secretary'|'examiner'|'legal_representative',
     *     starts_on: string|null,
     *     ends_on: string|null,
     *     created_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/create-company-role
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/company_roles', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar cargos
     *
     * Quién administra, vigila y representa a la empresa, con sus fechas. Una página.
     *
     * GET /v1/company_roles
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
     *     data: list<array{id: string, livemode: bool, object: 'company_role', issuer: string, legal_party: string, name: string|null, role: 'administrator'|'director'|'secretary'|'examiner'|'legal_representative', starts_on: string|null, ends_on: string|null, created_at: string}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/list-company-roles
     */
    public function list(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/company_roles', ['query' => $params], $options);
    }

    /**
     * Ver un cargo
     *
     * Un cargo en la empresa.
     *
     * GET /v1/company_roles/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'company_role',
     *     issuer: string,
     *     legal_party: string,
     *     name: string|null,
     *     role: 'administrator'|'director'|'secretary'|'examiner'|'legal_representative',
     *     starts_on: string|null,
     *     ends_on: string|null,
     *     created_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/get-company-role
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/company_roles/' . rawurlencode($id), [], $options);
    }

    /**
     * Actualizar un cargo
     *
     * Cambia solo lo que manda. Cuando termina, dé ends_on.
     *
     * POST /v1/company_roles/{id}
     *
     * @param string $id
     * @param array{
     *     legal_party?: string,
     *     role?: 'administrator'|'director'|'secretary'|'examiner'|'legal_representative',
     *     starts_on?: string|null,
     *     ends_on?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'company_role',
     *     issuer: string,
     *     legal_party: string,
     *     name: string|null,
     *     role: 'administrator'|'director'|'secretary'|'examiner'|'legal_representative',
     *     starts_on: string|null,
     *     ends_on: string|null,
     *     created_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/update-company-role
     */
    public function update(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/company_roles/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Borrar un cargo
     *
     * Solo si se capturó por error; si terminó, dé ends_on.
     *
     * DELETE /v1/company_roles/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, object: string, deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/delete-company-role
     */
    public function delete(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/company_roles/' . rawurlencode($id), [], $options);
    }
}
