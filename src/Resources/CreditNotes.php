<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Pagos y notas de crédito: $fiscalisto->creditNotes.
 */
final class CreditNotes
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Timbrar una nota de crédito
     *
     * Un egreso (tipo E) relacionado 01 (o 03, devolución) a una factura, con su IVA y
     * retenciones. Mande amount (antes de impuestos, repartido entre toda la factura), total (con
     * impuestos) o items (las unidades o el descuento de ciertos conceptos). Nunca acredita más de
     * lo que queda de la factura ni de cada concepto. Los importes de amount, total e
     * items[].amount se redondean a la moneda de la factura. Las diferencias de 0.000001 o más se
     * informan en warnings.
     *
     * POST /v1/credit_notes
     *
     * @param array{
     *     issuer?: string,
     *     invoice: string,
     *     amount?: float|int,
     *     total?: float|int,
     *     items?: list<array{item: int, quantity?: float|int, amount?: float|int}>,
     *     description?: string,
     *     payment_form: string,
     *     relationship?: '01'|'03',
     *     series?: string,
     *     folio?: int|string,
     *     continue_sequence?: bool,
     *     send_email?: bool,
     *     email?: string,
     *     email_cc?: string|null,
     *     metadata?: array<string, mixed>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'invoice',
     *     issuer: string,
     *     branch: string|null,
     *     cost_center: string|null,
     *     type: 'I'|'E'|'P'|'T'|'N',
     *     status: 'draft'|'processing'|'pending'|'valid'|'rejected'|'canceled',
     *     uuid: string|null,
     *     series: string|null,
     *     folio: string|null,
     *     date: string|null,
     *     customer: array{tax_id: string|null, legal_name: string|null, tax_system?: string, zip?: string, foreign?: array<string, mixed>},
     *     use: string|null,
     *     payment_form: string|null,
     *     payment_method: string|null,
     *     payment_terms: string|null,
     *     notes: string|null,
     *     payment_reference: string|null,
     *     currency: string,
     *     exchange_rate: float|int|null,
     *     items: list<array<string, mixed>>,
     *     subtotal: float|int|null,
     *     discount: float|int|null,
     *     taxes: array{iva: float|int|null, ieps: float|null, iva_withheld: float|null, isr_withheld: float|null, local_transferred: float|null, local_withheld: float|null}|null,
     *     total: float|int|null,
     *     payment_status: 'paid'|'partial'|'unpaid'|null,
     *     amount_due: float|int|null,
     *     amount_paid: float|int|null,
     *     paid_on: string|null,
     *     due_date: string|null,
     *     related: array<string, mixed>|null,
     *     payment?: array{date: string|null, payment_form: string|null, currency: string, exchange_rate: float|int|null, amount: float|int, operation_number: string|null, documents: list<array<string, mixed>>}|null,
     *     payroll?: array{type: 'O'|'E', calculation: 'fiscalisto'|'external', periodicity: string, period: array<string, mixed>, days: float|int, references: array<string, mixed>|null, employer: array<string, mixed>, employee: array<string, mixed>, perceptions: list<array<string, mixed>>, deductions: list<array<string, mixed>>, other_payments: list<array<string, mixed>>, separation?: array<string, mixed>, retirement?: array<string, mixed>, disabilities?: list<array<string, mixed>>, imss_days?: array<string, mixed>, totals: array<string, mixed>},
     *     global?: array<string, mixed>,
     *     cancellation: array{status: string|null, motive: string|null, substitution: string|null, canceled_at: string|null, next_attempt_at: string|null, error: string|null}|null,
     *     email: array{to: string|null, cc: string|null, sent_at: string|null, status: 'sent'|'delayed'|'delivered'|'opened'|'bounced'|'complained', recipients: list<array<string, mixed>>}|null,
     *     error: array{message: string, sat_code: string|null, raw: string}|null,
     *     processing_reason?: string,
     *     recurring_invoice: string|null,
     *     tickets: list<string>,
     *     origin: array{type: 'app'|'api'|'assistant'|'point_of_sale'|'autofactura'|'invoice_link'|'quote'|'recurring_invoice'|'global_invoice', name: string|null}|null,
     *     created_at: string|null,
     *     metadata: array<string, mixed>,
     *     draft?: array{updated_at: string|null, awaiting_approval: bool, stamping: bool, scheduled_at: string|null, currency_pending: bool, schedule_failed: bool, send_email: bool, email_cc: string|null},
     *     warnings?: list<string>,
     *     email_pending?: true,
     *     email_error?: string,
     *     substitutes?: array{invoice: string, canceled: bool, cancel_error?: string, cancellation: array<string, mixed>|null},
     *     advance_application?: array{advance: string|null, advance_uuid: string, applied?: array<string, mixed>, applied_in_invoice?: array<string, mixed>, remaining?: float|int, status: 'done'|'credit_note_pending', credit_note: string|null, credit_note_error?: string, method: 'egreso'|'remanente', additional_advances?: list<array<string, mixed>>, discount_adjustments?: list<array<string, mixed>>},
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/pagos-y-notas-de-credito/create-credit-note
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/credit_notes', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Revisar una nota de crédito sin timbrar
     *
     * El mismo cuerpo y las mismas revisiones que POST /v1/credit_notes, sin timbrar: los
     * conceptos, los impuestos y el total de la nota, y el XML sin sellar. No pide Idempotency-Key
     * y sirve con una llave de solo lectura. Los importes de amount, total e items[].amount se
     * redondean a la moneda de la factura. Las diferencias de 0.000001 o más se informan en
     * warnings.
     *
     * POST /v1/credit_notes/preview
     *
     * @param array{
     *     issuer?: string,
     *     invoice: string,
     *     amount?: float|int,
     *     total?: float|int,
     *     items?: list<array{item: int, quantity?: float|int, amount?: float|int}>,
     *     description?: string,
     *     payment_form: string,
     *     relationship?: '01'|'03',
     *     series?: string,
     *     folio?: int|string,
     *     continue_sequence?: bool,
     *     send_email?: bool,
     *     email?: string,
     *     email_cc?: string|null,
     *     metadata?: array<string, mixed>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'invoice_preview',
     *     livemode: bool,
     *     issuer: string,
     *     branch: string|null,
     *     type: 'I'|'E'|'T',
     *     series: string|null,
     *     folio: string|null,
     *     date: string|null,
     *     customer: array{tax_id: string|null, legal_name: string|null, tax_system?: string, zip?: string, foreign?: array<string, mixed>},
     *     use: string|null,
     *     payment_form: string|null,
     *     payment_method: string|null,
     *     currency: string,
     *     exchange_rate: float|int|null,
     *     items: list<array<string, mixed>>,
     *     subtotal: float|int|null,
     *     discount: float|int|null,
     *     taxes: array{iva: float|int|null, ieps: float|null, iva_withheld: float|null, isr_withheld: float|null, local_transferred: float|null, local_withheld: float|null}|null,
     *     total: float|int,
     *     warnings: list<array{code: string, message: string}>,
     *     unsigned_xml: string,
     *     advance_application?: array{advance: string|null, advance_uuid: string, applied: array<string, mixed>, applied_in_invoice: array<string, mixed>, remaining: float|int, method: 'egreso'|'remanente', amount_due: float|int, additional_advances?: list<array<string, mixed>>, discount_adjustments?: list<array<string, mixed>>},
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/pagos-y-notas-de-credito/preview-credit-note
     */
    public function preview(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/credit_notes/preview', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Ver la devolución de una nota en el inventario
     *
     * Lo que una nota relacionada 03 regresa: cada producto con existencias, cuántas unidades dice
     * la nota y cuántas ya entraron al almacén. Es Compras y gastos › Por recibir de la app. Una
     * nota sin nada por regresar: 400 inventory_refused.
     *
     * GET /v1/credit_notes/{id}/restock
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'restock',
     *     livemode: bool,
     *     credit_note: string,
     *     warehouse: string|null,
     *     status: 'pending'|'partially_received'|'received'|'canceled'|'closed',
     *     items: list<array{line: int, product: string|null, description: string|null, quantity: float|int, quantity_received: float|int}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/pagos-y-notas-de-credito/get-credit-note-restock
     */
    public function getRestock(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/credit_notes/' . rawurlencode($id) . '/restock', [], $options);
    }

    /**
     * Regresar al inventario lo devuelto
     *
     * La nota no mueve las existencias: esta ruta confirma lo que de verdad regresó y lo mete al
     * almacén, al costo con que salió. Sin items entra todo lo que falta, y repetirla así no lo
     * mete dos veces. Nunca entra más de lo que dice la nota.
     *
     * POST /v1/credit_notes/{id}/restock
     *
     * @param string $id
     * @param array{
     *     warehouse?: string,
     *     items?: list<array{line: int, quantity?: float|int, lot?: string, expires_on?: string, serials?: list<string>}>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'restock',
     *     livemode: bool,
     *     credit_note: string,
     *     warehouse: string|null,
     *     status: 'pending'|'partially_received'|'received'|'canceled'|'closed',
     *     items: list<array{line: int, product: string|null, description: string|null, quantity: float|int, quantity_received: float|int}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/pagos-y-notas-de-credito/restock-credit-note
     */
    public function restock(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/credit_notes/' . rawurlencode($id) . '/restock', ['body' => $params, 'idempotent' => true], $options);
    }
}
