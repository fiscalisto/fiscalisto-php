<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Órdenes de compra: $fiscalisto->directPurchases.
 */
final class DirectPurchases
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Registrar una compra
     *
     * Algo ya comprado y pagado (el mercado, una tienda, una nota a mano): una orden que nunca se
     * envía (direct true), que llega completa ahora al precio pagado. Con no_invoice false espera
     * su factura y se liga sola cuando llega; con true no es deducible y queda cerrada.
     *
     * POST /v1/direct_purchases
     *
     * @param array{
     *     issuer?: string,
     *     warehouse?: string,
     *     seller: array{name: string, tax_id?: string|null},
     *     paid_on: string,
     *     payment_form: string,
     *     no_invoice: bool,
     *     note?: string|null,
     *     lines: list<array{product: string, quantity: float|int, unit_price: float|int, iva_rate?: '0'|'0.16'|'0.08'|'exempt', discount_percent?: float|int|null, ieps_rate?: float|int|null, ieps_quota?: float|int|null, supplier_code?: string|null, lot?: string|null, expires_on?: string|null, serials?: list<string>}>,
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
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/create-direct-purchase
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/direct_purchases', ['body' => $params, 'idempotent' => true], $options);
    }
}
