<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Anticipos: $fiscalisto->advances.
 */
final class Advances
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Timbrar un anticipo
     *
     * La factura del anticipo: un concepto «Anticipo del bien o servicio» (84111506, ACT). amount
     * es lo que pagó el cliente con IVA. Con folio la timbra con el suyo, como en POST
     * /v1/invoices.
     *
     * POST /v1/advances
     *
     * @param array{
     *     issuer?: string,
     *     customer: string|array{tax_id: string, legal_name: string, tax_system?: string, zip?: string, email?: string|null, foreign?: array{country: string, tax_id?: string}, ieps_taxpayer?: bool},
     *     use?: string,
     *     amount: float|int,
     *     iva?: '0'|'0.16'|'0.08'|'exento',
     *     payment_form: string,
     *     currency?: string,
     *     exchange_rate?: float|int,
     *     series?: string,
     *     folio?: int|string,
     *     continue_sequence?: bool,
     *     notes?: string,
     *     send_email?: bool,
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
     * @see https://fiscalisto.com/docs/api/referencia/anticipos/create-advance
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/advances', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar anticipos sin aplicar
     *
     * Los anticipos timbrados que todavía no se aplican a una factura, con lo que queda de cada
     * uno. Filtre por customer para los de un cliente.
     *
     * GET /v1/advances
     *
     * @param array{issuer?: string, customer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{object: 'advance', uuid: string, date: string, series: string|null, folio: string|null, customer: array<string, mixed>, amount: float|int, total: float|int, remaining: float|int, iva: string, currency: string, exchange_rate: float|int|null, sat_status: 'active'|'canceled'|'not_found'|'data_mismatch'|null}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/anticipos/list-advances
     */
    public function list(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/advances', ['query' => $params], $options);
    }

    /**
     * Aplicar un anticipo
     *
     * Timbra la factura de lo vendido (el cuerpo de POST /v1/invoices) relacionada 07 al anticipo.
     * Con method egreso, también la nota de aplicación. Mande en items lo vendido completo, sin
     * restar el anticipo: con method remanente Fiscalisto lo descuenta de los conceptos con el
     * mismo IVA y agrega «CFDI por remanente de un anticipo» a su descripción. Lo que falta se
     * paga ahora (payment_form) o después (payment_method PPD). Para aplicar varios anticipos del
     * mismo cliente en la misma factura, mande los demás en additional_advances. La misma
     * Idempotency-Key continúa donde se quedó.
     *
     * POST /v1/advances/{id}/apply
     *
     * @param string $id
     * @param array{
     *     method?: 'egreso'|'remanente',
     *     amount?: float|int,
     *     conversion_rate?: float|int,
     *     additional_advances?: list<array{advance: string, amount?: float|int}>,
     *     remainder?: array{paid_now: bool, payment_form?: string},
     *     issuer?: string,
     *     branch?: string,
     *     cost_center?: string,
     *     warehouse?: string,
     *     customer?: string|array{tax_id: string, legal_name: string, tax_system?: string, zip?: string, email?: string|null, foreign?: array{country: string, tax_id?: string}, ieps_taxpayer?: bool},
     *     items: list<array{product?: string, description?: string, product_key?: string, unit_key?: string, unit_name?: string|null, sku?: string|null, quantity?: float|int, unit_price?: float|int, discount?: float|int, taxability?: '01'|'02'|'03'|'04'|'05'|'06'|'07'|'08', iva?: '0'|'0.16'|'0.08'|'exento', ieps?: float|int, ieps_factor?: 'Tasa'|'Cuota', ieps_units?: float|int, iva_retention?: float|int, isr_retention?: float|int, predial?: list<string>, pedimentos?: list<string>, third_party?: array{tax_id: string, name: string, tax_system: string, zip: string}, iedu?: array{student_name: string, curp: string, level: 'Preescolar'|'Primaria'|'Secundaria'|'Profesional técnico'|'Bachillerato o su equivalente', rvoe: string, payer_tax_id?: string|null}, used_vehicle?: array{purchase_amount: float|int, sale_amount: float|int, vehicle_key: string, make: string, type: string, model: string, engine_number?: string, serial_number?: string, niv?: string, guide_value: float|int, customs?: list<array<string, mixed>>}, hydrocarbon?: array{permit_type: string, permit_number: string, subproduct: string}, addenda?: array<string, mixed>, price_includes_tax?: bool}>,
     *     use_price_list?: bool,
     *     type?: 'I'|'T',
     *     carta_porte?: array{modes?: list<'01'|'02'|'03'|'04'>, international?: array{direction: 'Entrada'|'Salida', country: string, via: string, regimes: list<string>}, istmo?: array{origin: string, destination: string}, reverse_logistics?: bool, origin: array{tax_id: string, name?: string, foreign?: array<string, mixed>, date_time: string, distance_km?: float|int, station?: array<string, mixed>, navigation?: 'Altura'|'Cabotaje', address: array<string, mixed>}, destinations: list<array{tax_id: string, name?: string, foreign?: array<string, mixed>, date_time: string, distance_km?: float|int, station?: array<string, mixed>, navigation?: 'Altura'|'Cabotaje', address: array<string, mixed>}>, goods: list<array{product_key: string, description: string, quantity: float|int, unit_key: string, weight_kg: float|int, dimensions?: string, hazmat?: array<string, mixed>, cofepris?: array<string, mixed>, value?: float|int, currency?: string, tariff?: string, cce_uuid?: string, material?: array<string, mixed>, customs_docs?: list<array<string, mixed>>, guides?: list<array<string, mixed>>, quantities?: list<array<string, mixed>>, detail?: array<string, mixed>, stcc?: string}>, vehicle?: array{config: string, plate: string, year: int, gross_weight: float|int, permit_type: string, permit_number: string, insurer: string, policy: string, env_insurer?: string, env_policy?: string, cargo_insurer?: string, cargo_policy?: string, premium?: float|int, trailers?: list<array<string, mixed>>}, sea?: array{permit_type?: string, permit_number?: string, insurer?: string, policy?: string, vessel_type: string, registration: string, imo: string, year?: int, vessel_name?: string, flag: string, gross_tonnage: float|int, cargo_type: string, length?: float|int, beam?: float|int, draft?: float|int, depth?: float|int, line?: string, agent_name: string, agent_authorization: string, voyage?: string, bill_of_lading?: string, temp_permit?: string, containers?: list<array<string, mixed>>}, air?: array{permit_type: string, permit_number: string, aircraft?: string, insurer?: string, policy?: string, waybill: string, contract_place?: string, carrier: string, shipper?: array<string, mixed>, rate_charge?: float|int}, rail?: array{service: string, traffic: string, insurer?: string, policy?: string, rights?: list<array<string, mixed>>, cars: list<array<string, mixed>>}, drivers: list<array{tax_id: string|'', license: string, name: string, foreign?: array<string, mixed>}>, figures?: list<array{type: '02'|'03'|'04'|'05', tax_id?: string, foreign?: array<string, mixed>, name: string, parts?: list<string>, address?: array<string, mixed>}>},
     *     carta_porte_exemption?: '2.7.7.2.1'|'2.7.7.2.2'|'2.7.7.2.3',
     *     notarios?: array{properties: list<array{type: '01'|'02'|'03'|'04'|'05', street: string, exterior?: string, interior?: string, colony?: string, locality?: string, reference?: string, municipality: string, state: string, country?: string, zip: string}>, operation: array{instrument_number: int, date: string, amount: float|int, subtotal: float|int, iva: float|int}, notary: array{curp: string, notary_number: int, state: string, adscription?: string}, seller: array{co_ownership: bool, parties: list<array<string, mixed>>}, buyer: array{co_ownership: bool, parties: list<array<string, mixed>>}},
     *     aerolineas?: array{tua: float|int, other_charges?: list<array{code: string, amount: float|int}>},
     *     divisas?: array{operation_type: 'compra'|'venta'},
     *     detallista?: array{document_status?: 'ORIGINAL'|'COPY'|'REEMPLAZA'|'DELETE', order_number: string, order_date?: string, delivery_note?: string, delivery_date?: string, buyer_gln: string, buyer_contact?: string, seller_gln: string, seller_id: string, ship_to_gln?: string, ship_to_name?: string, payment_days?: int, line_gtins?: list<string>},
     *     obras_arte?: array{asset_type: '01'|'02'|'03'|'04', other_asset_type?: string, title_acquired: '01'|'02'|'03'|'04'|'05', other_title_acquired?: string, subtotal?: float|int, iva?: float|int, acquisition_date: string, characteristics: '01'|'02'|'03'|'04'|'05'|'06'|'07'},
     *     pago_en_especie?: array{cve_pic: string, folio_sol_don: string, art_piece_name: string, art_piece_technique: string, art_piece_year: string, art_piece_dimensions: string},
     *     servicio_parcial?: array{permit_number: string, property: array{street: string, exterior?: string, interior?: string, colony?: string, locality?: string, reference?: string, municipality: string, state: string, zip: string}},
     *     ine?: array{process: 'Ordinario'|'Precampaña'|'Campaña', committee?: 'Ejecutivo Nacional'|'Ejecutivo Estatal'|'Directivo Estatal', accounting_id?: string, entities?: list<array{key: string, scope?: 'Local'|'Federal', accounting_ids?: list<string>}>},
     *     leyendas?: list<array{text: string, disposition?: string, norm?: string}>,
     *     donation?: array{in_kind?: bool, deducted?: bool},
     *     local_taxes?: list<array{retention: bool, name: string, rate: float|int, amount: float|int}>,
     *     export?: '01'|'02'|'03'|'04',
     *     comercio_exterior?: array{motive?: '99'|'01'|'02'|'03'|'04'|'05', owners?: list<array{tax_id: string, country: string}>, incoterm?: string, certificate?: string, usd_rate: float|int, issuer_curp?: string, issuer_address?: array{street: string, exterior?: string, interior?: string, zip?: string}, receiver_address?: array{street: string, exterior?: string, interior?: string, colony?: string, locality?: string, municipality?: string, state?: string, country: string, zip: string}, recipient?: array{name?: string, tax_id?: string, address: array<string, mixed>}, goods: list<array{id?: string, tariff?: string, unit?: string, quantity?: float|int, unit_value_usd?: float|int}>, notes?: string},
     *     global?: array{periodicity: string, months: string, year: int, keep_concepts?: bool},
     *     use?: string,
     *     payment_form?: string,
     *     payment_method?: 'PUE'|'PPD',
     *     paid_later?: bool,
     *     due_date?: string,
     *     currency?: string,
     *     series?: string,
     *     notes?: string,
     *     payment_reference?: string,
     *     payment_terms?: string,
     *     pdf_language?: 'es'|'en'|'bi',
     *     addenda?: array{type: 'walmart'|'soriana'|'liverpool'|'homedepot'|'chedraui'|'femsa'|'coppel'|'autozone'|'bimbo'|'mabe'|'pemex'|'cfe'|'generic', values: array<string, mixed>, customer?: array<string, mixed>},
     *     related?: array{relationship: string, uuids: list<string>},
     *     exchange_rate?: float|int,
     *     folio?: int,
     *     continue_sequence?: bool,
     *     date?: string,
     *     send_email?: bool,
     *     email_cc?: string|null,
     *     metadata?: array<string, mixed>,
     *     draft?: bool,
     *     async?: bool,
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
     * @see https://fiscalisto.com/docs/api/referencia/anticipos/apply-advance
     */
    public function apply(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/advances/' . rawurlencode($id) . '/apply', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Revisar la aplicación de un anticipo sin timbrar
     *
     * El mismo cuerpo y las mismas revisiones que POST /v1/advances/{id}/apply, sin timbrar, sin
     * tomar nada del anticipo y sin usar timbres: devuelve la factura como se timbraría ahora, con
     * el descuento de cada concepto, el IVA y el total que calcula Fiscalisto, el XML sin sellar
     * y, en advance_application, cuánto se aplica de cada anticipo, cuánto le queda y cuánto debe
     * el cliente (amount_due). No pide Idempotency-Key y sirve con una llave de solo lectura.
     *
     * POST /v1/advances/{id}/apply/preview
     *
     * @param string $id
     * @param array{
     *     method?: 'egreso'|'remanente',
     *     amount?: float|int,
     *     conversion_rate?: float|int,
     *     additional_advances?: list<array{advance: string, amount?: float|int}>,
     *     remainder?: array{paid_now: bool, payment_form?: string},
     *     issuer?: string,
     *     branch?: string,
     *     cost_center?: string,
     *     warehouse?: string,
     *     customer?: string|array{tax_id: string, legal_name: string, tax_system?: string, zip?: string, email?: string|null, foreign?: array{country: string, tax_id?: string}, ieps_taxpayer?: bool},
     *     items: list<array{product?: string, description?: string, product_key?: string, unit_key?: string, unit_name?: string|null, sku?: string|null, quantity?: float|int, unit_price?: float|int, discount?: float|int, taxability?: '01'|'02'|'03'|'04'|'05'|'06'|'07'|'08', iva?: '0'|'0.16'|'0.08'|'exento', ieps?: float|int, ieps_factor?: 'Tasa'|'Cuota', ieps_units?: float|int, iva_retention?: float|int, isr_retention?: float|int, predial?: list<string>, pedimentos?: list<string>, third_party?: array{tax_id: string, name: string, tax_system: string, zip: string}, iedu?: array{student_name: string, curp: string, level: 'Preescolar'|'Primaria'|'Secundaria'|'Profesional técnico'|'Bachillerato o su equivalente', rvoe: string, payer_tax_id?: string|null}, used_vehicle?: array{purchase_amount: float|int, sale_amount: float|int, vehicle_key: string, make: string, type: string, model: string, engine_number?: string, serial_number?: string, niv?: string, guide_value: float|int, customs?: list<array<string, mixed>>}, hydrocarbon?: array{permit_type: string, permit_number: string, subproduct: string}, addenda?: array<string, mixed>, price_includes_tax?: bool}>,
     *     use_price_list?: bool,
     *     type?: 'I'|'T',
     *     carta_porte?: array{modes?: list<'01'|'02'|'03'|'04'>, international?: array{direction: 'Entrada'|'Salida', country: string, via: string, regimes: list<string>}, istmo?: array{origin: string, destination: string}, reverse_logistics?: bool, origin: array{tax_id: string, name?: string, foreign?: array<string, mixed>, date_time: string, distance_km?: float|int, station?: array<string, mixed>, navigation?: 'Altura'|'Cabotaje', address: array<string, mixed>}, destinations: list<array{tax_id: string, name?: string, foreign?: array<string, mixed>, date_time: string, distance_km?: float|int, station?: array<string, mixed>, navigation?: 'Altura'|'Cabotaje', address: array<string, mixed>}>, goods: list<array{product_key: string, description: string, quantity: float|int, unit_key: string, weight_kg: float|int, dimensions?: string, hazmat?: array<string, mixed>, cofepris?: array<string, mixed>, value?: float|int, currency?: string, tariff?: string, cce_uuid?: string, material?: array<string, mixed>, customs_docs?: list<array<string, mixed>>, guides?: list<array<string, mixed>>, quantities?: list<array<string, mixed>>, detail?: array<string, mixed>, stcc?: string}>, vehicle?: array{config: string, plate: string, year: int, gross_weight: float|int, permit_type: string, permit_number: string, insurer: string, policy: string, env_insurer?: string, env_policy?: string, cargo_insurer?: string, cargo_policy?: string, premium?: float|int, trailers?: list<array<string, mixed>>}, sea?: array{permit_type?: string, permit_number?: string, insurer?: string, policy?: string, vessel_type: string, registration: string, imo: string, year?: int, vessel_name?: string, flag: string, gross_tonnage: float|int, cargo_type: string, length?: float|int, beam?: float|int, draft?: float|int, depth?: float|int, line?: string, agent_name: string, agent_authorization: string, voyage?: string, bill_of_lading?: string, temp_permit?: string, containers?: list<array<string, mixed>>}, air?: array{permit_type: string, permit_number: string, aircraft?: string, insurer?: string, policy?: string, waybill: string, contract_place?: string, carrier: string, shipper?: array<string, mixed>, rate_charge?: float|int}, rail?: array{service: string, traffic: string, insurer?: string, policy?: string, rights?: list<array<string, mixed>>, cars: list<array<string, mixed>>}, drivers: list<array{tax_id: string|'', license: string, name: string, foreign?: array<string, mixed>}>, figures?: list<array{type: '02'|'03'|'04'|'05', tax_id?: string, foreign?: array<string, mixed>, name: string, parts?: list<string>, address?: array<string, mixed>}>},
     *     carta_porte_exemption?: '2.7.7.2.1'|'2.7.7.2.2'|'2.7.7.2.3',
     *     notarios?: array{properties: list<array{type: '01'|'02'|'03'|'04'|'05', street: string, exterior?: string, interior?: string, colony?: string, locality?: string, reference?: string, municipality: string, state: string, country?: string, zip: string}>, operation: array{instrument_number: int, date: string, amount: float|int, subtotal: float|int, iva: float|int}, notary: array{curp: string, notary_number: int, state: string, adscription?: string}, seller: array{co_ownership: bool, parties: list<array<string, mixed>>}, buyer: array{co_ownership: bool, parties: list<array<string, mixed>>}},
     *     aerolineas?: array{tua: float|int, other_charges?: list<array{code: string, amount: float|int}>},
     *     divisas?: array{operation_type: 'compra'|'venta'},
     *     detallista?: array{document_status?: 'ORIGINAL'|'COPY'|'REEMPLAZA'|'DELETE', order_number: string, order_date?: string, delivery_note?: string, delivery_date?: string, buyer_gln: string, buyer_contact?: string, seller_gln: string, seller_id: string, ship_to_gln?: string, ship_to_name?: string, payment_days?: int, line_gtins?: list<string>},
     *     obras_arte?: array{asset_type: '01'|'02'|'03'|'04', other_asset_type?: string, title_acquired: '01'|'02'|'03'|'04'|'05', other_title_acquired?: string, subtotal?: float|int, iva?: float|int, acquisition_date: string, characteristics: '01'|'02'|'03'|'04'|'05'|'06'|'07'},
     *     pago_en_especie?: array{cve_pic: string, folio_sol_don: string, art_piece_name: string, art_piece_technique: string, art_piece_year: string, art_piece_dimensions: string},
     *     servicio_parcial?: array{permit_number: string, property: array{street: string, exterior?: string, interior?: string, colony?: string, locality?: string, reference?: string, municipality: string, state: string, zip: string}},
     *     ine?: array{process: 'Ordinario'|'Precampaña'|'Campaña', committee?: 'Ejecutivo Nacional'|'Ejecutivo Estatal'|'Directivo Estatal', accounting_id?: string, entities?: list<array{key: string, scope?: 'Local'|'Federal', accounting_ids?: list<string>}>},
     *     leyendas?: list<array{text: string, disposition?: string, norm?: string}>,
     *     donation?: array{in_kind?: bool, deducted?: bool},
     *     local_taxes?: list<array{retention: bool, name: string, rate: float|int, amount: float|int}>,
     *     export?: '01'|'02'|'03'|'04',
     *     comercio_exterior?: array{motive?: '99'|'01'|'02'|'03'|'04'|'05', owners?: list<array{tax_id: string, country: string}>, incoterm?: string, certificate?: string, usd_rate: float|int, issuer_curp?: string, issuer_address?: array{street: string, exterior?: string, interior?: string, zip?: string}, receiver_address?: array{street: string, exterior?: string, interior?: string, colony?: string, locality?: string, municipality?: string, state?: string, country: string, zip: string}, recipient?: array{name?: string, tax_id?: string, address: array<string, mixed>}, goods: list<array{id?: string, tariff?: string, unit?: string, quantity?: float|int, unit_value_usd?: float|int}>, notes?: string},
     *     global?: array{periodicity: string, months: string, year: int, keep_concepts?: bool},
     *     use?: string,
     *     payment_form?: string,
     *     payment_method?: 'PUE'|'PPD',
     *     paid_later?: bool,
     *     due_date?: string,
     *     currency?: string,
     *     series?: string,
     *     notes?: string,
     *     payment_reference?: string,
     *     payment_terms?: string,
     *     pdf_language?: 'es'|'en'|'bi',
     *     addenda?: array{type: 'walmart'|'soriana'|'liverpool'|'homedepot'|'chedraui'|'femsa'|'coppel'|'autozone'|'bimbo'|'mabe'|'pemex'|'cfe'|'generic', values: array<string, mixed>, customer?: array<string, mixed>},
     *     related?: array{relationship: string, uuids: list<string>},
     *     exchange_rate?: float|int,
     *     folio?: int,
     *     continue_sequence?: bool,
     *     date?: string,
     *     send_email?: bool,
     *     email_cc?: string|null,
     *     metadata?: array<string, mixed>,
     *     draft?: bool,
     *     async?: bool,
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
     * @see https://fiscalisto.com/docs/api/referencia/anticipos/preview-apply-advance
     */
    public function previewApply(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/advances/' . rawurlencode($id) . '/apply/preview', ['body' => $params, 'idempotent' => true], $options);
    }
}
