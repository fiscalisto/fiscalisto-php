<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Contabilidad: $fiscalisto->payrollProvisions.
 */
final class PayrollProvisions
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Ver las cuotas patronales de un mes
     *
     * Lo que la empresa debe al IMSS, al SAR y al Infonavit por los días del mes, calculado de sus
     * recibos de nómina timbrados (su salario base de cotización y sus días, con faltas e
     * incapacidades como dice la Ley del Seguro Social), el impuesto sobre nómina del mes y la
     * póliza de provisión, si ya se registró. Como Cierre del mes › Cuotas patronales del mes en
     * la app. Se calcula desde enero de 2026 y hasta el último mes con salario mínimo y UMA
     * publicados (hoy, enero de 2027); otro mes contesta parameter_invalid en month.
     *
     * GET /v1/accounting/payroll_provisions/{month}
     *
     * @param string $month
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'payroll_provision',
     *     livemode: bool,
     *     issuer: string,
     *     month: string,
     *     date: string,
     *     employer_risk_premium: float|int,
     *     employer_risk_premium_saved: bool,
     *     calculated: array{imss: float|int, sar: float|int, infonavit: float|int, payroll_tax: float|int},
     *     posted: array{imss: float|int, sar: float|int, infonavit: float|int, payroll_tax: float|int}|null,
     *     employees: list<array{employee: string|null, name: string, sbc: float|int, days_health: float|int, days_disability_life: float|int, days_retirement: float|int, minimum_wage: bool, imss: float|int, sar: float|int, infonavit: float|int}>,
     *     payroll_tax_states: list<array{state: string, base: float|int, amount: float|int}>,
     *     registrations: list<array{employer_registration: string, label: string|null, employer_risk_premium: float|int, employer_risk_premium_saved: bool, emision_risk_premium: float|int|null, employees_count: int, imss: float|int, sar: float|int, infonavit: float|int}>,
     *     manual_entry: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/get-payroll-provision
     */
    public function get(string $month, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/accounting/payroll_provisions/' . rawurlencode($month), ['query' => $params], $options);
    }

    /**
     * Registrar las cuotas patronales de un mes
     *
     * Registra (o reemplaza) la provisión del último día del mes: Cuotas patronales al IMSS
     * (601.26), Aportaciones patronales al Infonavit (601.27), al SAR (601.28) e Impuesto sobre
     * nómina (601.29) contra IMSS, SAR e Infonavit por pagar (211.01 a 211.03) e Impuesto sobre
     * nómina por pagar (213.04). Los importes que mande reemplazan los calculados;
     * employer_risk_premium se guarda para los meses siguientes. Al pagarlos, registre el retiro
     * del banco contra esas cuentas. Sin recibos ni importes contesta parameter_invalid en month;
     * en un mes cerrado, period_closed.
     *
     * POST /v1/accounting/payroll_provisions/{month}
     *
     * @param string $month
     * @param array{
     *     issuer?: string,
     *     employer_risk_premium?: float|int,
     *     employer_risk_premiums?: array<string, mixed>,
     *     imss?: float|int,
     *     sar?: float|int,
     *     infonavit?: float|int,
     *     payroll_tax?: float|int,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'payroll_provision',
     *     livemode: bool,
     *     issuer: string,
     *     month: string,
     *     date: string,
     *     employer_risk_premium: float|int,
     *     employer_risk_premium_saved: bool,
     *     calculated: array{imss: float|int, sar: float|int, infonavit: float|int, payroll_tax: float|int},
     *     posted: array{imss: float|int, sar: float|int, infonavit: float|int, payroll_tax: float|int}|null,
     *     employees: list<array{employee: string|null, name: string, sbc: float|int, days_health: float|int, days_disability_life: float|int, days_retirement: float|int, minimum_wage: bool, imss: float|int, sar: float|int, infonavit: float|int}>,
     *     payroll_tax_states: list<array{state: string, base: float|int, amount: float|int}>,
     *     registrations: list<array{employer_registration: string, label: string|null, employer_risk_premium: float|int, employer_risk_premium_saved: bool, emision_risk_premium: float|int|null, employees_count: int, imss: float|int, sar: float|int, infonavit: float|int}>,
     *     manual_entry: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/create-payroll-provision
     */
    public function create(string $month, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/accounting/payroll_provisions/' . rawurlencode($month), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Quitar las cuotas patronales de un mes
     *
     * Quita la póliza de provisión del mes. En un mes cerrado contesta period_closed.
     *
     * DELETE /v1/accounting/payroll_provisions/{month}
     *
     * @param string $month
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'payroll_provision',
     *     livemode: bool,
     *     issuer: string,
     *     month: string,
     *     date: string,
     *     employer_risk_premium: float|int,
     *     employer_risk_premium_saved: bool,
     *     calculated: array{imss: float|int, sar: float|int, infonavit: float|int, payroll_tax: float|int},
     *     posted: array{imss: float|int, sar: float|int, infonavit: float|int, payroll_tax: float|int}|null,
     *     employees: list<array{employee: string|null, name: string, sbc: float|int, days_health: float|int, days_disability_life: float|int, days_retirement: float|int, minimum_wage: bool, imss: float|int, sar: float|int, infonavit: float|int}>,
     *     payroll_tax_states: list<array{state: string, base: float|int, amount: float|int}>,
     *     registrations: list<array{employer_registration: string, label: string|null, employer_risk_premium: float|int, employer_risk_premium_saved: bool, emision_risk_premium: float|int|null, employees_count: int, imss: float|int, sar: float|int, infonavit: float|int}>,
     *     manual_entry: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/delete-payroll-provision
     */
    public function delete(string $month, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/accounting/payroll_provisions/' . rawurlencode($month), ['query' => $params], $options);
    }

    /**
     * Comparar las cuotas de un mes con el SUA
     *
     * Lee la cédula de determinación de cuotas que imprimió el SUA para el mes (la mensual, del
     * IMSS: cuota fija, excedente, prestaciones en dinero, gastos médicos de pensionados, riesgos
     * de trabajo, invalidez y vida y guarderías) y la compara trabajador por trabajador, por su
     * NSS, con lo que Fiscalisto calculó de los recibos timbrados: quién está solo en uno de los
     * dos y en qué difieren los días, el salario base de cotización o las cuotas (hasta un peso es
     * redondeo del SUA). Se calcula con la prima de riesgo de la cédula. No guarda nada: si el SUA
     * tiene razón, mande sus importes a POST /v1/accounting/payroll_provisions/{month}. Como
     * Cierre del mes › Cuotas patronales del mes › Comparar con el SUA en la app. Una cédula de
     * otro mes contesta workers vacío y cedula_month con su mes.
     *
     * POST /v1/accounting/payroll_provisions/{month}/sua_comparison
     *
     * @param string $month
     * @param array{issuer?: string, file: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'sua_comparison',
     *     livemode: bool,
     *     issuer: string,
     *     month: string,
     *     cedula_month: string|null,
     *     employer_registration: string|null,
     *     other_employer_registration: bool,
     *     employer_risk_premium: float|int|null,
     *     unreadable: bool,
     *     workers: list<array{nss: string|null, name: string|null, sua: array<string, mixed>|null, calculated: array<string, mixed>|null, differs: list<'days'|'sbc'|'amount'|'missing'>}>,
     *     totals: array{sua: float|int, calculated: float|int},
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/contabilidad/compare-sua-cedula
     */
    public function compareSua(string $month, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/accounting/payroll_provisions/' . rawurlencode($month) . '/sua_comparison', ['body' => $params, 'idempotent' => true], $options);
    }
}
