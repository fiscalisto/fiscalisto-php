<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Nómina: $fiscalisto->idse.
 */
final class Idse
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Ver la conexión con el IDSE de un emisor
     *
     * Estado de la conexión directa con el IDSE del IMSS: qué e.firma usa (propia o del
     * representante legal), los registros patronales que devolvió el IDSE, si está habilitado el
     * envío y la revisión automática, y el último error si falló. Si aún no se conecta devuelve
     * connected: false.
     *
     * GET /v1/issuers/{id}/idse
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'idse_connection',
     *     livemode: bool,
     *     issuer: string,
     *     connected: bool,
     *     signer: 'own'|'representative'|null,
     *     signer_rfc: string|null,
     *     certificate_valid_to: string|null,
     *     employer_registrations: list<string>,
     *     status: 'untested'|'ok'|'error'|null,
     *     send_enabled: bool,
     *     sync_enabled: bool,
     *     checked_at: string|null,
     *     synced_at: string|null,
     *     next_sync_at: string|null,
     *     sync_failures: int,
     *     last_error: array{kind: 'firewall'|'login'|'fiel'|'network'|'idse'|'session'|null, code: string|null, message: string}|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/get-idse-connection
     */
    public function getConnection(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/issuers/' . rawurlencode($id) . '/idse', [], $options);
    }

    /**
     * Conectar o actualizar el IDSE de un emisor
     *
     * Configura la conexión directa con el IDSE del IMSS para este emisor. Con signer: own usa la
     * e.firma guardada del emisor (POST /v1/issuers/{id}/efirma con keep_for_downloads: true); con
     * signer: representative guarda cifrada la e.firma de una persona física (representante
     * legal). Con test: true prueba la conexión de inmediato y devuelve sus registros patronales.
     * Gratis en pruebas y en producción.
     *
     * POST /v1/issuers/{id}/idse
     *
     * @param string $id
     * @param array{
     *     signer?: 'own'|'representative',
     *     representative?: array{cer: string, key: string, password: string},
     *     send_enabled?: bool,
     *     sync_enabled?: bool,
     *     test?: bool,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'idse_connection',
     *     livemode: bool,
     *     issuer: string,
     *     connected: bool,
     *     signer: 'own'|'representative'|null,
     *     signer_rfc: string|null,
     *     certificate_valid_to: string|null,
     *     employer_registrations: list<string>,
     *     status: 'untested'|'ok'|'error'|null,
     *     send_enabled: bool,
     *     sync_enabled: bool,
     *     checked_at: string|null,
     *     synced_at: string|null,
     *     next_sync_at: string|null,
     *     sync_failures: int,
     *     last_error: array{kind: 'firewall'|'login'|'fiel'|'network'|'idse'|'session'|null, code: string|null, message: string}|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/connect-idse
     */
    public function connect(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/issuers/' . rawurlencode($id) . '/idse', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Desconectar el IDSE de un emisor
     *
     * Elimina la conexión con el IDSE y borra cualquier e.firma de representante legal guardada.
     * Los lotes, constancias y emisiones ya descargados se conservan. Si hay envíos sin confirmar
     * o movimientos esperando resultado de su lote, responde 409 hasta que se resuelvan o se
     * liberen.
     *
     * DELETE /v1/issuers/{id}/idse
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, object: string, deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/disconnect-idse
     */
    public function disconnect(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/issuers/' . rawurlencode($id) . '/idse', [], $options);
    }

    /**
     * Probar la conexión con el IDSE
     *
     * Inicia sesión en el IDSE con la e.firma configurada, lee los registros patronales del patrón
     * y actualiza status y employer_registrations. Gratis. En producción se puede probar como
     * máximo una vez por minuto; en pruebas responde al instante.
     *
     * POST /v1/issuers/{id}/idse/test
     *
     * @param string $id
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'idse_connection',
     *     livemode: bool,
     *     issuer: string,
     *     connected: bool,
     *     signer: 'own'|'representative'|null,
     *     signer_rfc: string|null,
     *     certificate_valid_to: string|null,
     *     employer_registrations: list<string>,
     *     status: 'untested'|'ok'|'error'|null,
     *     send_enabled: bool,
     *     sync_enabled: bool,
     *     checked_at: string|null,
     *     synced_at: string|null,
     *     next_sync_at: string|null,
     *     sync_failures: int,
     *     last_error: array{kind: 'firewall'|'login'|'fiel'|'network'|'idse'|'session'|null, code: string|null, message: string}|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/test-idse-connection
     */
    public function testConnection(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/issuers/' . rawurlencode($id) . '/idse/test', ['idempotent' => true], $options);
    }

    /**
     * Revisar lotes y emisión del IDSE ahora
     *
     * Entra al IDSE ahora mismo para consultar lotes procesados (incluidos los enviados directo en
     * el portal del IMSS), aplicar resultados a los movimientos, descargar constancias PDF/CSV y
     * traer la emisión mensual (EMA) y bimestral (EBA) con confronta en vivo. En producción
     * consume 1 timbre por revisión (se devuelve al instante si el IMSS falla o no responde) y
     * tiene una espera mínima de 10 minutos entre revisiones manuales; los envíos hechos con POST
     * /v1/idse_submissions se concilian solos en segundo plano sin otro timbre. En pruebas es
     * gratis, genera al instante una emisión de ejemplo y emite idse_emision.ready.
     *
     * POST /v1/issuers/{id}/idse/sync
     *
     * @param string $id
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'idse_sync',
     *     livemode: bool,
     *     issuer: string,
     *     timbres_charged: int,
     *     new_lotes: int,
     *     settled_sends: int,
     *     applied_lotes: int,
     *     accepted_movements: int,
     *     rejected_movements: int,
     *     emision_period: string|null,
     *     connection: array{object: 'idse_connection', livemode: bool, issuer: string, connected: bool, signer: 'own'|'representative'|null, signer_rfc: string|null, certificate_valid_to: string|null, employer_registrations: list<string>, status: 'untested'|'ok'|'error'|null, send_enabled: bool, sync_enabled: bool, checked_at: string|null, synced_at: string|null, next_sync_at: string|null, sync_failures: int, last_error: array<string, mixed>|null},
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/sync-idse
     */
    public function sync(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/issuers/' . rawurlencode($id) . '/idse/sync', ['idempotent' => true], $options);
    }
}
