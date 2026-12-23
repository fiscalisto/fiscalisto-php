<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * CRM: $fiscalisto->crm.
 */
final class Crm
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Ver las etapas del CRM
     *
     * Las de la empresa, en su orden; las últimas dos siempre son won (ganada) y lost (perdida).
     * Se cambian en la app.
     *
     * GET /v1/crm/stages
     *
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{id: string, object: 'crm_stage', name: string, probability: int, status: 'open'|'won'|'lost'}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/crm/list-crm-stages
     */
    public function listStages(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/crm/stages', ['query' => $params], $options);
    }

    /**
     * Crear una oportunidad
     *
     * Una venta posible de un prospecto (account_name), de un cliente de su catálogo (customer) o
     * de una cuenta que ya está en el CRM (account). Sin stage empieza en la primera etapa. No le
     * llega nada al cliente. Con una Idempotency-Key, repetir la misma solicitud nunca crea otra:
     * contesta la que ya se creó.
     *
     * POST /v1/crm/opportunities
     *
     * @param array{
     *     issuer?: string,
     *     title: string,
     *     account?: string,
     *     account_name?: string,
     *     customer?: string,
     *     branch?: string,
     *     contact?: array{name: string, role?: string, email?: string, phone?: string, do_not_contact?: bool},
     *     stage?: string,
     *     amount?: float|int|null,
     *     currency?: 'MXN'|'USD'|'EUR'|'CAD'|'GBP',
     *     probability?: int,
     *     expected_on?: string|null,
     *     owner?: string,
     *     source?: 'referral'|'message'|'web'|'call'|'email'|'social'|'repeat'|'event'|'imported'|'other',
     *     priority?: bool,
     *     next_task?: array{type: 'call'|'meeting'|'message'|'email'|'task', text: string, due_on: string, due_time?: string},
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'crm_opportunity',
     *     issuer: string,
     *     title: string,
     *     account: array{id: string, name: string, customer: string|null, tax_id: string|null},
     *     branch: string,
     *     status: 'open'|'won'|'lost',
     *     stage: string,
     *     stage_name: string,
     *     amount: float|int|null,
     *     currency: string,
     *     probability: int,
     *     priority: bool,
     *     source: string,
     *     expected_on: string|null,
     *     closed_on: string|null,
     *     lost_reason: string|null,
     *     owner: string|null,
     *     owner_name: string|null,
     *     next_task: array{id: string, object: 'crm_task', type: 'call'|'meeting'|'message'|'email'|'task', text: string, due_on: string, due_time: string|null}|null,
     *     discarded_at: string|null,
     *     revision: int,
     *     created_at: string|null,
     *     updated_at: string|null,
     *     contacts: list<array{id: string, name: string, role: string|null, email: string|null, phone: string|null, do_not_contact: bool, email_opted_out: bool, whatsapp_opted_out: bool}>,
     *     tasks: list<array{id: string, object: 'crm_task', type: 'call'|'meeting'|'message'|'email'|'task', text: string, due_on: string, due_time: string|null}>,
     *     activities: list<array{id: string, object: 'crm_activity', type: 'call'|'meeting'|'message'|'email'|'task'|'note'|'change', text: string, outcome: string|null, due_on: string|null, due_time: string|null, done_at: string|null, author: string|null}>,
     *     has_more_activities: bool,
     *     quotes: list<string>|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/crm/create-crm-opportunity
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/crm/opportunities', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar oportunidades
     *
     * Las creadas más recientemente primero, cada una con su siguiente tarea. Las descartadas no
     * salen, salvo con discarded=true. Para enterarse de lo que cambió, use updated[gte].
     *
     * GET /v1/crm/opportunities
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     status?: 'open'|'won'|'lost',
     *     stage?: string,
     *     owner?: string,
     *     branch?: string,
     *     query?: string,
     *     'updated[gte]'?: string,
     *     'updated[gt]'?: string,
     *     'updated[lte]'?: string,
     *     'updated[lt]'?: string,
     *     discarded?: bool,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'crm_opportunity', issuer: string, title: string, account: array<string, mixed>, branch: string, status: 'open'|'won'|'lost', stage: string, stage_name: string, amount: float|int|null, currency: string, probability: int, priority: bool, source: string, expected_on: string|null, closed_on: string|null, lost_reason: string|null, owner: string|null, owner_name: string|null, next_task: array<string, mixed>|null, discarded_at: string|null, revision: int, created_at: string|null, updated_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/crm/list-crm-opportunities
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/crm/opportunities', $params, $options);
    }

    /**
     * Ver una oportunidad
     *
     * Con sus contactos, sus tareas pendientes, lo último de su historial y sus cotizaciones.
     *
     * GET /v1/crm/opportunities/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'crm_opportunity',
     *     issuer: string,
     *     title: string,
     *     account: array{id: string, name: string, customer: string|null, tax_id: string|null},
     *     branch: string,
     *     status: 'open'|'won'|'lost',
     *     stage: string,
     *     stage_name: string,
     *     amount: float|int|null,
     *     currency: string,
     *     probability: int,
     *     priority: bool,
     *     source: string,
     *     expected_on: string|null,
     *     closed_on: string|null,
     *     lost_reason: string|null,
     *     owner: string|null,
     *     owner_name: string|null,
     *     next_task: array{id: string, object: 'crm_task', type: 'call'|'meeting'|'message'|'email'|'task', text: string, due_on: string, due_time: string|null}|null,
     *     discarded_at: string|null,
     *     revision: int,
     *     created_at: string|null,
     *     updated_at: string|null,
     *     contacts: list<array{id: string, name: string, role: string|null, email: string|null, phone: string|null, do_not_contact: bool, email_opted_out: bool, whatsapp_opted_out: bool}>,
     *     tasks: list<array{id: string, object: 'crm_task', type: 'call'|'meeting'|'message'|'email'|'task', text: string, due_on: string, due_time: string|null}>,
     *     activities: list<array{id: string, object: 'crm_activity', type: 'call'|'meeting'|'message'|'email'|'task'|'note'|'change', text: string, outcome: string|null, due_on: string|null, due_time: string|null, done_at: string|null, author: string|null}>,
     *     has_more_activities: bool,
     *     quotes: list<string>|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/crm/get-crm-opportunity
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/crm/opportunities/' . rawurlencode($id), [], $options);
    }

    /**
     * Cambiar una oportunidad
     *
     * Solo lo que mande cambia. Mande la revision que leyó: si alguien la cambió después, contesta
     * 409 opportunity_changed y no cambia nada. Al cambiar de etapa sin probability, toma la que
     * sugiere la nueva. Para darla por perdida mande stage: lost y lost_reason.
     *
     * POST /v1/crm/opportunities/{id}
     *
     * @param string $id
     * @param array{
     *     revision: int,
     *     title?: string,
     *     stage?: string,
     *     amount?: float|int|null,
     *     currency?: 'MXN'|'USD'|'EUR'|'CAD'|'GBP',
     *     probability?: int,
     *     expected_on?: string|null,
     *     owner?: string,
     *     source?: 'referral'|'message'|'web'|'call'|'email'|'social'|'repeat'|'event'|'imported'|'other',
     *     priority?: bool,
     *     lost_reason?: string,
     *     closed_on?: string,
     *     next_task?: array{type: 'call'|'meeting'|'message'|'email'|'task', text: string, due_on: string, due_time?: string},
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'crm_opportunity',
     *     issuer: string,
     *     title: string,
     *     account: array{id: string, name: string, customer: string|null, tax_id: string|null},
     *     branch: string,
     *     status: 'open'|'won'|'lost',
     *     stage: string,
     *     stage_name: string,
     *     amount: float|int|null,
     *     currency: string,
     *     probability: int,
     *     priority: bool,
     *     source: string,
     *     expected_on: string|null,
     *     closed_on: string|null,
     *     lost_reason: string|null,
     *     owner: string|null,
     *     owner_name: string|null,
     *     next_task: array{id: string, object: 'crm_task', type: 'call'|'meeting'|'message'|'email'|'task', text: string, due_on: string, due_time: string|null}|null,
     *     discarded_at: string|null,
     *     revision: int,
     *     created_at: string|null,
     *     updated_at: string|null,
     *     contacts: list<array{id: string, name: string, role: string|null, email: string|null, phone: string|null, do_not_contact: bool, email_opted_out: bool, whatsapp_opted_out: bool}>,
     *     tasks: list<array{id: string, object: 'crm_task', type: 'call'|'meeting'|'message'|'email'|'task', text: string, due_on: string, due_time: string|null}>,
     *     activities: list<array{id: string, object: 'crm_activity', type: 'call'|'meeting'|'message'|'email'|'task'|'note'|'change', text: string, outcome: string|null, due_on: string|null, due_time: string|null, done_at: string|null, author: string|null}>,
     *     has_more_activities: bool,
     *     quotes: list<string>|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/crm/update-crm-opportunity
     */
    public function update(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/crm/opportunities/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Registrar una actividad o programar una tarea
     *
     * Sin due_on registra algo que ya pasó (una llamada, una reunión, un mensaje, un correo o una
     * nota); con due_on queda como tarea pendiente. Solo se guarda en el CRM: no llama ni le manda
     * nada al cliente.
     *
     * POST /v1/crm/opportunities/{id}/activities
     *
     * @param string $id
     * @param array{
     *     type: 'call'|'meeting'|'message'|'email'|'note'|'task',
     *     text: string,
     *     due_on?: string,
     *     due_time?: string,
     *     next_task?: array{type: 'call'|'meeting'|'message'|'email'|'task', text: string, due_on: string, due_time?: string},
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'crm_opportunity',
     *     issuer: string,
     *     title: string,
     *     account: array{id: string, name: string, customer: string|null, tax_id: string|null},
     *     branch: string,
     *     status: 'open'|'won'|'lost',
     *     stage: string,
     *     stage_name: string,
     *     amount: float|int|null,
     *     currency: string,
     *     probability: int,
     *     priority: bool,
     *     source: string,
     *     expected_on: string|null,
     *     closed_on: string|null,
     *     lost_reason: string|null,
     *     owner: string|null,
     *     owner_name: string|null,
     *     next_task: array{id: string, object: 'crm_task', type: 'call'|'meeting'|'message'|'email'|'task', text: string, due_on: string, due_time: string|null}|null,
     *     discarded_at: string|null,
     *     revision: int,
     *     created_at: string|null,
     *     updated_at: string|null,
     *     contacts: list<array{id: string, name: string, role: string|null, email: string|null, phone: string|null, do_not_contact: bool, email_opted_out: bool, whatsapp_opted_out: bool}>,
     *     tasks: list<array{id: string, object: 'crm_task', type: 'call'|'meeting'|'message'|'email'|'task', text: string, due_on: string, due_time: string|null}>,
     *     activities: list<array{id: string, object: 'crm_activity', type: 'call'|'meeting'|'message'|'email'|'task'|'note'|'change', text: string, outcome: string|null, due_on: string|null, due_time: string|null, done_at: string|null, author: string|null}>,
     *     has_more_activities: bool,
     *     quotes: list<string>|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/crm/create-crm-activity
     */
    public function addActivity(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/crm/opportunities/' . rawurlencode($id) . '/activities', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Terminar una tarea
     *
     * Con lo que resultó y, si lo sabe, el siguiente paso en next_task. Si ya estaba terminada,
     * 409 opportunity_changed.
     *
     * POST /v1/crm/opportunities/{id}/tasks/{task}/complete
     *
     * @param string $id
     * @param string $task
     * @param array{
     *     outcome: string,
     *     next_task?: array{type: 'call'|'meeting'|'message'|'email'|'task', text: string, due_on: string, due_time?: string},
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'crm_opportunity',
     *     issuer: string,
     *     title: string,
     *     account: array{id: string, name: string, customer: string|null, tax_id: string|null},
     *     branch: string,
     *     status: 'open'|'won'|'lost',
     *     stage: string,
     *     stage_name: string,
     *     amount: float|int|null,
     *     currency: string,
     *     probability: int,
     *     priority: bool,
     *     source: string,
     *     expected_on: string|null,
     *     closed_on: string|null,
     *     lost_reason: string|null,
     *     owner: string|null,
     *     owner_name: string|null,
     *     next_task: array{id: string, object: 'crm_task', type: 'call'|'meeting'|'message'|'email'|'task', text: string, due_on: string, due_time: string|null}|null,
     *     discarded_at: string|null,
     *     revision: int,
     *     created_at: string|null,
     *     updated_at: string|null,
     *     contacts: list<array{id: string, name: string, role: string|null, email: string|null, phone: string|null, do_not_contact: bool, email_opted_out: bool, whatsapp_opted_out: bool}>,
     *     tasks: list<array{id: string, object: 'crm_task', type: 'call'|'meeting'|'message'|'email'|'task', text: string, due_on: string, due_time: string|null}>,
     *     activities: list<array{id: string, object: 'crm_activity', type: 'call'|'meeting'|'message'|'email'|'task'|'note'|'change', text: string, outcome: string|null, due_on: string|null, due_time: string|null, done_at: string|null, author: string|null}>,
     *     has_more_activities: bool,
     *     quotes: list<string>|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/crm/complete-crm-task
     */
    public function completeTask(string $id, string $task, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/crm/opportunities/' . rawurlencode($id) . '/tasks/' . rawurlencode($task) . '/complete', ['body' => $params, 'idempotent' => true], $options);
    }
}
