<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Declaraciones del SAT: $fiscalisto->satViewers.
 */
final class SatViewers
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Consultar los visores de un emisor en el SAT
     *
     * Entra al SAT con la e.firma guardada del emisor y lee sus visores: en una persona moral, el
     * de ingresos y el de nómina del patrón; en una persona física, los de deducciones personales,
     * nómina del trabajador y nómina del patrón. result.viewers dice cuáles trajeron cifras, y
     * cada uno se lee sin timbres: income en GET /v1/sat_declarations/income, payroll en GET
     * /v1/sat_declarations/payroll y annual_preload en GET /v1/sat_declarations/annual_preload. En
     * producción usa 1 timbre por todos y se lee una vez al día por emisor: si la pide otra vez el
     * mismo día (hora de la Ciudad de México), contesta la misma consulta sin usar otro timbre ni
     * avisar de nuevo. Contesta 202 en cuanto la acepta (status processing) y termina en unos
     * minutos: sat_refresh.completed o sat_refresh.failed dicen cómo, y GET /v1/sat_refreshes/{id}
     * también. Su timbre se aparta al aceptarla (sin timbres contesta 402 de inmediato) y regresa
     * si algún visor no contesta o si ninguno tiene cifras de ese RFC. Cuando el SAT no contesta
     * puede pedirla otra vez a los 10 minutos; antes responde sat_refresh_too_soon. En pruebas no
     * se le pregunta al SAT: trae cifras de ejemplo al instante.
     *
     * POST /v1/sat_viewers/refresh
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
     * @see https://fiscalisto.com/docs/api/referencia/declaraciones-del-sat/refresh-sat-viewers
     */
    public function refresh(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/sat_viewers/refresh', ['body' => $params, 'idempotent' => true], $options);
    }
}
