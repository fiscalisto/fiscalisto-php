<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Descargas del SAT: $fiscalisto->satDownloads.
 */
final class SatDownloads
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Pedirle al SAT las facturas o retenciones de un emisor
     *
     * La descarga masiva del SAT: las facturas que el emisor recibió (o emitió) en un periodo de
     * hasta un año, con su XML, o sus constancias de retenciones con document retentions. Contesta
     * 202 de inmediato; el SAT tarda de minutos a horas y al terminar llega sat_download.completed
     * (o sat_download.failed). Las facturas quedan en GET /v1/sat_invoices y las constancias en
     * GET /v1/sat_retentions. En producción necesita la e.firma guardada del emisor; en pruebas no
     * se le pregunta al SAT: la descarga trae comprobantes de ejemplo al instante. En producción
     * usa 1 timbre por cada 100 CFDI que trae (al menos 1). Si el SAT rechaza la solicitud
     * inicial, se devuelven el timbre y la descarga del límite diario. Si la acepta, conserva el
     * cargo aunque falle al prepararla, salvo que no quepa completa en su espacio para CFDI o pase
     * del máximo del SAT (200,000 por solicitud): entonces no se descarga nada, se devuelven los
     * timbres y error_code dice por qué.
     *
     * POST /v1/sat_downloads
     *
     * @param array{
     *     issuer?: string,
     *     document?: 'invoices'|'retentions',
     *     direction?: 'received'|'issued',
     *     from: string,
     *     to: string,
     *     type?: 'I'|'E'|'P'|'T'|'N',
     *     counterparty_tax_id?: string,
     *     uuid?: string,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'sat_download',
     *     issuer: string,
     *     origin: 'api'|'manual'|'scheduled'|'sync_now'|'history'|'review',
     *     document: 'invoices'|'retentions',
     *     direction: 'received'|'issued',
     *     by_uuid: bool,
     *     from: string|null,
     *     to: string|null,
     *     type: 'I'|'E'|'P'|'T'|'N'|null,
     *     counterparty_tax_id: string|null,
     *     uuid: string|null,
     *     status: 'processing'|'completed'|'failed'|'stalled'|'ready_in_app',
     *     new_invoices: int|null,
     *     partial: bool,
     *     error: string|null,
     *     error_cause: 'sat_unavailable'|'sat_refused'|'account'|'internal'|null,
     *     error_code: 'cfdi_limit_reached'|'issuer_storage_full'|'too_many_cfdis'|'insufficient_balance'|null,
     *     created_at: string|null,
     *     completed_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/create-sat-download
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/sat_downloads', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar descargas del SAT
     *
     * Las solicitudes más recientes primero. Por omisión solo muestra las de la API. Una llave
     * restringida necesita lectura de sat_downloads. En un RFC de su empresa, quien creó la llave
     * debe trabajar con ese RFC y tener sat:ver.
     *
     * GET /v1/sat_downloads
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     include_app?: bool,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'sat_download', issuer: string, origin: 'api'|'manual'|'scheduled'|'sync_now'|'history'|'review', document: 'invoices'|'retentions', direction: 'received'|'issued', by_uuid: bool, from: string|null, to: string|null, type: 'I'|'E'|'P'|'T'|'N'|null, counterparty_tax_id: string|null, uuid: string|null, status: 'processing'|'completed'|'failed'|'stalled'|'ready_in_app', new_invoices: int|null, partial: bool, error: string|null, error_cause: 'sat_unavailable'|'sat_refused'|'account'|'internal'|null, error_code: 'cfdi_limit_reached'|'issuer_storage_full'|'too_many_cfdis'|'insufficient_balance'|null, created_at: string|null, completed_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/list-sat-downloads
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/sat_downloads', $params, $options);
    }

    /**
     * Consultar qué XML faltan del SAT
     *
     * Solo para un emisor propio (type own) en producción. Muestra los CFDI y las retenciones
     * vigentes que el SAT ya listó y cuyo XML falta, además de los días pendientes de revisión.
     * Respeta los permisos de quien creó la llave. No consulta al SAT ni inicia descargas.
     *
     * GET /v1/sat_downloads/missing
     *
     * @param array{issuer: string, limit?: int} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'missing_sat_documents',
     *     livemode: true,
     *     issuer: string,
     *     tax_id: string,
     *     scope: array{issued: bool, received: bool, issued_payroll: bool, retentions: bool},
     *     total: int,
     *     truncated: bool,
     *     documents: list<array{kind: 'issued'|'received'|'retention', uuid: string, date: string|null, issuer_tax_id: string|null, recipient_tax_id: string|null, amount: float|int|null, status: 'out_of_range'|'vault_full'|'upload_xml'|'efirma_required'|'retry_pending'|'scheduled'|'requested', next_step: string}>,
     *     uncounted_total: int,
     *     uncounted_truncated: bool,
     *     uncounted_ranges: list<array{direction: 'issued'|'received', from: string, to: string, status: 'out_of_range'|'vault_full'|'upload_xml'|'efirma_required'|'retry_pending'|'scheduled'|'requested', next_step: string}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/get-missing-sat-documents
     */
    public function missing(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/sat_downloads/missing', ['query' => $params], $options);
    }

    /**
     * Ver una descarga del SAT
     *
     * Consulte el periodo, estado y número de comprobantes nuevos con el id de la lista, también
     * para descargas de la aplicación. Solo las solicitudes por API generan los eventos
     * sat_download.completed y sat_download.failed.
     *
     * GET /v1/sat_downloads/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'sat_download',
     *     issuer: string,
     *     origin: 'api'|'manual'|'scheduled'|'sync_now'|'history'|'review',
     *     document: 'invoices'|'retentions',
     *     direction: 'received'|'issued',
     *     by_uuid: bool,
     *     from: string|null,
     *     to: string|null,
     *     type: 'I'|'E'|'P'|'T'|'N'|null,
     *     counterparty_tax_id: string|null,
     *     uuid: string|null,
     *     status: 'processing'|'completed'|'failed'|'stalled'|'ready_in_app',
     *     new_invoices: int|null,
     *     partial: bool,
     *     error: string|null,
     *     error_cause: 'sat_unavailable'|'sat_refused'|'account'|'internal'|null,
     *     error_code: 'cfdi_limit_reached'|'issuer_storage_full'|'too_many_cfdis'|'insufficient_balance'|null,
     *     created_at: string|null,
     *     completed_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/get-sat-download
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/sat_downloads/' . rawurlencode($id), [], $options);
    }
}
