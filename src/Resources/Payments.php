<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Pagos y notas de crédito: $fiscalisto->payments.
 */
final class Payments
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Timbrar un complemento de pago
     *
     * El recibo de pago (CFDI tipo P, Pagos 2.0) de facturas PPD: parcialidad, saldo anterior e
     * insoluto e impuestos de cada una los calcula Fiscalisto. Con replaces sustituye un
     * complemento con error.
     *
     * POST /v1/payments
     *
     * @param array{
     *     issuer?: string,
     *     date?: string,
     *     payment_form: string,
     *     operation_number?: string|null,
     *     currency?: string,
     *     exchange_rate?: float|int|null,
     *     series?: string,
     *     folio?: int|string,
     *     continue_sequence?: bool,
     *     replaces?: string,
     *     documents: list<array{invoice: string, amount: float|int, received?: float|int|null}>,
     *     send_email?: bool,
     *     email?: string,
     *     email_cc?: string|null,
     *     metadata?: array<string, mixed>,
     *     bank_transaction?: string,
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
     * @see https://fiscalisto.com/docs/api/referencia/pagos-y-notas-de-credito/create-payment
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/payments', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Revisar un complemento de pago sin timbrar
     *
     * El mismo cuerpo y las mismas revisiones que POST /v1/payments, sin timbrar: la parcialidad,
     * los saldos y los impuestos de cada factura. No pide Idempotency-Key y sirve con una llave de
     * solo lectura.
     *
     * POST /v1/payments/preview
     *
     * @param array{
     *     issuer?: string,
     *     date?: string,
     *     payment_form: string,
     *     operation_number?: string|null,
     *     currency?: string,
     *     exchange_rate?: float|int|null,
     *     series?: string,
     *     folio?: int|string,
     *     continue_sequence?: bool,
     *     replaces?: string,
     *     documents: list<array{invoice: string, amount: float|int, received?: float|int|null}>,
     *     send_email?: bool,
     *     email?: string,
     *     email_cc?: string|null,
     *     metadata?: array<string, mixed>,
     *     bank_transaction?: string,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'payment_preview',
     *     livemode: bool,
     *     issuer: string,
     *     branch: string|null,
     *     customer: array{tax_id: string, legal_name: string, tax_system: string|null, zip: string|null},
     *     date: string,
     *     payment_form: string,
     *     currency: string,
     *     exchange_rate: float|int|null,
     *     amount: float|int,
     *     operation_number: string|null,
     *     replaces: string|null,
     *     documents: list<array{uuid: string, series: string|null, folio: string|null, currency: string, partiality: int, previous_balance: float|int, amount: float|int, remaining: float|int, equivalence: float|int, taxes: list<array<string, mixed>>}>,
     *     warnings: list<string>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/pagos-y-notas-de-credito/preview-payment
     */
    public function preview(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/payments/preview', ['body' => $params, 'idempotent' => true], $options);
    }
}
