<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Nómina: $fiscalisto->riskCases.
 */
final class RiskCases
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Registrar un riesgo de trabajo
     *
     * Un accidente o una enfermedad de trabajo, su recaída o su revisión, para el registro que el
     * patrón lleva (RACERF art. 34), como «Nómina › Prima de riesgo › Nuevo caso» en la app. Un
     * caso abierto va sin ended_on: complételo con POST /v1/risk_cases/{id} cuando termine. Cuenta
     * para la prima del año en que termina, menos los de trayecto (LSS art. 72). Es de un empleado
     * (employee) o de alguien que no está en Nómina (worker_name).
     *
     * POST /v1/risk_cases
     *
     * @param array{
     *     issuer?: string,
     *     employee?: string|null,
     *     worker_name?: string|null,
     *     social_security_number?: string|null,
     *     curp?: string|null,
     *     employer_registration?: string|null,
     *     kind: 'accidente'|'enfermedad'|'trayecto',
     *     stage?: 'caso'|'recaida'|'revision',
     *     occurred_on: string,
     *     ended_on?: string|null,
     *     subsidized_days?: int,
     *     permanent_disability_percent?: float|int,
     *     death?: bool,
     *     folio?: string|null,
     *     note?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'risk_case',
     *     livemode: bool,
     *     issuer: string,
     *     employer_registration: string,
     *     employee: string|null,
     *     worker_name: string,
     *     social_security_number: string|null,
     *     curp: string|null,
     *     kind: 'accidente'|'enfermedad'|'trayecto',
     *     stage: 'caso'|'recaida'|'revision',
     *     occurred_on: string,
     *     ended_on: string|null,
     *     subsidized_days: int,
     *     permanent_disability_percent: float|int,
     *     death: bool,
     *     folio: string|null,
     *     note: string|null,
     *     created_at: string|null,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/create-risk-case
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/risk_cases', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar riesgos de trabajo
     *
     * Los casos del emisor, el más reciente primero por la fecha en que ocurrió. Con year, solo
     * los que tocan ese año: ocurrieron a más tardar en él y siguen abiertos o terminaron en él o
     * después.
     *
     * GET /v1/risk_cases
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     year?: int,
     *     employer_registration?: string,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, object: 'risk_case', livemode: bool, issuer: string, employer_registration: string, employee: string|null, worker_name: string, social_security_number: string|null, curp: string|null, kind: 'accidente'|'enfermedad'|'trayecto', stage: 'caso'|'recaida'|'revision', occurred_on: string, ended_on: string|null, subsidized_days: int, permanent_disability_percent: float|int, death: bool, folio: string|null, note: string|null, created_at: string|null, updated_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/list-risk-cases
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/risk_cases', $params, $options);
    }

    /**
     * Ver un riesgo de trabajo
     *
     * Un caso con sus fechas, días subsidiados e incapacidad permanente.
     *
     * GET /v1/risk_cases/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'risk_case',
     *     livemode: bool,
     *     issuer: string,
     *     employer_registration: string,
     *     employee: string|null,
     *     worker_name: string,
     *     social_security_number: string|null,
     *     curp: string|null,
     *     kind: 'accidente'|'enfermedad'|'trayecto',
     *     stage: 'caso'|'recaida'|'revision',
     *     occurred_on: string,
     *     ended_on: string|null,
     *     subsidized_days: int,
     *     permanent_disability_percent: float|int,
     *     death: bool,
     *     folio: string|null,
     *     note: string|null,
     *     created_at: string|null,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/get-risk-case
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/risk_cases/' . rawurlencode($id), [], $options);
    }

    /**
     * Cambiar un riesgo de trabajo
     *
     * Cambia lo que mande; lo demás queda. Al terminar el caso, mande ended_on con sus
     * subsidized_days y, si lo hubo, permanent_disability_percent. Con otro employee, el nombre,
     * el NSS y la CURP que no mande pasan a ser los suyos. No cambia una prima ya guardada:
     * guárdela otra vez con POST /v1/risk_premiums.
     *
     * POST /v1/risk_cases/{id}
     *
     * @param string $id
     * @param array{
     *     employee?: string|null,
     *     worker_name?: string|null,
     *     social_security_number?: string|null,
     *     curp?: string|null,
     *     employer_registration?: string|null,
     *     kind?: 'accidente'|'enfermedad'|'trayecto',
     *     stage?: 'caso'|'recaida'|'revision',
     *     occurred_on?: string,
     *     ended_on?: string|null,
     *     subsidized_days?: int,
     *     permanent_disability_percent?: float|int,
     *     death?: bool,
     *     folio?: string|null,
     *     note?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'risk_case',
     *     livemode: bool,
     *     issuer: string,
     *     employer_registration: string,
     *     employee: string|null,
     *     worker_name: string,
     *     social_security_number: string|null,
     *     curp: string|null,
     *     kind: 'accidente'|'enfermedad'|'trayecto',
     *     stage: 'caso'|'recaida'|'revision',
     *     occurred_on: string,
     *     ended_on: string|null,
     *     subsidized_days: int,
     *     permanent_disability_percent: float|int,
     *     death: bool,
     *     folio: string|null,
     *     note: string|null,
     *     created_at: string|null,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/update-risk-case
     */
    public function update(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/risk_cases/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Borrar un riesgo de trabajo
     *
     * Lo borra del registro. No cambia una prima ya guardada.
     *
     * DELETE /v1/risk_cases/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, object: string, deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/delete-risk-case
     */
    public function delete(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/risk_cases/' . rawurlencode($id), [], $options);
    }
}
