<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Autofactura: $fiscalisto->tickets.
 */
final class Tickets
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Registrar un ticket
     *
     * Una venta que su comprador factura él mismo: con el código (code) y el total en el portal
     * del emisor (url, que puede incrustar en su página con fiscalisto.js), da sus datos fiscales
     * y la factura se timbra al momento con los timbres de su cuenta. Lo que nadie factura entra
     * solo en la factura global del periodo. Registrar otra vez la misma venta con su folio
     * contesta el ticket que ya existe (los reintentos son seguros); con otro total, forma de
     * pago, fecha, sucursal o conceptos, o si ese ticket se canceló, 409 `ticket_folio_taken` y no
     * se registra nada. Para corregirlo, POST /v1/tickets/{id}. Una venta de varios conceptos (el
     * folio de un hotel) va en lines, cada uno con su clave SAT, descripción, impuestos y monto.
     *
     * POST /v1/tickets
     *
     * @param array{
     *     issuer?: string,
     *     folio: string,
     *     total?: float|int,
     *     currency?: string,
     *     exchange_rate?: float|int|null,
     *     tip?: float|int,
     *     payment_form: string,
     *     sold_at?: string,
     *     product?: string,
     *     description?: string,
     *     product_key?: string,
     *     unit_key?: string,
     *     iva?: '0'|'0.16'|'0.08'|'exento',
     *     local_taxes?: list<array{retention: bool, name: string, rate: float|int}>,
     *     ieps?: float|int|null,
     *     ieps_factor?: 'Tasa'|'Cuota',
     *     buyer?: array{name?: string, email?: string},
     *     branch?: string,
     *     lines?: list<array{product?: string, description?: string, product_key?: string, unit_key?: string, iva?: '0'|'0.16'|'0.08'|'exento', local_taxes?: list<array{retention: bool, name: string, rate: float|int}>, ieps?: float|int|null, ieps_factor?: 'Tasa'|'Cuota', detail?: string, quantity?: float|int, total: float|int}>,
     *     metadata?: array<string, mixed>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'ticket',
     *     issuer: string,
     *     folio: string,
     *     code: string,
     *     status: 'pending'|'invoiced'|'global'|'canceled',
     *     url: string|null,
     *     total: float|int,
     *     currency: string,
     *     exchange_rate: float|int|null,
     *     tip: float|int,
     *     payment_form: string,
     *     description: string,
     *     product_key: string,
     *     lines: list<array{product: string|null, description: string, product_key: string, unit_key: string, iva: string|null, local_taxes: list<array<string, mixed>>, ieps: float|int|null, ieps_factor: 'Tasa'|'Cuota'|null, detail: string|null, quantity: float|int, total: float|int}>,
     *     sold_at: string,
     *     invoiceable_until: string,
     *     invoice: string|null,
     *     global_invoice: string|null,
     *     global_on_hold: bool,
     *     invoiced_amount: float|int,
     *     customer: array{tax_id: string, legal_name: string|null}|null,
     *     branch: string|null,
     *     buyer: array{name: string|null, email: string|null}|null,
     *     metadata: array<string, mixed>,
     *     created_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/autofactura/create-ticket
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/tickets', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar tickets
     *
     * Del más reciente al más antiguo por fecha de venta.
     *
     * GET /v1/tickets
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     status?: 'pending'|'invoiced'|'global'|'canceled'|'cancelled',
     *     'sold_at[gte]'?: string,
     *     'sold_at[gt]'?: string,
     *     'sold_at[lte]'?: string,
     *     'sold_at[lt]'?: string,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     *     metadata?: array<string, mixed>,
     *     sold_at_gte?: string,
     *     sold_at_lte?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'ticket', issuer: string, folio: string, code: string, status: 'pending'|'invoiced'|'global'|'canceled', url: string|null, total: float|int, currency: string, exchange_rate: float|int|null, tip: float|int, payment_form: string, description: string, product_key: string, lines: list<array<string, mixed>>, sold_at: string, invoiceable_until: string, invoice: string|null, global_invoice: string|null, global_on_hold: bool, invoiced_amount: float|int, customer: array<string, mixed>|null, branch: string|null, buyer: array<string, mixed>|null, metadata: array<string, mixed>, created_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/autofactura/list-tickets
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/tickets', $params, $options);
    }

    /**
     * Registrar varios tickets
     *
     * Hasta 1,000 ventas en una solicitud, cada una como en POST /v1/tickets y con su propia
     * respuesta en `results`, en el orden en que las mandó: `created`, `existing` (la misma venta
     * ya estaba registrada) o `failed` con su error, sin detener a las demás. Repetir la solicitud
     * es seguro: cada folio se registra una vez. Un campo mal escrito en cualquiera rechaza toda
     * la solicitud con `400`, y `param` dice en cuál.
     *
     * POST /v1/ticket_batches
     *
     * @param array{
     *     issuer?: string,
     *     tickets: list<array{folio: string, total?: float|int, currency?: string, exchange_rate?: float|int|null, tip?: float|int, payment_form: string, sold_at?: string, product?: string, description?: string, product_key?: string, unit_key?: string, iva?: '0'|'0.16'|'0.08'|'exento', local_taxes?: list<array{retention: bool, name: string, rate: float|int}>, ieps?: float|int|null, ieps_factor?: 'Tasa'|'Cuota', buyer?: array{name?: string, email?: string}, branch?: string, lines?: list<array{product?: string, description?: string, product_key?: string, unit_key?: string, iva?: '0'|'0.16'|'0.08'|'exento', local_taxes?: list<array<string, mixed>>, ieps?: float|int|null, ieps_factor?: 'Tasa'|'Cuota', detail?: string, quantity?: float|int, total: float|int}>, metadata?: array<string, mixed>}>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'ticket_batch',
     *     livemode: bool,
     *     issuer: string,
     *     created: int,
     *     existing: int,
     *     failed: int,
     *     results: list<array{folio: string, status: 'created'|'existing'|'failed', ticket: string|null, code: string|null, url: string|null, error: array<string, mixed>|null}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/autofactura/create-ticket-batch
     */
    public function createBatch(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/ticket_batches', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Ver un ticket
     *
     * Un ticket de autofactura: si ya se facturó (invoice) o entró en la factura global
     * (global_invoice).
     *
     * GET /v1/tickets/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'ticket',
     *     issuer: string,
     *     folio: string,
     *     code: string,
     *     status: 'pending'|'invoiced'|'global'|'canceled',
     *     url: string|null,
     *     total: float|int,
     *     currency: string,
     *     exchange_rate: float|int|null,
     *     tip: float|int,
     *     payment_form: string,
     *     description: string,
     *     product_key: string,
     *     lines: list<array{product: string|null, description: string, product_key: string, unit_key: string, iva: string|null, local_taxes: list<array<string, mixed>>, ieps: float|int|null, ieps_factor: 'Tasa'|'Cuota'|null, detail: string|null, quantity: float|int, total: float|int}>,
     *     sold_at: string,
     *     invoiceable_until: string,
     *     invoice: string|null,
     *     global_invoice: string|null,
     *     global_on_hold: bool,
     *     invoiced_amount: float|int,
     *     customer: array{tax_id: string, legal_name: string|null}|null,
     *     branch: string|null,
     *     buyer: array{name: string|null, email: string|null}|null,
     *     metadata: array<string, mixed>,
     *     created_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/autofactura/get-ticket
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/tickets/' . rawurlencode($id), [], $options);
    }

    /**
     * Corregir un ticket
     *
     * Corrige una venta registrada con un error (total, conceptos, forma de pago, fecha, sucursal,
     * quién pagó) mientras nadie la ha facturado: conserva su folio y su código. También cambia su
     * plazo (`invoiceable_until`) o lo asocia a una factura que ya timbró por esa venta
     * (`invoice`). Si ya se facturó o entró en una factura global, contesta `ticket_not_pending`:
     * cancele primero ese CFDI. Un ticket de una caja, o los importes de uno de su tienda en línea
     * o de Stripe, se corrigen donde se hizo la venta.
     *
     * POST /v1/tickets/{id}
     *
     * @param string $id
     * @param array{
     *     payment_form?: string,
     *     total?: float|int,
     *     exchange_rate?: float|int|null,
     *     tip?: float|int,
     *     sold_at?: string,
     *     branch?: string|null,
     *     buyer?: array{name?: string, email?: string}|null,
     *     product?: string,
     *     description?: string,
     *     product_key?: string,
     *     unit_key?: string,
     *     iva?: '0'|'0.16'|'0.08'|'exento',
     *     local_taxes?: list<array{retention: bool, name: string, rate: float|int}>,
     *     ieps?: float|int|null,
     *     ieps_factor?: 'Tasa'|'Cuota',
     *     lines?: list<array{product?: string, description?: string, product_key?: string, unit_key?: string, iva?: '0'|'0.16'|'0.08'|'exento', local_taxes?: list<array{retention: bool, name: string, rate: float|int}>, ieps?: float|int|null, ieps_factor?: 'Tasa'|'Cuota', detail?: string, quantity?: float|int, total: float|int}>,
     *     invoiceable_until?: string|null,
     *     invoice?: string|null,
     *     metadata?: array<string, mixed>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'ticket',
     *     issuer: string,
     *     folio: string,
     *     code: string,
     *     status: 'pending'|'invoiced'|'global'|'canceled',
     *     url: string|null,
     *     total: float|int,
     *     currency: string,
     *     exchange_rate: float|int|null,
     *     tip: float|int,
     *     payment_form: string,
     *     description: string,
     *     product_key: string,
     *     lines: list<array{product: string|null, description: string, product_key: string, unit_key: string, iva: string|null, local_taxes: list<array<string, mixed>>, ieps: float|int|null, ieps_factor: 'Tasa'|'Cuota'|null, detail: string|null, quantity: float|int, total: float|int}>,
     *     sold_at: string,
     *     invoiceable_until: string,
     *     invoice: string|null,
     *     global_invoice: string|null,
     *     global_on_hold: bool,
     *     invoiced_amount: float|int,
     *     customer: array{tax_id: string, legal_name: string|null}|null,
     *     branch: string|null,
     *     buyer: array{name: string|null, email: string|null}|null,
     *     metadata: array<string, mixed>,
     *     created_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/autofactura/update-ticket
     */
    public function update(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/tickets/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Cancelar un ticket
     *
     * Una venta que no se hizo (devolución, error): ya no se puede facturar ni entra en la factura
     * global. Solo mientras esté pendiente.
     *
     * DELETE /v1/tickets/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'ticket',
     *     issuer: string,
     *     folio: string,
     *     code: string,
     *     status: 'pending'|'invoiced'|'global'|'canceled',
     *     url: string|null,
     *     total: float|int,
     *     currency: string,
     *     exchange_rate: float|int|null,
     *     tip: float|int,
     *     payment_form: string,
     *     description: string,
     *     product_key: string,
     *     lines: list<array{product: string|null, description: string, product_key: string, unit_key: string, iva: string|null, local_taxes: list<array<string, mixed>>, ieps: float|int|null, ieps_factor: 'Tasa'|'Cuota'|null, detail: string|null, quantity: float|int, total: float|int}>,
     *     sold_at: string,
     *     invoiceable_until: string,
     *     invoice: string|null,
     *     global_invoice: string|null,
     *     global_on_hold: bool,
     *     invoiced_amount: float|int,
     *     customer: array{tax_id: string, legal_name: string|null}|null,
     *     branch: string|null,
     *     buyer: array{name: string|null, email: string|null}|null,
     *     metadata: array<string, mixed>,
     *     created_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/autofactura/cancel-ticket
     */
    public function cancel(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/tickets/' . rawurlencode($id), [], $options);
    }

    /**
     * Facturar un ticket a un cliente
     *
     * Como «Facturar a un cliente» en la app: timbra la factura del ticket (o de lo que queda por
     * facturar) con los datos fiscales que el cliente le mandó, como la haría el portal, también
     * si ya pasó su plazo (mientras la factura global no lo haya tomado). En una empresa la llave
     * factura como la persona que la creó: necesita sus permisos de tickets y de timbrar, y su
     * límite de aprobación. Responde el ticket, con su factura en `invoice`.
     *
     * POST /v1/tickets/{id}/invoice
     *
     * @param string $id
     * @param array{
     *     amount?: float|int,
     *     tax_id: string,
     *     legal_name: string,
     *     tax_system?: string,
     *     zip?: string,
     *     email?: string,
     *     foreign?: array{country: string, tax_id?: string},
     *     cfdi_use?: string,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'ticket',
     *     issuer: string,
     *     folio: string,
     *     code: string,
     *     status: 'pending'|'invoiced'|'global'|'canceled',
     *     url: string|null,
     *     total: float|int,
     *     currency: string,
     *     exchange_rate: float|int|null,
     *     tip: float|int,
     *     payment_form: string,
     *     description: string,
     *     product_key: string,
     *     lines: list<array{product: string|null, description: string, product_key: string, unit_key: string, iva: string|null, local_taxes: list<array<string, mixed>>, ieps: float|int|null, ieps_factor: 'Tasa'|'Cuota'|null, detail: string|null, quantity: float|int, total: float|int}>,
     *     sold_at: string,
     *     invoiceable_until: string,
     *     invoice: string|null,
     *     global_invoice: string|null,
     *     global_on_hold: bool,
     *     invoiced_amount: float|int,
     *     customer: array{tax_id: string, legal_name: string|null}|null,
     *     branch: string|null,
     *     buyer: array{name: string|null, email: string|null}|null,
     *     metadata: array<string, mixed>,
     *     created_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/autofactura/invoice-ticket
     */
    public function invoice(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/tickets/' . rawurlencode($id) . '/invoice', ['body' => $params, 'idempotent' => true], $options);
    }
}
