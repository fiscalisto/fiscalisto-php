<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Contabilidad: $fiscalisto->vatRefundRequests.
 */
final class VatRefundRequests
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Listar las solicitudes de devolución de IVA
     *
     * El seguimiento de las solicitudes de devolución de IVA del emisor, el mes más reciente
     * primero, con los plazos que calculamos: cuándo debe resolver el SAT, cuándo vence un
     * requerimiento, si el SAT va tarde y hasta cuándo hay recurso de una negativa. Como
     * Devolución de IVA en la app.
     *
     * GET /v1/accounting/vat_refund_requests
     *
     * @param array{
     *     issuer?: string,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{id: string, livemode: bool, object: 'vat_refund_request', issuer: string, month: string, status: 'preparing'|'filed'|'information_requested'|'authorized'|'partially_authorized'|'deposited'|'denied'|'withdrawn', amount: float|int, remainder: bool, control_number: string|null, filed_on: string|null, information_requests: list<array<string, mixed>>, resolved_on: string|null, amount_authorized: float|int|null, deposited_on: string|null, amount_deposited: float|int|null, clabe: string|null, notes: string|null, deadlines: array<string, mixed>, created_at: string, updated_at: string}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/list-vat-refund-requests
     */
    public function list(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/accounting/vat_refund_requests', ['query' => $params], $options);
    }

    /**
     * Registrar una solicitud de devolución de IVA
     *
     * Registra una solicitud que presentó (o prepara) en el SAT, como «Registrar solicitud» en
     * Devolución de IVA. No presenta nada en el SAT: eso se hace en el FED con la e.firma. Una del
     * mismo mes que siga en trámite contesta parameter_invalid en month; las fechas no pueden ser
     * futuras.
     *
     * POST /v1/accounting/vat_refund_requests
     *
     * @param array{
     *     issuer?: string,
     *     month: string,
     *     status: 'preparing'|'filed'|'information_requested'|'authorized'|'partially_authorized'|'deposited'|'denied'|'withdrawn',
     *     amount: float|int,
     *     remainder?: bool,
     *     control_number?: string|null,
     *     filed_on?: string|null,
     *     information_requests?: list<array{notified_on: string, business_days?: 20|10, answered_on?: string|null}>,
     *     resolved_on?: string|null,
     *     amount_authorized?: float|int|null,
     *     deposited_on?: string|null,
     *     amount_deposited?: float|int|null,
     *     clabe?: string|null,
     *     notes?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'vat_refund_request',
     *     issuer: string,
     *     month: string,
     *     status: 'preparing'|'filed'|'information_requested'|'authorized'|'partially_authorized'|'deposited'|'denied'|'withdrawn',
     *     amount: float|int,
     *     remainder: bool,
     *     control_number: string|null,
     *     filed_on: string|null,
     *     information_requests: list<array{notified_on: string, business_days: int, answered_on: string|null}>,
     *     resolved_on: string|null,
     *     amount_authorized: float|int|null,
     *     deposited_on: string|null,
     *     amount_deposited: float|int|null,
     *     clabe: string|null,
     *     notes: string|null,
     *     deadlines: array{sat_resolves_by: string|null, business_days_to_resolve: int|null, information_request_due: string|null, suspended_business_days: int, sat_late: bool, appeal_until: string|null},
     *     created_at: string,
     *     updated_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/create-vat-refund-request
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/accounting/vat_refund_requests', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Ver una solicitud de devolución de IVA
     *
     * La solicitud (vtr_…) con sus plazos de hoy.
     *
     * GET /v1/accounting/vat_refund_requests/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'vat_refund_request',
     *     issuer: string,
     *     month: string,
     *     status: 'preparing'|'filed'|'information_requested'|'authorized'|'partially_authorized'|'deposited'|'denied'|'withdrawn',
     *     amount: float|int,
     *     remainder: bool,
     *     control_number: string|null,
     *     filed_on: string|null,
     *     information_requests: list<array{notified_on: string, business_days: int, answered_on: string|null}>,
     *     resolved_on: string|null,
     *     amount_authorized: float|int|null,
     *     deposited_on: string|null,
     *     amount_deposited: float|int|null,
     *     clabe: string|null,
     *     notes: string|null,
     *     deadlines: array{sat_resolves_by: string|null, business_days_to_resolve: int|null, information_request_due: string|null, suspended_business_days: int, sat_late: bool, appeal_until: string|null},
     *     created_at: string,
     *     updated_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/get-vat-refund-request
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/accounting/vat_refund_requests/' . rawurlencode($id), [], $options);
    }

    /**
     * Actualizar una solicitud de devolución de IVA
     *
     * Cambia lo que mande (un requerimiento, la resolución, el depósito); lo demás se queda igual.
     * information_requests, si lo manda, reemplaza la lista.
     *
     * POST /v1/accounting/vat_refund_requests/{id}
     *
     * @param string $id
     * @param array{
     *     month?: string,
     *     status?: 'preparing'|'filed'|'information_requested'|'authorized'|'partially_authorized'|'deposited'|'denied'|'withdrawn',
     *     amount?: float|int,
     *     remainder?: bool,
     *     control_number?: string|null,
     *     filed_on?: string|null,
     *     information_requests?: list<array{notified_on: string, business_days?: 20|10, answered_on?: string|null}>,
     *     resolved_on?: string|null,
     *     amount_authorized?: float|int|null,
     *     deposited_on?: string|null,
     *     amount_deposited?: float|int|null,
     *     clabe?: string|null,
     *     notes?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'vat_refund_request',
     *     issuer: string,
     *     month: string,
     *     status: 'preparing'|'filed'|'information_requested'|'authorized'|'partially_authorized'|'deposited'|'denied'|'withdrawn',
     *     amount: float|int,
     *     remainder: bool,
     *     control_number: string|null,
     *     filed_on: string|null,
     *     information_requests: list<array{notified_on: string, business_days: int, answered_on: string|null}>,
     *     resolved_on: string|null,
     *     amount_authorized: float|int|null,
     *     deposited_on: string|null,
     *     amount_deposited: float|int|null,
     *     clabe: string|null,
     *     notes: string|null,
     *     deadlines: array{sat_resolves_by: string|null, business_days_to_resolve: int|null, information_request_due: string|null, suspended_business_days: int, sat_late: bool, appeal_until: string|null},
     *     created_at: string,
     *     updated_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/update-vat-refund-request
     */
    public function update(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/accounting/vat_refund_requests/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Borrar una solicitud de devolución de IVA
     *
     * Borra su seguimiento. En el SAT no cambia nada.
     *
     * DELETE /v1/accounting/vat_refund_requests/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, object: string, deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/delete-vat-refund-request
     */
    public function delete(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/accounting/vat_refund_requests/' . rawurlencode($id), [], $options);
    }
}
