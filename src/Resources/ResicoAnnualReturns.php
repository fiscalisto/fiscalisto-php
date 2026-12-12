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
     *     dividend_tax_credit: float|int,
     *     foreign_tax_credit: float|int,
     *     provisional_payments: float|int,
     *     withholdings: float|int,
     *     balance: float|int,
     *     profit_sharing_base: float|int,
     *     lines: list<array{key: 'income'|'deductions'|'profit_sharing'|'tax_profit'|'prior_losses_applied'|'tax_result'|'income_tax'|'dividend_tax_credit'|'foreign_tax_credit'|'provisional_payments'|'withholdings', concept: string, amount: float|int, legal_basis: string}>,
     *     warnings: list<string>,
     *     captured: array{dividend_tax_credit: float|int, foreign_tax_credit: float|int},
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/get-resico-annual-return
     */
    public function get(string $year, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/accounting/resico_annual_returns/' . rawurlencode($year), ['query' => $params], $options);
    }

    /**
     * Capturar acreditamientos de la declaración anual de una persona moral del RESICO
     *
     * Guarda los acreditamientos del artículo 212, fracción II de la Ley del ISR para una persona
     * moral del RESICO (régimen 626): ISR acreditable pagado por dividendos fuera de CUFIN
     * (artículo 10) e ISR acreditable pagado en el extranjero (artículo 5). Se acreditan hasta el
     * ISR causado del ejercicio sin generar saldo a favor. Contesta el papel de trabajo
     * recalculado.
     *
     * POST /v1/accounting/resico_annual_returns/{year}
     *
     * @param string $year
     * @param array{
     *     issuer?: string,
     *     dividend_tax_credit?: float|int,
     *     foreign_tax_credit?: float|int,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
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
     *     dividend_tax_credit: float|int,
     *     foreign_tax_credit: float|int,
     *     provisional_payments: float|int,
     *     withholdings: float|int,
     *     balance: float|int,
     *     profit_sharing_base: float|int,
     *     lines: list<array{key: 'income'|'deductions'|'profit_sharing'|'tax_profit'|'prior_losses_applied'|'tax_result'|'income_tax'|'dividend_tax_credit'|'foreign_tax_credit'|'provisional_payments'|'withholdings', concept: string, amount: float|int, legal_basis: string}>,
     *     warnings: list<string>,
     *     captured: array{dividend_tax_credit: float|int, foreign_tax_credit: float|int},
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/save-resico-annual-return
     */
    public function save(string $year, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/accounting/resico_annual_returns/' . rawurlencode($year), ['body' => $params, 'idempotent' => true], $options);
    }
}
