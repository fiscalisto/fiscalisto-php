<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Facturas: $fiscalisto->approvalRequests.
 */
final class ApprovalRequests
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Listar aprobaciones
     *
     * Las facturas y cancelaciones que los miembros pidieron aprobar en la app (Pendientes › Por
     * aprobar), las más recientes primero; por omisión las que esperan (status pending).
     * can_approve dice si esta llave puede resolver el paso que espera.
     *
     * GET /v1/approval_requests
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     status?: 'pending'|'approved'|'rejected'|'withdrawn',
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'approval_request', issuer: string, type: 'invoice'|'cancellation', status: 'pending'|'approved'|'rejected'|'withdrawn', invoice: string|null, cancellation: array<string, mixed>|null, customer_name: string|null, amount: float|int|null, currency: string|null, description: string|null, requested_by: string|null, requested_at: string|null, decided_at: string|null, comment: string|null, can_approve: bool, steps: array<string, mixed>|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas/list-approval-requests
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/approval_requests', $params, $options);
    }

    /**
     * Ver una aprobación
     *
     * Qué se pidió, quién, en qué paso va y si esta llave puede resolverla.
     *
     * GET /v1/approval_requests/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'approval_request',
     *     issuer: string,
     *     type: 'invoice'|'cancellation',
     *     status: 'pending'|'approved'|'rejected'|'withdrawn',
     *     invoice: string|null,
     *     cancellation: array{motive: string, substitution: string|null}|null,
     *     customer_name: string|null,
     *     amount: float|int|null,
     *     currency: string|null,
     *     description: string|null,
     *     requested_by: string|null,
     *     requested_at: string|null,
     *     decided_at: string|null,
     *     comment: string|null,
     *     can_approve: bool,
     *     steps: array{current: int, total: int, name: string|null, waiting_for: list<string>, last: bool, why_not: string|null}|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas/get-approval-request
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/approval_requests/' . rawurlencode($id), [], $options);
    }

    /**
     * Aprobar
     *
     * Como «Aprobar y timbrar» o «Aprobar y cancelar» en la app. Con pasos de aprobación, aprueba
     * el paso que espera y pasa al siguiente; el último timbra la factura (como la persona que la
     * pidió) o manda la cancelación al SAT. La llave solo aprueba un paso que no nombra a nadie:
     * uno con personas contesta 403 approval_not_allowed y lo aprueban ellas en la app. Si timbrar
     * pide confirmar un aviso (posible duplicado, cliente en la lista 69-B), contesta 409
     * approval_needs_confirmation con warnings: repítala con sus claves en acknowledged. Si el PAC
     * no contesta, 202: quedó aprobada y se timbra sola. Si ya se está timbrando, o un envío
     * anterior sin respuesta aún se revisa, 409 request_in_progress: repítala cuando diga
     * Retry-After.
     *
     * POST /v1/approval_requests/{id}/approve
     *
     * @param string $id
     * @param array{acknowledged?: list<string>} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'approval_request',
     *     issuer: string,
     *     type: 'invoice'|'cancellation',
     *     status: 'pending'|'approved'|'rejected'|'withdrawn',
     *     invoice: string|null,
     *     cancellation: array{motive: string, substitution: string|null}|null,
     *     customer_name: string|null,
     *     amount: float|int|null,
     *     currency: string|null,
     *     description: string|null,
     *     requested_by: string|null,
     *     requested_at: string|null,
     *     decided_at: string|null,
     *     comment: string|null,
     *     can_approve: bool,
     *     steps: array{current: int, total: int, name: string|null, waiting_for: list<string>, last: bool, why_not: string|null}|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas/approve-approval-request
     */
    public function approve(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/approval_requests/' . rawurlencode($id) . '/approve', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Rechazar
     *
     * Como «Rechazar con comentario»: quien la pidió recibe el comentario y la factura vuelve a
     * borrador para corregirla. Una cancelación rechazada no se hace. Con pasos de aprobación,
     * rechaza quien puede aprobar el paso que espera.
     *
     * POST /v1/approval_requests/{id}/reject
     *
     * @param string $id
     * @param array{comment: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'approval_request',
     *     issuer: string,
     *     type: 'invoice'|'cancellation',
     *     status: 'pending'|'approved'|'rejected'|'withdrawn',
     *     invoice: string|null,
     *     cancellation: array{motive: string, substitution: string|null}|null,
     *     customer_name: string|null,
     *     amount: float|int|null,
     *     currency: string|null,
     *     description: string|null,
     *     requested_by: string|null,
     *     requested_at: string|null,
     *     decided_at: string|null,
     *     comment: string|null,
     *     can_approve: bool,
     *     steps: array{current: int, total: int, name: string|null, waiting_for: list<string>, last: bool, why_not: string|null}|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas/reject-approval-request
     */
    public function reject(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/approval_requests/' . rawurlencode($id) . '/reject', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Retirar
     *
     * Como «Retirar solicitud»: deja de esperar aprobación y el borrador se puede editar otra vez
     * (POST /v1/invoices/{id} también la retira).
     *
     * POST /v1/approval_requests/{id}/withdraw
     *
     * @param string $id
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'approval_request',
     *     issuer: string,
     *     type: 'invoice'|'cancellation',
     *     status: 'pending'|'approved'|'rejected'|'withdrawn',
     *     invoice: string|null,
     *     cancellation: array{motive: string, substitution: string|null}|null,
     *     customer_name: string|null,
     *     amount: float|int|null,
     *     currency: string|null,
     *     description: string|null,
     *     requested_by: string|null,
     *     requested_at: string|null,
     *     decided_at: string|null,
     *     comment: string|null,
     *     can_approve: bool,
     *     steps: array{current: int, total: int, name: string|null, waiting_for: list<string>, last: bool, why_not: string|null}|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas/withdraw-approval-request
     */
    public function withdraw(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/approval_requests/' . rawurlencode($id) . '/withdraw', ['idempotent' => true], $options);
    }
}
