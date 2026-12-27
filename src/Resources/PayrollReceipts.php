<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Nómina: $fiscalisto->payrollReceipts.
 */
final class PayrollReceipts
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Timbrar un recibo de nómina
     *
     * Nómina ordinaria (Nómina 1.2): Fiscalisto calcula sueldo, ISR con subsidio al empleo e IMSS
     * del empleado y el periodo, con sus incidencias (incidents: horas extra, domingos,
     * vacaciones, comisiones y premios), como la app: el aguinaldo, la PTU y los finiquitos los
     * calcula POST /v1/payroll_receipts/extraordinary; jubilaciones, asimilados a salarios o
     * separaciones con otras reglas los calcula su sistema y se timbran con POST
     * /v1/payroll_receipts/external (pedirlos aquí contesta payroll_calculation_unsupported).
     * Revise antes el recibo con POST /v1/payroll_receipts/preview y mande su confirmation_token:
     * así solo se timbra el recibo que revisó (si cambió, 409 payroll_calculation_changed). Queda
     * como factura tipo N (GET /v1/invoices/{id}). El emisor necesita employer_registration.
     *
     * POST /v1/payroll_receipts
     *
     * @param array{
     *     employee: string,
     *     period: array{start: string, end: string, payment_date?: string},
     *     days?: float|int,
     *     absences?: int,
     *     disability_days?: int,
     *     incidents?: array{double_hours?: int, triple_hours?: int, overtime_days?: int, sundays?: int, rest_days_worked?: int, holidays_worked?: int, vacation_days?: float|int, disability_pay?: array{type: '01'|'02'|'03'|'04', rate: float|int}, retroactive?: array{from: string, previous_salary: float|int, days?: float|int}, bonuses?: list<array{type: '010'|'049'|'028'|'038', amount: float|int, concept?: string}>},
     *     replaces?: string,
     *     send_email?: bool,
     *     metadata?: array<string, mixed>,
     *     confirmation_token?: string,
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
     * @see https://fiscalisto.com/docs/api/referencia/nomina/create-payroll-receipt
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/payroll_receipts', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Neto a bruto
     *
     * El salario diario y el SDI cuyo recibo ordinario de un periodo completo paga el neto que
     * pide, con el ISR y el IMSS de hoy, como «Calcular desde el neto» en cada empleado de la app.
     * Con employee toma su periodicidad y prestaciones; sin él, las que mande o las de la ley. Sin
     * faltas, incidencias ni descuentos como Infonavit o préstamos. No guarda nada: para usarlo,
     * actualice al empleado.
     *
     * POST /v1/payroll/net_to_gross
     *
     * @param array{
     *     net: float|int,
     *     employee?: string,
     *     periodicity?: '02'|'03'|'04'|'05',
     *     border_zone?: bool,
     *     start_date?: string,
     *     aguinaldo_days?: int,
     *     vacation_premium?: float|int,
     *     pantry_vouchers?: float|int,
     *     savings_fund_rate?: float|int,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'net_to_gross',
     *     employee: string|null,
     *     periodicity: string,
     *     net_requested: float|int,
     *     daily_salary: float|int,
     *     integrated_daily_salary: float|int,
     *     period: array{start: string, end: string},
     *     days: float|int,
     *     perceptions: float|int,
     *     deductions: float|int,
     *     taxes_withheld: float|int,
     *     other_payments: float|int,
     *     net: float|int,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/net-to-gross
     */
    public function netToGross(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/payroll/net_to_gross', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Repartir la PTU
     *
     * Lo que le toca a cada empleado de la PTU de un año, como Nómina › Aguinaldo, PTU y
     * finiquitos en la app: la mitad según los días trabajados y la otra mitad según el salario
     * (LFT art. 123), con el tope de tres meses de salario o del promedio de los últimos tres años
     * (art. 127 fr. VIII). Los días y el salario salen de los recibos timbrados del año y, para lo
     * que no tenga recibo, de sus días con el salario de hoy; corríjalos en employees. No guarda
     * ni timbra nada: mande cada ptu_amount a POST /v1/payroll_receipts/extraordinary con kind
     * ptu.
     *
     * POST /v1/payroll/ptu_distribution
     *
     * @param array{
     *     issuer?: string,
     *     amount: float|int,
     *     year?: int,
     *     payment_date?: string,
     *     one_month_cap?: bool,
     *     employees?: list<array{employee: string, days_worked?: float|int, salary?: float|int, excluded?: bool, trust?: bool, temporary?: bool, average_ptu?: float|int}>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'ptu_distribution',
     *     livemode: bool,
     *     issuer: string,
     *     year: int,
     *     payment_date: string,
     *     amount: float|int,
     *     distributed: float|int,
     *     remaining: float|int,
     *     employees: list<array{employee: string, number: string, name: string, participates: bool, days_worked: float|int, disability_days: float|int, salary: float|int, by_days: float|int, by_salary: float|int, cap: float|int|null, ptu_amount: float|int, confirm_contract: bool}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/distribute-ptu
     */
    public function distributePtu(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/payroll/ptu_distribution', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Calcular un recibo sin timbrar
     *
     * El recibo como se timbraría (percepciones con sus incidencias, ISR con el subsidio para el
     * empleo, cuotas IMSS y el neto), sin timbrar ni usar timbres, con el confirmation_token que
     * lo timbra tal cual y los avisos de lo que no incluye (un finiquito, valores del año que aún
     * no se cargan).
     *
     * POST /v1/payroll_receipts/preview
     *
     * @param array{
     *     employee: string,
     *     period: array{start: string, end: string, payment_date?: string},
     *     days?: float|int,
     *     absences?: int,
     *     disability_days?: int,
     *     incidents?: array{double_hours?: int, triple_hours?: int, overtime_days?: int, sundays?: int, rest_days_worked?: int, holidays_worked?: int, vacation_days?: float|int, disability_pay?: array{type: '01'|'02'|'03'|'04', rate: float|int}, retroactive?: array{from: string, previous_salary: float|int, days?: float|int}, bonuses?: list<array{type: '010'|'049'|'028'|'038', amount: float|int, concept?: string}>},
     *     replaces?: string,
     *     send_email?: bool,
     *     metadata?: array<string, mixed>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'payroll_receipt_preview',
     *     confirmation_token: string,
     *     warnings: list<array{code: string, message: string}>,
     *     employee: string,
     *     periodicity: string,
     *     period: array{start: string, end: string, payment_date: string},
     *     days: float|int,
     *     imss_days: array{calendar_days: int, absences: int, disability_days: int, sickness_and_maternity: int, disability_and_old_age: int},
     *     contribution_base_salary: float|int,
     *     perceptions: list<array{type: string, key: string, concept: string, taxed: float|int, exempt: float|int, overtime?: list<array<string, mixed>>, stock_options?: array<string, mixed>}>,
     *     deductions: list<array{type: string, key: string, concept: string, amount: float|int}>,
     *     other_payments: list<array{type: string, key: string, concept: string, amount: float|int, subsidy_caused?: float|int, subsidy_applied?: float|int, balance_compensation?: array<string, mixed>}>,
     *     isr: array{tariff: float|int, subsidy: float|int, withheld: float|int, exempt_minimum: bool, adjustment?: array<string, mixed>},
     *     totals: array{salaries: float|int, taxed: float|int, exempt: float|int, separation: float|int, retirement: float|int, perceptions: float|int, other_deductions: float|int, taxes_withheld: float|int, deductions: float|int, other_payments: float|int, subtotal: float|int, net: float|int},
     *     explanation: list<array{id: string, kind: 'isr'|'subsidio'|'imss', concept: string, amount: float|int, summary: string, steps: list<array<string, mixed>>, law: list<array<string, mixed>>}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/preview-payroll-receipt
     */
    public function preview(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/payroll_receipts/preview', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Timbrar un aguinaldo, PTU o finiquito
     *
     * Nómina extraordinaria (TipoNomina E) que calcula Fiscalisto, como la app en Nómina ›
     * Aguinaldo, PTU y finiquitos: el aguinaldo (los días al año del empleado, al menos 15, en
     * proporción a los trabajados, 30 UMA exentas), la PTU (la parte que le toca, 15 UMA exentas)
     * o el finiquito al último día trabajado (end_date): aguinaldo, vacaciones y prima vacacional
     * proporcionales, menos lo que ya se le pagó en el año, y con exit_reason dismissal la
     * indemnización de 3 meses, opcionalmente 20 días por año, y la prima de antigüedad (90 UMA
     * exentas por año de servicio). El ISR de un aguinaldo o PTU, con el cálculo que retenga menos
     * (art. 96 LISR o 174 del Reglamento) salvo que pida uno. Uno por empleado, tipo y año (el
     * finiquito, por fecha de baja): pedirlo otra vez devuelve el mismo; cancelado, se emite de
     * nuevo. Revíselo antes con POST /v1/payroll_receipts/extraordinary/preview y mande su
     * confirmation_token. Queda como factura tipo N.
     *
     * POST /v1/payroll_receipts/extraordinary
     *
     * @param array{
     *     employee: string,
     *     kind: 'aguinaldo'|'ptu'|'finiquito',
     *     payment_date: string,
     *     year?: int,
     *     days_worked?: float|int,
     *     ptu_amount?: float|int,
     *     isr_method?: 'lower'|'art96'|'art174',
     *     exit_reason?: 'resignation'|'dismissal'|'justified_dismissal'|'worker_rescission'|'business_closure'|'workforce_reduction'|'disability'|'death',
     *     twenty_days_per_year?: bool,
     *     vacation_days_taken?: float|int,
     *     vacation_days_owed?: float|int,
     *     daily_commissions?: float|int,
     *     loans?: list<array{deduction: string, amount: float|int}>,
     *     loans_agreed?: bool,
     *     send_email?: bool,
     *     metadata?: array<string, mixed>,
     *     confirmation_token?: string,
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
     * @see https://fiscalisto.com/docs/api/referencia/nomina/create-extraordinary-payroll-receipt
     */
    public function createExtraordinary(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/payroll_receipts/extraordinary', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Calcular un aguinaldo, PTU o finiquito sin timbrar
     *
     * El recibo extraordinario como se timbraría (lo que paga, su parte exenta, el ISR con los dos
     * cálculos y el neto), sin timbrar ni usar timbres, con el confirmation_token que lo timbra
     * tal cual. Con end_date simula el finiquito o la liquidación de un empleado sin baja
     * registrada (cuánto costaría que se vaya): no lo da de baja, no deja movimiento en el IMSS y
     * no se puede timbrar.
     *
     * POST /v1/payroll_receipts/extraordinary/preview
     *
     * @param array{
     *     employee: string,
     *     kind: 'aguinaldo'|'ptu'|'finiquito',
     *     payment_date: string,
     *     year?: int,
     *     days_worked?: float|int,
     *     ptu_amount?: float|int,
     *     isr_method?: 'lower'|'art96'|'art174',
     *     exit_reason?: 'resignation'|'dismissal'|'justified_dismissal'|'worker_rescission'|'business_closure'|'workforce_reduction'|'disability'|'death',
     *     twenty_days_per_year?: bool,
     *     vacation_days_taken?: float|int,
     *     vacation_days_owed?: float|int,
     *     daily_commissions?: float|int,
     *     loans?: list<array{deduction: string, amount: float|int}>,
     *     loans_agreed?: bool,
     *     send_email?: bool,
     *     metadata?: array<string, mixed>,
     *     end_date?: string,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'payroll_receipt_preview',
     *     calculation: 'extraordinary',
     *     confirmation_token: string,
     *     simulation: bool,
     *     warnings: list<array{code: 'payroll_rates_pending', message: string}>,
     *     employee: string,
     *     kind: 'aguinaldo'|'ptu'|'finiquito',
     *     period: array{start: string, end: string, payment_date: string},
     *     contribution_base_salary: float|int,
     *     lines: list<array{concept: string, detail: string, gross: float|int, exempt: float|int}>,
     *     perceptions: list<array{type: string, key: string, concept: string, taxed: float|int, exempt: float|int, overtime?: list<array<string, mixed>>, stock_options?: array<string, mixed>}>,
     *     deductions: list<array{type: string, key: string, concept: string, amount: float|int}>,
     *     other_payments: list<array{type: string, key: string, concept: string, amount: float|int, subsidy_caused?: float|int, subsidy_applied?: float|int, balance_compensation?: array<string, mixed>}>,
     *     separation: array{total_paid: float|int, years_of_service: int, last_monthly_salary: float|int, accumulable_income: float|int, non_accumulable_income: float|int}|null,
     *     loans: array{month_of_salary: float|int, available: float|int, refused_reason: string|null, notice: string|null, data: list<array<string, mixed>>}|null,
     *     isr: array{amount: float|int, art96?: float|int, art174?: float|int, method?: 'art96'|'art174'},
     *     totals: array{salaries: float|int, taxed: float|int, exempt: float|int, separation: float|int, retirement: float|int, perceptions: float|int, other_deductions: float|int, taxes_withheld: float|int, deductions: float|int, other_payments: float|int, subtotal: float|int, net: float|int},
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/preview-extraordinary-payroll-receipt
     */
    public function previewExtraordinary(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/payroll_receipts/extraordinary/preview', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Timbrar un recibo calculado por su sistema
     *
     * Para un sistema de nómina que ya calculó el recibo: timbra exactamente sus percepciones
     * (gravado y exento), deducciones, otros pagos, horas extra, incapacidades, separación o
     * jubilación, ordinario (type O) o extraordinario (type E: aguinaldo, PTU, finiquito).
     * Fiscalisto no recalcula ni redondea nada: revisa el XSD, los catálogos del SAT, la Matriz de
     * errores y que sus totales cuadren, y si algo falla responde payroll_invalid con todos los
     * problemas en errors[] (cada uno con su param). Un recibo ordinario por empleado (RFC) y
     * periodo; uno extraordinario por empleado y payroll_run_id. Repetirlo con los mismos importes
     * devuelve el mismo recibo; con otros importes, 409 payroll_receipt_exists (corríjalo con
     * replaces). Queda como factura tipo N.
     *
     * POST /v1/payroll_receipts/external
     *
     * @param array{
     *     issuer?: string,
     *     type: 'O'|'E',
     *     periodicity: string,
     *     period: array{start: string, end: string, payment_date: string},
     *     days: float|int,
     *     days_worked?: float|int,
     *     absences?: float|int,
     *     disability_days?: float|int,
     *     employer?: array{registration?: string|null, curp?: string|null, origin_tax_id?: string, sncf?: array{resource_origin: string, own_resource_amount?: float|int}},
     *     employee: array{tax_id: string, name: string, zip: string, curp: string, number: string, email?: string|null, social_security_number?: string, start_date?: string, seniority?: string, contract_type: string, regime_type: string, unionized?: bool, workday_type?: string, risk_class?: string, department?: string, position?: string, contribution_base_salary?: float|int, integrated_daily_salary?: float|int, state: string, bank?: string, bank_account?: string, subcontracting?: list<array{tax_id: string, percentage: float|int}>},
     *     perceptions?: list<array{type: string, key: string, concept: string, taxed: float|int, exempt: float|int, overtime?: list<array{days: float|int, hours_type: string, hours: float|int, amount_paid: float|int}>, stock_options?: array{market_value: float|int, grant_price: float|int}, quantity?: float|int}>,
     *     separation?: array{total_paid: float|int, years_of_service: float|int, last_monthly_salary: float|int, accumulable_income: float|int, non_accumulable_income: float|int},
     *     retirement?: array{total_one_payment?: float|int, total_installment?: float|int, daily_amount?: float|int, accumulable_income: float|int, non_accumulable_income: float|int},
     *     deductions?: list<array{type: string, key: string, concept: string, amount: float|int}>,
     *     other_payments?: list<array{type: string, key: string, concept: string, amount: float|int, subsidy_caused?: float|int, balance_compensation?: array{balance: float|int, year: float|int, remaining: float|int}}>,
     *     disabilities?: list<array{days: float|int, type: string, amount?: float|int}>,
     *     totals: array{perceptions: float|int, deductions: float|int, other_payments: float|int, net: float|int, salaries?: float|int, separation?: float|int, retirement?: float|int, taxed?: float|int, exempt?: float|int, taxes_withheld?: float|int, other_deductions?: float|int},
     *     references?: array{employee_id?: string, payroll_run_id?: string},
     *     replaces?: string,
     *     send_email?: bool,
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
     * @see https://fiscalisto.com/docs/api/referencia/nomina/create-external-payroll-receipt
     */
    public function createExternal(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/payroll_receipts/external', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Revisar un recibo calculado por su sistema, sin timbrar
     *
     * Las mismas revisiones que al timbrar, sin timbrar ni usar timbres: devuelve el recibo como
     * se timbraría, los avisos y el XML sin sellar (unsigned_xml), con sus importes tal cual. Si
     * algo falla, payroll_invalid con errors[].
     *
     * POST /v1/payroll_receipts/external/preview
     *
     * @param array{
     *     issuer?: string,
     *     type: 'O'|'E',
     *     periodicity: string,
     *     period: array{start: string, end: string, payment_date: string},
     *     days: float|int,
     *     days_worked?: float|int,
     *     absences?: float|int,
     *     disability_days?: float|int,
     *     employer?: array{registration?: string|null, curp?: string|null, origin_tax_id?: string, sncf?: array{resource_origin: string, own_resource_amount?: float|int}},
     *     employee: array{tax_id: string, name: string, zip: string, curp: string, number: string, email?: string|null, social_security_number?: string, start_date?: string, seniority?: string, contract_type: string, regime_type: string, unionized?: bool, workday_type?: string, risk_class?: string, department?: string, position?: string, contribution_base_salary?: float|int, integrated_daily_salary?: float|int, state: string, bank?: string, bank_account?: string, subcontracting?: list<array{tax_id: string, percentage: float|int}>},
     *     perceptions?: list<array{type: string, key: string, concept: string, taxed: float|int, exempt: float|int, overtime?: list<array{days: float|int, hours_type: string, hours: float|int, amount_paid: float|int}>, stock_options?: array{market_value: float|int, grant_price: float|int}, quantity?: float|int}>,
     *     separation?: array{total_paid: float|int, years_of_service: float|int, last_monthly_salary: float|int, accumulable_income: float|int, non_accumulable_income: float|int},
     *     retirement?: array{total_one_payment?: float|int, total_installment?: float|int, daily_amount?: float|int, accumulable_income: float|int, non_accumulable_income: float|int},
     *     deductions?: list<array{type: string, key: string, concept: string, amount: float|int}>,
     *     other_payments?: list<array{type: string, key: string, concept: string, amount: float|int, subsidy_caused?: float|int, balance_compensation?: array{balance: float|int, year: float|int, remaining: float|int}}>,
     *     disabilities?: list<array{days: float|int, type: string, amount?: float|int}>,
     *     totals: array{perceptions: float|int, deductions: float|int, other_payments: float|int, net: float|int, salaries?: float|int, separation?: float|int, retirement?: float|int, taxed?: float|int, exempt?: float|int, taxes_withheld?: float|int, other_deductions?: float|int},
     *     references?: array{employee_id?: string, payroll_run_id?: string},
     *     replaces?: string,
     *     send_email?: bool,
     *     metadata?: array<string, mixed>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'payroll_receipt_preview',
     *     calculation: 'external',
     *     issuer: string,
     *     customer: array{tax_id: string, legal_name: string, zip: string},
     *     payroll: array{type: 'O'|'E', calculation: 'fiscalisto'|'external', periodicity: string, period: array<string, mixed>, days: float|int, references: array<string, mixed>|null, employer: array<string, mixed>, employee: array<string, mixed>, perceptions: list<array<string, mixed>>, deductions: list<array<string, mixed>>, other_payments: list<array<string, mixed>>, separation?: array<string, mixed>, retirement?: array<string, mixed>, disabilities?: list<array<string, mixed>>, imss_days?: array<string, mixed>, totals: array<string, mixed>},
     *     subtotal: float|int,
     *     discount: float|int,
     *     total: float|int,
     *     warnings: list<array{param: string, code: string, message: string}>,
     *     unsigned_xml: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/preview-external-payroll-receipt
     */
    public function previewExternal(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/payroll_receipts/external/preview', ['body' => $params, 'idempotent' => true], $options);
    }
}
