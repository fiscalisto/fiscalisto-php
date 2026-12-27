<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Órdenes de compra: $fiscalisto->purchaseOrders.
 */
final class PurchaseOrders
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Enviar, cancelar o etiquetar varias
     *
     * Como elegir varias en la lista de la app: cada una va por su lado, y las que no se pueden
     * (esperan aprobación, no tienen correo, ya llegó algo) vuelven en skipped con su motivo. Al
     * cancelar con aviso, a cada proveedor le llega un solo correo con todas sus órdenes.
     *
     * POST /v1/purchase_orders/bulk
     *
     * @param array{
     *     ids: list<string>,
     *     action: 'send'|'cancel'|'tag'|'untag',
     *     tag?: string,
     *     reason?: string|null,
     *     note?: string|null,
     *     notify_supplier?: bool,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'purchase_order_bulk_result',
     *     action: 'send'|'cancel'|'tag'|'untag',
     *     done: int,
     *     suppliers_notified: int,
     *     skipped: list<array{id: string, number: string, reason: string}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/bulk-purchase-orders
     */
    public function bulk(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/purchase_orders/bulk', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Crear una orden de compra
     *
     * Una orden en borrador (status draft) para un proveedor (por su RFC), con lo que se le pide:
     * cada producto de su catálogo con cantidad y precio antes de impuestos. Sin iva_rate ni IEPS,
     * cada línea toma los de su producto; sin retenciones, las del proveedor. Si pasa del monto de
     * las reglas de Configurar compras, o un precio sube más de lo permitido, necesita aprobación
     * antes de enviarse (approval). En un emisor de la API, enciende Órdenes de compra si estaban
     * apagadas; en una empresa se encienden en Compras › Configurar compras (si no, 400
     * inventory_refused). No la envía: POST /v1/purchase_orders/{id}/send. Cuenta para el límite
     * diario de órdenes de compra. Consulte purchase_orders_live o purchase_orders_test en GET
     * /v1/usage.
     *
     * POST /v1/purchase_orders
     *
     * @param array{
     *     issuer?: string,
     *     supplier: array{tax_id: string, name?: string|null, email?: string|null},
     *     warehouse?: string,
     *     expected_date?: string|null,
     *     note?: string|null,
     *     currency?: string,
     *     exchange_rate?: float|int|null,
     *     discount_percent?: float|int|null,
     *     discount_amount?: float|int|null,
     *     isr_withholding_rate?: float|int|null,
     *     iva_withholding_rate?: float|int|null,
     *     lines: list<array{product: string, quantity: float|int, unit_price: float|int, iva_rate?: '0'|'0.16'|'0.08'|'exempt', discount_percent?: float|int|null, ieps_rate?: float|int|null, ieps_quota?: float|int|null, supplier_code?: string|null}>,
     *     metadata?: array<string, mixed>,
     * } $params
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
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/create-purchase-order
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/purchase_orders', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar órdenes de compra
     *
     * Las órdenes del emisor, las más recientes primero. Los importes se omiten cuando la persona
     * que creó la llave no puede ver costos.
     *
     * GET /v1/purchase_orders
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     pending?: 'receive'|'invoice'|'approval',
     *     payment_status?: 'paid'|'partial'|'unpaid',
     *     search?: string,
     *     tag?: string,
     *     status?: 'draft'|'sent'|'partially_received'|'received'|'closed'|'canceled',
     *     approval?: 'pending'|'approved'|'rejected',
     *     supplier?: string,
     *     warehouse?: string,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     *     metadata?: array<string, mixed>,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'purchase_order', issuer: string, number: string, status: 'draft'|'sent'|'partially_received'|'received'|'closed'|'canceled', approval: 'pending'|'approved'|'rejected'|null, approval_note: string|null, supplier: array<string, mixed>, warehouse: string, direct: bool, invoice_expected: bool, currency: string, exchange_rate: float|int|null, expected_date: string|null, note: string|null, lines: list<array<string, mixed>>, discount_percent: float|int|null, discount_amount?: float|int|null, isr_withholding_rate?: float|int|null, iva_withholding_rate?: float|int|null, subtotal?: float|int, tax?: float|int, total?: float|int, amount_paid?: float|int, payment_status?: 'unpaid'|'partial'|'paid', payment_needs_review?: bool, supplier_response: 'confirmed'|'changes'|null, supplier_note: string|null, created_at: string|null, sent_at: string|null, received_at: string|null, closed_at: string|null, metadata: array<string, mixed>}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/list-purchase-orders
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/purchase_orders', $params, $options);
    }

    /**
     * Consultar compras, recepciones y pagos
     *
     * Consulte lo pedido o recibido en órdenes enviadas durante el periodo, en pesos sin impuestos
     * y a precios de la orden. Para pagos registrados use paid. Cada movimiento conserva su orden
     * y su moneda. Necesita ver compras y costos.
     *
     * GET /v1/purchase_orders/spend_summary
     *
     * @param array{
     *     issuer: string,
     *     from: string,
     *     to: string,
     *     basis?: 'ordered'|'received'|'paid',
     *     category?: string,
     *     product?: string,
     *     warehouse?: string,
     *     supplier?: string,
     *     supplier_order?: string,
     *     tag?: string,
     *     detail_period?: 'current'|'previous',
     *     missing_fx?: bool,
     *     offset?: int,
     *     limit?: int,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'purchase_spend_summary',
     *     livemode: bool,
     *     issuer: string,
     *     basis: 'ordered'|'received'|'paid',
     *     currency: 'MXN',
     *     monthly: list<array{month: string, value: float|int|null, known: float|int, missing_fx: int}>,
     *     current: array{from: string, to: string, entries: int, value: float|int|null, known: float|int, missing_fx: int},
     *     previous: array{from: string, to: string, entries: int, value: float|int|null, known: float|int, missing_fx: int},
     *     change: array{quantity_effect: float|int, price_effect: float|int, current_only: float|int, previous_only: float|int, net: float|int}|null,
     *     direct_in_category: array{product_count: int, supplier_count: int, current: array<string, mixed>, previous: array<string, mixed>}|null,
     *     category_count: int,
     *     product_count: int,
     *     supplier_count: int,
     *     categories: list<array{name: string, path: string|null, product_count: int, supplier_count: int, current: array<string, mixed>, previous: array<string, mixed>}>,
     *     products: list<array{product: string, description: string, category: string|null, quantity: float|int, previous_quantity: float|int, change: array<string, mixed>|null, unit: string|null, order_count: int, supplier_count: int, unit_price: float|int|null, previous_unit_price: float|int|null, current: array<string, mixed>, previous: array<string, mixed>}>,
     *     suppliers: list<array{supplier_order: string, tax_id: string, name: string|null, unit_price: float|int|null, previous_unit_price: float|int|null, current: array<string, mixed>, previous: array<string, mixed>}>,
     *     detail_period: 'current'|'previous',
     *     missing_fx_only: bool,
     *     entry_count: int,
     *     entries: list<array{order: string, number: string, order_status: string, day: string, kind: 'line'|'payment'|'advance'|'direct', warehouse: string, supplier: array<string, mixed>, product: string|null, description: string|null, category: string|null, quantity: float|int|null, unit: string|null, payment_method: string|null, currency: string, exchange_rate: float|int|null, original: float|int, amount_mxn: float|int|null}>,
     *     limit: int,
     *     offset: int,
     *     next_offset: int|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/get-purchase-spend-summary
     */
    public function spendSummary(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/purchase_orders/spend_summary', ['query' => $params], $options);
    }

    /**
     * Ver una orden de compra
     *
     * Una orden con sus líneas: lo pedido, lo que confirmó el proveedor, lo que llegó y lo que
     * facturó.
     *
     * GET /v1/purchase_orders/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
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
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/get-purchase-order
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/purchase_orders/' . rawurlencode($id), [], $options);
    }

    /**
     * Cambiar una orden de compra
     *
     * Guarda una nueva versión, aunque ya se haya enviado o recibido en parte: lo que no mande se
     * queda como está, y lines (si las manda) reemplaza todas sus líneas (cada producto conserva
     * su línea y lo que llegó de ella). Si ya llegó o se facturó algo, el proveedor, el almacén y
     * la moneda no cambian y ninguna línea baja de lo recibido. Si el total sube de lo aprobado o
     * un precio sube, vuelve a pedir aprobación. Una ya enviada pide change_reason si la empresa
     * lo exige, y el proveedor ve la versión anterior hasta reenviarla.
     *
     * POST /v1/purchase_orders/{id}
     *
     * @param string $id
     * @param array{
     *     supplier?: array{tax_id: string, name?: string|null, email?: string|null},
     *     warehouse?: string,
     *     expected_date?: string|null,
     *     note?: string|null,
     *     currency?: string,
     *     exchange_rate?: float|int|null,
     *     discount_percent?: float|int|null,
     *     discount_amount?: float|int|null,
     *     isr_withholding_rate?: float|int|null,
     *     iva_withholding_rate?: float|int|null,
     *     lines?: list<array{product: string, quantity: float|int, unit_price: float|int, iva_rate?: '0'|'0.16'|'0.08'|'exempt', discount_percent?: float|int|null, ieps_rate?: float|int|null, ieps_quota?: float|int|null, supplier_code?: string|null}>,
     *     change_reason?: string|null,
     *     metadata?: array<string, mixed>|null,
     * } $params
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
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/update-purchase-order
     */
    public function update(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/purchase_orders/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Pedir la aprobación
     *
     * La orden pasa a esperar aprobación (approval pending), con los pasos de Configurar compras ›
     * «Pasos de aprobación»: a quienes aprueban les llega el aviso. Una cerrada o cancelada: 400
     * inventory_refused.
     *
     * POST /v1/purchase_orders/{id}/request_approval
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
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/request-purchase-order-approval
     */
    public function requestApproval(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/purchase_orders/' . rawurlencode($id) . '/request_approval', ['idempotent' => true], $options);
    }

    /**
     * Aprobar una orden de compra
     *
     * Aprueba el paso que espera; con el último, approval queda approved y ya se puede enviar.
     * Como en la app, nadie aprueba una orden que hizo o cambió (tampoco la llave que la hizo), y
     * un paso que nombra personas lo aprueban ellas. Una que no espera aprobación: 400
     * inventory_refused.
     *
     * POST /v1/purchase_orders/{id}/approve
     *
     * @param string $id
     * @param array{note?: string|null} $params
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
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/approve-purchase-order
     */
    public function approve(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/purchase_orders/' . rawurlencode($id) . '/approve', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Rechazar una orden de compra
     *
     * La regresa a quien la hizo (approval rejected) con note, que es obligatoria. Para volver a
     * pedirla, cámbiela y pida la aprobación otra vez.
     *
     * POST /v1/purchase_orders/{id}/reject
     *
     * @param string $id
     * @param array{note?: string|null} $params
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
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/reject-purchase-order
     */
    public function reject(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/purchase_orders/' . rawurlencode($id) . '/reject', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Enviar una orden de compra
     *
     * Manda al proveedor un correo con su PDF y un enlace donde la confirma o propone cambios
     * (status sent). Por omisión, a su correo en la orden y a sus contactos que reciben órdenes.
     * Una que espera aprobación: 400 inventory_refused. En pruebas solo se envía a las personas de
     * su empresa.
     *
     * POST /v1/purchase_orders/{id}/send
     *
     * @param string $id
     * @param array{to?: list<string>, message?: string|null} $params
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
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/send-purchase-order
     */
    public function send(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/purchase_orders/' . rawurlencode($id) . '/send', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Cerrar una orden de compra
     *
     * Lo que falta ya no llegará: se cierra con lo recibido (status closed), o se cancela si no
     * llegó nada. Una sin nada pendiente: 400 inventory_refused.
     *
     * POST /v1/purchase_orders/{id}/close
     *
     * @param string $id
     * @param array{reason?: string|null, note?: string|null} $params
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
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/close-purchase-order
     */
    public function close(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/purchase_orders/' . rawurlencode($id) . '/close', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Cancelar una orden de compra
     *
     * Una a la que no ha llegado nada (status canceled). Si ya se envió, pide reason cuando la
     * empresa lo exige, y al proveedor se le avisa por correo según Configurar compras (con
     * «Preguntar cada vez», solo con notify_supplier). Si ya llegó algo: use close.
     *
     * POST /v1/purchase_orders/{id}/cancel
     *
     * @param string $id
     * @param array{reason?: string|null, note?: string|null, notify_supplier?: bool} $params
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
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/cancel-purchase-order
     */
    public function cancel(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/purchase_orders/' . rawurlencode($id) . '/cancel', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Reabrir una orden de compra
     *
     * Una cerrada o cancelada vuelve a esperar lo que le falta (sent o partially_received), o a
     * borrador si nunca se envió.
     *
     * POST /v1/purchase_orders/{id}/reopen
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
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/reopen-purchase-order
     */
    public function reopen(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/purchase_orders/' . rawurlencode($id) . '/reopen', ['idempotent' => true], $options);
    }

    /**
     * Aceptar los cambios del proveedor
     *
     * Lo que el proveedor propuso en su página (supplier_response changes: cantidades, fechas,
     * precios) se vuelve la orden.
     *
     * POST /v1/purchase_orders/{id}/accept_changes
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
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/accept-purchase-order-changes
     */
    public function acceptChanges(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/purchase_orders/' . rawurlencode($id) . '/accept_changes', ['idempotent' => true], $options);
    }

    /**
     * Comentar una orden de compra
     *
     * Un comentario para su equipo en el historial de la orden (el proveedor no lo ve).
     *
     * POST /v1/purchase_orders/{id}/comments
     *
     * @param string $id
     * @param array{text: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'purchase_order_history_entry',
     *     purchase_order: string,
     *     type: string,
     *     detail: string|null,
     *     reason: string|null,
     *     by: 'user'|'api'|null,
     *     created_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/comment-purchase-order
     */
    public function comment(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/purchase_orders/' . rawurlencode($id) . '/comments', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Ver el historial de una orden de compra
     *
     * Todo lo que pasó con la orden y sus comentarios, lo más reciente primero.
     *
     * GET /v1/purchase_orders/{id}/history
     *
     * @param string $id
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, object: 'purchase_order_history_entry', purchase_order: string, type: string, detail: string|null, reason: string|null, by: 'user'|'api'|null, created_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/list-purchase-order-history
     */
    public function history(string $id, array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/purchase_orders/' . rawurlencode($id) . '/history', $params, $options);
    }

    /**
     * Recibir una orden de compra
     *
     * Lo que llegó de cada línea, sin su factura: entra al almacén de la orden a su precio (y su
     * lote o series, si el producto los lleva), y la orden queda partially_received o received.
     * Cuando llegue la factura del proveedor con las descargas del SAT o el buzón, se liga sola y
     * se compara con la orden. Una que espera aprobación: 400 inventory_refused.
     *
     * POST /v1/purchase_orders/{id}/receive
     *
     * @param string $id
     * @param array{
     *     lines: list<array{line: string, quantity: float|int, lot?: string|null, expires_on?: string|null, serials?: list<string>}>,
     *     note?: string|null,
     * } $params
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
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/receive-purchase-order
     */
    public function receive(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/purchase_orders/' . rawurlencode($id) . '/receive', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Ver el plan de pagos de una orden
     *
     * En cuántas partes factura el proveedor la orden y cuándo se paga cada una, con lo facturado
     * de cada parte y los CFDI de la orden (y lo que les falta según el SAT). Sin plan, steps es
     * []. Necesita el permiso de costos (inventario:costos).
     *
     * GET /v1/purchase_orders/{id}/payment_plan
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'purchase_order_payment_plan',
     *     livemode: bool,
     *     purchase_order: string,
     *     currency: string,
     *     total: float|int,
     *     steps: list<array{label: string, share: 'percent'|'amount'|'rest', value: float|int|null, from: 'confirmation'|'delivery'|'date', offset: int, unit: 'days'|'months', date: string|null, invoice: 'advance'|'partial', amount: float|int, invoiced: float|int, status: 'pending'|'partial'|'invoiced', due_on: string|null, due_estimated: bool, before_delivery: bool, invoices: list<string>}>,
     *     invoiced: float|int,
     *     pending: float|int,
     *     over: float|int,
     *     advances_awaiting_application: list<array{uuid: string, total: float|int}>,
     *     invoices: list<array{object: 'purchase_order_invoice', purchase_order: string, uuid: string, type: 'advance'|'invoice'|'advance_application'|'credit_note', total: float|int, date: string, series_folio: string|null, payment_method: string|null, payment_form: string|null, source: 'receipt'|'portal'|'automatic'|'manual', related_advances: list<string>, notes: list<string>}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/get-purchase-order-payment-plan
     */
    public function getPaymentPlan(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/purchase_orders/' . rawurlencode($id) . '/payment_plan', [], $options);
    }

    /**
     * Poner el plan de pagos de una orden
     *
     * Reemplaza el plan de pagos de la orden: steps (deben sumar el total, o terminar con share
     * rest) o template (un plan listo o de la empresa). Un anticipo se paga antes de la entrega.
     * Queda en el historial; for_supplier lo deja como el plan de sus próximas órdenes con ese
     * proveedor.
     *
     * POST /v1/purchase_orders/{id}/payment_plan
     *
     * @param string $id
     * @param array{
     *     steps?: list<array{label: string, share: 'percent'|'amount'|'rest', value?: float|int, from: 'confirmation'|'delivery'|'date', offset?: int, unit?: 'days'|'months', date?: string, invoice?: 'advance'|'partial'}>,
     *     template?: string,
     *     for_supplier?: bool,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'purchase_order_payment_plan',
     *     livemode: bool,
     *     purchase_order: string,
     *     currency: string,
     *     total: float|int,
     *     steps: list<array{label: string, share: 'percent'|'amount'|'rest', value: float|int|null, from: 'confirmation'|'delivery'|'date', offset: int, unit: 'days'|'months', date: string|null, invoice: 'advance'|'partial', amount: float|int, invoiced: float|int, status: 'pending'|'partial'|'invoiced', due_on: string|null, due_estimated: bool, before_delivery: bool, invoices: list<string>}>,
     *     invoiced: float|int,
     *     pending: float|int,
     *     over: float|int,
     *     advances_awaiting_application: list<array{uuid: string, total: float|int}>,
     *     invoices: list<array{object: 'purchase_order_invoice', purchase_order: string, uuid: string, type: 'advance'|'invoice'|'advance_application'|'credit_note', total: float|int, date: string, series_folio: string|null, payment_method: string|null, payment_form: string|null, source: 'receipt'|'portal'|'automatic'|'manual', related_advances: list<string>, notes: list<string>}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/set-purchase-order-payment-plan
     */
    public function setPaymentPlan(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/purchase_orders/' . rawurlencode($id) . '/payment_plan', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Quitar el plan de pagos de una orden
     *
     * La orden se factura y se paga conforme llega (las fechas de pago del Portal de proveedores).
     *
     * DELETE /v1/purchase_orders/{id}/payment_plan
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'purchase_order_payment_plan',
     *     livemode: bool,
     *     purchase_order: string,
     *     currency: string,
     *     total: float|int,
     *     steps: list<array{label: string, share: 'percent'|'amount'|'rest', value: float|int|null, from: 'confirmation'|'delivery'|'date', offset: int, unit: 'days'|'months', date: string|null, invoice: 'advance'|'partial', amount: float|int, invoiced: float|int, status: 'pending'|'partial'|'invoiced', due_on: string|null, due_estimated: bool, before_delivery: bool, invoices: list<string>}>,
     *     invoiced: float|int,
     *     pending: float|int,
     *     over: float|int,
     *     advances_awaiting_application: list<array{uuid: string, total: float|int}>,
     *     invoices: list<array{object: 'purchase_order_invoice', purchase_order: string, uuid: string, type: 'advance'|'invoice'|'advance_application'|'credit_note', total: float|int, date: string, series_folio: string|null, payment_method: string|null, payment_form: string|null, source: 'receipt'|'portal'|'automatic'|'manual', related_advances: list<string>, notes: list<string>}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/delete-purchase-order-payment-plan
     */
    public function deletePaymentPlan(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/purchase_orders/' . rawurlencode($id) . '/payment_plan', [], $options);
    }

    /**
     * Listar los CFDI de una orden
     *
     * Las facturas recibidas de la orden: las de sus recepciones, las del Portal de proveedores,
     * las que encontró Fiscalisto (anticipos, aplicaciones, servicios con el folio de la orden) y
     * las vinculadas a mano, con sus notas de crédito y aplicaciones.
     *
     * GET /v1/purchase_orders/{id}/invoices
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{object: 'purchase_order_invoice', purchase_order: string, uuid: string, type: 'advance'|'invoice'|'advance_application'|'credit_note', total: float|int, date: string, series_folio: string|null, payment_method: string|null, payment_form: string|null, source: 'receipt'|'portal'|'automatic'|'manual', related_advances: list<string>, notes: list<string>}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/list-purchase-order-invoices
     */
    public function listInvoices(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/purchase_orders/' . rawurlencode($id) . '/invoices', [], $options);
    }

    /**
     * Vincular una factura a una orden
     *
     * Como «Vincular factura»: una factura recibida del proveedor de la orden a su RFC que no
     * llegó por su recepción ni por el portal (un CFDI de anticipo, una aplicación, la de un
     * servicio). Una que ya es de otra orden, 400 inventory_refused. Contesta los CFDI de la
     * orden.
     *
     * POST /v1/purchase_orders/{id}/invoices
     *
     * @param string $id
     * @param array{uuid: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{object: 'purchase_order_invoice', purchase_order: string, uuid: string, type: 'advance'|'invoice'|'advance_application'|'credit_note', total: float|int, date: string, series_folio: string|null, payment_method: string|null, payment_form: string|null, source: 'receipt'|'portal'|'automatic'|'manual', related_advances: list<string>, notes: list<string>}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/link-purchase-order-invoice
     */
    public function linkInvoice(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/purchase_orders/' . rawurlencode($id) . '/invoices', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Desvincular una factura de una orden
     *
     * Solo las vinculadas (a mano o por Fiscalisto): las de una recepción o del portal se quitan
     * desde ahí (400 inventory_refused). Contesta los CFDI de la orden.
     *
     * DELETE /v1/purchase_orders/{id}/invoices/{uuid}
     *
     * @param string $id
     * @param string $uuid
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{object: 'purchase_order_invoice', purchase_order: string, uuid: string, type: 'advance'|'invoice'|'advance_application'|'credit_note', total: float|int, date: string, series_folio: string|null, payment_method: string|null, payment_form: string|null, source: 'receipt'|'portal'|'automatic'|'manual', related_advances: list<string>, notes: list<string>}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/unlink-purchase-order-invoice
     */
    public function unlinkInvoice(string $id, string $uuid, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/purchase_orders/' . rawurlencode($id) . '/invoices/' . rawurlencode($uuid), [], $options);
    }

    /**
     * Listar las facturas que se pueden vincular
     *
     * Las facturas recibidas del proveedor de la orden (I o E, desde 90 días antes de la orden)
     * que aún no son suyas; other_purchase_order dice si ya son de otra.
     *
     * GET /v1/purchase_orders/{id}/linkable_invoices
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{object: 'purchase_order_linkable_invoice', uuid: string, type: 'advance'|'invoice'|'advance_application'|'credit_note'|null, total: float|int, date: string, series_folio: string|null, other_purchase_order: string|null}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/list-purchase-order-linkable-invoices
     */
    public function listLinkableInvoices(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/purchase_orders/' . rawurlencode($id) . '/linkable_invoices', [], $options);
    }

    /**
     * Listar las diferencias con el proveedor
     *
     * Las diferencias abiertas de las facturas del proveedor con la orden (precio, cantidad, no
     * recibido…): se retienen de su pago. Se resuelven en la factura: POST
     * /v1/supplier_invoices/{id}/accept_differences, o con su nota de crédito.
     *
     * GET /v1/purchase_orders/{id}/differences
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{object: 'purchase_order_difference', purchase_order: string, supplier_invoice: string, uuid: string, line: int, description: string|null, kinds: list<'price'|'qty'|'not_received'|'not_ordered'|'tax'|'total'|'anticipo'>, text: string, invoiced_price: float|int, agreed_price: float|int|null, amount: float|int, amount_with_tax: float|int, currency: string, claimed_at: string|null}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/list-purchase-order-differences
     */
    public function listDifferences(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/purchase_orders/' . rawurlencode($id) . '/differences', [], $options);
    }

    /**
     * Ver a qué proyectos va una orden
     *
     * El proyecto de la orden, las partes de sus líneas que van a otros, y cuánto de ella es de
     * cada uno.
     *
     * GET /v1/purchase_orders/{id}/projects
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'purchase_order_projects',
     *     purchase_order: string,
     *     project: string|null,
     *     lines: list<array{line: string, project: string, quantity: float|int|null}>,
     *     projects: list<array{project: string, name: string, amount: float|int|null}>,
     *     unassigned: float|int|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/get-purchase-order-projects
     */
    public function getProjects(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/purchase_orders/' . rawurlencode($id) . '/projects', [], $options);
    }

    /**
     * Repartir una orden entre proyectos
     *
     * Reemplaza el reparto: project para toda la orden (o lo que lines no reparta; null ninguno) y
     * lines para partes de líneas, cada una con su cantidad o lo que quede.
     *
     * POST /v1/purchase_orders/{id}/projects
     *
     * @param string $id
     * @param array{
     *     project?: string|null,
     *     lines?: list<array{line: string, project: string, quantity?: float|int|null}>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'purchase_order_projects',
     *     purchase_order: string,
     *     project: string|null,
     *     lines: list<array{line: string, project: string, quantity: float|int|null}>,
     *     projects: list<array{project: string, name: string, amount: float|int|null}>,
     *     unassigned: float|int|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/set-purchase-order-projects
     */
    public function setProjects(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/purchase_orders/' . rawurlencode($id) . '/projects', ['body' => $params, 'idempotent' => true], $options);
    }
}
