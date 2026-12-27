<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Clientes: $fiscalisto->taxIds.
 */
final class TaxIds
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Validar los datos fiscales de un cliente
     *
     * Valida RFC, nombre, régimen, código postal, uso del CFDI y listas del SAT sin usar timbres.
     * Con cif_id compara también nombre, código postal y régimen con la constancia del cliente. En
     * producción, esa consulta usa 1 timbre por cada grupo de hasta 10 intentos al mes. Si se usa
     * una respuesta guardada o Fiscalisto la bloquea por el límite horario, no consume una
     * consulta de constancia. Un intento que llega al SAT cuenta aunque el SAT no responda.
     *
     * POST /v1/tax_ids/validate
     *
     * @param array{
     *     tax_id: string,
     *     legal_name?: string,
     *     tax_system?: string,
     *     zip?: string,
     *     use?: string,
     *     cif_id?: string,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'tax_id_validation',
     *     tax_id: string,
     *     kind: 'company'|'person'|'generic',
     *     valid: bool,
     *     checked_with_sat: bool,
     *     errors: list<array{param: string, code: string, message: string, suggestion: string|null}>,
     *     warnings: list<array{param: string, code: string, message: string, suggestion: string|null}>,
     *     sat_record: array{legal_name: string|null, zip: string|null, tax_systems: list<string>}|null,
     *     sat_error: string|null,
     *     sat_lists: array{object: 'sat_list_check', tax_id: string, name: string|null, listed: bool, risk: 'high'|'medium'|'none'|'unknown', verified: bool, lists: list<array<string, mixed>>, lists_updated_at: string|null, lists_unavailable: list<string>}|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/clientes/validate-tax-id
     */
    public function validate(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/tax_ids/validate', ['body' => $params, 'idempotent' => true], $options);
    }
}
