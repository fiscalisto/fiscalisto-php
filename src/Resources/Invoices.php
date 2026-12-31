<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Facturas: $fiscalisto->invoices.
 */
final class Invoices
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Timbrar una factura
     *
     * Revisa la factura con las reglas del SAT, la sella y la timbra en una sola llamada. Responde
     * con la factura timbrada (status valid) o, si el PAC tarda o el SAT no responde, 202 en
     * processing: Fiscalisto la reintenta sola y invoice.stamped avisa. Con async: true responde
     * 202 de inmediato y timbra después. Lo que puede omitir tiene el valor usual: PUE, MXN, uso
     * G03 (S01 con un régimen que no lo admite, como 605 y 616), objeto de impuesto 02, IVA 16%,
     * cantidad 1, unidad H87 si la clave es de un bien y E48 si es de un servicio.
     *
     * POST /v1/invoices
     *
     * @param array{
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
     * @see https://fiscalisto.com/docs/api/referencia/facturas/create-invoice
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/invoices', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar facturas
     *
     * Las más recientes primero.
     *
     * GET /v1/invoices
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     status?: 'valid'|'pending'|'canceled'|'rejected'|'processing'|'draft',
     *     type?: 'I'|'E'|'P'|'T'|'N',
     *     customer?: string,
     *     customer_search?: string,
     *     payment_method?: 'PUE'|'PPD',
     *     payment_status?: 'unpaid'|'partial'|'open'|'paid',
     *     'date[gte]'?: string,
     *     'date[gt]'?: string,
     *     'date[lte]'?: string,
     *     'date[lt]'?: string,
     *     related_to?: string,
     *     cost_center?: string,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     *     metadata?: array<string, mixed>,
     *     created_gte?: string,
     *     created_lte?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'invoice', issuer: string, branch: string|null, cost_center: string|null, type: 'I'|'E'|'P'|'T'|'N', status: 'draft'|'processing'|'pending'|'valid'|'rejected'|'canceled', uuid: string|null, series: string|null, folio: string|null, date: string|null, customer: array<string, mixed>, use: string|null, payment_form: string|null, payment_method: string|null, payment_terms: string|null, notes: string|null, payment_reference: string|null, currency: string, exchange_rate: float|int|null, items: list<array<string, mixed>>, subtotal: float|int|null, discount: float|int|null, taxes: array<string, mixed>|null, total: float|int|null, payment_status: 'paid'|'partial'|'unpaid'|null, amount_due: float|int|null, amount_paid: float|int|null, paid_on: string|null, due_date: string|null, related: array<string, mixed>|null, payment?: array<string, mixed>|null, payroll?: array<string, mixed>, global?: array<string, mixed>, cancellation: array<string, mixed>|null, email: array<string, mixed>|null, error: array<string, mixed>|null, processing_reason?: string, recurring_invoice: string|null, tickets: list<string>, origin: array<string, mixed>|null, created_at: string|null, metadata: array<string, mixed>, draft?: array<string, mixed>, warnings?: list<string>, email_pending?: true, email_error?: string, substitutes?: array<string, mixed>, advance_application?: array<string, mixed>}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas/list-invoices
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/invoices', $params, $options);
    }

    /**
     * Revisar una factura sin timbrar
     *
     * El mismo cuerpo y las mismas revisiones que POST /v1/invoices, sin timbrar ni usar timbres:
     * devuelve la factura como se timbraría ahora (con los datos fiscales del emisor, el siguiente
     * folio, el subtotal, los impuestos y el total que calcula Fiscalisto), los avisos (un cliente
     * en las listas del SAT, un duplicado) y el XML sin sellar (unsigned_xml). Úsela para mostrar
     * el total antes de cobrar o para validar en su sistema; si algo falla, invoice_invalid como
     * al timbrar. No pide Idempotency-Key y sirve con una llave de solo lectura.
     *
     * POST /v1/invoices/preview
     *
     * @param array{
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
     * @see https://fiscalisto.com/docs/api/referencia/facturas/preview-invoice
     */
    public function preview(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/invoices/preview', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Buscar facturas
     *
     * Con un lenguaje de búsqueda, como el de Stripe: campo:'valor' (igual, sin importar
     * mayúsculas), campo~'valor' (contiene, 3 caracteres o más), >, >=, < y <= en números y
     * fechas, -campo:'valor' (no) y campo:null; hasta 10 cláusulas unidas con AND o con OR. Se
     * busca por customer (RFC), customer_name, uuid, series, folio, total, status (valid, pending,
     * canceled, rejected o processing), created y metadata (metadata['order_id']:'123', con la
     * llave entre corchetes). Los más recientes primero, por páginas como las listas. Una búsqueda
     * que no se entiende responde search_query_invalid diciendo dónde.
     *
     * GET /v1/invoices/search
     *
     * @param array{
     *     query: string,
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     *     metadata?: array<string, mixed>,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'invoice', issuer: string, branch: string|null, cost_center: string|null, type: 'I'|'E'|'P'|'T'|'N', status: 'draft'|'processing'|'pending'|'valid'|'rejected'|'canceled', uuid: string|null, series: string|null, folio: string|null, date: string|null, customer: array<string, mixed>, use: string|null, payment_form: string|null, payment_method: string|null, payment_terms: string|null, notes: string|null, payment_reference: string|null, currency: string, exchange_rate: float|int|null, items: list<array<string, mixed>>, subtotal: float|int|null, discount: float|int|null, taxes: array<string, mixed>|null, total: float|int|null, payment_status: 'paid'|'partial'|'unpaid'|null, amount_due: float|int|null, amount_paid: float|int|null, paid_on: string|null, due_date: string|null, related: array<string, mixed>|null, payment?: array<string, mixed>|null, payroll?: array<string, mixed>, global?: array<string, mixed>, cancellation: array<string, mixed>|null, email: array<string, mixed>|null, error: array<string, mixed>|null, processing_reason?: string, recurring_invoice: string|null, tickets: list<string>, origin: array<string, mixed>|null, created_at: string|null, metadata: array<string, mixed>, draft?: array<string, mixed>, warnings?: list<string>, email_pending?: true, email_error?: string, substitutes?: array<string, mixed>, advance_application?: array<string, mixed>}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas/search-invoices
     */
    public function search(array $params, array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/invoices/search', $params, $options);
    }

    /**
     * Ver una factura
     *
     * Por su id (inv_…) o por su folio fiscal (UUID). Un borrador responde con status draft; ya
     * timbrado, su id responde con la factura timbrada (que tiene su propio id).
     *
     * GET /v1/invoices/{id}
     *
     * @param string $id
     * @param array{issuer?: string, refresh?: bool} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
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
     * @see https://fiscalisto.com/docs/api/referencia/facturas/get-invoice
     */
    public function get(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/invoices/' . rawurlencode($id), ['query' => $params], $options);
    }

    /**
     * Actualizar una factura o un borrador
     *
     * Un borrador (status draft) se cambia completo: mande la factura entera, con el mismo cuerpo
     * y las mismas revisiones que POST /v1/invoices (un error responde invoice_invalid; los avisos
     * vienen en warnings); metadata que no mande se queda como estaba. Si esperaba la aprobación
     * de un administrador en Fiscalisto, la solicitud se retira. De una factura timbrada solo
     * cambia lo que no toca el CFDI: su centro de costo (cost_center, o null para quitárselo; los
     * complementos de pago y los traslados no llevan) y la nota para el cliente del PDF (notes, o
     * null para quitarla; el XML no cambia y el siguiente PDF y correo ya la llevan).
     *
     * POST /v1/invoices/{id}
     *
     * @param string $id
     * @param array{
     *     issuer?: string,
     *     branch?: string,
     *     cost_center?: string,
     *     warehouse?: string,
     *     customer?: string|array{tax_id: string, legal_name: string, tax_system?: string, zip?: string, email?: string|null, foreign?: array{country: string, tax_id?: string}, ieps_taxpayer?: bool},
     *     items?: list<array{product?: string, description?: string, product_key?: string, unit_key?: string, unit_name?: string|null, sku?: string|null, quantity?: float|int, unit_price?: float|int, discount?: float|int, taxability?: '01'|'02'|'03'|'04'|'05'|'06'|'07'|'08', iva?: '0'|'0.16'|'0.08'|'exento', ieps?: float|int, ieps_factor?: 'Tasa'|'Cuota', ieps_units?: float|int, iva_retention?: float|int, isr_retention?: float|int, predial?: list<string>, pedimentos?: list<string>, third_party?: array{tax_id: string, name: string, tax_system: string, zip: string}, iedu?: array{student_name: string, curp: string, level: 'Preescolar'|'Primaria'|'Secundaria'|'Profesional técnico'|'Bachillerato o su equivalente', rvoe: string, payer_tax_id?: string|null}, used_vehicle?: array{purchase_amount: float|int, sale_amount: float|int, vehicle_key: string, make: string, type: string, model: string, engine_number?: string, serial_number?: string, niv?: string, guide_value: float|int, customs?: list<array<string, mixed>>}, hydrocarbon?: array{permit_type: string, permit_number: string, subproduct: string}, addenda?: array<string, mixed>, price_includes_tax?: bool}>,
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
     * @see https://fiscalisto.com/docs/api/referencia/facturas/update-invoice
     */
    public function update(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/invoices/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Borrar un borrador
     *
     * Borra un borrador (status draft), hecho con la API o en Fiscalisto. Una factura timbrada no
     * se borra: responde invoice_not_draft; cancélela con POST /v1/invoices/{id}/cancel.
     *
     * DELETE /v1/invoices/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, object: string, deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas/delete-invoice
     */
    public function delete(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/invoices/' . rawurlencode($id), [], $options);
    }

    /**
     * Timbrar un borrador
     *
     * Timbra un borrador tal como está guardado (no lleva cuerpo; cámbielo antes con POST
     * /v1/invoices/{id}), con las mismas revisiones y respuestas que POST /v1/invoices: 201
     * timbrada, o 202 en processing si el PAC tarda. Pide Idempotency-Key; además, un borrador se
     * timbra una sola vez aunque lo timbren a la vez desde la API y desde Fiscalisto. Ya timbrado,
     * responde con esa factura. Uno que espera la aprobación de un administrador responde
     * draft_awaiting_approval.
     *
     * POST /v1/invoices/{id}/stamp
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
     * @see https://fiscalisto.com/docs/api/referencia/facturas/stamp-invoice
     */
    public function stamp(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/invoices/' . rawurlencode($id) . '/stamp', ['idempotent' => true], $options);
    }

    /**
     * Descargar el PDF
     *
     * La representación impresa del CFDI, como la recibe su cliente. En vez del id puede usar el
     * UUID (con issuer si la cuenta tiene varios emisores).
     *
     * GET /v1/invoices/{id}/pdf
     *
     * @param string $id
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return string Los bytes del PDF.
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas/get-invoice-pdf
     */
    public function pdf(string $id, array $params = [], array $options = []): string
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/invoices/' . rawurlencode($id) . '/pdf', ['query' => $params, 'as' => 'bytes'], $options);
    }

    /**
     * Descargar el XML
     *
     * El CFDI timbrado, tal como lo tiene el SAT. Puede descargarlo directamente por id o UUID
     * (con issuer si tiene varios emisores).
     *
     * GET /v1/invoices/{id}/xml
     *
     * @param string $id
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return string El XML.
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas/get-invoice-xml
     */
    public function xml(string $id, array $params = [], array $options = []): string
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/invoices/' . rawurlencode($id) . '/xml', ['query' => $params, 'as' => 'text'], $options);
    }

    /**
     * Descargar el acuse de cancelación
     *
     * El acuse de cancelación del SAT (XML firmado por el SAT) de una factura cancelada: la prueba
     * de que el SAT la canceló y cuándo. Antes de que el SAT la cancele (status valid o pending),
     * 409 invoice_not_canceled.
     *
     * GET /v1/invoices/{id}/cancellation_receipt
     *
     * @param string $id
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return string El XML.
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas/get-invoice-cancellation-receipt
     */
    public function cancellationReceipt(string $id, array $params = [], array $options = []): string
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/invoices/' . rawurlencode($id) . '/cancellation_receipt', ['query' => $params, 'as' => 'text'], $options);
    }

    /**
     * Enviar por correo
     *
     * Manda el PDF y el XML con el diseño de Fiscalisto. Sin `to`, al correo del cliente. Con la
     * misma Idempotency-Key no se manda dos veces.
     *
     * POST /v1/invoices/{id}/send
     *
     * @param string $id
     * @param array{to?: string, cc?: string|null} $params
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
     * @see https://fiscalisto.com/docs/api/referencia/facturas/send-invoice
     */
    public function send(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/invoices/' . rawurlencode($id) . '/send', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Cancelar una factura
     *
     * Pide la cancelación al SAT. Si el cliente debe aceptarla queda en pending (escuche
     * invoice.canceled o invoice.cancellation_rejected). No usa timbres. El SAT registra cada
     * comprobante unos minutos después de timbrarlo: si lo cancela antes, contesta 409
     * cancellation_too_early con Retry-After; repita la misma solicitud.
     *
     * POST /v1/invoices/{id}/cancel
     *
     * @param string $id
     * @param array{
     *     motive?: '01'|'02'|'03'|'04',
     *     substitution?: string,
     *     notify_customer?: bool,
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
     * @see https://fiscalisto.com/docs/api/referencia/facturas/cancel-invoice
     */
    public function cancel(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/invoices/' . rawurlencode($id) . '/cancel', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Sustituir una factura
     *
     * Timbra la factura corregida (el mismo cuerpo que POST /v1/invoices, relacionada 04) y
     * cancela la anterior con motivo 01.
     *
     * POST /v1/invoices/{id}/substitute
     *
     * @param string $id
     * @param array{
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
     * @see https://fiscalisto.com/docs/api/referencia/facturas/substitute-invoice
     */
    public function substitute(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/invoices/' . rawurlencode($id) . '/substitute', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Marcar pagada
     *
     * Una factura PUE timbrada con paid_later (o marcada por cobrar) ya se pagó: queda paid, con
     * paid_on el día que indique (hoy si no), y llega invoice.paid. Una PPD se paga con su
     * complemento de pago (POST /v1/payments).
     *
     * POST /v1/invoices/{id}/mark_paid
     *
     * @param string $id
     * @param array{paid_on?: string} $params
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
     * @see https://fiscalisto.com/docs/api/referencia/cuentas-por-cobrar/mark-invoice-paid
     */
    public function markPaid(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/invoices/' . rawurlencode($id) . '/mark_paid', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Marcar por cobrar
     *
     * Una factura PUE que el cliente aún no paga (le paga este mes): queda unpaid hasta POST
     * /v1/invoices/{id}/mark_paid. Si el mes termina sin pago, la ley pide sustituirla por una PPD
     * (regla 2.7.1.38 de la RMF 2027).
     *
     * POST /v1/invoices/{id}/mark_unpaid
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
     * @see https://fiscalisto.com/docs/api/referencia/cuentas-por-cobrar/mark-invoice-unpaid
     */
    public function markUnpaid(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/invoices/' . rawurlencode($id) . '/mark_unpaid', ['idempotent' => true], $options);
    }

    /**
     * Cambiar el cobro en línea de una factura
     *
     * Por encima de las reglas, para una factura de ingreso timbrada: auto (las reglas), allow,
     * stripe, mercadopago u off (solo transferencia). En una empresa, lo hace la persona que creó
     * la llave si puede timbrar o administra las cuentas; todo menos off pide empresa:cuentas.
     *
     * POST /v1/invoices/{id}/online_payment
     *
     * @param string $id
     * @param array{mode: 'auto'|'allow'|'off'|'stripe'|'mercadopago'} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'invoice_online_payment',
     *     issuer: string,
     *     livemode: bool,
     *     invoice: string,
     *     mode: 'auto'|'allow'|'off'|'stripe'|'mercadopago',
     *     stripe: bool,
     *     mercadopago: bool,
     *     reason: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cuentas-por-cobrar/set-invoice-online-payment
     */
    public function setOnlinePayment(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/invoices/' . rawurlencode($id) . '/online_payment', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Ver lo que queda por acreditar de una factura
     *
     * Cuánto acreditaron sus notas de crédito, cuánto queda antes y después de impuestos, las
     * unidades que quedan por devolver de cada concepto y los ids de las notas.
     *
     * GET /v1/invoices/{id}/creditable
     *
     * @param string $id
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'creditable',
     *     livemode: bool,
     *     invoice: string,
     *     uuid: string,
     *     currency: string,
     *     subtotal: float|int,
     *     amount_credited: float|int,
     *     amount_available: float|int,
     *     total_available: float|int|null,
     *     items: list<array{item: int, description: string, quantity: float|int, quantity_available: float|int, amount: float|int, amount_available: float|int}>,
     *     credit_notes: list<array{id: string|null, uuid: string|null, amount: float|int}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/pagos-y-notas-de-credito/get-invoice-creditable
     */
    public function creditable(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/invoices/' . rawurlencode($id) . '/creditable', ['query' => $params], $options);
    }

    /**
     * Crear un enlace para descargar una factura
     *
     * Como «Compartir» en la app: un enlace que abre cualquiera que lo tenga, sin llave, para
     * descargar el PDF y el XML de una factura timbrada y vigente, hasta que vence (1 día por
     * omisión, hasta 30). Una que no está vigente contesta 409 invoice_not_valid.
     *
     * POST /v1/invoices/{id}/share_link
     *
     * @param string $id
     * @param array{days?: int} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'invoice_share_link',
     *     livemode: bool,
     *     invoice: string,
     *     url: string,
     *     pdf_url: string,
     *     xml_url: string,
     *     expires_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas/create-invoice-share-link
     */
    public function createShareLink(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/invoices/' . rawurlencode($id) . '/share_link', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Duplicar una factura en un borrador
     *
     * Como «Duplicar» en la app: un borrador nuevo (status draft) con el mismo cliente, conceptos
     * y condiciones de pago que una factura de ingreso timbrada; nunca se timbra solo. Cámbielo
     * con POST /v1/invoices/{id} y timbrelo con POST /v1/invoices/{id}/stamp. Con substitute: true
     * es «Corregir (sustituir)»: al timbrarlo se cancela la original. Una factura timbrada fuera
     * de Fiscalisto se copia de su XML: su cliente sale de Clientes y, si no está ahí, el borrador
     * queda sin cliente (customer null) hasta que se lo pone. Agrega el cliente a Clientes solo si
     * quien creó la llave puede editar Clientes.
     *
     * POST /v1/invoices/{id}/duplicate
     *
     * @param string $id
     * @param array{substitute?: bool} $params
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
     * @see https://fiscalisto.com/docs/api/referencia/facturas/duplicate-invoice
     */
    public function duplicate(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/invoices/' . rawurlencode($id) . '/duplicate', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Reintentar ahora una factura en cola
     *
     * Como «Reintentar ahora»: la manda al PAC ya, en vez de esperar su siguiente intento.
     * Contesta la factura: 200 si se timbró (o el PAC la rechazó), 202 si sigue en cola. Una que
     * no está en cola contesta 409 invoice_not_queued.
     *
     * POST /v1/invoices/{id}/retry_stamp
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
     * @see https://fiscalisto.com/docs/api/referencia/facturas/retry-queued-invoice
     */
    public function retryStamp(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/invoices/' . rawurlencode($id) . '/retry_stamp', ['idempotent' => true], $options);
    }

    /**
     * Descartar una factura en cola
     *
     * Como «Descartar»: la saca de la cola y nunca se vuelve a mandar. Antes se revisa si el PAC
     * ya la tiene: si la tiene, queda registrada como timbrada. Contesta 202 mientras el PAC
     * confirma que no la timbró. Una que no está en cola contesta 409 invoice_not_queued.
     *
     * POST /v1/invoices/{id}/discard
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
     * @see https://fiscalisto.com/docs/api/referencia/facturas/discard-queued-invoice
     */
    public function discard(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/invoices/' . rawurlencode($id) . '/discard', ['idempotent' => true], $options);
    }
}
