<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Portal de proveedores: $fiscalisto->supplierInvoices.
 */
final class SupplierInvoices
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Listar facturas de proveedores
     *
     * Las facturas que mandaron sus proveedores por el portal, las más recientes primero. Para
     * llevar a su ERP lo aprobado: status=approved, o escuche supplier_invoice.approved.
     *
     * GET /v1/supplier_invoices
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     status?: 'received'|'approved'|'scheduled'|'paid'|'rejected',
     *     supplier?: string,
     *     validation?: 'ready'|'findings'|'blocked',
     *     purchase_order?: 'with_po'|'without_po',
     *     'received[gte]'?: string,
     *     'received[gt]'?: string,
     *     'received[lte]'?: string,
     *     'received[lt]'?: string,
     *     received_since?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'supplier_invoice', validation?: 'blocked'|'findings'|'ready', findings?: list<array<string, mixed>>, issuer: string, supplier: string, supplier_tax_id: string, uuid: string, sat_invoice: string|null, series: string|null, folio: string|null, type: 'income'|'credit_note', date: string, currency: string, total: float|int, payable: float|int, payment_method: string|null, status: 'received'|'approved'|'scheduled'|'paid'|'rejected', purchase_order: string|null, matches_purchase_order: bool|null, contrarecibo: string|null, due_on: string|null, scheduled_on: string|null, paid_on: string|null, paid_amount: float|int|null, payment_reference: string|null, rejection_reason: string|null, warnings: list<array<string, mixed>>, received_at: string|null, approved_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/list-supplier-invoices
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/supplier_invoices', $params, $options);
    }

    /**
     * Ver una factura de proveedor
     *
     * Con su estado, su orden de compra, su contrarecibo y sus fechas de pago. Su XML y su PDF:
     * GET /v1/sat_invoices/{sat_invoice}/xml y /pdf.
     *
     * GET /v1/supplier_invoices/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'supplier_invoice',
     *     validation?: 'blocked'|'findings'|'ready',
     *     findings?: list<array{level: 'fail'|'warn', code: string, message: string, fix: string|null}>,
     *     issuer: string,
     *     supplier: string,
     *     supplier_tax_id: string,
     *     uuid: string,
     *     sat_invoice: string|null,
     *     series: string|null,
     *     folio: string|null,
     *     type: 'income'|'credit_note',
     *     date: string,
     *     currency: string,
     *     total: float|int,
     *     payable: float|int,
     *     payment_method: string|null,
     *     status: 'received'|'approved'|'scheduled'|'paid'|'rejected',
     *     purchase_order: string|null,
     *     matches_purchase_order: bool|null,
     *     contrarecibo: string|null,
     *     due_on: string|null,
     *     scheduled_on: string|null,
     *     paid_on: string|null,
     *     paid_amount: float|int|null,
     *     payment_reference: string|null,
     *     rejection_reason: string|null,
     *     warnings: list<array{code: string, message: string}>,
     *     received_at: string|null,
     *     approved_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/get-supplier-invoice
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/supplier_invoices/' . rawurlencode($id), [], $options);
    }

    /**
     * Programar el pago de una factura de proveedor
     *
     * El día en que la pagará, como «Programar pago» en la app: el proveedor lo ve en su portal y
     * llega supplier_invoice.scheduled. Solo una aprobada o ya programada; si el SAT la reporta
     * cancelada, 400 supplier_invoice_invalid.
     *
     * POST /v1/supplier_invoices/{id}/schedule
     *
     * @param string $id
     * @param array{pay_on: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'supplier_invoice',
     *     validation?: 'blocked'|'findings'|'ready',
     *     findings?: list<array{level: 'fail'|'warn', code: string, message: string, fix: string|null}>,
     *     issuer: string,
     *     supplier: string,
     *     supplier_tax_id: string,
     *     uuid: string,
     *     sat_invoice: string|null,
     *     series: string|null,
     *     folio: string|null,
     *     type: 'income'|'credit_note',
     *     date: string,
     *     currency: string,
     *     total: float|int,
     *     payable: float|int,
     *     payment_method: string|null,
     *     status: 'received'|'approved'|'scheduled'|'paid'|'rejected',
     *     purchase_order: string|null,
     *     matches_purchase_order: bool|null,
     *     contrarecibo: string|null,
     *     due_on: string|null,
     *     scheduled_on: string|null,
     *     paid_on: string|null,
     *     paid_amount: float|int|null,
     *     payment_reference: string|null,
     *     rejection_reason: string|null,
     *     warnings: list<array{code: string, message: string}>,
     *     received_at: string|null,
     *     approved_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/schedule-supplier-invoice
     */
    public function schedule(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/supplier_invoices/' . rawurlencode($id) . '/schedule', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Marcar pagada una factura de proveedor
     *
     * El pago que hizo su ERP o su banco, como «Marcar pagada» en la app: el proveedor lo ve, y si
     * es PPD le pedimos su complemento de pago. Llega supplier_invoice.paid.
     *
     * POST /v1/supplier_invoices/{id}/mark_paid
     *
     * @param string $id
     * @param array{paid_on: string, reference?: string|null} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'supplier_invoice',
     *     validation?: 'blocked'|'findings'|'ready',
     *     findings?: list<array{level: 'fail'|'warn', code: string, message: string, fix: string|null}>,
     *     issuer: string,
     *     supplier: string,
     *     supplier_tax_id: string,
     *     uuid: string,
     *     sat_invoice: string|null,
     *     series: string|null,
     *     folio: string|null,
     *     type: 'income'|'credit_note',
     *     date: string,
     *     currency: string,
     *     total: float|int,
     *     payable: float|int,
     *     payment_method: string|null,
     *     status: 'received'|'approved'|'scheduled'|'paid'|'rejected',
     *     purchase_order: string|null,
     *     matches_purchase_order: bool|null,
     *     contrarecibo: string|null,
     *     due_on: string|null,
     *     scheduled_on: string|null,
     *     paid_on: string|null,
     *     paid_amount: float|int|null,
     *     payment_reference: string|null,
     *     rejection_reason: string|null,
     *     warnings: list<array{code: string, message: string}>,
     *     received_at: string|null,
     *     approved_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/mark-supplier-invoice-paid
     */
    public function markPaid(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/supplier_invoices/' . rawurlencode($id) . '/mark_paid', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Aprobar una factura de proveedor
     *
     * Como «Aprobar» en la app: le da su contrarecibo y la fecha en que vence su pago (o due_on),
     * y llega supplier_invoice.approved. Con pasos de aprobación aprueba el paso que espera y pasa
     * al siguiente; la llave solo aprueba un paso que no nombra a nadie (uno con personas contesta
     * 403 approval_not_allowed y lo aprueban ellas en la app), nunca todos de una vez. Una que no
     * se puede aprobar (rechazada, cancelada en el SAT) contesta 400 supplier_invoice_invalid.
     *
     * POST /v1/supplier_invoices/{id}/approve
     *
     * @param string $id
     * @param array{due_on?: string|null} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'supplier_invoice',
     *     validation?: 'blocked'|'findings'|'ready',
     *     findings?: list<array{level: 'fail'|'warn', code: string, message: string, fix: string|null}>,
     *     issuer: string,
     *     supplier: string,
     *     supplier_tax_id: string,
     *     uuid: string,
     *     sat_invoice: string|null,
     *     series: string|null,
     *     folio: string|null,
     *     type: 'income'|'credit_note',
     *     date: string,
     *     currency: string,
     *     total: float|int,
     *     payable: float|int,
     *     payment_method: string|null,
     *     status: 'received'|'approved'|'scheduled'|'paid'|'rejected',
     *     purchase_order: string|null,
     *     matches_purchase_order: bool|null,
     *     contrarecibo: string|null,
     *     due_on: string|null,
     *     scheduled_on: string|null,
     *     paid_on: string|null,
     *     paid_amount: float|int|null,
     *     payment_reference: string|null,
     *     rejection_reason: string|null,
     *     warnings: list<array{code: string, message: string}>,
     *     received_at: string|null,
     *     approved_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/approve-supplier-invoice
     */
    public function approve(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/supplier_invoices/' . rawurlencode($id) . '/approve', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Rechazar una factura de proveedor
     *
     * Como «Rechazar» en la app: el proveedor ve el motivo en su portal y le llega por correo;
     * llega supplier_invoice.rejected.
     *
     * POST /v1/supplier_invoices/{id}/reject
     *
     * @param string $id
     * @param array{reason: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'supplier_invoice',
     *     validation?: 'blocked'|'findings'|'ready',
     *     findings?: list<array{level: 'fail'|'warn', code: string, message: string, fix: string|null}>,
     *     issuer: string,
     *     supplier: string,
     *     supplier_tax_id: string,
     *     uuid: string,
     *     sat_invoice: string|null,
     *     series: string|null,
     *     folio: string|null,
     *     type: 'income'|'credit_note',
     *     date: string,
     *     currency: string,
     *     total: float|int,
     *     payable: float|int,
     *     payment_method: string|null,
     *     status: 'received'|'approved'|'scheduled'|'paid'|'rejected',
     *     purchase_order: string|null,
     *     matches_purchase_order: bool|null,
     *     contrarecibo: string|null,
     *     due_on: string|null,
     *     scheduled_on: string|null,
     *     paid_on: string|null,
     *     paid_amount: float|int|null,
     *     payment_reference: string|null,
     *     rejection_reason: string|null,
     *     warnings: list<array{code: string, message: string}>,
     *     received_at: string|null,
     *     approved_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/reject-supplier-invoice
     */
    public function reject(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/supplier_invoices/' . rawurlencode($id) . '/reject', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Regresar una factura de proveedor a revisión
     *
     * Una aprobada, programada o rechazada vuelve a por revisar; una a medio aprobar regresa su
     * último paso aprobado. Una pagada no se regresa.
     *
     * POST /v1/supplier_invoices/{id}/reopen
     *
     * @param string $id
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'supplier_invoice',
     *     validation?: 'blocked'|'findings'|'ready',
     *     findings?: list<array{level: 'fail'|'warn', code: string, message: string, fix: string|null}>,
     *     issuer: string,
     *     supplier: string,
     *     supplier_tax_id: string,
     *     uuid: string,
     *     sat_invoice: string|null,
     *     series: string|null,
     *     folio: string|null,
     *     type: 'income'|'credit_note',
     *     date: string,
     *     currency: string,
     *     total: float|int,
     *     payable: float|int,
     *     payment_method: string|null,
     *     status: 'received'|'approved'|'scheduled'|'paid'|'rejected',
     *     purchase_order: string|null,
     *     matches_purchase_order: bool|null,
     *     contrarecibo: string|null,
     *     due_on: string|null,
     *     scheduled_on: string|null,
     *     paid_on: string|null,
     *     paid_amount: float|int|null,
     *     payment_reference: string|null,
     *     rejection_reason: string|null,
     *     warnings: list<array{code: string, message: string}>,
     *     received_at: string|null,
     *     approved_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/reopen-supplier-invoice
     */
    public function reopen(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/supplier_invoices/' . rawurlencode($id) . '/reopen', ['idempotent' => true], $options);
    }

    /**
     * Leer la conversación de una factura
     *
     * Mensajes de la empresa y las respuestas del proveedor en esta factura, del más reciente al
     * más antiguo. Se excluyen las notas internas.
     *
     * GET /v1/supplier_invoices/{id}/messages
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
     * @return Collection<array{id: string, livemode: bool, object: 'supplier_invoice_message', issuer: string, supplier_invoice: string, sender: 'buyer'|'supplier', text: string, created_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/list-supplier-invoice-messages
     */
    public function listMessages(string $id, array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/supplier_invoices/' . rawurlencode($id) . '/messages', $params, $options);
    }

    /**
     * Escribirle al proveedor sobre una factura
     *
     * Un mensaje que le llega por correo y queda en el historial de la factura, como el que se
     * escribe en la app.
     *
     * POST /v1/supplier_invoices/{id}/messages
     *
     * @param string $id
     * @param array{text: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'supplier_invoice',
     *     validation?: 'blocked'|'findings'|'ready',
     *     findings?: list<array{level: 'fail'|'warn', code: string, message: string, fix: string|null}>,
     *     issuer: string,
     *     supplier: string,
     *     supplier_tax_id: string,
     *     uuid: string,
     *     sat_invoice: string|null,
     *     series: string|null,
     *     folio: string|null,
     *     type: 'income'|'credit_note',
     *     date: string,
     *     currency: string,
     *     total: float|int,
     *     payable: float|int,
     *     payment_method: string|null,
     *     status: 'received'|'approved'|'scheduled'|'paid'|'rejected',
     *     purchase_order: string|null,
     *     matches_purchase_order: bool|null,
     *     contrarecibo: string|null,
     *     due_on: string|null,
     *     scheduled_on: string|null,
     *     paid_on: string|null,
     *     paid_amount: float|int|null,
     *     payment_reference: string|null,
     *     rejection_reason: string|null,
     *     warnings: list<array{code: string, message: string}>,
     *     received_at: string|null,
     *     approved_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/message-supplier-invoice
     */
    public function message(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/supplier_invoices/' . rawurlencode($id) . '/messages', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Responder un pronto pago
     *
     * El proveedor pidió cobrar antes con un descuento: accept true la programa ese día por lo que
     * queda tras el descuento (payable); false la declina y sigue su fecha. Sin solicitud de
     * pronto pago, 400 supplier_invoice_invalid.
     *
     * POST /v1/supplier_invoices/{id}/early_payment
     *
     * @param string $id
     * @param array{accept: bool, note?: string|null} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'supplier_invoice',
     *     validation?: 'blocked'|'findings'|'ready',
     *     findings?: list<array{level: 'fail'|'warn', code: string, message: string, fix: string|null}>,
     *     issuer: string,
     *     supplier: string,
     *     supplier_tax_id: string,
     *     uuid: string,
     *     sat_invoice: string|null,
     *     series: string|null,
     *     folio: string|null,
     *     type: 'income'|'credit_note',
     *     date: string,
     *     currency: string,
     *     total: float|int,
     *     payable: float|int,
     *     payment_method: string|null,
     *     status: 'received'|'approved'|'scheduled'|'paid'|'rejected',
     *     purchase_order: string|null,
     *     matches_purchase_order: bool|null,
     *     contrarecibo: string|null,
     *     due_on: string|null,
     *     scheduled_on: string|null,
     *     paid_on: string|null,
     *     paid_amount: float|int|null,
     *     payment_reference: string|null,
     *     rejection_reason: string|null,
     *     warnings: list<array{code: string, message: string}>,
     *     received_at: string|null,
     *     approved_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/decide-supplier-invoice-early-payment
     */
    public function decideEarlyPayment(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/supplier_invoices/' . rawurlencode($id) . '/early_payment', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Aceptar las diferencias con la orden de compra
     *
     * Como «Aceptar diferencia» en cada línea que no coincide con su orden de compra (precio o
     * cantidad), o solo en lines: se paga como viene facturada y la factura puede aprobarse. Sin
     * diferencias abiertas, 400 supplier_invoice_invalid.
     *
     * POST /v1/supplier_invoices/{id}/accept_differences
     *
     * @param string $id
     * @param array{lines?: list<int>} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'supplier_invoice',
     *     validation?: 'blocked'|'findings'|'ready',
     *     findings?: list<array{level: 'fail'|'warn', code: string, message: string, fix: string|null}>,
     *     issuer: string,
     *     supplier: string,
     *     supplier_tax_id: string,
     *     uuid: string,
     *     sat_invoice: string|null,
     *     series: string|null,
     *     folio: string|null,
     *     type: 'income'|'credit_note',
     *     date: string,
     *     currency: string,
     *     total: float|int,
     *     payable: float|int,
     *     payment_method: string|null,
     *     status: 'received'|'approved'|'scheduled'|'paid'|'rejected',
     *     purchase_order: string|null,
     *     matches_purchase_order: bool|null,
     *     contrarecibo: string|null,
     *     due_on: string|null,
     *     scheduled_on: string|null,
     *     paid_on: string|null,
     *     paid_amount: float|int|null,
     *     payment_reference: string|null,
     *     rejection_reason: string|null,
     *     warnings: list<array{code: string, message: string}>,
     *     received_at: string|null,
     *     approved_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/accept-supplier-invoice-differences
     */
    public function acceptDifferences(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/supplier_invoices/' . rawurlencode($id) . '/accept_differences', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Volver a retener las diferencias aceptadas
     *
     * Como «Deshacer» de «Aceptar diferencia»: esas líneas (o todas las aceptadas) se retienen de
     * su pago otra vez. Sin diferencias aceptadas, 400 supplier_invoice_invalid.
     *
     * POST /v1/supplier_invoices/{id}/reopen_differences
     *
     * @param string $id
     * @param array{lines?: list<int>} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'supplier_invoice',
     *     validation?: 'blocked'|'findings'|'ready',
     *     findings?: list<array{level: 'fail'|'warn', code: string, message: string, fix: string|null}>,
     *     issuer: string,
     *     supplier: string,
     *     supplier_tax_id: string,
     *     uuid: string,
     *     sat_invoice: string|null,
     *     series: string|null,
     *     folio: string|null,
     *     type: 'income'|'credit_note',
     *     date: string,
     *     currency: string,
     *     total: float|int,
     *     payable: float|int,
     *     payment_method: string|null,
     *     status: 'received'|'approved'|'scheduled'|'paid'|'rejected',
     *     purchase_order: string|null,
     *     matches_purchase_order: bool|null,
     *     contrarecibo: string|null,
     *     due_on: string|null,
     *     scheduled_on: string|null,
     *     paid_on: string|null,
     *     paid_amount: float|int|null,
     *     payment_reference: string|null,
     *     rejection_reason: string|null,
     *     warnings: list<array{code: string, message: string}>,
     *     received_at: string|null,
     *     approved_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/reopen-supplier-invoice-differences
     */
    public function reopenDifferences(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/supplier_invoices/' . rawurlencode($id) . '/reopen_differences', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Ver las diferencias con la orden de compra
     *
     * Cada línea de la factura contra su orden de compra y lo recibido: qué no coincide, cuánto se
     * retiene y si ya se aceptó o la cubrió una nota de crédito.
     *
     * GET /v1/supplier_invoices/{id}/differences
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'supplier_invoice_differences',
     *     supplier_invoice: string,
     *     status: 'ok'|'open'|'closed'|null,
     *     purchase_order_number: string|null,
     *     currency: string,
     *     total: float|int,
     *     held: float|int,
     *     open: float|int,
     *     payable: float|int,
     *     lines: list<array{line: int, description: string|null, code: string|null, quantity: float|int, unit_price: float|int, ordered_quantity: float|int|null, ordered_price: float|int|null, received_quantity: float|int|null, invoiced_before: float|int, kinds: list<'price'|'qty'|'not_received'|'not_ordered'|'tax'|'total'|'anticipo'>, text: string, amount: float|int, amount_with_tax: float|int, status: 'ok'|'open'|'accepted'|'credited'|'replaced', accepted_at: string|null, closed_by_uuid: string|null, claimed_at: string|null}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/get-supplier-invoice-differences
     */
    public function getDifferences(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/supplier_invoices/' . rawurlencode($id) . '/differences', [], $options);
    }

    /**
     * Ver el contrarecibo de una factura de proveedor
     *
     * Los datos del contrarecibo que la app imprime: su folio, el día en que se dio y cuándo vence
     * el pago. Una sin contrarecibo todavía (sin aprobar) contesta 400 supplier_invoice_invalid.
     *
     * GET /v1/supplier_invoices/{id}/contrarecibo
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'contrarecibo',
     *     livemode: bool,
     *     supplier_invoice: string,
     *     folio: int,
     *     issued_on: string,
     *     company: array{tax_id: string, legal_name: string|null},
     *     supplier: array{tax_id: string, legal_name: string|null},
     *     due_on: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/get-supplier-invoice-contrarecibo
     */
    public function contrarecibo(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/supplier_invoices/' . rawurlencode($id) . '/contrarecibo', [], $options);
    }
}
