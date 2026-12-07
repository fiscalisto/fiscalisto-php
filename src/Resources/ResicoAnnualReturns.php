<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Contabilidad: $fiscalisto->resicoAnnualReturns.
 */
final class ResicoAnnualReturns
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Calcular la declaración anual de una persona moral del RESICO
     *
     * El borrador de la declaración anual de una persona moral del RESICO (artículos 206 a 215 de
     * la Ley del ISR), con flujo de efectivo y de las mismas cifras que sus pagos provisionales en
     * Impuestos › ISR: ingresos cobrados menos deducciones autorizadas pagadas menos la PTU pagada
     * da la utilidad fiscal; las pérdidas de años anteriores se restan y el resultado paga 30%,
     * menos los pagos provisionales del año y el ISR retenido (balance: positivo a cargo, negativo
     * a favor). Una pérdida solo sale cuando las deducciones pasan los ingresos (artículo 212).
     * Trae la renta gravable para la PTU. Necesita el ISR del año configurado como RESICO de
     * personas morales en Impuestos (si no, issuer_not_ready); otro emisor contesta
     * regime_not_applicable. En el año en curso es una estimación de enero al mes actual (o
     * through_month), con estimated en true. Es un papel de trabajo para revisar antes de
     * presentar en el SAT. Como Estados financieros › Declaración anual en la app.
     *
     * GET /v1/accounting/resico_annual_returns/{year}
     *
     * @param string $year
     * @param array{issuer?: string, through_month?: int} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'resico_annual_return',
     *     livemode: bool,
     *     issuer: string,
     *     year: int,
     *     through_month: int,
     *     estimated: bool,
     *     income: float|int,
     *     deductions: float|int,
     *     profit_sharing_paid: float|int,
     *     tax_profit: float|int,
     *     loss: float|int,
     *     prior_losses_applied: float|int,
     *     tax_result: float|int,
     *     income_tax: float|int,
     *     provisional_payments: float|int,
     *     withholdings: float|int,
     *     balance: float|int,
     *     profit_sharing_base: float|int,
     *     lines: list<array{key: 'income'|'deductions'|'profit_sharing'|'tax_profit'|'prior_losses_applied'|'tax_result'|'income_tax'|'provisional_payments'|'withholdings', concept: string, amount: float|int, legal_basis: string}>,
     *     warnings: list<string>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/get-resico-annual-return
     */
    public function get(string $year, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/accounting/resico_annual_returns/' . rawurlencode($year), ['query' => $params], $options);
    }
}
