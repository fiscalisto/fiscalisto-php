<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Contabilidad: $fiscalisto->nonprofitAnnualReturns.
 */
final class NonprofitAnnualReturns
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Calcular la declaración anual de una persona moral con fines no lucrativos
     *
     * El papel de trabajo de la declaración anual de una persona moral con fines no lucrativos
     * (régimen 603, LISR Título III, artículos 79 a 89): la declaración anual informativa de
     * ingresos obtenidos y erogaciones efectuadas (plazo 15 de febrero, artículo 86, fracción III
     * y tercer párrafo) y el remanente distribuible ordinario (artículo 80); el remanente
     * distribuible ficto (omisiones de ingresos, compras no realizadas, erogaciones no deducibles
     * del Título IV y préstamos a socios) gravado con ISR definitivo al 35% (tasa máxima del
     * artículo 152, artículo 79, penúltimo y último párrafos); las actividades distintas al objeto
     * autorizado o con terceros (límite del 10% y alerta de revocación >50% en donatarias
     * autorizadas, límite del 5% en las demás, ISR del Título II al 30%, artículo 80, sexto a
     * octavo párrafos y RLISR artículo 137); y el resumen de retenciones a terceros (artículo 86,
     * fracción V) y avisos de PTU y transparencia. Otro emisor contesta regime_not_applicable.
     * Como Estados financieros › Declaración anual en la app.
     *
     * GET /v1/accounting/nonprofit_annual_returns/{year}
     *
     * @param string $year
     * @param array{issuer?: string, through_month?: int} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'nonprofit_annual_return',
     *     livemode: bool,
     *     issuer: string,
     *     year: int,
     *     through_month: int,
     *     estimated: bool,
     *     authorized_donee: bool,
     *     authorized_donee_in_profile: bool,
     *     art79_fraction: 'I'|'II'|'III'|'IV'|'V'|'VI'|'VII'|'VIII'|'IX'|'X'|'XI'|'XII'|'XIII'|'XIV'|'XV'|'XVI'|'XVII'|'XVIII'|'XIX'|'XX'|'XXI'|'XXII'|'XXIII'|'XXIV'|'XXV'|'XXVI'|'investment_fund'|null,
     *     source: 'cfdi'|'books',
     *     subject_to_deemed_surplus: bool,
     *     deadlines: array{informative_return: string|null, deemed_surplus_tax: string, title_ii_tax: string, transparency_report: string|null},
     *     sources: array{cfdi_income: float|int, cfdi_donations: float|int, cfdi_expenses: float|int, payroll_paid: float|int, exempt_payroll: float|int, cfdi_non_deductible_expenses: float|int, cfdi_non_deductible_vat: float|int, cfdi_pending_review: float|int, cfdi_pending_review_count: int, cfdi_vat_paid: float|int, has_books: bool, book_income: float|int, book_expenses: float|int, book_non_deductible_expenses: float|int},
     *     informative: array{required: bool, to_confirm: bool, total_income: float|int, total_expenses: float|int, difference: float|int, exempt_income_art93: float|int, authorized_deductions: float|int, distributable_surplus: float|int, distributed_surplus: float|int, lines: list<array<string, mixed>>},
     *     deemed_surplus: array{applies: bool, estimated: bool, omitted_income: float|int, unmade_purchases: float|int, non_deductible_expenses: float|int, non_deductible_expenses_source: 'cfdi'|'books'|'captured', member_loans: float|int, total: float|int, rate: float|int, income_tax: float|int, due_on: string, lines: list<array<string, mixed>>},
     *     unrelated_activities: array{limit_rate: float|int, limit_amount: float|int, income: float|int, share: float|int|null, exceeds_limit: bool, excess: float|int, taxable_income_base: float|int, deductions: float|int, applicable_deductions: float|int, tax_profit: float|int, rate: float|int, income_tax: float|int, provisional_payments: float|int, balance: float|int, due_on: string, revocation_risk: bool, revocation_limit_rate: float|int|null, revocation_limit_amount: float|int|null},
     *     third_party_withholdings: array{payroll_isr: float|int, cfdi_isr: float|int, cfdi_vat: float|int},
     *     total_income_tax_due: float|int,
     *     captured: array{authorized_donee?: bool, art79_fraction?: 'I'|'II'|'III'|'IV'|'V'|'VI'|'VII'|'VIII'|'IX'|'X'|'XI'|'XII'|'XIII'|'XIV'|'XV'|'XVI'|'XVII'|'XVIII'|'XIX'|'XX'|'XXI'|'XXII'|'XXIII'|'XXIV'|'XXV'|'XXVI'|'investment_fund', use_books?: bool, subject_to_deemed_surplus?: bool, other_income?: float|int, other_expenses?: float|int, exempt_income_art93?: float|int, distributed_surplus?: float|int, omitted_income?: float|int, unmade_purchases?: float|int, non_deductible_expenses?: float|int, member_loans?: float|int, unrelated_income?: float|int, unrelated_deductions?: float|int, title_ii_provisional_payments?: float|int},
     *     warnings: list<string>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/get-nonprofit-annual-return
     */
    public function get(string $year, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/accounting/nonprofit_annual_returns/' . rawurlencode($year), ['query' => $params], $options);
    }

    /**
     * Capturar datos de la declaración anual de una persona moral no lucrativa
     *
     * Reemplaza lo capturado para la declaración anual del año de una persona moral con fines no
     * lucrativos (régimen 603): si es donataria autorizada, si usa cifras de contabilidad en lugar
     * de CFDI y nómina, otros ingresos y erogaciones sin CFDI, ingresos exentos del artículo 93,
     * remanente distribuible entregado, conceptos de remanente distribuible ficto del artículo 79
     * (omisiones de ingresos, compras no realizadas, erogaciones no deducibles, préstamos a
     * socios) e ingresos y deducciones por actividades distintas al objeto social del artículo 80.
     * Contesta el papel de trabajo recalculado.
     *
     * POST /v1/accounting/nonprofit_annual_returns/{year}
     *
     * @param string $year
     * @param array{
     *     issuer?: string,
     *     authorized_donee?: bool,
     *     art79_fraction?: 'I'|'II'|'III'|'IV'|'V'|'VI'|'VII'|'VIII'|'IX'|'X'|'XI'|'XII'|'XIII'|'XIV'|'XV'|'XVI'|'XVII'|'XVIII'|'XIX'|'XX'|'XXI'|'XXII'|'XXIII'|'XXIV'|'XXV'|'XXVI'|'investment_fund',
     *     use_books?: bool,
     *     subject_to_deemed_surplus?: bool,
     *     other_income?: float|int,
     *     other_expenses?: float|int,
     *     exempt_income_art93?: float|int,
     *     distributed_surplus?: float|int,
     *     omitted_income?: float|int,
     *     unmade_purchases?: float|int,
     *     non_deductible_expenses?: float|int,
     *     member_loans?: float|int,
     *     unrelated_income?: float|int,
     *     unrelated_deductions?: float|int,
     *     title_ii_provisional_payments?: float|int,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'nonprofit_annual_return',
     *     livemode: bool,
     *     issuer: string,
     *     year: int,
     *     through_month: int,
     *     estimated: bool,
     *     authorized_donee: bool,
     *     authorized_donee_in_profile: bool,
     *     art79_fraction: 'I'|'II'|'III'|'IV'|'V'|'VI'|'VII'|'VIII'|'IX'|'X'|'XI'|'XII'|'XIII'|'XIV'|'XV'|'XVI'|'XVII'|'XVIII'|'XIX'|'XX'|'XXI'|'XXII'|'XXIII'|'XXIV'|'XXV'|'XXVI'|'investment_fund'|null,
     *     source: 'cfdi'|'books',
     *     subject_to_deemed_surplus: bool,
     *     deadlines: array{informative_return: string|null, deemed_surplus_tax: string, title_ii_tax: string, transparency_report: string|null},
     *     sources: array{cfdi_income: float|int, cfdi_donations: float|int, cfdi_expenses: float|int, payroll_paid: float|int, exempt_payroll: float|int, cfdi_non_deductible_expenses: float|int, cfdi_non_deductible_vat: float|int, cfdi_pending_review: float|int, cfdi_pending_review_count: int, cfdi_vat_paid: float|int, has_books: bool, book_income: float|int, book_expenses: float|int, book_non_deductible_expenses: float|int},
     *     informative: array{required: bool, to_confirm: bool, total_income: float|int, total_expenses: float|int, difference: float|int, exempt_income_art93: float|int, authorized_deductions: float|int, distributable_surplus: float|int, distributed_surplus: float|int, lines: list<array<string, mixed>>},
     *     deemed_surplus: array{applies: bool, estimated: bool, omitted_income: float|int, unmade_purchases: float|int, non_deductible_expenses: float|int, non_deductible_expenses_source: 'cfdi'|'books'|'captured', member_loans: float|int, total: float|int, rate: float|int, income_tax: float|int, due_on: string, lines: list<array<string, mixed>>},
     *     unrelated_activities: array{limit_rate: float|int, limit_amount: float|int, income: float|int, share: float|int|null, exceeds_limit: bool, excess: float|int, taxable_income_base: float|int, deductions: float|int, applicable_deductions: float|int, tax_profit: float|int, rate: float|int, income_tax: float|int, provisional_payments: float|int, balance: float|int, due_on: string, revocation_risk: bool, revocation_limit_rate: float|int|null, revocation_limit_amount: float|int|null},
     *     third_party_withholdings: array{payroll_isr: float|int, cfdi_isr: float|int, cfdi_vat: float|int},
     *     total_income_tax_due: float|int,
     *     captured: array{authorized_donee?: bool, art79_fraction?: 'I'|'II'|'III'|'IV'|'V'|'VI'|'VII'|'VIII'|'IX'|'X'|'XI'|'XII'|'XIII'|'XIV'|'XV'|'XVI'|'XVII'|'XVIII'|'XIX'|'XX'|'XXI'|'XXII'|'XXIII'|'XXIV'|'XXV'|'XXVI'|'investment_fund', use_books?: bool, subject_to_deemed_surplus?: bool, other_income?: float|int, other_expenses?: float|int, exempt_income_art93?: float|int, distributed_surplus?: float|int, omitted_income?: float|int, unmade_purchases?: float|int, non_deductible_expenses?: float|int, member_loans?: float|int, unrelated_income?: float|int, unrelated_deductions?: float|int, title_ii_provisional_payments?: float|int},
     *     warnings: list<string>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/save-nonprofit-annual-return
     */
    public function save(string $year, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/accounting/nonprofit_annual_returns/' . rawurlencode($year), ['body' => $params, 'idempotent' => true], $options);
    }
}
