<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Descargas del SAT: $fiscalisto->satInvoices.
 */
final class SatInvoices
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Listar facturas del SAT
     *
     * Las facturas que trajeron sus descargas (y las demás que Fiscalisto tenga del emisor), de la
     * más reciente a la más antigua por fecha.
     *
     * GET /v1/sat_invoices
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     direction?: 'received'|'issued',
     *     uuid?: string,
     *     series?: string,
     *     folio?: string,
     *     type?: 'I'|'E'|'P'|'T'|'N',
     *     counterparty_tax_id?: string,
     *     counterparty_search?: string,
     *     currency?: string,
     *     exchange_rate?: 'missing',
     *     payment_method?: 'PUE'|'PPD',
     *     'total[gte]'?: float|int,
     *     'total[lte]'?: float|int,
     *     'date[gte]'?: string,
     *     'date[gt]'?: string,
     *     'date[lte]'?: string,
     *     'date[lt]'?: string,
     *     only_outstanding?: bool,
     *     cost_center?: string,
     *     tag?: string,
     *     cash_confirmation?: 'pending'|'confirmed',
     *     'cash_confirmed_at[gte]'?: string,
     *     'cash_confirmed_at[gt]'?: string,
     *     'cash_confirmed_at[lte]'?: string,
     *     'cash_confirmed_at[lt]'?: string,
     *     'downloaded_at[gte]'?: string,
     *     'downloaded_at[gt]'?: string,
     *     'downloaded_at[lte]'?: string,
     *     'downloaded_at[lt]'?: string,
     *     date_gte?: string,
     *     date_lte?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'sat_invoice', issuer: string, uuid: string, direction: 'received'|'issued', type: 'I'|'E'|'P'|'T'|'N'|null, date: string, series: string|null, folio: string|null, issued_by: array<string, mixed>, issued_to: array<string, mixed>, currency: string|null, exchange_rate: float|int|null, payment_method: string|null, payment_form: string|null, use: string|null, subtotal: float|int|null, total: float|int|null, taxes: array<string, mixed>, sat_status: 'active'|'canceled'|null, cancellation: array<string, mixed>|null, paid_otherwise: array<string, mixed>|null, uncollectible: bool, cash_confirmation: 'pending'|'confirmed'|null, cash_confirmed_at: string|null, cost_center: string|null, account: string|null, category: string|null, tags: list<array<string, mixed>>, findings: list<array<string, mixed>>, sat_download: string|null, downloaded_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/list-sat-invoices
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/sat_invoices', $params, $options);
    }

    /**
     * Resumir facturas del SAT
     *
     * Suma importes en pesos o cuenta los CFDI guardados de un emisor sin recorrer las páginas de
     * la lista, pedir otra descarga ni consultar a la IA. La llave necesita lectura de
     * sat_downloads. En un RFC de su empresa, quien la creó necesita recibidas:ver o emitidas:ver
     * según la dirección. El resultado general incluye todas las coincidencias aunque se limite el
     * desglose.
     *
     * GET /v1/sat_invoices/summary
     *
     * @param array{
     *     issuer: string,
     *     direction?: 'received'|'issued',
     *     metric?: 'total'|'subtotal'|'iva'|'iva_withheld'|'isr_withheld'|'outstanding_balance'|'count',
     *     group_by?: 'month'|'year'|'counterparty'|'category'|'type'|'payment_form'|'none',
     *     type?: 'I'|'E'|'P'|'T'|'N',
     *     counterparty_tax_id?: string,
     *     counterparty_search?: string,
     *     currency?: string,
     *     exchange_rate?: 'missing',
     *     payment_method?: 'PUE'|'PPD',
     *     'total[gte]'?: float|int,
     *     'total[lte]'?: float|int,
     *     'date[gte]'?: string,
     *     'date[lte]'?: string,
     *     category?: 'Renta y arrendamiento'|'Servicios profesionales'|'Nómina y personal'|'Transporte y fletes'|'Combustible'|'Viáticos y viajes'|'Alimentos y representación'|'Telecomunicaciones e internet'|'Energía y agua'|'Software y suscripciones'|'Equipo de cómputo'|'Papelería y oficina'|'Mantenimiento y reparaciones'|'Publicidad y marketing'|'Seguros y fianzas'|'Comisiones bancarias y financieras'|'Impuestos y derechos'|'Compras de mercancía e inventario'|'Materias primas y producción'|'Activo fijo y mobiliario'|'Vehículos'|'Capacitación'|'Donativos'|'Otros gastos',
     *     concept_search?: string,
     *     only_outstanding?: bool,
     *     include_canceled?: bool,
     *     limit?: int,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'sat_invoice_summary',
     *     livemode: bool,
     *     issuer: string,
     *     direction: 'received'|'issued',
     *     metric: 'total'|'subtotal'|'iva'|'iva_withheld'|'isr_withheld'|'outstanding_balance'|'count',
     *     group_by: 'month'|'year'|'counterparty'|'category'|'type'|'payment_form'|'none',
     *     currency: 'MXN'|null,
     *     invoice_count: int,
     *     value: float|int|null,
     *     known_value: float|int|null,
     *     missing_exchange_rate_count: int,
     *     example_missing_exchange_rate_invoice: string|null,
     *     group_count: int,
     *     truncated: bool,
     *     groups: list<array{key: string, name: string|null, tax_id: string|null, invoice_count: int, value: float|int|null, known_value: float|int|null, missing_exchange_rate_count: int, example_missing_exchange_rate_invoice: string|null}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/get-sat-invoice-summary
     */
    public function summary(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/sat_invoices/summary', ['query' => $params], $options);
    }

    /**
     * Comparar gastos de un emisor
     *
     * El mismo cálculo de Resumen de gastos, en pesos y sin impuestos. Resta las notas de crédito
     * y separa los movimientos de fondos. Cada periodo indica si faltan tipos de cambio.
     *
     * GET /v1/sat_invoices/expense_summary
     *
     * @param array{issuer: string, year?: int} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'expense_summary',
     *     livemode: bool,
     *     issuer: string,
     *     currency: 'MXN',
     *     current: array{from: string, through: string, value: float|int|null, known_value: float|int, missing_exchange_rate_count: int, example_missing_exchange_rate_invoice: string|null},
     *     previous: array{from: string, through: string, value: float|int|null, known_value: float|int, missing_exchange_rate_count: int, example_missing_exchange_rate_invoice: string|null},
     *     excluded_transfers: array{invoice_count: int, credit_note_count: int, value: float|int|null, known_value: float|int, missing_exchange_rate_count: int, example_missing_exchange_rate_invoice: string|null},
     *     categories: list<array{name: string, known_value: float|int}>,
     *     monthly_totals: list<array{month: string, value: float|int|null, known_value: float|int, missing_exchange_rate_count: int, example_missing_exchange_rate_invoice: string|null}>,
     *     by_month: list<array{month: string, category: string, known_value: float|int}>,
     *     supplier_count: int,
     *     suppliers: list<array{tax_id: string, name: string|null, known_value: float|int, previous_known_value: float|int, invoice_count: int}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/get-expense-summary
     */
    public function expenseSummary(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/sat_invoices/expense_summary', ['query' => $params], $options);
    }

    /**
     * Consultar gastos para revisar
     *
     * Los avisos de Resumen de gastos › Para revisar de un emisor, con los montos que configuró la
     * empresa. Incluye abiertos y revisados. Consultarlos no cambia su estado.
     *
     * GET /v1/sat_invoices/expense_review
     *
     * @param array{
     *     issuer: string,
     *     year?: int,
     *     months?: 3|6|12,
     *     status?: 'open'|'reviewed',
     *     limit?: int,
     *     starting_after?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'expense_review',
     *     livemode: bool,
     *     issuer: string,
     *     months: int,
     *     from: string,
     *     through: string,
     *     currency: 'MXN',
     *     missing_fx: int,
     *     thresholds: array{new_supplier_amount: float|int|null, spike_amount: float|int|null, spike_multiplier: float|int|null, price_increase_percent: float|int|null, waiting_for: list<'new_supplier'|'spike'>},
     *     items: list<array{key: string, kind: 'new_supplier'|'category_spike'|'supplier_spike'|'price_increase'|'service_charge_increase', month: string, title: string, detail: string, supplier_tax_id: string|null, amount: float|int, sat_invoice: string|null, status: 'open'|'reviewed', reviewed_at: string|null}>,
     *     has_more: bool,
     *     next_cursor: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/get-expense-review
     */
    public function expenseReview(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/sat_invoices/expense_review', ['query' => $params], $options);
    }

    /**
     * Ver una factura del SAT
     *
     * Un CFDI que trajo una descarga del SAT, con sus importes y su estado ante el SAT.
     *
     * GET /v1/sat_invoices/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'sat_invoice',
     *     issuer: string,
     *     uuid: string,
     *     direction: 'received'|'issued',
     *     type: 'I'|'E'|'P'|'T'|'N'|null,
     *     date: string,
     *     series: string|null,
     *     folio: string|null,
     *     issued_by: array{tax_id: string, legal_name: string|null},
     *     issued_to: array{tax_id: string, legal_name: string|null},
     *     currency: string|null,
     *     exchange_rate: float|int|null,
     *     payment_method: string|null,
     *     payment_form: string|null,
     *     use: string|null,
     *     subtotal: float|int|null,
     *     total: float|int|null,
     *     taxes: array{iva: float|int, ieps: float|int, iva_withheld: float|int, isr_withheld: float|int, ieps_withheld: float|int, local_transferred: float|int, local_withheld: float|int},
     *     sat_status: 'active'|'canceled'|null,
     *     cancellation: array{status: 'processing'|'pending'|'rejected'|'expired'|'failed', motive: string|null, substitution: string|null, error: string|null, requested_at: string|null}|null,
     *     paid_otherwise: array{without_complement: bool, paid_on: string|null, payment_form: string|null, money_source: 'petty_cash'|'reimbursement'|'bank'|'other'|null, by_rule: bool}|null,
     *     uncollectible: bool,
     *     cash_confirmation: 'pending'|'confirmed'|null,
     *     cash_confirmed_at: string|null,
     *     cost_center: string|null,
     *     account: string|null,
     *     category: string|null,
     *     tags: list<array{id: string, name: string, color: string, automatic: bool}>,
     *     findings: list<array{code: string, reviewed_at: string|null}>,
     *     sat_download: string|null,
     *     downloaded_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/get-sat-invoice
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/sat_invoices/' . rawurlencode($id), [], $options);
    }

    /**
     * Actualizar una factura del SAT
     *
     * Lo que se puede cambiar de un CFDI del SAT sin tocarlo: su centro de costo (cost_center, o
     * null para quitárselo), para ver sus gastos por obra, proyecto o área, y sus etiquetas (tags,
     * exactamente las que manda: ids tag_… o nombres; un nombre nuevo crea la etiqueta). También
     * la cuenta en que se registra (account) y, en una recibida, su categoría de gasto (category).
     *
     * POST /v1/sat_invoices/{id}
     *
     * @param string $id
     * @param array{
     *     cost_center?: string|null,
     *     tags?: list<string>,
     *     account?: string|null,
     *     category?: 'Renta y arrendamiento'|'Servicios profesionales'|'Nómina y personal'|'Transporte y fletes'|'Combustible'|'Viáticos y viajes'|'Alimentos y representación'|'Telecomunicaciones e internet'|'Energía y agua'|'Software y suscripciones'|'Equipo de cómputo'|'Papelería y oficina'|'Mantenimiento y reparaciones'|'Publicidad y marketing'|'Seguros y fianzas'|'Comisiones bancarias y financieras'|'Impuestos y derechos'|'Compras de mercancía e inventario'|'Materias primas y producción'|'Activo fijo y mobiliario'|'Vehículos'|'Capacitación'|'Donativos'|'Otros gastos',
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'sat_invoice',
     *     issuer: string,
     *     uuid: string,
     *     direction: 'received'|'issued',
     *     type: 'I'|'E'|'P'|'T'|'N'|null,
     *     date: string,
     *     series: string|null,
     *     folio: string|null,
     *     issued_by: array{tax_id: string, legal_name: string|null},
     *     issued_to: array{tax_id: string, legal_name: string|null},
     *     currency: string|null,
     *     exchange_rate: float|int|null,
     *     payment_method: string|null,
     *     payment_form: string|null,
     *     use: string|null,
     *     subtotal: float|int|null,
     *     total: float|int|null,
     *     taxes: array{iva: float|int, ieps: float|int, iva_withheld: float|int, isr_withheld: float|int, ieps_withheld: float|int, local_transferred: float|int, local_withheld: float|int},
     *     sat_status: 'active'|'canceled'|null,
     *     cancellation: array{status: 'processing'|'pending'|'rejected'|'expired'|'failed', motive: string|null, substitution: string|null, error: string|null, requested_at: string|null}|null,
     *     paid_otherwise: array{without_complement: bool, paid_on: string|null, payment_form: string|null, money_source: 'petty_cash'|'reimbursement'|'bank'|'other'|null, by_rule: bool}|null,
     *     uncollectible: bool,
     *     cash_confirmation: 'pending'|'confirmed'|null,
     *     cash_confirmed_at: string|null,
     *     cost_center: string|null,
     *     account: string|null,
     *     category: string|null,
     *     tags: list<array{id: string, name: string, color: string, automatic: bool}>,
     *     findings: list<array{code: string, reviewed_at: string|null}>,
     *     sat_download: string|null,
     *     downloaded_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/update-sat-invoice
     */
    public function update(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/sat_invoices/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Consultar las parcialidades de una factura
     *
     * Un renglón por pago aplicado a esta factura emitida o recibida (sat_…), del más antiguo al
     * más reciente. Incluye los complementos importados y los cancelados. No incluye notas de
     * crédito ni pagos sin complemento.
     *
     * GET /v1/sat_invoices/{id}/payments
     *
     * @param string $id
     * @param array{limit?: int, starting_after?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'sat_invoice_payment', issuer: string, invoice: string, receipt: string, uuid: string, series: string|null, folio: string|null, paid_at: string, payment_form: string|null, installment: float|int|null, currency: string|null, previous_balance: float|int|null, amount_paid: float|int|null, balance_after: float|int|null, payment_currency: string|null, equivalence: float|int|null, sat_status: 'active'|'canceled'|null, cancellation_pending: bool}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/list-sat-invoice-payments
     */
    public function payments(string $id, array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/sat_invoices/' . rawurlencode($id) . '/payments', $params, $options);
    }

    /**
     * Marcar como pagada una factura PPD
     *
     * Una factura PPD que ya se pagó y nunca tuvo complemento de pago. Emitida: la que su cliente
     * le pagó hace años sin que usted emitiera el complemento; sale de Por cobrar. Recibida: la
     * que la empresa pagó (en efectivo, de caja chica, con un reembolso…) y cuyo proveedor no lo
     * emitió; sale de Por pagar. Queda como pagada sin complemento, con cuándo y cómo se pagó. El
     * SAT la sigue viendo sin pagar: hasta que haya complemento, el IVA de una recibida no se
     * acredita, ni el gasto se deduce si es de los que se deducen al pagarse. En una PUE recibida,
     * que ya está pagada, solo anota de dónde salió el dinero (money_source). Lo marcado se ve en
     * paid_otherwise.
     *
     * POST /v1/sat_invoices/{id}/mark_paid
     *
     * @param string $id
     * @param array{
     *     paid_on?: string,
     *     payment_form?: '12'|'13'|'14'|'15'|'17'|'23'|'24'|'25'|'26'|'27'|'28'|'29'|'30'|'31'|'01'|'02'|'03'|'04'|'05'|'06'|'08',
     *     money_source?: 'petty_cash'|'reimbursement'|'bank'|'other',
     *     note?: string,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'sat_invoice',
     *     issuer: string,
     *     uuid: string,
     *     direction: 'received'|'issued',
     *     type: 'I'|'E'|'P'|'T'|'N'|null,
     *     date: string,
     *     series: string|null,
     *     folio: string|null,
     *     issued_by: array{tax_id: string, legal_name: string|null},
     *     issued_to: array{tax_id: string, legal_name: string|null},
     *     currency: string|null,
     *     exchange_rate: float|int|null,
     *     payment_method: string|null,
     *     payment_form: string|null,
     *     use: string|null,
     *     subtotal: float|int|null,
     *     total: float|int|null,
     *     taxes: array{iva: float|int, ieps: float|int, iva_withheld: float|int, isr_withheld: float|int, ieps_withheld: float|int, local_transferred: float|int, local_withheld: float|int},
     *     sat_status: 'active'|'canceled'|null,
     *     cancellation: array{status: 'processing'|'pending'|'rejected'|'expired'|'failed', motive: string|null, substitution: string|null, error: string|null, requested_at: string|null}|null,
     *     paid_otherwise: array{without_complement: bool, paid_on: string|null, payment_form: string|null, money_source: 'petty_cash'|'reimbursement'|'bank'|'other'|null, by_rule: bool}|null,
     *     uncollectible: bool,
     *     cash_confirmation: 'pending'|'confirmed'|null,
     *     cash_confirmed_at: string|null,
     *     cost_center: string|null,
     *     account: string|null,
     *     category: string|null,
     *     tags: list<array{id: string, name: string, color: string, automatic: bool}>,
     *     findings: list<array{code: string, reviewed_at: string|null}>,
     *     sat_download: string|null,
     *     downloaded_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/mark-sat-invoice-paid
     */
    public function markPaid(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/sat_invoices/' . rawurlencode($id) . '/mark_paid', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Marcar como incobrable una factura emitida
     *
     * Una factura PPD emitida que el cliente no va a pagar: sale de Por cobrar, de Inicio y de la
     * cobranza automática, y uncollectible queda en true. El SAT la sigue viendo sin pagar y la
     * marca no la hace deducible. Si después llega su complemento de pago, queda pagada.
     *
     * POST /v1/sat_invoices/{id}/mark_uncollectible
     *
     * @param string $id
     * @param array{note?: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'sat_invoice',
     *     issuer: string,
     *     uuid: string,
     *     direction: 'received'|'issued',
     *     type: 'I'|'E'|'P'|'T'|'N'|null,
     *     date: string,
     *     series: string|null,
     *     folio: string|null,
     *     issued_by: array{tax_id: string, legal_name: string|null},
     *     issued_to: array{tax_id: string, legal_name: string|null},
     *     currency: string|null,
     *     exchange_rate: float|int|null,
     *     payment_method: string|null,
     *     payment_form: string|null,
     *     use: string|null,
     *     subtotal: float|int|null,
     *     total: float|int|null,
     *     taxes: array{iva: float|int, ieps: float|int, iva_withheld: float|int, isr_withheld: float|int, ieps_withheld: float|int, local_transferred: float|int, local_withheld: float|int},
     *     sat_status: 'active'|'canceled'|null,
     *     cancellation: array{status: 'processing'|'pending'|'rejected'|'expired'|'failed', motive: string|null, substitution: string|null, error: string|null, requested_at: string|null}|null,
     *     paid_otherwise: array{without_complement: bool, paid_on: string|null, payment_form: string|null, money_source: 'petty_cash'|'reimbursement'|'bank'|'other'|null, by_rule: bool}|null,
     *     uncollectible: bool,
     *     cash_confirmation: 'pending'|'confirmed'|null,
     *     cash_confirmed_at: string|null,
     *     cost_center: string|null,
     *     account: string|null,
     *     category: string|null,
     *     tags: list<array{id: string, name: string, color: string, automatic: bool}>,
     *     findings: list<array{code: string, reviewed_at: string|null}>,
     *     sat_download: string|null,
     *     downloaded_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/mark-sat-invoice-uncollectible
     */
    public function markUncollectible(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/sat_invoices/' . rawurlencode($id) . '/mark_uncollectible', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Quitar la marca de pagada o incobrable
     *
     * Deshace mark_paid y mark_uncollectible (o lo que marcó una regla de Pagos de facturas
     * recibidas): una PPD vuelve a Por cobrar o a Por pagar y una PUE pierde su origen del dinero.
     * Una regla ya no la vuelve a marcar.
     *
     * POST /v1/sat_invoices/{id}/mark_unpaid
     *
     * @param string $id
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'sat_invoice',
     *     issuer: string,
     *     uuid: string,
     *     direction: 'received'|'issued',
     *     type: 'I'|'E'|'P'|'T'|'N'|null,
     *     date: string,
     *     series: string|null,
     *     folio: string|null,
     *     issued_by: array{tax_id: string, legal_name: string|null},
     *     issued_to: array{tax_id: string, legal_name: string|null},
     *     currency: string|null,
     *     exchange_rate: float|int|null,
     *     payment_method: string|null,
     *     payment_form: string|null,
     *     use: string|null,
     *     subtotal: float|int|null,
     *     total: float|int|null,
     *     taxes: array{iva: float|int, ieps: float|int, iva_withheld: float|int, isr_withheld: float|int, ieps_withheld: float|int, local_transferred: float|int, local_withheld: float|int},
     *     sat_status: 'active'|'canceled'|null,
     *     cancellation: array{status: 'processing'|'pending'|'rejected'|'expired'|'failed', motive: string|null, substitution: string|null, error: string|null, requested_at: string|null}|null,
     *     paid_otherwise: array{without_complement: bool, paid_on: string|null, payment_form: string|null, money_source: 'petty_cash'|'reimbursement'|'bank'|'other'|null, by_rule: bool}|null,
     *     uncollectible: bool,
     *     cash_confirmation: 'pending'|'confirmed'|null,
     *     cash_confirmed_at: string|null,
     *     cost_center: string|null,
     *     account: string|null,
     *     category: string|null,
     *     tags: list<array{id: string, name: string, color: string, automatic: bool}>,
     *     findings: list<array{code: string, reviewed_at: string|null}>,
     *     sat_download: string|null,
     *     downloaded_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/mark-sat-invoice-unpaid
     */
    public function markUnpaid(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/sat_invoices/' . rawurlencode($id) . '/mark_unpaid', ['idempotent' => true], $options);
    }

    /**
     * Marcar varias facturas como pagadas o incobrables
     *
     * Lo mismo que mark_paid, mark_uncollectible y mark_unpaid, en hasta 1,000 facturas PPD por
     * llamada: las de ids, o todas las abiertas hasta date_lte, de la más antigua a la más
     * reciente. Con dry_run: true responde cuáles serían y cuánto suman, sin cambiar nada. Las de
     * ids que no se pueden marcar quedan como estaban y vuelven en skipped con su motivo. Si
     * has_more es true, repita la misma llamada hasta que sea false.
     *
     * POST /v1/sat_invoices/bulk
     *
     * @param array{
     *     issuer?: string,
     *     direction: 'issued'|'received',
     *     action: 'mark_paid'|'mark_uncollectible'|'mark_unpaid',
     *     ids?: list<string>,
     *     date_lte?: string,
     *     counterparty_tax_id?: string,
     *     dry_run?: bool,
     *     paid_on?: string,
     *     payment_form?: '12'|'13'|'14'|'15'|'17'|'23'|'24'|'25'|'26'|'27'|'28'|'29'|'30'|'31'|'01'|'02'|'03'|'04'|'05'|'06'|'08',
     *     money_source?: 'petty_cash'|'reimbursement'|'bank'|'other',
     *     note?: string,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'sat_invoice_bulk_result',
     *     action: 'mark_paid'|'mark_uncollectible'|'mark_unpaid',
     *     direction: 'issued'|'received',
     *     dry_run: bool,
     *     done: int,
     *     amount_due: float|int,
     *     missing_exchange_rate_count: int,
     *     ids: list<string>,
     *     skipped: list<array{id: string, reason: 'already_marked'|'marked_otherwise'|'not_marked'|'other_direction'|'not_income'|'not_ppd'|'canceled'|'paid'|'not_open'}>,
     *     has_more: bool,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/bulk-sat-invoices
     */
    public function bulk(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/sat_invoices/bulk', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Marcar como revisados los hallazgos de una factura
     *
     * Como «Marcar como revisado» en la factura: los hallazgos que nombre en codes (o todos) dejan
     * de contar en GET /v1/sat_findings. Uno que la factura no tiene contesta un error.
     *
     * POST /v1/sat_invoices/{id}/review_findings
     *
     * @param string $id
     * @param array{codes?: list<string>} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'sat_invoice',
     *     issuer: string,
     *     uuid: string,
     *     direction: 'received'|'issued',
     *     type: 'I'|'E'|'P'|'T'|'N'|null,
     *     date: string,
     *     series: string|null,
     *     folio: string|null,
     *     issued_by: array{tax_id: string, legal_name: string|null},
     *     issued_to: array{tax_id: string, legal_name: string|null},
     *     currency: string|null,
     *     exchange_rate: float|int|null,
     *     payment_method: string|null,
     *     payment_form: string|null,
     *     use: string|null,
     *     subtotal: float|int|null,
     *     total: float|int|null,
     *     taxes: array{iva: float|int, ieps: float|int, iva_withheld: float|int, isr_withheld: float|int, ieps_withheld: float|int, local_transferred: float|int, local_withheld: float|int},
     *     sat_status: 'active'|'canceled'|null,
     *     cancellation: array{status: 'processing'|'pending'|'rejected'|'expired'|'failed', motive: string|null, substitution: string|null, error: string|null, requested_at: string|null}|null,
     *     paid_otherwise: array{without_complement: bool, paid_on: string|null, payment_form: string|null, money_source: 'petty_cash'|'reimbursement'|'bank'|'other'|null, by_rule: bool}|null,
     *     uncollectible: bool,
     *     cash_confirmation: 'pending'|'confirmed'|null,
     *     cash_confirmed_at: string|null,
     *     cost_center: string|null,
     *     account: string|null,
     *     category: string|null,
     *     tags: list<array{id: string, name: string, color: string, automatic: bool}>,
     *     findings: list<array{code: string, reviewed_at: string|null}>,
     *     sat_download: string|null,
     *     downloaded_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/review-sat-invoice-findings
     */
    public function reviewFindings(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/sat_invoices/' . rawurlencode($id) . '/review_findings', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Volver a abrir los hallazgos de una factura
     *
     * Como «Deshacer» en la factura: los hallazgos que nombre en codes (o todos) vuelven a contar
     * como sin revisar.
     *
     * POST /v1/sat_invoices/{id}/reopen_findings
     *
     * @param string $id
     * @param array{codes?: list<string>} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'sat_invoice',
     *     issuer: string,
     *     uuid: string,
     *     direction: 'received'|'issued',
     *     type: 'I'|'E'|'P'|'T'|'N'|null,
     *     date: string,
     *     series: string|null,
     *     folio: string|null,
     *     issued_by: array{tax_id: string, legal_name: string|null},
     *     issued_to: array{tax_id: string, legal_name: string|null},
     *     currency: string|null,
     *     exchange_rate: float|int|null,
     *     payment_method: string|null,
     *     payment_form: string|null,
     *     use: string|null,
     *     subtotal: float|int|null,
     *     total: float|int|null,
     *     taxes: array{iva: float|int, ieps: float|int, iva_withheld: float|int, isr_withheld: float|int, ieps_withheld: float|int, local_transferred: float|int, local_withheld: float|int},
     *     sat_status: 'active'|'canceled'|null,
     *     cancellation: array{status: 'processing'|'pending'|'rejected'|'expired'|'failed', motive: string|null, substitution: string|null, error: string|null, requested_at: string|null}|null,
     *     paid_otherwise: array{without_complement: bool, paid_on: string|null, payment_form: string|null, money_source: 'petty_cash'|'reimbursement'|'bank'|'other'|null, by_rule: bool}|null,
     *     uncollectible: bool,
     *     cash_confirmation: 'pending'|'confirmed'|null,
     *     cash_confirmed_at: string|null,
     *     cost_center: string|null,
     *     account: string|null,
     *     category: string|null,
     *     tags: list<array{id: string, name: string, color: string, automatic: bool}>,
     *     findings: list<array{code: string, reviewed_at: string|null}>,
     *     sat_download: string|null,
     *     downloaded_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/reopen-sat-invoice-findings
     */
    public function reopenFindings(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/sat_invoices/' . rawurlencode($id) . '/reopen_findings', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Descargar el XML de una factura del SAT
     *
     * El CFDI tal como lo entregó el SAT.
     *
     * GET /v1/sat_invoices/{id}/xml
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return string El XML.
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/get-sat-invoice-xml
     */
    public function xml(string $id, array $options = []): string
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/sat_invoices/' . rawurlencode($id) . '/xml', ['as' => 'text'], $options);
    }

    /**
     * Descargar el PDF de una factura del SAT
     *
     * El CFDI en PDF, como lo ofrece Facturas: si se timbró en Fiscalisto, el mismo que recibió el
     * cliente; si no, dibujado con el diseño de PDF del emisor (el de un proveedor, con su estilo
     * y color, nunca con su logo). El XML es el documento válido ante el SAT.
     *
     * GET /v1/sat_invoices/{id}/pdf
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return string Los bytes del PDF.
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/get-sat-invoice-pdf
     */
    public function pdf(string $id, array $options = []): string
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/sat_invoices/' . rawurlencode($id) . '/pdf', ['as' => 'bytes'], $options);
    }

    /**
     * Cancelar una factura que timbró otro proveedor
     *
     * Una factura que el emisor emitió (direction issued) y timbró con otro sistema: se cancela en
     * el portal del SAT con la e.firma y el CSD guardados del emisor, y no usa timbres. Contesta
     * 202 y termina en uno o dos minutos: consulte GET /v1/sat_invoices/{id} hasta que sat_status
     * sea canceled o cancellation diga pending (espera al cliente) o failed (y por qué). Repetir
     * la solicitud no la manda dos veces. Lo que impide cancelarla (falta la e.firma, un
     * complemento de pago vigente…) contesta 422 cancellation_failed sin pedir nada. En pruebas no
     * se consulta al SAT: queda cancelada en el momento. Una que se timbró con Fiscalisto se
     * cancela con POST /v1/invoices/{id}/cancel.
     *
     * POST /v1/sat_invoices/{id}/cancel
     *
     * @param string $id
     * @param array{motive?: '01'|'02'|'03'|'04', substitution?: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'sat_invoice',
     *     issuer: string,
     *     uuid: string,
     *     direction: 'received'|'issued',
     *     type: 'I'|'E'|'P'|'T'|'N'|null,
     *     date: string,
     *     series: string|null,
     *     folio: string|null,
     *     issued_by: array{tax_id: string, legal_name: string|null},
     *     issued_to: array{tax_id: string, legal_name: string|null},
     *     currency: string|null,
     *     exchange_rate: float|int|null,
     *     payment_method: string|null,
     *     payment_form: string|null,
     *     use: string|null,
     *     subtotal: float|int|null,
     *     total: float|int|null,
     *     taxes: array{iva: float|int, ieps: float|int, iva_withheld: float|int, isr_withheld: float|int, ieps_withheld: float|int, local_transferred: float|int, local_withheld: float|int},
     *     sat_status: 'active'|'canceled'|null,
     *     cancellation: array{status: 'processing'|'pending'|'rejected'|'expired'|'failed', motive: string|null, substitution: string|null, error: string|null, requested_at: string|null}|null,
     *     paid_otherwise: array{without_complement: bool, paid_on: string|null, payment_form: string|null, money_source: 'petty_cash'|'reimbursement'|'bank'|'other'|null, by_rule: bool}|null,
     *     uncollectible: bool,
     *     cash_confirmation: 'pending'|'confirmed'|null,
     *     cash_confirmed_at: string|null,
     *     cost_center: string|null,
     *     account: string|null,
     *     category: string|null,
     *     tags: list<array{id: string, name: string, color: string, automatic: bool}>,
     *     findings: list<array{code: string, reviewed_at: string|null}>,
     *     sat_download: string|null,
     *     downloaded_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/cancel-sat-invoice
     */
    public function cancel(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/sat_invoices/' . rawurlencode($id) . '/cancel', ['body' => $params, 'idempotent' => true], $options);
    }
}
