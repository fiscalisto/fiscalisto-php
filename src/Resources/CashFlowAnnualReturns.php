<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Contabilidad: $fiscalisto->cashFlowAnnualReturns.
 */
final class CashFlowAnnualReturns
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Calcular la declaración anual del sector primario, coordinados o cooperativas
     *
     * El borrador de la declaración anual de las personas morales que calculan con flujo de
     * efectivo: actividades agrícolas, ganaderas, silvícolas y pesqueras (régimen 622, artículo 74
     * de la Ley del ISR), coordinados del autotransporte (624, artículos 72 y 73) y cooperativas
     * de producción (620, artículos 194 y 195). Ingresos cobrados menos deducciones pagadas, la
     * PTU y las pérdidas de años anteriores dan taxable_profit. El sector primario lleva la
     * exención por socio y la reducción del 30% del ISR (reglas 3.8.1 y 3.8.2 de la RMF 2026). Si
     * cumple por cuenta de sus integrantes, el ISR sale por cada uno. En una cooperativa el ISR es
     * de cada socio: income_tax_determined es false y no se calcula. balance es positivo a cargo y
     * negativo a favor; due_date, el día en que vence. Otro emisor contesta regime_not_applicable.
     * En el año en curso es una estimación de enero al mes actual (o through_month), con estimated
     * en true. Es un papel de trabajo para revisar antes de presentar en el SAT. Como Estados
     * financieros › Declaración anual en la app.
     *
     * GET /v1/accounting/cash_flow_annual_returns/{year}
     *
     * @param string $year
     * @param array{issuer?: string, through_month?: int} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'cash_flow_annual_return',
     *     livemode: bool,
     *     issuer: string,
     *     year: int,
     *     activity: 'primary_sector'|'transport_coordinator'|'production_cooperative',
     *     through_month: int,
     *     estimated: bool,
     *     income: float|int,
     *     exempt_income: float|int,
     *     exemption_limit: float|int,
     *     deductions: float|int,
     *     exempt_income_deductions: float|int,
     *     investments: array{amount: float|int, expensed: bool},
     *     unreceipted_deduction: float|int,
     *     primary_sector_unreceipted: array{expenses: float|int, limit: float|int, deducted: float|int, deducted_minor_expenses: float|int, deducted_labor_and_feed: float|int}|null,
     *     transport_unreceipted: array{expenses: float|int, limit: float|int, deducted: float|int, income_tax: float|int, tax_incentives: float|int, provisional_payments: float|int, balance: float|int}|null,
     *     tax_profit: float|int,
     *     loss: float|int,
     *     new_loss: array{year: int, amount: float|int, updated_to: string}|null,
     *     profit_sharing_paid: float|int,
     *     prior_losses_applied: float|int,
     *     prior_losses: list<array{year: int, amount: float|int, updated_to: string, factor: float|int, updated_amount: float|int, applied: float|int, remaining: float|int, remaining_updated_to: string, last_year: int, expired: bool, estimated: bool}>,
     *     taxable_profit: float|int,
     *     income_tax_determined: bool,
     *     income_tax_before_reduction: float|int,
     *     reduction: float|int,
     *     reduction_income_limit: float|int,
     *     income_tax: float|int,
     *     members: list<array{name: string|null, type: 'individual'|'legal_entity', share: float|int, maximum_rate: bool, taxable_profit: float|int, income_tax_before_reduction: float|int, reduction: float|int, income_tax: float|int}>,
     *     tax_incentives: float|int,
     *     provisional_payments: float|int,
     *     withholdings: float|int,
     *     balance: float|int,
     *     due_date: string|null,
     *     lines: list<array{key: 'income'|'exempt_income'|'deductions'|'exempt_income_deductions'|'unreceipted_deduction'|'tax_profit'|'profit_sharing'|'prior_losses_applied'|'taxable_profit'|'income_tax_before_reduction'|'reduction'|'tax_incentives'|'provisional_payments'|'withholdings', concept: string, amount: float|int, legal_basis: string}>,
     *     warnings: list<string>,
     *     captured: array{members_count: int|null, ejido: bool, producers_association: bool, files_for_members: bool, all_members_individuals: bool, members: list<array<string, mixed>>, other_income: float|int|null, other_deductions: float|int|null, unrelated_income: float|int|null, unrelated_deductions: float|int|null, profit_sharing_paid: float|int|null, provisional_payments: float|int|null, transport_unreceipted_expenses: float|int|null, transport_unreceipted_payments: float|int|null, casual_field_labor: float|int|null, livestock_feed: float|int|null, minor_expenses: float|int|null, prior_minor_expenses_share: float|int|null, diesel_machinery: float|int|null, diesel_transport: float|int|null, tolls: float|int|null, losses: list<array<string, mixed>>},
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/get-cash-flow-annual-return
     */
    public function get(string $year, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/accounting/cash_flow_annual_returns/' . rawurlencode($year), ['query' => $params], $options);
    }

    /**
     * Capturar lo que los CFDI no dicen de esa declaración anual
     *
     * Reemplaza lo capturado para la anual de un emisor del 622, 624 o 620: socios, integrantes
     * con su parte de la utilidad, ingresos y deducciones sin CFDI, pérdidas pendientes, los
     * gastos sin requisitos fiscales de la Resolución de Facilidades Administrativas 2026 y los
     * estímulos de diésel y peajes de la LIF 2026. Mande todo: lo que no mande se quita.
     * Fiscalisto no decide si cumple los requisitos de cada facilidad. Contesta la declaración
     * recalculada.
     *
     * POST /v1/accounting/cash_flow_annual_returns/{year}
     *
     * @param string $year
     * @param array{
     *     issuer?: string,
     *     members_count?: int,
     *     ejido?: bool,
     *     producers_association?: bool,
     *     files_for_members?: bool,
     *     all_members_individuals?: bool,
     *     members?: list<array{name?: string, type: 'individual'|'legal_entity', share: float|int, maximum_rate?: bool}>,
     *     other_income?: float|int,
     *     other_deductions?: float|int,
     *     unrelated_income?: float|int,
     *     unrelated_deductions?: float|int,
     *     profit_sharing_paid?: float|int,
     *     provisional_payments?: float|int,
     *     transport_unreceipted_expenses?: float|int,
     *     transport_unreceipted_payments?: float|int,
     *     casual_field_labor?: float|int,
     *     livestock_feed?: float|int,
     *     minor_expenses?: float|int,
     *     prior_minor_expenses_share?: float|int,
     *     diesel_machinery?: float|int,
     *     diesel_transport?: float|int,
     *     tolls?: float|int,
     *     losses?: list<array{year: int, amount: float|int, updated_to: string}>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'cash_flow_annual_return',
     *     livemode: bool,
     *     issuer: string,
     *     year: int,
     *     activity: 'primary_sector'|'transport_coordinator'|'production_cooperative',
     *     through_month: int,
     *     estimated: bool,
     *     income: float|int,
     *     exempt_income: float|int,
     *     exemption_limit: float|int,
     *     deductions: float|int,
     *     exempt_income_deductions: float|int,
     *     investments: array{amount: float|int, expensed: bool},
     *     unreceipted_deduction: float|int,
     *     primary_sector_unreceipted: array{expenses: float|int, limit: float|int, deducted: float|int, deducted_minor_expenses: float|int, deducted_labor_and_feed: float|int}|null,
     *     transport_unreceipted: array{expenses: float|int, limit: float|int, deducted: float|int, income_tax: float|int, tax_incentives: float|int, provisional_payments: float|int, balance: float|int}|null,
     *     tax_profit: float|int,
     *     loss: float|int,
     *     new_loss: array{year: int, amount: float|int, updated_to: string}|null,
     *     profit_sharing_paid: float|int,
     *     prior_losses_applied: float|int,
     *     prior_losses: list<array{year: int, amount: float|int, updated_to: string, factor: float|int, updated_amount: float|int, applied: float|int, remaining: float|int, remaining_updated_to: string, last_year: int, expired: bool, estimated: bool}>,
     *     taxable_profit: float|int,
     *     income_tax_determined: bool,
     *     income_tax_before_reduction: float|int,
     *     reduction: float|int,
     *     reduction_income_limit: float|int,
     *     income_tax: float|int,
     *     members: list<array{name: string|null, type: 'individual'|'legal_entity', share: float|int, maximum_rate: bool, taxable_profit: float|int, income_tax_before_reduction: float|int, reduction: float|int, income_tax: float|int}>,
     *     tax_incentives: float|int,
     *     provisional_payments: float|int,
     *     withholdings: float|int,
     *     balance: float|int,
     *     due_date: string|null,
     *     lines: list<array{key: 'income'|'exempt_income'|'deductions'|'exempt_income_deductions'|'unreceipted_deduction'|'tax_profit'|'profit_sharing'|'prior_losses_applied'|'taxable_profit'|'income_tax_before_reduction'|'reduction'|'tax_incentives'|'provisional_payments'|'withholdings', concept: string, amount: float|int, legal_basis: string}>,
     *     warnings: list<string>,
     *     captured: array{members_count: int|null, ejido: bool, producers_association: bool, files_for_members: bool, all_members_individuals: bool, members: list<array<string, mixed>>, other_income: float|int|null, other_deductions: float|int|null, unrelated_income: float|int|null, unrelated_deductions: float|int|null, profit_sharing_paid: float|int|null, provisional_payments: float|int|null, transport_unreceipted_expenses: float|int|null, transport_unreceipted_payments: float|int|null, casual_field_labor: float|int|null, livestock_feed: float|int|null, minor_expenses: float|int|null, prior_minor_expenses_share: float|int|null, diesel_machinery: float|int|null, diesel_transport: float|int|null, tolls: float|int|null, losses: list<array<string, mixed>>},
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/save-cash-flow-annual-return
     */
    public function save(string $year, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/accounting/cash_flow_annual_returns/' . rawurlencode($year), ['body' => $params, 'idempotent' => true], $options);
    }
}
