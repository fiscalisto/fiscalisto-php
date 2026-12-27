<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Órdenes de compra: $fiscalisto->purchaseSchedules.
 */
final class PurchaseSchedules
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Listar las compras frecuentes
     *
     * Las compras frecuentes de los almacenes del emisor, la que sigue primero (las pausadas al
     * final).
     *
     * GET /v1/purchase_schedules
     *
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{id: string, livemode: bool, object: 'purchase_schedule', name: string, warehouse: string, supplier: array<string, mixed>, repeat: 'weekly'|'monthly'|'none', days: list<int>, action: 'remind'|'draft', notify: list<string>, paused: bool, next_on: string|null, last_run_on: string|null, last_purchase_order: string|null, lines: list<array<string, mixed>>, estimate: float|int|null}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/list-purchase-schedules
     */
    public function list(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/purchase_schedules', ['query' => $params], $options);
    }

    /**
     * Crear una compra frecuente
     *
     * Lo mismo al mismo proveedor en sus días: action remind avisa que toca pedir; draft hace la
     * orden en borrador. Corre cada mañana a las 8 (hora de la Ciudad de México).
     *
     * POST /v1/purchase_schedules
     *
     * @param array{
     *     issuer?: string,
     *     name: string,
     *     warehouse: string,
     *     supplier: array{tax_id: string, name?: string|null},
     *     lines: list<array{product: string, quantity: float|int, unit_price?: float|int|null}>,
     *     repeat: 'weekly'|'monthly'|'none',
     *     days: list<int>,
     *     action: 'remind'|'draft',
     *     notify?: list<string>,
     *     paused?: bool,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'purchase_schedule',
     *     name: string,
     *     warehouse: string,
     *     supplier: array{tax_id: string, name: string|null},
     *     repeat: 'weekly'|'monthly'|'none',
     *     days: list<int>,
     *     action: 'remind'|'draft',
     *     notify: list<string>,
     *     paused: bool,
     *     next_on: string|null,
     *     last_run_on: string|null,
     *     last_purchase_order: string|null,
     *     lines: list<array{product: string, description: string, quantity: float|int, unit_price: float|int|null}>,
     *     estimate: float|int|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/create-purchase-schedule
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/purchase_schedules', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Ver una compra frecuente
     *
     * Una compra frecuente con su próxima fecha, la última orden que hizo y lo que costaría.
     *
     * GET /v1/purchase_schedules/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'purchase_schedule',
     *     name: string,
     *     warehouse: string,
     *     supplier: array{tax_id: string, name: string|null},
     *     repeat: 'weekly'|'monthly'|'none',
     *     days: list<int>,
     *     action: 'remind'|'draft',
     *     notify: list<string>,
     *     paused: bool,
     *     next_on: string|null,
     *     last_run_on: string|null,
     *     last_purchase_order: string|null,
     *     lines: list<array{product: string, description: string, quantity: float|int, unit_price: float|int|null}>,
     *     estimate: float|int|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/get-purchase-schedule
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/purchase_schedules/' . rawurlencode($id), [], $options);
    }

    /**
     * Cambiar una compra frecuente
     *
     * Lo que mande cambia; lo demás se queda. paused true la pausa; false la vuelve a programar.
     *
     * POST /v1/purchase_schedules/{id}
     *
     * @param string $id
     * @param array{
     *     name?: string,
     *     warehouse?: string,
     *     supplier?: array{tax_id: string, name?: string|null},
     *     lines?: list<array{product: string, quantity: float|int, unit_price?: float|int|null}>,
     *     repeat?: 'weekly'|'monthly'|'none',
     *     days?: list<int>,
     *     action?: 'remind'|'draft',
     *     notify?: list<string>,
     *     paused?: bool,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'purchase_schedule',
     *     name: string,
     *     warehouse: string,
     *     supplier: array{tax_id: string, name: string|null},
     *     repeat: 'weekly'|'monthly'|'none',
     *     days: list<int>,
     *     action: 'remind'|'draft',
     *     notify: list<string>,
     *     paused: bool,
     *     next_on: string|null,
     *     last_run_on: string|null,
     *     last_purchase_order: string|null,
     *     lines: list<array{product: string, description: string, quantity: float|int, unit_price: float|int|null}>,
     *     estimate: float|int|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/update-purchase-schedule
     */
    public function update(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/purchase_schedules/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Borrar una compra frecuente
     *
     * Deja de correr; las órdenes que ya hizo se quedan.
     *
     * DELETE /v1/purchase_schedules/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, object: string, deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/delete-purchase-schedule
     */
    public function delete(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/purchase_schedules/' . rawurlencode($id), [], $options);
    }

    /**
     * Comenzar el pedido de una compra frecuente
     *
     * Como «Comenzar pedido»: hace ahora su orden en borrador, cada producto al último precio del
     * proveedor, para cambiarla y enviarla.
     *
     * POST /v1/purchase_schedules/{id}/start
     *
     * @param string $id
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'purchase_order',
     *     issuer: string,
     *     number: string,
     *     status: 'draft'|'sent'|'partially_received'|'received'|'closed'|'canceled',
     *     approval: 'pending'|'approved'|'rejected'|null,
     *     approval_note: string|null,
     *     supplier: array{tax_id: string, name: string|null, email: string|null},
     *     warehouse: string,
     *     direct: bool,
     *     invoice_expected: bool,
     *     currency: string,
     *     exchange_rate: float|int|null,
     *     expected_date: string|null,
     *     note: string|null,
     *     lines: list<array{id: string, product: string, description: string|null, sku: string|null, quantity: float|int, unit_price?: float|int, iva_rate: '0'|'0.16'|'0.08'|'exempt', discount_percent: float|int|null, ieps_rate: float|int|null, ieps_quota?: float|int|null, supplier_code: string|null, quantity_confirmed: float|int|null, quantity_received: float|int, quantity_invoiced: float|int, quantity_pending: float|int}>,
     *     discount_percent: float|int|null,
     *     discount_amount?: float|int|null,
     *     isr_withholding_rate?: float|int|null,
     *     iva_withholding_rate?: float|int|null,
     *     subtotal?: float|int,
     *     tax?: float|int,
     *     total?: float|int,
     *     amount_paid?: float|int,
     *     payment_status?: 'unpaid'|'partial'|'paid',
     *     payment_needs_review?: bool,
     *     supplier_response: 'confirmed'|'changes'|null,
     *     supplier_note: string|null,
     *     created_at: string|null,
     *     sent_at: string|null,
     *     received_at: string|null,
     *     closed_at: string|null,
     *     metadata: array<string, mixed>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/start-purchase-schedule
     */
    public function start(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/purchase_schedules/' . rawurlencode($id) . '/start', ['idempotent' => true], $options);
    }
}
