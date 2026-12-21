<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Nómina: $fiscalisto->idseSubmissions.
 */
final class IdseSubmissions
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Enviar movimientos directamente al IDSE
     *
     * Genera y firma con la e.firma conectada los archivos DISPMAG (uno por tipo: 08
     * altas/reingresos, 07 modificaciones de salario, 02 bajas) y los sube directamente al IDSE
     * del IMSS. Consume 1 timbre por cada movimiento efectivamente enviado en producción; si el
     * IDSE rechaza el archivo antes de asignar lote o falla el inicio de sesión, los timbres de
     * los movimientos no enviados se devuelven al instante. Mande Idempotency-Key para reintentos
     * seguros. En modo de pruebas es gratis, procesa el lote al instante, guarda constancias
     * PDF/CSV y emite idse_lote.processed (use un NSS terminado en 99 o el texto RECHAZAR en el
     * nombre para simular un rechazo del IMSS).
     *
     * POST /v1/idse_submissions
     *
     * @param array{
     *     issuer?: string,
     *     movements?: list<string>,
     *     guide?: string,
     *     guides?: array<string, mixed>,
     *     employer_registration?: string,
     *     allow_late?: bool,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     url: string,
     *     has_more: bool,
     *     timbres_charged: int,
     *     data: list<array{id: string, object: 'idse_submission', livemode: bool, issuer: string, employer_registration: string, kind_code: '08'|'07'|'02', movement_kind: 'alta_reingreso'|'modificacion_salario'|'baja', file_name: string, content_sha256: string, movements_count: int, movement_ids: list<string>, status: 'sending'|'sent'|'unconfirmed'|'failed', lote: string|null, lote_id: string|null, error: string|null, signer_rfc: string|null, certificate_serial: string|null, started_at: string|null, finished_at: string|null}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/create-idse-submission
     */
    public function create(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/idse_submissions', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar envíos al IDSE
     *
     * Los archivos DISPMAG enviados al IDSE desde la API o la app, del más reciente al más
     * antiguo.
     *
     * GET /v1/idse_submissions
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     status?: 'sending'|'sent'|'unconfirmed'|'failed',
     *     employer_registration?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, object: 'idse_submission', livemode: bool, issuer: string, employer_registration: string, kind_code: '08'|'07'|'02', movement_kind: 'alta_reingreso'|'modificacion_salario'|'baja', file_name: string, content_sha256: string, movements_count: int, movement_ids: list<string>, status: 'sending'|'sent'|'unconfirmed'|'failed', lote: string|null, lote_id: string|null, error: string|null, signer_rfc: string|null, certificate_serial: string|null, started_at: string|null, finished_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/list-idse-submissions
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/idse_submissions', $params, $options);
    }

    /**
     * Ver un envío al IDSE
     *
     * Detalle de un envío al IDSE, sus movimientos incluidos, huella SHA-256, número de lote y
     * enlace a su objeto lote (lote_id).
     *
     * GET /v1/idse_submissions/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'idse_submission',
     *     livemode: bool,
     *     issuer: string,
     *     employer_registration: string,
     *     kind_code: '08'|'07'|'02',
     *     movement_kind: 'alta_reingreso'|'modificacion_salario'|'baja',
     *     file_name: string,
     *     content_sha256: string,
     *     movements_count: int,
     *     movement_ids: list<string>,
     *     status: 'sending'|'sent'|'unconfirmed'|'failed',
     *     lote: string|null,
     *     lote_id: string|null,
     *     error: string|null,
     *     signer_rfc: string|null,
     *     certificate_serial: string|null,
     *     started_at: string|null,
     *     finished_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/get-idse-submission
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/idse_submissions/' . rawurlencode($id), [], $options);
    }

    /**
     * Liberar un envío al IDSE sin confirmar
     *
     * Marca como no llegado al IMSS un envío en estado unconfirmed (o atascado más de 3 días sin
     * procesarse) y devuelve sus movimientos a pendientes para poder corregirlos o enviarlos otra
     * vez. Un envío que ya está en failed responde 200 con released_movements 0: sus movimientos
     * volvieron a pendientes al cerrarse.
     *
     * POST /v1/idse_submissions/{id}/release
     *
     * @param string $id
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'idse_submission',
     *     livemode: bool,
     *     issuer: string,
     *     employer_registration: string,
     *     kind_code: '08'|'07'|'02',
     *     movement_kind: 'alta_reingreso'|'modificacion_salario'|'baja',
     *     file_name: string,
     *     content_sha256: string,
     *     movements_count: int,
     *     movement_ids: list<string>,
     *     status: 'sending'|'sent'|'unconfirmed'|'failed',
     *     lote: string|null,
     *     lote_id: string|null,
     *     error: string|null,
     *     signer_rfc: string|null,
     *     certificate_serial: string|null,
     *     started_at: string|null,
     *     finished_at: string|null,
     *     released_movements: int,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/release-idse-submission
     */
    public function release(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/idse_submissions/' . rawurlencode($id) . '/release', ['idempotent' => true], $options);
    }
}
