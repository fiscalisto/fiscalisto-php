<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Descargas del SAT: $fiscalisto->satCancellations.
 */
final class SatCancellations
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Consultar los CFDI cancelados de un emisor en el SAT
     *
     * Le pide al SAT, con la e.firma guardada del emisor, la lista de los CFDI cancelados que
     * emitió y la de los que recibió; llegan a GET /v1/sat_cancellations, y las facturas guardadas
     * que aparecen ahí quedan como canceladas. En producción usa 1 timbre por las dos listas.
     * Contesta 202 en cuanto la acepta (status processing). El SAT suele tardar de minutos a
     * horas, y hasta 72: sat_refresh.completed o sat_refresh.failed dicen cómo terminó, y GET
     * /v1/sat_refreshes/{id} también. Su timbre se aparta al aceptarla (sin timbres contesta 402
     * de inmediato), se usa cuando llegan las dos listas y regresa si falla alguna. Hay una
     * consulta a la vez por emisor: mientras sigue en proceso, o antes de 10 minutos de la
     * anterior, contesta sat_refresh_too_soon sin usar timbres. En pruebas no se le pregunta al
     * SAT: deja un CFDI recibido cancelado de ejemplo al instante.
     *
     * POST /v1/sat_cancellations/refresh
     *
     * @param array{issuer?: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'sat_refresh',
     *     id: string,
     *     livemode: bool,
     *     issuer: string,
     *     document: 'declarations'|'compliance_opinion'|'tax_status_certificate'|'sat_mailbox'|'cancellations'|'viewers'|'imss_compliance_opinion',
     *     status: 'processing'|'completed'|'failed',
     *     result: array{found: int, downloaded: int, pending: int, warning: string|null, completes_at: string|null}|array{url: string, viewers: list<'income'|'payroll'|'annual_preload'>}|array{url: string}|null,
     *     error: string|null,
     *     charged: bool,
     *     timbre_held: bool,
     *     created_at: string,
     *     completed_at: string|null,
     *     refreshed_at: string,
     *     next_refresh_at: string,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/refresh-sat-cancellations
     */
    public function refresh(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/sat_cancellations/refresh', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar CFDI cancelados en el SAT
     *
     * Los CFDI que el emisor recibió o emitió y que el SAT reporta como cancelados, del detectado
     * más recientemente al más antiguo, también los que no tienen XML en Fiscalisto. Fiscalisto le
     * pide esa lista al SAT una vez por semana con la e.firma guardada, sin timbres; para tenerla
     * al día, pídala con POST /v1/sat_cancellations/refresh. Abarca los CFDI emitidos desde el
     * ejercicio más antiguo que aún se puede cancelar. Leerla no usa timbres.
     *
     * GET /v1/sat_cancellations
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     direction?: 'received'|'issued',
     *     'detected_at[gte]'?: string,
     *     'detected_at[gt]'?: string,
     *     'detected_at[lte]'?: string,
     *     'detected_at[lt]'?: string,
     *     'canceled_at[gte]'?: string,
     *     'canceled_at[gt]'?: string,
     *     'canceled_at[lte]'?: string,
     *     'canceled_at[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'sat_cancellation', issuer: string, uuid: string, direction: 'received'|'issued', type: 'I'|'E'|'P'|'T'|'N'|null, date: string|null, issued_by: array<string, mixed>, issued_to: array<string, mixed>, total: float|int|null, canceled_at: string|null, detected_at: string|null, sat_invoice: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/list-sat-cancellations
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/sat_cancellations', $params, $options);
    }
}
