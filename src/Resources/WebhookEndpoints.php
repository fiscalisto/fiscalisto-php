<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Webhooks: $fiscalisto->webhookEndpoints.
 */
final class WebhookEndpoints
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Crear un webhook
     *
     * La respuesta trae el secreto de firma (secret) una sola vez. Las suscripciones a
     * purchase_order.* exigen permiso para leer órdenes y costos de todos los RFC y sucursales. Si
     * falta, «*» omite esos eventos y pedirlos por nombre devuelve 403.
     *
     * POST /v1/webhook_endpoints
     *
     * @param array{
     *     url: string,
     *     events?: list<string>|null,
     *     description?: string|null,
     *     api_version?: string|null,
     *     metadata?: array<string, mixed>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'webhook_endpoint',
     *     sandbox: string|null,
     *     url: string,
     *     description: string|null,
     *     events: list<string>,
     *     status: 'enabled'|'failing'|'disabled',
     *     disabled_reason?: string|null,
     *     failing_since?: string|null,
     *     previous_secret_expires_at: string|null,
     *     api_version: string|null,
     *     metadata: array<string, mixed>,
     *     created_at: string|null,
     *     secret?: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/webhooks/create-webhook-endpoint
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/webhook_endpoints', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar webhooks
     *
     * Los webhooks del modo de la llave. Hasta 16 por modo.
     *
     * GET /v1/webhook_endpoints
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     *     metadata?: array<string, mixed>,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'webhook_endpoint', sandbox: string|null, url: string, description: string|null, events: list<string>, status: 'enabled'|'failing'|'disabled', disabled_reason?: string|null, failing_since?: string|null, previous_secret_expires_at: string|null, api_version: string|null, metadata: array<string, mixed>, created_at: string|null, secret?: string}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/webhooks/list-webhook-endpoints
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/webhook_endpoints', $params, $options);
    }

    /**
     * Ver un webhook
     *
     * Un webhook: su dirección, los eventos que recibe y si sus entregas fallan. El secreto solo
     * viene al crearlo.
     *
     * GET /v1/webhook_endpoints/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'webhook_endpoint',
     *     sandbox: string|null,
     *     url: string,
     *     description: string|null,
     *     events: list<string>,
     *     status: 'enabled'|'failing'|'disabled',
     *     disabled_reason?: string|null,
     *     failing_since?: string|null,
     *     previous_secret_expires_at: string|null,
     *     api_version: string|null,
     *     metadata: array<string, mixed>,
     *     created_at: string|null,
     *     secret?: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/webhooks/get-webhook-endpoint
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/webhook_endpoints/' . rawurlencode($id), [], $options);
    }

    /**
     * Actualizar un webhook
     *
     * Cambia su dirección, sus eventos, su descripción o su versión de la API; con disabled: false
     * vuelve a encender uno que se apagó.
     *
     * POST /v1/webhook_endpoints/{id}
     *
     * @param string $id
     * @param array{
     *     url?: string,
     *     events?: list<string>|null,
     *     description?: string|null,
     *     disabled?: bool,
     *     api_version?: string|null,
     *     metadata?: array<string, mixed>|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'webhook_endpoint',
     *     sandbox: string|null,
     *     url: string,
     *     description: string|null,
     *     events: list<string>,
     *     status: 'enabled'|'failing'|'disabled',
     *     disabled_reason?: string|null,
     *     failing_since?: string|null,
     *     previous_secret_expires_at: string|null,
     *     api_version: string|null,
     *     metadata: array<string, mixed>,
     *     created_at: string|null,
     *     secret?: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/webhooks/update-webhook-endpoint
     */
    public function update(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/webhook_endpoints/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Borrar un webhook
     *
     * Deja de mandar eventos a esa dirección. Los eventos siguen en GET /v1/events.
     *
     * DELETE /v1/webhook_endpoints/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, object: string, deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/webhooks/delete-webhook-endpoint
     */
    public function delete(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/webhook_endpoints/' . rawurlencode($id), [], $options);
    }

    /**
     * Cambiar el secreto
     *
     * Un secreto nuevo, que la respuesta trae una sola vez. El anterior sigue firmando (una
     * segunda firma en webhook-signature) el tiempo que elija, 24 horas por omisión, para que
     * cambie su servidor sin rechazar eventos. Si se filtró, mande previous_secret_expires_in: 0.
     *
     * POST /v1/webhook_endpoints/{id}/roll_secret
     *
     * @param string $id
     * @param array{previous_secret_expires_in?: int} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'webhook_endpoint',
     *     sandbox: string|null,
     *     url: string,
     *     description: string|null,
     *     events: list<string>,
     *     status: 'enabled'|'failing'|'disabled',
     *     disabled_reason?: string|null,
     *     failing_since?: string|null,
     *     previous_secret_expires_at: string|null,
     *     api_version: string|null,
     *     metadata: array<string, mixed>,
     *     created_at: string|null,
     *     secret?: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/webhooks/roll-webhook-secret
     */
    public function rollSecret(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/webhook_endpoints/' . rawurlencode($id) . '/roll_secret', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Mandar un evento de prueba
     *
     * Manda ahora, una sola vez y sin reintentos, un evento del tipo que elija con un objeto de
     * ejemplo (sus id no existen), firmado como los reales, aunque el webhook no escuche ese tipo.
     * La respuesta trae lo que contestó su servidor. El evento no sale en GET /v1/events, pero sí
     * en las entregas del webhook.
     *
     * POST /v1/webhook_endpoints/{id}/test
     *
     * @param string $id
     * @param array{
     *     type?: 'invoice.stamped'|'invoice.failed'|'invoice.canceled'|'invoice.cancellation_pending'|'invoice.cancellation_rejected'|'invoice.cancellation_failed'|'invoice.paid'|'invoice.partially_paid'|'invoice.email_bounced'|'invoice.email_complained'|'invoice.draft_created'|'invoice.draft_updated'|'invoice.draft_deleted'|'retention.stamped'|'retention.failed'|'retention.canceled'|'invoice_batch.completed'|'payroll_batch.completed'|'retention_batch.completed'|'idse_lote.processed'|'idse_submission.failed'|'idse_emision.ready'|'idse_connection.failed'|'customer.created'|'customer.updated'|'customer.deleted'|'product.created'|'product.updated'|'product.deleted'|'customer_data_request.completed'|'sat_download.completed'|'sat_download.failed'|'sat_declaration.created'|'sat_declaration.updated'|'sat_refresh.completed'|'sat_refresh.failed'|'pos.shift_closed'|'ticket.invoiced'|'ticket.included_in_global'|'recurring_invoice.failed'|'quote.viewed'|'quote.accepted'|'quote.changes_requested'|'quote.rejected'|'quote.withdrawn'|'sales_order.confirmed'|'sales_order.customer_confirmed'|'sales_order.delivered'|'sales_order.paid'|'sales_order.canceled'|'purchase_order.created'|'purchase_order.approved'|'purchase_order.rejected'|'purchase_order.sent'|'purchase_order.partially_received'|'purchase_order.received'|'purchase_order.paid'|'purchase_order.closed'|'purchase_order.canceled'|'supplier_invoice.received'|'supplier_invoice.approved'|'supplier_invoice.rejected'|'supplier_invoice.scheduled'|'supplier_invoice.paid'|'portal_supplier.approved'|'payout.approved'|'payout.paid'|'payout.partially_paid'|'payout.failed'|'payout.canceled'|'payout_transfer.succeeded'|'payout_transfer.failed'|'payout_transfer.returned'|'issuer.ready'|'issuer.certificate_deleted'|'balance.low'|'storage.high'|'usage.high'|'test_clock.ready'|'rule.matched',
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'webhook_test',
     *     event: array{id: string, object: 'event', type: string, api_version: string, livemode: bool, created_at: string, data: array<string, mixed>},
     *     delivery: array{ok: bool, status: int|null, error: string|null, response_body: string|null, duration_ms: int},
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/webhooks/test-webhook-endpoint
     */
    public function test(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/webhook_endpoints/' . rawurlencode($id) . '/test', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar entregas
     *
     * Qué pasó con cada evento en este webhook, el más reciente primero: una fila por evento con
     * su último intento, cuántos lleva y cuándo va el siguiente reintento. Con succeeded=false ve
     * los que su servidor no recibió, para reenviarlos con POST /v1/events/{id}/resend.
     *
     * GET /v1/webhook_endpoints/{id}/deliveries
     *
     * @param string $id
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     succeeded?: bool,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{object: 'webhook_delivery', id: string, webhook_endpoint: string, event: string, event_type: string|null, succeeded: bool, status: int|null, error: string|null, duration_ms: int, attempts: int, resent: bool, test: bool, created_at: string, next_retry_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/webhooks/list-webhook-deliveries
     */
    public function listDeliveries(string $id, array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/webhook_endpoints/' . rawurlencode($id) . '/deliveries', $params, $options);
    }

    /**
     * Recuperar eventos fallidos
     *
     * Después de que su servidor estuvo caído: le manda otra vez, ahora, todos los eventos desde
     * since que este webhook escucha y no recibió (los que fallaron todos sus intentos y los que
     * pasaron mientras estuvo apagado), del más antiguo al más reciente. Hasta 1,000 por llamada;
     * si quedan más, next_since dice desde dónde volver a llamar. Cada uno es un intento aparte,
     * firmado con su webhook-id de siempre, para que su servidor descarte los que ya tenía. El
     * webhook tiene que estar encendido.
     *
     * POST /v1/webhook_endpoints/{id}/recover
     *
     * @param string $id
     * @param array{since: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'webhook_recovery',
     *     endpoint: string,
     *     since: string,
     *     events: int,
     *     next_since: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/webhooks/recover-webhook-endpoint
     */
    public function recover(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/webhook_endpoints/' . rawurlencode($id) . '/recover', ['body' => $params, 'idempotent' => true], $options);
    }
}
