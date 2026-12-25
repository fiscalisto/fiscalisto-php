<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Nómina: $fiscalisto->riskPremiums.
 */
final class RiskPremiums
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Cifras del año para la prima de riesgo
     *
     * Por registro patronal, lo que pide la fórmula: casos, días subsidiados, incapacidades
     * permanentes y defunciones de los riesgos que terminaron en el año, los días cotizados de los
     * recibos timbrados y la prima que paga hoy. También dice en qué meses faltan recibos y qué
     * incapacidades por riesgo de trabajo de Asistencia no tienen su caso.
     *
     * GET /v1/risk_premiums/figures
     *
     * @param array{issuer?: string, year?: int, employer_registration?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'risk_premium_figures',
     *     livemode: bool,
     *     issuer: string,
     *     year: int,
     *     effective_from: string,
     *     employer_registrations: list<array{employer_registration: string, label: string|null, cases: int, subsidized_days: int, permanent_disability_percent: float|int, deaths: int, insured_days: float|int, months_without_receipts: list<string>, previous_premium: float|int|null, started_in_year: bool, risk_premium: string|null}>,
     *     leave_without_case: list<array{employee: string, name: string, employer_registration: string|null, start_date: string, end_date: string, days: int, folio: string|null}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/get-risk-premium-figures
     */
    public function figures(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/risk_premiums/figures', ['query' => $params], $options);
    }

    /**
     * Calcular la prima de riesgo sin guardarla
     *
     * Prima = [(S ÷ 365) + 28 × (I + D)] × (F ÷ N) + 0.005 (LSS art. 72): S son los días
     * subsidiados, I la suma de incapacidades permanentes entre 100, D las defunciones, F el
     * factor 2.3 (2.2 con el sistema de seguridad acreditado) y N los días cotizados entre 365.
     * Luego aplica los límites del art. 74. Lo que no mande sale de los casos, de los recibos
     * timbrados y de la prima registrada. No guarda nada, y también sirve antes de que termine el
     * año.
     *
     * POST /v1/risk_premiums/preview
     *
     * @param array{
     *     issuer?: string,
     *     year: int,
     *     employer_registrations: list<string>,
     *     method?: 'siniestralidad'|'media',
     *     risk_class?: int|null,
     *     accredited_safety_system?: bool,
     *     subsidized_days?: int,
     *     permanent_disability_percent?: float|int,
     *     deaths?: int,
     *     insured_days?: float|int,
     *     previous_premium?: float|int,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'risk_premium_preview',
     *     livemode: bool,
     *     issuer: string,
     *     year: int,
     *     employer_registrations: list<string>,
     *     method: 'siniestralidad'|'media',
     *     risk_class: int|null,
     *     accredited_safety_system: bool,
     *     cases: int,
     *     subsidized_days: int,
     *     permanent_disability_percent: float|int,
     *     deaths: int,
     *     insured_days: float|int|null,
     *     previous_premium: float|int,
     *     calculated_premium: float|int,
     *     premium: float|int,
     *     effective_from: string,
     *     filing_required: bool,
     *     average_workers: float|int|null,
     *     limit: 'sube'|'baja'|'minima'|'maxima'|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/preview-risk-premium
     */
    public function preview(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/risk_premiums/preview', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Guardar la prima de riesgo del año
     *
     * Calcula como POST /v1/risk_premiums/preview y la guarda desde el 1 de enero del año
     * siguiente. Queda como la prima de sus registros patronales: las cuotas de marzo en adelante
     * se calculan con ella, y las de enero y febrero, con la anterior. Guardar otra vez el mismo
     * año la reemplaza completa: mande también lo que ya había escrito, como insured_days o
     * filed_on. Si ya hay una de un año posterior, contesta parameter_invalid en year. Fiscalisto
     * no la presenta al IMSS: preséntela en IDSE o SUA en febrero y anote filed_on y folio.
     *
     * POST /v1/risk_premiums
     *
     * @param array{
     *     issuer?: string,
     *     year: int,
     *     employer_registrations: list<string>,
     *     method?: 'siniestralidad'|'media',
     *     risk_class?: int|null,
     *     accredited_safety_system?: bool,
     *     subsidized_days?: int,
     *     permanent_disability_percent?: float|int,
     *     deaths?: int,
     *     insured_days?: float|int,
     *     previous_premium?: float|int,
     *     filed_on?: string|null,
     *     folio?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'risk_premium',
     *     livemode: bool,
     *     issuer: string,
     *     year: int,
     *     employer_registrations: list<string>,
     *     method: 'siniestralidad'|'media',
     *     risk_class: int|null,
     *     accredited_safety_system: bool,
     *     cases: int,
     *     subsidized_days: int,
     *     permanent_disability_percent: float|int,
     *     deaths: int,
     *     insured_days: float|int|null,
     *     previous_premium: float|int,
     *     calculated_premium: float|int,
     *     premium: float|int,
     *     effective_from: string,
     *     filing_required: bool,
     *     filed_on: string|null,
     *     folio: string|null,
     *     created_at: string|null,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/create-risk-premium
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/risk_premiums', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar primas de riesgo
     *
     * Las determinaciones guardadas del emisor, la del año más reciente primero.
     *
     * GET /v1/risk_premiums
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     year?: int,
     *     employer_registration?: string,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, object: 'risk_premium', livemode: bool, issuer: string, year: int, employer_registrations: list<string>, method: 'siniestralidad'|'media', risk_class: int|null, accredited_safety_system: bool, cases: int, subsidized_days: int, permanent_disability_percent: float|int, deaths: int, insured_days: float|int|null, previous_premium: float|int, calculated_premium: float|int, premium: float|int, effective_from: string, filing_required: bool, filed_on: string|null, folio: string|null, created_at: string|null, updated_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/list-risk-premiums
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/risk_premiums', $params, $options);
    }

    /**
     * Ver una prima de riesgo
     *
     * Una determinación con las cifras con que se calculó.
     *
     * GET /v1/risk_premiums/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'risk_premium',
     *     livemode: bool,
     *     issuer: string,
     *     year: int,
     *     employer_registrations: list<string>,
     *     method: 'siniestralidad'|'media',
     *     risk_class: int|null,
     *     accredited_safety_system: bool,
     *     cases: int,
     *     subsidized_days: int,
     *     permanent_disability_percent: float|int,
     *     deaths: int,
     *     insured_days: float|int|null,
     *     previous_premium: float|int,
     *     calculated_premium: float|int,
     *     premium: float|int,
     *     effective_from: string,
     *     filing_required: bool,
     *     filed_on: string|null,
     *     folio: string|null,
     *     created_at: string|null,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/get-risk-premium
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/risk_premiums/' . rawurlencode($id), [], $options);
    }

    /**
     * Quitar una prima de riesgo
     *
     * Solo la más reciente de sus registros. Regresan a previous_premium, salvo que después les
     * haya registrado otra. Las cuotas que ya registró no cambian.
     *
     * DELETE /v1/risk_premiums/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, object: string, deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/delete-risk-premium
     */
    public function delete(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/risk_premiums/' . rawurlencode($id), [], $options);
    }
}
