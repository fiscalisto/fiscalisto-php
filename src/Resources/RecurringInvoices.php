<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Facturas recurrentes: $fiscalisto->recurringInvoices.
 */
final class RecurringInvoices
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Crear una factura recurrente
     *
     * Una factura que el emisor timbra solo en cada fecha (cada interval meses en day_of_month, o
     * cada interval semanas o días), a la hora que elija, con los timbres de su cuenta, y la manda
     * al cliente si send_email. Cada una es una factura normal (invoice.stamped, con
     * recurring_invoice) y nunca se timbra dos veces el mismo periodo. invoice es el cuerpo de
     * POST /v1/invoices: se revisa ahora, con las mismas reglas.
     *
     * POST /v1/recurring_invoices
     *
     * @param array{
     *     issuer?: string,
     *     name: string,
     *     schedule: array{frequency: 'monthly'|'weekly'|'daily', interval?: int, day_of_month?: int|'last', start_date?: string, hour?: int, time_zone?: 'America/Mexico_City'|'America/Cancun'|'America/Mazatlan'|'America/Hermosillo'|'America/Tijuana'|'America/Matamoros'|'America/Ciudad_Juarez'},
     *     invoice: array{issuer?: string, branch?: string, cost_center?: string, warehouse?: string, customer?: string|array{tax_id: string, legal_name: string, tax_system?: string, zip?: string, email?: string|null, foreign?: array<string, mixed>, ieps_taxpayer?: bool}, items: list<array{product?: string, description?: string, product_key?: string, unit_key?: string, unit_name?: string|null, sku?: string|null, quantity?: float|int, unit_price?: float|int, discount?: float|int, taxability?: '01'|'02'|'03'|'04'|'05'|'06'|'07'|'08', iva?: '0'|'0.16'|'0.08'|'exento', ieps?: float|int, ieps_factor?: 'Tasa'|'Cuota', ieps_units?: float|int, iva_retention?: float|int, isr_retention?: float|int, predial?: list<string>, pedimentos?: list<string>, third_party?: array<string, mixed>, iedu?: array<string, mixed>, used_vehicle?: array<string, mixed>, hydrocarbon?: array<string, mixed>, addenda?: array<string, mixed>, price_includes_tax?: bool}>, use_price_list?: bool, type?: 'I'|'T', carta_porte?: array{modes?: list<'01'|'02'|'03'|'04'>, international?: array<string, mixed>, istmo?: array<string, mixed>, reverse_logistics?: bool, origin: array<string, mixed>, destinations: list<array<string, mixed>>, goods: list<array<string, mixed>>, vehicle?: array<string, mixed>, sea?: array<string, mixed>, air?: array<string, mixed>, rail?: array<string, mixed>, drivers: list<array<string, mixed>>, figures?: list<array<string, mixed>>}, carta_porte_exemption?: '2.7.7.2.1'|'2.7.7.2.2'|'2.7.7.2.3', notarios?: array{properties: list<array<string, mixed>>, operation: array<string, mixed>, notary: array<string, mixed>, seller: array<string, mixed>, buyer: array<string, mixed>}, aerolineas?: array{tua: float|int, other_charges?: list<array<string, mixed>>}, divisas?: array{operation_type: 'compra'|'venta'}, detallista?: array{document_status?: 'ORIGINAL'|'COPY'|'REEMPLAZA'|'DELETE', order_number: string, order_date?: string, delivery_note?: string, delivery_date?: string, buyer_gln: string, buyer_contact?: string, seller_gln: string, seller_id: string, ship_to_gln?: string, ship_to_name?: string, payment_days?: int, line_gtins?: list<string>}, obras_arte?: array{asset_type: '01'|'02'|'03'|'04', other_asset_type?: string, title_acquired: '01'|'02'|'03'|'04'|'05', other_title_acquired?: string, subtotal?: float|int, iva?: float|int, acquisition_date: string, characteristics: '01'|'02'|'03'|'04'|'05'|'06'|'07'}, pago_en_especie?: array{cve_pic: string, folio_sol_don: string, art_piece_name: string, art_piece_technique: string, art_piece_year: string, art_piece_dimensions: string}, servicio_parcial?: array{permit_number: string, property: array<string, mixed>}, ine?: array{process: 'Ordinario'|'Precampaña'|'Campaña', committee?: 'Ejecutivo Nacional'|'Ejecutivo Estatal'|'Directivo Estatal', accounting_id?: string, entities?: list<array<string, mixed>>}, leyendas?: list<array{text: string, disposition?: string, norm?: string}>, donation?: array{in_kind?: bool, deducted?: bool}, local_taxes?: list<array{retention: bool, name: string, rate: float|int, amount: float|int}>, export?: '01'|'02'|'03'|'04', comercio_exterior?: array{motive?: '99'|'01'|'02'|'03'|'04'|'05', owners?: list<array<string, mixed>>, incoterm?: string, certificate?: string, usd_rate: float|int, issuer_curp?: string, issuer_address?: array<string, mixed>, receiver_address?: array<string, mixed>, recipient?: array<string, mixed>, goods: list<array<string, mixed>>, notes?: string}, global?: array{periodicity: string, months: string, year: int, keep_concepts?: bool}, use?: string, payment_form?: string, payment_method?: 'PUE'|'PPD', paid_later?: bool, due_date?: string, currency?: string, series?: string, notes?: string, payment_reference?: string, payment_terms?: string, pdf_language?: 'es'|'en'|'bi', addenda?: array{type: 'walmart'|'soriana'|'liverpool'|'homedepot'|'chedraui'|'femsa'|'coppel'|'autozone'|'bimbo'|'mabe'|'pemex'|'cfe'|'generic', values: array<string, mixed>, customer?: array<string, mixed>}, related?: array{relationship: string, uuids: list<string>}, exchange_rate?: float|int, folio?: int, continue_sequence?: bool, date?: string, send_email?: bool, email_cc?: string|null, metadata?: array<string, mixed>, draft?: bool, async?: bool},
     *     send_email?: bool,
     *     catch_up?: 'all'|'latest'|'review',
     *     metadata?: array<string, mixed>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'recurring_invoice',
     *     issuer: string,
     *     name: string,
     *     status: 'active'|'paused',
     *     schedule: array{frequency: 'monthly'|'weekly'|'daily', interval: int, day_of_month: int|'last'|null, hour: int, time_zone: string},
     *     next_invoice_on: string,
     *     last_invoiced_on: string|null,
     *     last_invoice: string|null,
     *     last_error: array{message: string|null}|null,
     *     send_email: bool,
     *     catch_up: 'all'|'latest'|'review',
     *     customer: array{tax_id: string, legal_name: string|null},
     *     currency: string,
     *     items: list<array{description: string, product_key: string, quantity?: float|int, unit_key?: string, unit_price: float|int}>,
     *     total: float|int|null,
     *     metadata: array<string, mixed>,
     *     created_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas-recurrentes/create-recurring-invoice
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/recurring_invoices', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar facturas recurrentes
     *
     * Las más recientes primero.
     *
     * GET /v1/recurring_invoices
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     status?: 'active'|'paused',
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     *     metadata?: array<string, mixed>,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'recurring_invoice', issuer: string, name: string, status: 'active'|'paused', schedule: array<string, mixed>, next_invoice_on: string, last_invoiced_on: string|null, last_invoice: string|null, last_error: array<string, mixed>|null, send_email: bool, catch_up: 'all'|'latest'|'review', customer: array<string, mixed>, currency: string, items: list<array<string, mixed>>, total: float|int|null, metadata: array<string, mixed>, created_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas-recurrentes/list-recurring-invoices
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/recurring_invoices', $params, $options);
    }

    /**
     * Ver una factura recurrente
     *
     * Una factura recurrente: su calendario, la próxima fecha, la última factura que timbró y, si
     * falló, por qué en last_error.
     *
     * GET /v1/recurring_invoices/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'recurring_invoice',
     *     issuer: string,
     *     name: string,
     *     status: 'active'|'paused',
     *     schedule: array{frequency: 'monthly'|'weekly'|'daily', interval: int, day_of_month: int|'last'|null, hour: int, time_zone: string},
     *     next_invoice_on: string,
     *     last_invoiced_on: string|null,
     *     last_invoice: string|null,
     *     last_error: array{message: string|null}|null,
     *     send_email: bool,
     *     catch_up: 'all'|'latest'|'review',
     *     customer: array{tax_id: string, legal_name: string|null},
     *     currency: string,
     *     items: list<array{description: string, product_key: string, quantity?: float|int, unit_key?: string, unit_price: float|int}>,
     *     total: float|int|null,
     *     metadata: array<string, mixed>,
     *     created_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas-recurrentes/get-recurring-invoice
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/recurring_invoices/' . rawurlencode($id), [], $options);
    }

    /**
     * Cambiar o pausar una factura recurrente
     *
     * Solo lo que mande cambia. invoice reemplaza la factura completa desde la siguiente vez.
     * active: false la pausa; active: true la reanuda desde hoy, sin timbrar las fechas que
     * pasaron en pausa. schedule.start_date mueve la siguiente fecha.
     *
     * POST /v1/recurring_invoices/{id}
     *
     * @param string $id
     * @param array{
     *     name?: string,
     *     schedule?: array{frequency?: 'monthly'|'weekly'|'daily', interval?: int, day_of_month?: int|'last', start_date?: string, hour?: int, time_zone?: 'America/Mexico_City'|'America/Cancun'|'America/Mazatlan'|'America/Hermosillo'|'America/Tijuana'|'America/Matamoros'|'America/Ciudad_Juarez'},
     *     invoice?: array{issuer?: string, branch?: string, cost_center?: string, warehouse?: string, customer?: string|array{tax_id: string, legal_name: string, tax_system?: string, zip?: string, email?: string|null, foreign?: array<string, mixed>, ieps_taxpayer?: bool}, items: list<array{product?: string, description?: string, product_key?: string, unit_key?: string, unit_name?: string|null, sku?: string|null, quantity?: float|int, unit_price?: float|int, discount?: float|int, taxability?: '01'|'02'|'03'|'04'|'05'|'06'|'07'|'08', iva?: '0'|'0.16'|'0.08'|'exento', ieps?: float|int, ieps_factor?: 'Tasa'|'Cuota', ieps_units?: float|int, iva_retention?: float|int, isr_retention?: float|int, predial?: list<string>, pedimentos?: list<string>, third_party?: array<string, mixed>, iedu?: array<string, mixed>, used_vehicle?: array<string, mixed>, hydrocarbon?: array<string, mixed>, addenda?: array<string, mixed>, price_includes_tax?: bool}>, use_price_list?: bool, type?: 'I'|'T', carta_porte?: array{modes?: list<'01'|'02'|'03'|'04'>, international?: array<string, mixed>, istmo?: array<string, mixed>, reverse_logistics?: bool, origin: array<string, mixed>, destinations: list<array<string, mixed>>, goods: list<array<string, mixed>>, vehicle?: array<string, mixed>, sea?: array<string, mixed>, air?: array<string, mixed>, rail?: array<string, mixed>, drivers: list<array<string, mixed>>, figures?: list<array<string, mixed>>}, carta_porte_exemption?: '2.7.7.2.1'|'2.7.7.2.2'|'2.7.7.2.3', notarios?: array{properties: list<array<string, mixed>>, operation: array<string, mixed>, notary: array<string, mixed>, seller: array<string, mixed>, buyer: array<string, mixed>}, aerolineas?: array{tua: float|int, other_charges?: list<array<string, mixed>>}, divisas?: array{operation_type: 'compra'|'venta'}, detallista?: array{document_status?: 'ORIGINAL'|'COPY'|'REEMPLAZA'|'DELETE', order_number: string, order_date?: string, delivery_note?: string, delivery_date?: string, buyer_gln: string, buyer_contact?: string, seller_gln: string, seller_id: string, ship_to_gln?: string, ship_to_name?: string, payment_days?: int, line_gtins?: list<string>}, obras_arte?: array{asset_type: '01'|'02'|'03'|'04', other_asset_type?: string, title_acquired: '01'|'02'|'03'|'04'|'05', other_title_acquired?: string, subtotal?: float|int, iva?: float|int, acquisition_date: string, characteristics: '01'|'02'|'03'|'04'|'05'|'06'|'07'}, pago_en_especie?: array{cve_pic: string, folio_sol_don: string, art_piece_name: string, art_piece_technique: string, art_piece_year: string, art_piece_dimensions: string}, servicio_parcial?: array{permit_number: string, property: array<string, mixed>}, ine?: array{process: 'Ordinario'|'Precampaña'|'Campaña', committee?: 'Ejecutivo Nacional'|'Ejecutivo Estatal'|'Directivo Estatal', accounting_id?: string, entities?: list<array<string, mixed>>}, leyendas?: list<array{text: string, disposition?: string, norm?: string}>, donation?: array{in_kind?: bool, deducted?: bool}, local_taxes?: list<array{retention: bool, name: string, rate: float|int, amount: float|int}>, export?: '01'|'02'|'03'|'04', comercio_exterior?: array{motive?: '99'|'01'|'02'|'03'|'04'|'05', owners?: list<array<string, mixed>>, incoterm?: string, certificate?: string, usd_rate: float|int, issuer_curp?: string, issuer_address?: array<string, mixed>, receiver_address?: array<string, mixed>, recipient?: array<string, mixed>, goods: list<array<string, mixed>>, notes?: string}, global?: array{periodicity: string, months: string, year: int, keep_concepts?: bool}, use?: string, payment_form?: string, payment_method?: 'PUE'|'PPD', paid_later?: bool, due_date?: string, currency?: string, series?: string, notes?: string, payment_reference?: string, payment_terms?: string, pdf_language?: 'es'|'en'|'bi', addenda?: array{type: 'walmart'|'soriana'|'liverpool'|'homedepot'|'chedraui'|'femsa'|'coppel'|'autozone'|'bimbo'|'mabe'|'pemex'|'cfe'|'generic', values: array<string, mixed>, customer?: array<string, mixed>}, related?: array{relationship: string, uuids: list<string>}, exchange_rate?: float|int, folio?: int, continue_sequence?: bool, date?: string, send_email?: bool, email_cc?: string|null, metadata?: array<string, mixed>, draft?: bool, async?: bool},
     *     send_email?: bool,
     *     catch_up?: 'all'|'latest'|'review',
     *     active?: bool,
     *     metadata?: array<string, mixed>|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'recurring_invoice',
     *     issuer: string,
     *     name: string,
     *     status: 'active'|'paused',
     *     schedule: array{frequency: 'monthly'|'weekly'|'daily', interval: int, day_of_month: int|'last'|null, hour: int, time_zone: string},
     *     next_invoice_on: string,
     *     last_invoiced_on: string|null,
     *     last_invoice: string|null,
     *     last_error: array{message: string|null}|null,
     *     send_email: bool,
     *     catch_up: 'all'|'latest'|'review',
     *     customer: array{tax_id: string, legal_name: string|null},
     *     currency: string,
     *     items: list<array{description: string, product_key: string, quantity?: float|int, unit_key?: string, unit_price: float|int}>,
     *     total: float|int|null,
     *     metadata: array<string, mixed>,
     *     created_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas-recurrentes/update-recurring-invoice
     */
    public function update(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/recurring_invoices/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Borrar una factura recurrente
     *
     * Ya no timbra más; las facturas que timbró se quedan.
     *
     * DELETE /v1/recurring_invoices/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, object: string, deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas-recurrentes/delete-recurring-invoice
     */
    public function delete(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/recurring_invoices/' . rawurlencode($id), [], $options);
    }

    /**
     * Saltar la siguiente factura
     *
     * La siguiente fecha pasa a la que sigue, sin timbrar nada.
     *
     * POST /v1/recurring_invoices/{id}/skip
     *
     * @param string $id
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'recurring_invoice',
     *     issuer: string,
     *     name: string,
     *     status: 'active'|'paused',
     *     schedule: array{frequency: 'monthly'|'weekly'|'daily', interval: int, day_of_month: int|'last'|null, hour: int, time_zone: string},
     *     next_invoice_on: string,
     *     last_invoiced_on: string|null,
     *     last_invoice: string|null,
     *     last_error: array{message: string|null}|null,
     *     send_email: bool,
     *     catch_up: 'all'|'latest'|'review',
     *     customer: array{tax_id: string, legal_name: string|null},
     *     currency: string,
     *     items: list<array{description: string, product_key: string, quantity?: float|int, unit_key?: string, unit_price: float|int}>,
     *     total: float|int|null,
     *     metadata: array<string, mixed>,
     *     created_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas-recurrentes/skip-recurring-invoice
     */
    public function skip(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/recurring_invoices/' . rawurlencode($id) . '/skip', ['idempotent' => true], $options);
    }

    /**
     * Timbrar ahora la que toca
     *
     * Timbra el periodo que ya toca (next_invoice_on es hoy o antes) sin esperar su hora. Si no
     * toca aún, 409 recurring_not_due. Si la hora llega mientras tanto, no se timbra dos veces: es
     * el mismo periodo. Si ya se está timbrando, o un envío anterior sin respuesta aún se revisa,
     * 409 request_in_progress: repítala cuando diga Retry-After.
     *
     * POST /v1/recurring_invoices/{id}/run
     *
     * @param string $id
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
     * @see https://fiscalisto.com/docs/api/referencia/facturas-recurrentes/run-recurring-invoice
     */
    public function run(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/recurring_invoices/' . rawurlencode($id) . '/run', ['idempotent' => true], $options);
    }

    /**
     * Ver su actualización por INPC
     *
     * Si su precio sube cada año lo que subió el INPC (una renta, una iguala): en qué mes, desde
     * qué INPC base, con qué tope y mínimo, y si se aplica solo o espera a que lo decida.
     *
     * GET /v1/recurring_invoices/{id}/inpc
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'recurring_invoice_inpc',
     *     livemode: bool,
     *     recurring_invoice: string,
     *     enabled: bool,
     *     month: int|null,
     *     base_period: string|null,
     *     rounding: 'cent'|'peso'|'ten'|null,
     *     cap_percent: float|int|null,
     *     floor_percent: float|int|null,
     *     apply: 'propose'|'auto'|null,
     *     notify_customer: bool|null,
     *     automatic_index: bool,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas-recurrentes/get-recurring-invoice-inpc
     */
    public function getInpc(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/recurring_invoices/' . rawurlencode($id) . '/inpc', [], $options);
    }

    /**
     * Actualizar con el INPC cada año
     *
     * Como «Actualizar con el INPC cada año» en la app: cada año, en month, su precio sube lo que
     * subió el INPC desde base_period. La primera vez month y base_period son obligatorios;
     * después, lo que no mande se queda como está. Con apply propose, el ajuste espera en GET
     * /v1/inpc_adjustments. En una empresa, lo cambia la persona que creó la llave si puede
     * cambiar precios (productos:editar); apply auto en una recurrente que se timbra sola pide
     * además que esa persona pueda timbrarla sin aprobación.
     *
     * POST /v1/recurring_invoices/{id}/inpc
     *
     * @param string $id
     * @param array{
     *     month?: int,
     *     base_period?: string,
     *     rounding?: 'cent'|'peso'|'ten',
     *     cap_percent?: float|int|null,
     *     floor_percent?: float|int|null,
     *     apply?: 'propose'|'auto',
     *     notify_customer?: bool,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'recurring_invoice_inpc',
     *     livemode: bool,
     *     recurring_invoice: string,
     *     enabled: bool,
     *     month: int|null,
     *     base_period: string|null,
     *     rounding: 'cent'|'peso'|'ten'|null,
     *     cap_percent: float|int|null,
     *     floor_percent: float|int|null,
     *     apply: 'propose'|'auto'|null,
     *     notify_customer: bool|null,
     *     automatic_index: bool,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas-recurrentes/update-recurring-invoice-inpc
     */
    public function updateInpc(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/recurring_invoices/' . rawurlencode($id) . '/inpc', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Dejar de actualizar con el INPC
     *
     * Su precio ya no sube con el INPC; un ajuste por decidir se va con ella. Contesta cómo queda
     * (enabled false).
     *
     * DELETE /v1/recurring_invoices/{id}/inpc
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'recurring_invoice_inpc',
     *     livemode: bool,
     *     recurring_invoice: string,
     *     enabled: bool,
     *     month: int|null,
     *     base_period: string|null,
     *     rounding: 'cent'|'peso'|'ten'|null,
     *     cap_percent: float|int|null,
     *     floor_percent: float|int|null,
     *     apply: 'propose'|'auto'|null,
     *     notify_customer: bool|null,
     *     automatic_index: bool,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas-recurrentes/delete-recurring-invoice-inpc
     */
    public function deleteInpc(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/recurring_invoices/' . rawurlencode($id) . '/inpc', [], $options);
    }
}
