<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Contabilidad: $fiscalisto->incomeTaxSettings.
 */
final class IncomeTaxSettings
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Ver los ajustes del ISR de un ejercicio
     *
     * Lo que el cálculo del ISR necesita y los CFDI no dicen: régimen, coeficiente de utilidad,
     * PTU, pérdidas, pagos provisionales ya hechos y lo propio de cada régimen, como «Ajustes del
     * cálculo» en Impuestos. Un ejercicio sin guardar trae lo que se tome del anterior o de la
     * constancia.
     *
     * GET /v1/accounting/income_tax_settings/{year}
     *
     * @param string $year
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'income_tax_settings',
     *     livemode: bool,
     *     issuer: string,
     *     year: int,
     *     regime: 'corporation'|'business_activity'|'rental'|'resico'|'resico_corporation'|'primary_sector'|'transport_coordinator'|null,
     *     profit_coefficient: float|int,
     *     profit_sharing_paid: float|int,
     *     tax_losses: float|int,
     *     first_year: bool,
     *     payroll_exemptions_not_reduced: bool,
     *     payments: array<string, mixed>,
     *     rental: array{deduction: 'flat_35'|'actual'|null, quarterly: bool, property_tax: array<string, mixed>}|null,
     *     agricultural_only: bool,
     *     semiannual_payments: bool,
     *     audited_statements: bool,
     *     border_region_percent: float|int|null,
     *     deductions_limit: 'up_to_limit'|'over_limit'|null,
     *     small_annual_return_month: int|null,
     *     quarterly_payments: bool,
     *     ieps_creditable: bool|null,
     *     ieps_creditable_classes: array<string, mixed>,
     *     machinery_activity: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/get-income-tax-settings
     */
    public function get(string $year, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/accounting/income_tax_settings/' . rawurlencode($year), ['query' => $params], $options);
    }

    /**
     * Cambiar los ajustes del ISR de un ejercicio
     *
     * Cambia solo lo que mande; en payments y property_tax, solo los meses que mande. Lo que no
     * aplica al régimen no se guarda. Los cálculos del ISR del ejercicio lo toman de inmediato. No
     * presenta nada al SAT.
     *
     * POST /v1/accounting/income_tax_settings/{year}
     *
     * @param string $year
     * @param array{
     *     issuer?: string,
     *     regime?: 'corporation'|'business_activity'|'rental'|'resico'|'resico_corporation'|'primary_sector'|'transport_coordinator',
     *     profit_coefficient?: float|int,
     *     profit_sharing_paid?: float|int,
     *     tax_losses?: float|int,
     *     first_year?: bool,
     *     payroll_exemptions_not_reduced?: bool,
     *     payments?: array<string, mixed>,
     *     rental?: array{deduction?: 'flat_35'|'actual'|null, quarterly?: bool, property_tax?: array<string, mixed>},
     *     agricultural_only?: bool,
     *     semiannual_payments?: bool,
     *     audited_statements?: bool,
     *     border_region_percent?: float|int,
     *     deductions_limit?: 'up_to_limit'|'over_limit',
     *     small_annual_return_month?: int|null,
     *     quarterly_payments?: bool,
     *     ieps_creditable?: bool,
     *     ieps_creditable_classes?: array<string, mixed>,
     *     machinery_activity?: 'electricity'|'metal'|'paper'|'manufacturing'|'chemicals'|'hydrocarbons'|'textiles'|'mining'|'air_transport'|'restaurants'|'construction'|'research'|'components'|'other',
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'income_tax_settings',
     *     livemode: bool,
     *     issuer: string,
     *     year: int,
     *     regime: 'corporation'|'business_activity'|'rental'|'resico'|'resico_corporation'|'primary_sector'|'transport_coordinator'|null,
     *     profit_coefficient: float|int,
     *     profit_sharing_paid: float|int,
     *     tax_losses: float|int,
     *     first_year: bool,
     *     payroll_exemptions_not_reduced: bool,
     *     payments: array<string, mixed>,
     *     rental: array{deduction: 'flat_35'|'actual'|null, quarterly: bool, property_tax: array<string, mixed>}|null,
     *     agricultural_only: bool,
     *     semiannual_payments: bool,
     *     audited_statements: bool,
     *     border_region_percent: float|int|null,
     *     deductions_limit: 'up_to_limit'|'over_limit'|null,
     *     small_annual_return_month: int|null,
     *     quarterly_payments: bool,
     *     ieps_creditable: bool|null,
     *     ieps_creditable_classes: array<string, mixed>,
     *     machinery_activity: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/update-income-tax-settings
     */
    public function update(string $year, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/accounting/income_tax_settings/' . rawurlencode($year), ['body' => $params, 'idempotent' => true], $options);
    }
}
