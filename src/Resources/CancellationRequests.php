<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Descargas del SAT: $fiscalisto->cancellationRequests.
 */
final class CancellationRequests
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Listar solicitudes de cancelación recibidas
     *
     * Las facturas recibidas cuyo proveedor pidió cancelarlas y esperan su respuesta, las más
     * recientes primero (las que la app muestra para «Responder»). Sin respuesta en 3 días
     * hábiles, el SAT la da por aceptada, salvo hidrocarburos y petrolíferos: responda con POST
     * /v1/cancellation_requests/{id}/answer.
     *
     * GET /v1/cancellation_requests
     *
     * @param array{limit?: int, starting_after?: string, issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'cancellation_request', issuer: string, sat_invoice: string, uuid: string, issued_by: array<string, mixed>, series: string|null, folio: string|null, date: string|null, total: float|int|null, currency: string|null, status: 'pending'|'accepted'|'rejected'|'expired', requested_at: string|null, answer_by: string|null, answering: 'accept'|'reject'|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/list-cancellation-requests
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/cancellation_requests', $params, $options);
    }

    /**
     * Ver una solicitud de cancelación recibida
     *
     * Con el id de la factura recibida (sat_…): su estado (pendiente, aceptada, rechazada o
     * vencida) y hasta cuándo responder. Una factura que nunca tuvo solicitud responde 404.
     *
     * GET /v1/cancellation_requests/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'cancellation_request',
     *     issuer: string,
     *     sat_invoice: string,
     *     uuid: string,
     *     issued_by: array{tax_id: string, legal_name: string|null},
     *     series: string|null,
     *     folio: string|null,
     *     date: string|null,
     *     total: float|int|null,
     *     currency: string|null,
     *     status: 'pending'|'accepted'|'rejected'|'expired',
     *     requested_at: string|null,
     *     answer_by: string|null,
     *     answering: 'accept'|'reject'|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/get-cancellation-request
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/cancellation_requests/' . rawurlencode($id), [], $options);
    }

    /**
     * Aceptar o rechazar una solicitud de cancelación
     *
     * Como «Aceptar» o «Rechazar» en la app. Se firma con el CSD del RFC receptor guardado en
     * Fiscalisto: sin él, 422 cancellation_answer_failed (súbalo en la app, en Credenciales). Un
     * CFDI que timbró otro PAC se responde en el portal del SAT con la e.firma guardada: contesta
     * 202 con answering mientras tanto y termina en uno o dos minutos. Aceptar cancela el CFDI y
     * no se deshace. Una que ya no está pendiente responde 409 cancellation_request_not_pending.
     *
     * POST /v1/cancellation_requests/{id}/answer
     *
     * @param string $id
     * @param array{answer: 'accept'|'reject'} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'cancellation_request',
     *     issuer: string,
     *     sat_invoice: string,
     *     uuid: string,
     *     issued_by: array{tax_id: string, legal_name: string|null},
     *     series: string|null,
     *     folio: string|null,
     *     date: string|null,
     *     total: float|int|null,
     *     currency: string|null,
     *     status: 'pending'|'accepted'|'rejected'|'expired',
     *     requested_at: string|null,
     *     answer_by: string|null,
     *     answering: 'accept'|'reject'|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/answer-cancellation-request
     */
    public function answer(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/cancellation_requests/' . rawurlencode($id) . '/answer', ['body' => $params, 'idempotent' => true], $options);
    }
}
