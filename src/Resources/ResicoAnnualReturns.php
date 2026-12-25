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
     * Trae la renta gravable para la PTU, la utilidad fiscal neta y los saldos de la CUFIN y la
     * CUCA (artículos 77 y 78, vía artículo 213). Necesita el ISR del año configurado como RESICO
     * de personas morales en Impuestos (si no, issuer_not_ready); otro emisor contesta
     * regime_not_applicable. En el año en curso es una estimación de enero al mes actual (o
     * through_month), con estimated en true. Es un papel de trabajo para revisar antes de
     * presentar en el SAT. Como Estados financieros › Declaración anual en la app.
     *
     * GET /v1/accounting/resico_annual_returns/{year}
     *
     * @param string $year
     * @param array{issuer?: string, through_month?: int, payment_date?: string} $params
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
     *     general_regime_inventory: array{pending: float|int, deducted: float|int, remaining: float|int},
     *     profit_sharing_paid: float|int,
     *     tax_profit: float|int,
     *     loss: float|int,
     *     prior_losses_applied: float|int,
     *     prior_losses: list<array{year: int, amount: float|int, updated_to: string, factor: float|int, updated_amount: float|int, applied: float|int, remaining: float|int, remaining_updated_to: string, last_year: int, expired: bool, estimated: bool}>,
     *     new_loss: array{year: int, amount: float|int, updated_to: string}|null,
     *     tax_result: float|int,
     *     income_tax: float|int,
     *     dividend_tax_credit: float|int,
     *     foreign_tax_credit: float|int,
     *     provisional_payments: float|int,
     *     withholdings: float|int,
     *     balance: float|int,
     *     late_payment: array{due_date: string, payment_date: string, amount: float|int, inflation_factor: float|int, inflation_adjustment: float|int, months: int, surcharge_rate: float|int, surcharges: float|int, total: float|int, refund_to_return: float|int}|null,
     *     profit_sharing_base: float|int,
     *     net_tax_profit: array{non_deductibles: float|int, dividend_tax_reduction: float|int, amount: float|int},
     *     tax_accounts: array{opening_missing: bool, opening: array<string, mixed>, movements: list<array<string, mixed>>, dividend_tax: float|int, dividend_tax_paid_in_year: float|int, year_end: array<string, mixed>, negative_net_tax_profit_applied: float|int, next_year: array<string, mixed>},
     *     lines: list<array{key: 'income'|'deductions'|'general_regime_inventory'|'profit_sharing'|'tax_profit'|'prior_losses_applied'|'tax_result'|'income_tax'|'dividend_tax_credit'|'foreign_tax_credit'|'provisional_payments'|'withholdings', concept: string, amount: float|int, legal_basis: string}>,
     *     warnings: list<string>,
     *     captured: array{dividend_tax_credit: float|int, foreign_tax_credit: float|int, losses: list<array<string, mixed>>, pending_inventory: float|int, inventory_sold: float|int, non_deductible_expenses: float|int, tax_accounts: array<string, mixed>},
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
     * ISR causado del ejercicio sin generar saldo a favor. Con losses guarda también las pérdidas
     * de años anteriores, una por ejercicio (artículo 57); con pending_inventory e inventory_sold,
     * el inventario que traía del régimen general; con non_deductible_expenses y tax_accounts, lo
     * de la utilidad fiscal neta, la CUFIN y la CUCA. Contesta el papel de trabajo recalculado.
     *
     * POST /v1/accounting/resico_annual_returns/{year}
     *
     * @param string $year
     * @param array{
     *     issuer?: string,
     *     dividend_tax_credit?: float|int,
     *     foreign_tax_credit?: float|int,
     *     losses?: list<array{year: int, amount: float|int, updated_to: string}>,
     *     pending_inventory?: float|int,
     *     inventory_sold?: float|int,
     *     non_deductible_expenses?: float|int,
     *     tax_accounts?: array{opening: array{cufin: float|int, cufin_2013?: float|int, cuca: float|int, cufin_updated_to: string, cuca_updated_to: string}|null, movements?: list<array{date: string, type: 'dividend_paid'|'dividend_received'|'capital_contribution'|'capital_reduction', amount: float|int, account?: 'cufin'|'cufin_2013', individual?: bool, shares?: float|int, total_shares?: float|int, equity?: float|int, tax_paid_on?: string}>, pending_dividend_tax?: list<array{year: int, amount: float|int}>},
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
     *     general_regime_inventory: array{pending: float|int, deducted: float|int, remaining: float|int},
     *     profit_sharing_paid: float|int,
     *     tax_profit: float|int,
     *     loss: float|int,
     *     prior_losses_applied: float|int,
     *     prior_losses: list<array{year: int, amount: float|int, updated_to: string, factor: float|int, updated_amount: float|int, applied: float|int, remaining: float|int, remaining_updated_to: string, last_year: int, expired: bool, estimated: bool}>,
     *     new_loss: array{year: int, amount: float|int, updated_to: string}|null,
     *     tax_result: float|int,
     *     income_tax: float|int,
     *     dividend_tax_credit: float|int,
     *     foreign_tax_credit: float|int,
     *     provisional_payments: float|int,
     *     withholdings: float|int,
     *     balance: float|int,
     *     late_payment: array{due_date: string, payment_date: string, amount: float|int, inflation_factor: float|int, inflation_adjustment: float|int, months: int, surcharge_rate: float|int, surcharges: float|int, total: float|int, refund_to_return: float|int}|null,
     *     profit_sharing_base: float|int,
     *     net_tax_profit: array{non_deductibles: float|int, dividend_tax_reduction: float|int, amount: float|int},
     *     tax_accounts: array{opening_missing: bool, opening: array<string, mixed>, movements: list<array<string, mixed>>, dividend_tax: float|int, dividend_tax_paid_in_year: float|int, year_end: array<string, mixed>, negative_net_tax_profit_applied: float|int, next_year: array<string, mixed>},
     *     lines: list<array{key: 'income'|'deductions'|'general_regime_inventory'|'profit_sharing'|'tax_profit'|'prior_losses_applied'|'tax_result'|'income_tax'|'dividend_tax_credit'|'foreign_tax_credit'|'provisional_payments'|'withholdings', concept: string, amount: float|int, legal_basis: string}>,
     *     warnings: list<string>,
     *     captured: array{dividend_tax_credit: float|int, foreign_tax_credit: float|int, losses: list<array<string, mixed>>, pending_inventory: float|int, inventory_sold: float|int, non_deductible_expenses: float|int, tax_accounts: array<string, mixed>},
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
