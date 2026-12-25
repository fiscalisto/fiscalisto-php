<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Nómina: $fiscalisto->standingJobs.
 */
final class StandingJobs
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Revisar un puesto (Ley Silla)
     *
     * Guarda la revisión de un puesto con las disposiciones de la STPS sobre el trabajo de pie
     * (DOF 3 de diciembre de 2026), como «Nómina › Ley Silla › Revisar puesto» en la app: las
     * respuestas del anexo único, dónde está el asiento, la jornada con sus descansos y lo que ya
     * hizo. Cada puesto se revisa una vez para todas las sucursales, y aparte en la sucursal que
     * lo necesite. Los descansos se guardan como los mande; pruébelos antes con POST
     * /v1/standing_jobs/preview.
     *
     * POST /v1/standing_jobs
     *
     * @param array{
     *     issuer?: string,
     *     position: string,
     *     branch?: string|null,
     *     works_standing?: bool|null,
     *     can_sit?: bool|null,
     *     seat_at_post?: bool|null,
     *     seat_nearby?: bool|null,
     *     group?: bool,
     *     seat_place?: string|null,
     *     workday?: array{start: string, end: string, meal_start?: string|null, meal_end?: string|null}|null,
     *     breaks?: list<array{start: string, minutes: int}>,
     *     agreed_on?: string|null,
     *     informed_on?: string|null,
     *     signaled?: bool,
     *     in_work_rules?: bool,
     *     in_safety_diagnosis?: bool,
     *     note?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'standing_job',
     *     livemode: bool,
     *     issuer: string,
     *     position: string,
     *     branch: string|null,
     *     employees: int,
     *     works_standing: bool|null,
     *     can_sit: bool|null,
     *     seat_at_post: bool|null,
     *     seat_nearby: bool|null,
     *     group: bool,
     *     outcome: 'no_aplica'|'asiento_en_puesto'|'asiento_cerca'|'asiento_alejado'|null,
     *     workday: array{start: string, end: string, meal_start: string|null, meal_end: string|null}|null,
     *     breaks: list<array{start: string, minutes: int}>,
     *     longest_standing_minutes: int|null,
     *     break_problems: list<array{kind: 'tramo_largo'|'descanso_corto'|'fuera_de_jornada'|'comida_corta'|'sin_comida', from: string, to: string, minutes: int, message: string}>,
     *     seat_place: string|null,
     *     agreed_on: string|null,
     *     informed_on: string|null,
     *     signaled: bool,
     *     in_work_rules: bool,
     *     in_safety_diagnosis: bool,
     *     missing: list<'answers'|'breaks'|'agreed_on'|'signaled'|'informed_on'|'in_work_rules'|'in_safety_diagnosis'>,
     *     note: string|null,
     *     created_at: string|null,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/create-standing-job
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/standing_jobs', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar puestos revisados (Ley Silla)
     *
     * Los puestos revisados del emisor, por nombre, con su resultado, sus descansos, cuántos
     * empleados activos los tienen y qué falta en missing.
     *
     * GET /v1/standing_jobs
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, object: 'standing_job', livemode: bool, issuer: string, position: string, branch: string|null, employees: int, works_standing: bool|null, can_sit: bool|null, seat_at_post: bool|null, seat_nearby: bool|null, group: bool, outcome: 'no_aplica'|'asiento_en_puesto'|'asiento_cerca'|'asiento_alejado'|null, workday: array<string, mixed>|null, breaks: list<array<string, mixed>>, longest_standing_minutes: int|null, break_problems: list<array<string, mixed>>, seat_place: string|null, agreed_on: string|null, informed_on: string|null, signaled: bool, in_work_rules: bool, in_safety_diagnosis: bool, missing: list<'answers'|'breaks'|'agreed_on'|'signaled'|'informed_on'|'in_work_rules'|'in_safety_diagnosis'>, note: string|null, created_at: string|null, updated_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/list-standing-jobs
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/standing_jobs', $params, $options);
    }

    /**
     * Ver los puestos sin revisar (Ley Silla)
     *
     * Los puestos de los empleados activos del emisor que ninguna revisión cubre, con cuántas
     * personas los tienen, y cuántos empleados no tienen puesto en su expediente.
     *
     * GET /v1/standing_jobs/positions
     *
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'standing_job_positions',
     *     livemode: bool,
     *     issuer: string,
     *     in_force_from: string,
     *     reviewed: int,
     *     unreviewed: list<array{position: string, employees: int}>,
     *     employees_without_position: int,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/list-standing-job-positions
     */
    public function positions(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/standing_jobs/positions', ['query' => $params], $options);
    }

    /**
     * Probar las respuestas y los descansos sin guardar (Ley Silla)
     *
     * Con las respuestas dice el resultado del anexo único, o en next_question la pregunta que
     * sigue, y las obligaciones con su fundamento. Si el puesto necesita descansos y manda
     * workday, los propone: los menos posibles para que nadie pase más de interval_minutes de pie.
     * Si manda breaks, los revisa: break_problems dice qué tramo pasa de 150 minutos o qué
     * descanso dura menos de 10 (quinta, fr. III).
     *
     * POST /v1/standing_jobs/preview
     *
     * @param array{
     *     issuer?: string,
     *     works_standing?: bool|null,
     *     can_sit?: bool|null,
     *     seat_at_post?: bool|null,
     *     seat_nearby?: bool|null,
     *     group?: bool,
     *     workday?: array{start: string, end: string, meal_start?: string|null, meal_end?: string|null}|null,
     *     breaks?: list<array{start: string, minutes: int}>,
     *     interval_minutes?: int,
     *     break_minutes?: int,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'standing_job_preview',
     *     livemode: bool,
     *     issuer: string,
     *     works_standing: bool|null,
     *     can_sit: bool|null,
     *     seat_at_post: bool|null,
     *     seat_nearby: bool|null,
     *     group: bool,
     *     outcome: 'no_aplica'|'asiento_en_puesto'|'asiento_cerca'|'asiento_alejado'|null,
     *     workday: array{start: string, end: string, meal_start: string|null, meal_end: string|null}|null,
     *     breaks: list<array{start: string, minutes: int}>,
     *     longest_standing_minutes: int|null,
     *     break_problems: list<array{kind: 'tramo_largo'|'descanso_corto'|'fuera_de_jornada'|'comida_corta'|'sin_comida', from: string, to: string, minutes: int, message: string}>,
     *     next_question: 'works_standing'|'can_sit'|'seat_at_post'|'seat_nearby'|null,
     *     obligations: list<array{kind: 'asiento'|'sin_descansos'|'descansos'|'rotacion'|'acordar'|'reglamento'|'diagnostico'|'senalizar'|'riesgos'|'informar'|'atencion_medica', text: string, basis: string}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/preview-standing-job
     */
    public function preview(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/standing_jobs/preview', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Ver un puesto revisado (Ley Silla)
     *
     * Un puesto con sus respuestas, su resultado, sus descansos y lo que falta.
     *
     * GET /v1/standing_jobs/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'standing_job',
     *     livemode: bool,
     *     issuer: string,
     *     position: string,
     *     branch: string|null,
     *     employees: int,
     *     works_standing: bool|null,
     *     can_sit: bool|null,
     *     seat_at_post: bool|null,
     *     seat_nearby: bool|null,
     *     group: bool,
     *     outcome: 'no_aplica'|'asiento_en_puesto'|'asiento_cerca'|'asiento_alejado'|null,
     *     workday: array{start: string, end: string, meal_start: string|null, meal_end: string|null}|null,
     *     breaks: list<array{start: string, minutes: int}>,
     *     longest_standing_minutes: int|null,
     *     break_problems: list<array{kind: 'tramo_largo'|'descanso_corto'|'fuera_de_jornada'|'comida_corta'|'sin_comida', from: string, to: string, minutes: int, message: string}>,
     *     seat_place: string|null,
     *     agreed_on: string|null,
     *     informed_on: string|null,
     *     signaled: bool,
     *     in_work_rules: bool,
     *     in_safety_diagnosis: bool,
     *     missing: list<'answers'|'breaks'|'agreed_on'|'signaled'|'informed_on'|'in_work_rules'|'in_safety_diagnosis'>,
     *     note: string|null,
     *     created_at: string|null,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/get-standing-job
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/standing_jobs/' . rawurlencode($id), [], $options);
    }

    /**
     * Cambiar un puesto revisado (Ley Silla)
     *
     * Cambia lo que mande; lo demás queda. workday y breaks se reemplazan completos. Si cambia una
     * respuesta, se quitan las que ya no siguen en el diagrama del anexo único.
     *
     * POST /v1/standing_jobs/{id}
     *
     * @param string $id
     * @param array{
     *     position?: string,
     *     branch?: string|null,
     *     works_standing?: bool|null,
     *     can_sit?: bool|null,
     *     seat_at_post?: bool|null,
     *     seat_nearby?: bool|null,
     *     group?: bool,
     *     seat_place?: string|null,
     *     workday?: array{start: string, end: string, meal_start?: string|null, meal_end?: string|null}|null,
     *     breaks?: list<array{start: string, minutes: int}>,
     *     agreed_on?: string|null,
     *     informed_on?: string|null,
     *     signaled?: bool,
     *     in_work_rules?: bool,
     *     in_safety_diagnosis?: bool,
     *     note?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'standing_job',
     *     livemode: bool,
     *     issuer: string,
     *     position: string,
     *     branch: string|null,
     *     employees: int,
     *     works_standing: bool|null,
     *     can_sit: bool|null,
     *     seat_at_post: bool|null,
     *     seat_nearby: bool|null,
     *     group: bool,
     *     outcome: 'no_aplica'|'asiento_en_puesto'|'asiento_cerca'|'asiento_alejado'|null,
     *     workday: array{start: string, end: string, meal_start: string|null, meal_end: string|null}|null,
     *     breaks: list<array{start: string, minutes: int}>,
     *     longest_standing_minutes: int|null,
     *     break_problems: list<array{kind: 'tramo_largo'|'descanso_corto'|'fuera_de_jornada'|'comida_corta'|'sin_comida', from: string, to: string, minutes: int, message: string}>,
     *     seat_place: string|null,
     *     agreed_on: string|null,
     *     informed_on: string|null,
     *     signaled: bool,
     *     in_work_rules: bool,
     *     in_safety_diagnosis: bool,
     *     missing: list<'answers'|'breaks'|'agreed_on'|'signaled'|'informed_on'|'in_work_rules'|'in_safety_diagnosis'>,
     *     note: string|null,
     *     created_at: string|null,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/update-standing-job
     */
    public function update(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/standing_jobs/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Borrar la revisión de un puesto (Ley Silla)
     *
     * Borra la revisión. Los empleados y su puesto no cambian.
     *
     * DELETE /v1/standing_jobs/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, object: string, deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/delete-standing-job
     */
    public function delete(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/standing_jobs/' . rawurlencode($id), [], $options);
    }
}
