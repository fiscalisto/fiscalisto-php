<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Contabilidad: $fiscalisto->individualAnnualReturns.
 */
final class IndividualAnnualReturns
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Calcular la declaración anual de una persona física
     *
     * El borrador de la declaración anual de una persona física (artículos 150 a 152 de la Ley del
     * ISR) con lo que Fiscalisto tiene del año: la nómina que recibió (capítulo I), sus ingresos y
     * deducciones de actividad empresarial y profesional o de arrendamiento con sus pagos
     * provisionales (de Impuestos › ISR), las constancias de retenciones de intereses, dividendos,
     * plataformas e intereses hipotecarios, y las facturas de deducciones personales (usos D01 a
     * D10, artículo 151, con su tope global). Cada capítulo trae sus renglones con el artículo y
     * el campo del formulario del SAT, y sources dice de dónde sale cada cifra. Calcula la base,
     * el ISR con la tarifa del artículo 152, la enajenación de bienes (artículo 120), el crédito
     * fronterizo, los acreditamientos, el saldo a cargo o a favor (solo se devuelve el ISR pagado
     * o retenido) y las parcialidades (regla 3.17.3 de la RMF). Dice si está obligado a
     * presentarla (artículo 98, fracción III, y artículo 150) o relevado (regla 3.17.11). El
     * RESICO de personas físicas tiene su propio cálculo del artículo 113-F en resico, relevado de
     * la anual por la regla 3.13.7. computed es lo calculado y captured lo capturado con POST, que
     * reemplaza campo por campo. sat_prefill compara con la precarga del SAT. Un emisor persona
     * moral contesta regime_not_applicable. Es un borrador para revisar antes de presentar en el
     * SAT. Como Impuestos › Anual en la app; no necesita el complemento de Contabilidad.
     *
     * GET /v1/accounting/individual_annual_returns/{year}
     *
     * @param string $year
     * @param array{issuer?: string, payment_date?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'individual_annual_return',
     *     livemode: bool,
     *     issuer: string,
     *     year: int,
     *     regime: 'business_activity'|'rental'|'resico'|null,
     *     tax_systems: list<string>,
     *     must_file: bool,
     *     filing_reasons: list<string>,
     *     relieved_from_filing: bool,
     *     chapters: list<array{chapter: 'salaries'|'business_activity'|'rental'|'platforms'|'interest'|'dividends'|'asset_sales'|'asset_acquisition'|'other_income', title: string, taxable_amount: float|int, lines: list<array<string, mixed>>, sources: list<array<string, mixed>>}>,
     *     asset_sale_calculations: list<array{exempt: float|int, taxable_price: float|int, updated_cost: float|int, minimum_cost_applied: bool, updated_improvements: float|int, updated_expenses: float|int, deductions: float|int, gain: float|int, years_held: int, parts: array<string, mixed>|null, accumulable: float|int, inflation_factor: float|int, notices: list<string>}|null>,
     *     business_losses: array{applied: float|int, remaining: float|int, rows: list<array<string, mixed>>, new_loss: array<string, mixed>|null, next_year: list<array<string, mixed>>},
     *     total_income: float|int,
     *     taxable_income: float|int,
     *     tax_base: float|int,
     *     personal_deductions: array{cap: float|int, subject_to_cap: float|int, within_cap: float|int, over_cap: float|int, outside_cap: float|int, total: float|int, sources: list<array<string, mixed>>},
     *     tariff_tax: float|int,
     *     non_cumulative_tax: float|int,
     *     separation_tax: float|int,
     *     retirement_withdrawal_tax: float|int,
     *     border_credit: float|int,
     *     tax: float|int,
     *     credits: array{dividend_tax: float|int, foreign_tax: float|int, employment_subsidy: float|int, provisional_payments: float|int, withholdings: float|int},
     *     balance_due: float|int,
     *     balance_in_favor: float|int,
     *     installments: array{count: int, first: float|int, each_following: float|int, factor: float|int}|null,
     *     amended_return: array{previously_paid: float|int, previously_refunded: float|int, remaining_due: float|int, overpaid: float|int, remaining_in_favor: float|int}|null,
     *     late_payment: array{due_date: string, payment_date: string, amount: float|int, inflation_factor: float|int, inflation_adjustment: float|int, months: int, surcharge_rate: float|int, surcharges: float|int, total: float|int, refund_to_return: float|int}|null,
     *     stock_exchange: array{gain: float|int, loss_of_year: float|int, prior_losses_applied: float|int, base: float|int, tax: float|int, losses_to_carry: float|int, sources: list<array<string, mixed>>}|null,
     *     transport_facility: array{expenses: float|int, cap: float|int, deducted: float|int, tax: float|int, provisional_payments: float|int, balance_due: float|int, balance_in_favor: float|int}|null,
     *     resico: array{income: float|int, rate: float|int, tax: float|int, monthly_payments: float|int, withheld: float|int, balance_due: float|int, balance_in_favor: float|int, over_cap: bool, annual_required: bool, exit_month: int|null, prior_months_final: bool, late_payment: array<string, mixed>|null, sources: list<array<string, mixed>>}|null,
     *     summary: list<array{key: string, concept: string, amount: float|int, legal_basis: string, sat_field: string|null}>,
     *     warnings: list<array{level: 'error'|'warning'|'info', message: string}>,
     *     sat_prefill: list<array{concept: string, fiscalisto: float|int, sat: float|int, difference: float|int}>,
     *     computed: array{salaries?: array<string, mixed>, business_activity?: array<string, mixed>, rental?: array<string, mixed>, platforms?: array<string, mixed>, interest?: array<string, mixed>, dividends?: array<string, mixed>, prior_asset_sale_losses?: array<string, mixed>, stock_exchange?: array<string, mixed>, resico?: array<string, mixed>, personal_deductions?: array<string, mixed>, asset_acquisition?: array<string, mixed>, other_income?: array<string, mixed>, amended_return?: array<string, mixed>, asset_sales?: list<array<string, mixed>>, foreign_income?: list<array<string, mixed>>, prior_year_taxable_income?: float|int, foreign_tax_paid?: float|int, prior_foreign_tax_pending?: float|int, loans_gifts_prizes?: float|int, other_exempt_income?: float|int, other_final_tax_income?: float|int, installments?: int},
     *     captured: array{salaries?: array<string, mixed>, business_activity?: array<string, mixed>, rental?: array<string, mixed>, platforms?: array<string, mixed>, interest?: array<string, mixed>, dividends?: array<string, mixed>, prior_asset_sale_losses?: array<string, mixed>, stock_exchange?: array<string, mixed>, resico?: array<string, mixed>, personal_deductions?: array<string, mixed>, asset_acquisition?: array<string, mixed>, other_income?: array<string, mixed>, amended_return?: array<string, mixed>, asset_sales?: list<array<string, mixed>>, foreign_income?: list<array<string, mixed>>, prior_year_taxable_income?: float|int, foreign_tax_paid?: float|int, prior_foreign_tax_pending?: float|int, loans_gifts_prizes?: float|int, other_exempt_income?: float|int, other_final_tax_income?: float|int, installments?: int},
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/get-individual-annual-return
     */
    public function get(string $year, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/accounting/individual_annual_returns/' . rawurlencode($year), ['query' => $params], $options);
    }

    /**
     * Capturar o corregir datos de la declaración anual de una persona física
     *
     * Reemplaza lo capturado para la declaración anual del año: cada campo que mande sustituye la
     * cifra que calculó Fiscalisto (que sigue en computed), y lo que no mande usa la calculada.
     * Mande todo lo capturado: lo que no mande se quita. Sirve para lo que los CFDI no dicen:
     * colegiaturas por nivel escolar, lentes, ventas de bienes, la parte de cada capítulo cuando
     * tiene arrendamiento y actividad empresarial, ingresos del año anterior para el tope de
     * donativos o las parcialidades. Contesta la declaración recalculada.
     *
     * POST /v1/accounting/individual_annual_returns/{year}
     *
     * @param string $year
     * @param array{
     *     salaries?: array{taxable?: float|int, exempt?: float|int, withheld?: float|int, employers?: int, simultaneous_employers?: bool, stopped_working?: bool, severance?: bool, severance_non_accumulable?: float|int, employment_subsidy?: float|int, unwithheld_income?: bool, missing_payroll_cfdi?: bool, told_employer?: bool},
     *     business_activity?: array{income?: float|int, deductions?: float|int, profit_sharing_paid?: float|int, prior_losses?: float|int, provisional_payments?: float|int, withheld?: float|int, nondeductible_exempt_benefits?: float|int, border_region_percent?: float|int, border_region?: 'norte'|'sur', transport_unreceipted_expenses?: float|int, transport_provisional_16?: float|int, prior_losses_by_year?: list<array{year: int, amount: float|int, updated_to: string}>},
     *     rental?: array{income?: float|int, deduction_method?: 'flat_35'|'actual', actual_expenses?: float|int, property_tax?: float|int, provisional_payments?: float|int, withheld?: float|int, properties?: list<array{description: string, property_tax_account?: string, income: float|int, deduction_method?: 'flat_35'|'actual', actual_expenses?: float|int, property_tax?: float|int, sublease?: bool, co_ownership_percent?: float|int, provisional_payments?: float|int, withheld?: float|int}>, trust?: array{income?: float|int, deductions?: float|int, provisional_payments?: float|int, withheld?: float|int, fibra_distributions?: float|int}},
     *     platforms?: array{income?: float|int, withheld?: float|int, final_withholding?: bool, deductions?: float|int},
     *     interest?: array{nominal?: float|int, real?: float|int, exempt?: float|int, loss?: float|int, withheld?: float|int, prior_losses?: float|int},
     *     dividends?: array{amount?: float|int, corporate_tax_credit?: float|int, has_certificate?: bool, foreign_dividends?: float|int},
     *     prior_asset_sale_losses?: array{pending_parts?: float|int, pending_credit?: float|int, by_year?: list<array{year: int, asset_type?: 'real_estate'|'shares', pending_parts: float|int, pending_credit: float|int}>},
     *     stock_exchange?: array{gain?: float|int, loss?: float|int, prior_losses?: float|int},
     *     resico?: array{income?: float|int, monthly_payments?: float|int, withheld?: float|int, primary_sector?: bool, exit_month?: int, prior_months_final?: bool},
     *     personal_deductions?: array{medical?: float|int, disability_medical?: float|int, disability_certified?: bool, eyeglasses?: float|int, eyeglasses_people?: int, eyeglasses_per_person?: list<float|int>, funeral?: float|int, donations?: float|int, government_donations?: float|int, mortgage_interest?: float|int, retirement_contributions?: float|int, health_insurance?: float|int, school_transport?: float|int, local_payroll_tax?: float|int, savings_185?: float|int, tuition?: list<array{level: 'preschool'|'primary'|'secondary'|'technical'|'high_school', amount: float|int, student?: string}>},
     *     asset_acquisition?: array{income?: float|int, deductions?: float|int, provisional_payments?: float|int, withheld?: float|int, kind?: 'donation'|'treasure'|'prescription'|'appraisal_difference'|'lease_improvements'},
     *     other_income?: array{income?: float|int, withheld?: float|int, provisional_payments?: float|int, retirement_plan_withdrawal?: float|int, retirement_plan_years?: int, retirement_plan_average_rate?: float|int, savings_account_withdrawal?: float|int, savings_account_deposit_rate?: float|int, lodging_trust_net?: float|int},
     *     amended_return?: array{previously_paid?: float|int, previously_refunded?: float|int},
     *     asset_sales?: list<array{description: string, asset_type?: 'real_estate'|'shares'|'other', sale_price: float|int, gain?: float|int, years_held?: int, provisional_payment: float|int, average_rate?: float|int, installment_sale?: bool, collected_in_year?: float|int, sale_year?: int, total_non_accumulable_tax?: float|int, tax_interest_guaranteed?: bool, term_months?: int, calculation?: array{acquired_on: string, sold_on: string, cost: float|int, land_cost?: float|int, land_only?: bool, later_construction?: array<string, mixed>, improvements?: list<array<string, mixed>>, purchase_expenses?: float|int, sale_expenses?: float|int, was_home?: bool, home_percent?: float|int, exemption_used?: bool, udi_value?: float|int, acquisition_inpc?: float|int}}>,
     *     foreign_income?: list<array{country: string, income: float|int, tax: float|int}>,
     *     prior_year_taxable_income?: float|int,
     *     foreign_tax_paid?: float|int,
     *     prior_foreign_tax_pending?: float|int,
     *     loans_gifts_prizes?: float|int,
     *     other_exempt_income?: float|int,
     *     other_final_tax_income?: float|int,
     *     installments?: int,
     *     issuer?: string,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'individual_annual_return',
     *     livemode: bool,
     *     issuer: string,
     *     year: int,
     *     regime: 'business_activity'|'rental'|'resico'|null,
     *     tax_systems: list<string>,
     *     must_file: bool,
     *     filing_reasons: list<string>,
     *     relieved_from_filing: bool,
     *     chapters: list<array{chapter: 'salaries'|'business_activity'|'rental'|'platforms'|'interest'|'dividends'|'asset_sales'|'asset_acquisition'|'other_income', title: string, taxable_amount: float|int, lines: list<array<string, mixed>>, sources: list<array<string, mixed>>}>,
     *     asset_sale_calculations: list<array{exempt: float|int, taxable_price: float|int, updated_cost: float|int, minimum_cost_applied: bool, updated_improvements: float|int, updated_expenses: float|int, deductions: float|int, gain: float|int, years_held: int, parts: array<string, mixed>|null, accumulable: float|int, inflation_factor: float|int, notices: list<string>}|null>,
     *     business_losses: array{applied: float|int, remaining: float|int, rows: list<array<string, mixed>>, new_loss: array<string, mixed>|null, next_year: list<array<string, mixed>>},
     *     total_income: float|int,
     *     taxable_income: float|int,
     *     tax_base: float|int,
     *     personal_deductions: array{cap: float|int, subject_to_cap: float|int, within_cap: float|int, over_cap: float|int, outside_cap: float|int, total: float|int, sources: list<array<string, mixed>>},
     *     tariff_tax: float|int,
     *     non_cumulative_tax: float|int,
     *     separation_tax: float|int,
     *     retirement_withdrawal_tax: float|int,
     *     border_credit: float|int,
     *     tax: float|int,
     *     credits: array{dividend_tax: float|int, foreign_tax: float|int, employment_subsidy: float|int, provisional_payments: float|int, withholdings: float|int},
     *     balance_due: float|int,
     *     balance_in_favor: float|int,
     *     installments: array{count: int, first: float|int, each_following: float|int, factor: float|int}|null,
     *     amended_return: array{previously_paid: float|int, previously_refunded: float|int, remaining_due: float|int, overpaid: float|int, remaining_in_favor: float|int}|null,
     *     late_payment: array{due_date: string, payment_date: string, amount: float|int, inflation_factor: float|int, inflation_adjustment: float|int, months: int, surcharge_rate: float|int, surcharges: float|int, total: float|int, refund_to_return: float|int}|null,
     *     stock_exchange: array{gain: float|int, loss_of_year: float|int, prior_losses_applied: float|int, base: float|int, tax: float|int, losses_to_carry: float|int, sources: list<array<string, mixed>>}|null,
     *     transport_facility: array{expenses: float|int, cap: float|int, deducted: float|int, tax: float|int, provisional_payments: float|int, balance_due: float|int, balance_in_favor: float|int}|null,
     *     resico: array{income: float|int, rate: float|int, tax: float|int, monthly_payments: float|int, withheld: float|int, balance_due: float|int, balance_in_favor: float|int, over_cap: bool, annual_required: bool, exit_month: int|null, prior_months_final: bool, late_payment: array<string, mixed>|null, sources: list<array<string, mixed>>}|null,
     *     summary: list<array{key: string, concept: string, amount: float|int, legal_basis: string, sat_field: string|null}>,
     *     warnings: list<array{level: 'error'|'warning'|'info', message: string}>,
     *     sat_prefill: list<array{concept: string, fiscalisto: float|int, sat: float|int, difference: float|int}>,
     *     computed: array{salaries?: array<string, mixed>, business_activity?: array<string, mixed>, rental?: array<string, mixed>, platforms?: array<string, mixed>, interest?: array<string, mixed>, dividends?: array<string, mixed>, prior_asset_sale_losses?: array<string, mixed>, stock_exchange?: array<string, mixed>, resico?: array<string, mixed>, personal_deductions?: array<string, mixed>, asset_acquisition?: array<string, mixed>, other_income?: array<string, mixed>, amended_return?: array<string, mixed>, asset_sales?: list<array<string, mixed>>, foreign_income?: list<array<string, mixed>>, prior_year_taxable_income?: float|int, foreign_tax_paid?: float|int, prior_foreign_tax_pending?: float|int, loans_gifts_prizes?: float|int, other_exempt_income?: float|int, other_final_tax_income?: float|int, installments?: int},
     *     captured: array{salaries?: array<string, mixed>, business_activity?: array<string, mixed>, rental?: array<string, mixed>, platforms?: array<string, mixed>, interest?: array<string, mixed>, dividends?: array<string, mixed>, prior_asset_sale_losses?: array<string, mixed>, stock_exchange?: array<string, mixed>, resico?: array<string, mixed>, personal_deductions?: array<string, mixed>, asset_acquisition?: array<string, mixed>, other_income?: array<string, mixed>, amended_return?: array<string, mixed>, asset_sales?: list<array<string, mixed>>, foreign_income?: list<array<string, mixed>>, prior_year_taxable_income?: float|int, foreign_tax_paid?: float|int, prior_foreign_tax_pending?: float|int, loans_gifts_prizes?: float|int, other_exempt_income?: float|int, other_final_tax_income?: float|int, installments?: int},
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/save-individual-annual-return
     */
    public function save(string $year, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/accounting/individual_annual_returns/' . rawurlencode($year), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Llevar las pérdidas de una persona física al año siguiente
     *
     * Pasa a lo capturado del año siguiente (business_activity.prior_losses_by_year) las pérdidas
     * que quedan después de este año, con la de este año si la hubo, actualizada de julio a
     * diciembre (artículo 109, fracción I). Reemplaza las que tuviera y deja fuera las que ya
     * vencen. Si los pagos provisionales del año siguiente no tienen pérdidas en Impuestos › ISR,
     * les pone su total (artículo 106). Las demás capturas se quedan. Las pérdidas capturadas en
     * un solo monto (prior_losses) no se pueden pasar: captúrelas por año.
     *
     * POST /v1/accounting/individual_annual_returns/{year}/carry_forward
     *
     * @param string $year
     * @param array{issuer?: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'individual_annual_return_carry_forward',
     *     livemode: bool,
     *     issuer: string,
     *     year: int,
     *     to_year: int,
     *     losses: list<array{year: int, amount: float|int, updated_to: string}>,
     *     total_losses: float|int,
     *     provisional_payments_updated: bool,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/carry-forward-individual-annual-return
     */
    public function carryForward(string $year, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/accounting/individual_annual_returns/' . rawurlencode($year) . '/carry_forward', ['body' => $params, 'idempotent' => true], $options);
    }
}
