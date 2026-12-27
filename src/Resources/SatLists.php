<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Listas del SAT: $fiscalisto->satLists.
 */
final class SatLists
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Revisar un RFC en las listas del SAT
     *
     * Busca el RFC en las listas de los artículos 69 (incluye no localizados, adeudos y CSD sin
     * efectos), 69-B (operaciones simuladas) y 69-B Bis (pérdidas fiscales). Se actualizan a
     * diario. En producción, esta consulta y la revisión por lote comparten el consumo de 1 timbre
     * por cada grupo de hasta 10 RFC revisados al mes. En pruebas no usa timbres.
     *
     * GET /v1/sat_lists/{tax_id}
     *
     * @param string $tax_id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'sat_list_check',
     *     tax_id: string,
     *     name: string|null,
     *     listed: bool,
     *     risk: 'high'|'medium'|'none'|'unknown',
     *     verified: bool,
     *     lists: list<array{list: '69'|'69b'|'69b_bis'|'49bis', source: string, source_name: string, situation: string|null, published_on: string|null, details: array<string, mixed>|null}>,
     *     lists_updated_at: string|null,
     *     lists_unavailable: list<string>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/listas-del-sat/get-sat-list-check
     */
    public function get(string $tax_id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/sat_lists/' . rawurlencode($tax_id), [], $options);
    }

    /**
     * Revisar varios RFC en las listas del SAT
     *
     * Revisa hasta 1,000 RFC en la misma solicitud y los devuelve en el orden recibido, sin
     * duplicados. En producción, cada RFC distinto del lote cuenta una vez hacia el consumo de 1
     * timbre por cada grupo de hasta 10 RFC revisados al mes. El contador se comparte con la
     * consulta individual. En pruebas no usa timbres.
     *
     * POST /v1/sat_lists/check
     *
     * @param array{tax_ids: list<string>} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{object: 'sat_list_check', tax_id: string, name: string|null, listed: bool, risk: 'high'|'medium'|'none'|'unknown', verified: bool, lists: list<array<string, mixed>>, lists_updated_at: string|null, lists_unavailable: list<string>}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/listas-del-sat/check-sat-lists
     */
    public function check(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/sat_lists/check', ['body' => $params, 'idempotent' => true], $options);
    }
}
