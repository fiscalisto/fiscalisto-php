<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Nómina: $fiscalisto->idseEmisiones.
 */
final class IdseEmisiones
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Listar emisiones mensuales (EMA/EBA)
     *
     * Las emisiones descargadas del IDSE, agrupadas por periodo (AAAA-MM) y sumadas entre todos
     * los registros patronales del emisor, con confronta en vivo contra los empleados actuales
     * (incluyendo créditos Infonavit en bimestres con EBA).
     *
     * GET /v1/idse_emisiones
     *
     * @param array{limit?: int, starting_after?: string, issuer?: string, period?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, object: 'idse_emision', livemode: bool, issuer: string, period: string, employer_registration: string, ema_total: float|int|null, eba_total: float|int|null, workers: int|null, infonavit_checked: bool, differences_count: int|null, differences: list<array<string, mixed>>|null, registrations: list<array<string, mixed>>, updated_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/list-idse-emisiones
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/idse_emisiones', $params, $options);
    }

    /**
     * Ver una emisión del IMSS con confronta
     *
     * Totales EMA y EBA, confronta trabajador por trabajador contra la nómina actual (altas o
     * bajas faltantes, diferencias de SBC, días o créditos Infonavit) y lista de archivos
     * descargables.
     *
     * GET /v1/idse_emisiones/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'idse_emision',
     *     livemode: bool,
     *     issuer: string,
     *     period: string,
     *     employer_registration: string,
     *     ema_total: float|int|null,
     *     eba_total: float|int|null,
     *     workers: int|null,
     *     infonavit_checked: bool,
     *     differences_count: int|null,
     *     differences: list<array{kind: 'missing_alta'|'missing_baja'|'unknown_worker'|'wrong_registration'|'salary_mismatch'|'days_mismatch'|'infonavit_mismatch', nss: string, name: string, employee_id: string|null, employer_registration: string|null, payroll_registration: string|null, imss: array<string, mixed>|null, payroll: array<string, mixed>|null, leave: array<string, mixed>|null, infonavit: array<string, mixed>|null}>|null,
     *     registrations: list<array{id: string, employer_registration: string, subdelegacion: string|null, risk_premium: float|int|null, ema_total: float|int|null, eba_total: float|int|null, workers: int|null, files: list<array<string, mixed>>}>,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/get-idse-emision
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/idse_emisiones/' . rawurlencode($id), [], $options);
    }

    /**
     * Alinear registros patronales desde la emisión
     *
     * Asigna a cada empleado el registro patronal en el que la emisión guardada (EMA) lo lista,
     * solo cuando aparece en uno solo; agrega a los registros patronales del emisor los que
     * falten. Se salta a quien ya tiene ese registro, aparece en varios o tiene un movimiento IMSS
     * posterior al periodo (un cambio o reingreso más reciente). No genera movimientos para el
     * IDSE. Responde 400 si algún archivo de la emisión no se pudo leer (vuelva a descargarla con
     * POST /v1/issuers/{id}/idse/sync) o si algún id de employees no es un empleado del emisor.
     *
     * POST /v1/idse_emisiones/{id}/align_registrations
     *
     * @param string $id
     * @param array{employees?: list<string>} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'idse_emision_alignment',
     *     id: string,
     *     issuer: string,
     *     period: string,
     *     updated: int,
     *     employer_registrations: list<string>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/align-idse-emision-registrations
     */
    public function alignRegistrations(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/idse_emisiones/' . rawurlencode($id) . '/align_registrations', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Descargar un archivo de una emisión (EMA/EBA)
     *
     * Descarga uno de los archivos originales de la emisión (PDF de EMA, PDF de EBA o Excel) por
     * el nombre listado en registrations[].files[].name.
     *
     * GET /v1/idse_emisiones/{id}/files/{name}
     *
     * @param string $id
     * @param string $name
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return string El XML.
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/get-idse-emision-file
     */
    public function file(string $id, string $name, array $options = []): string
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/idse_emisiones/' . rawurlencode($id) . '/files/' . rawurlencode($name), ['as' => 'text'], $options);
    }
}
