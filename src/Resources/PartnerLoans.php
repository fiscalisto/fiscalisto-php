<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Cumplimiento SAT: $fiscalisto->partnerLoans.
 */
final class PartnerLoans
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Registrar un préstamo con un socio
     *
     * Un préstamo de la empresa a un socio, de un socio a la empresa, o una aportación para
     * futuros aumentos de capital. dividend dice si hoy se consideraría dividendo porque le falta
     * un requisito de la fracción II del artículo 140 de la LISR, y cash_notice_by hasta cuándo
     * avisar al SAT si se recibieron más de $600,000 en efectivo. Es un registro: no mueve dinero.
     *
     * POST /v1/partner_loans
     *
     * @param array{
     *     issuer?: string,
     *     type: 'to_partner'|'from_partner'|'future_capital',
     *     legal_party: string,
     *     amount: float|int,
     *     date: string,
     *     due_on?: string|null,
     *     monthly_rate_percent?: float|int,
     *     schedule?: 'single'|'monthly',
     *     ordinary_course?: bool,
     *     cash?: bool,
     *     purpose?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'partner_loan',
     *     issuer: string,
     *     type: 'to_partner'|'from_partner'|'future_capital',
     *     legal_party: string,
     *     name: string,
     *     amount: float|int,
     *     date: string,
     *     due_on: string|null,
     *     monthly_rate_percent: float|int,
     *     schedule: 'single'|'monthly',
     *     ordinary_course: bool,
     *     cash: bool,
     *     purpose: string|null,
     *     balance: float|int,
     *     interest_due: float|int,
     *     overdue_amount: float|int,
     *     overdue_since: string|null,
     *     dividend: bool,
     *     requirements: list<array{met: bool, detail: string, law: string}>,
     *     corporate_tax: float|int,
     *     withholding_tax: float|int,
     *     distributable_remainder: bool,
     *     cash_notice_by: string|null,
     *     payments: list<array{id: string, date: string, principal: float|int, interest: float|int, note: string|null}>,
     *     created_at: string,
     *     updated_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/create-partner-loan
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/partner_loans', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar préstamos con socios
     *
     * Los préstamos entre la empresa y sus socios y las aportaciones para futuros aumentos,
     * primero los más recientes. Una página, hasta 500.
     *
     * GET /v1/partner_loans
     *
     * @param array{
     *     issuer?: string,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{id: string, livemode: bool, object: 'partner_loan', issuer: string, type: 'to_partner'|'from_partner'|'future_capital', legal_party: string, name: string, amount: float|int, date: string, due_on: string|null, monthly_rate_percent: float|int, schedule: 'single'|'monthly', ordinary_course: bool, cash: bool, purpose: string|null, balance: float|int, interest_due: float|int, overdue_amount: float|int, overdue_since: string|null, dividend: bool, requirements: list<array<string, mixed>>, corporate_tax: float|int, withholding_tax: float|int, distributable_remainder: bool, cash_notice_by: string|null, payments: list<array<string, mixed>>, created_at: string, updated_at: string}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/list-partner-loans
     */
    public function list(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/partner_loans', ['query' => $params], $options);
    }

    /**
     * Ver un préstamo con un socio
     *
     * Un préstamo con lo que falta por pagar y su revisión contra la LISR.
     *
     * GET /v1/partner_loans/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'partner_loan',
     *     issuer: string,
     *     type: 'to_partner'|'from_partner'|'future_capital',
     *     legal_party: string,
     *     name: string,
     *     amount: float|int,
     *     date: string,
     *     due_on: string|null,
     *     monthly_rate_percent: float|int,
     *     schedule: 'single'|'monthly',
     *     ordinary_course: bool,
     *     cash: bool,
     *     purpose: string|null,
     *     balance: float|int,
     *     interest_due: float|int,
     *     overdue_amount: float|int,
     *     overdue_since: string|null,
     *     dividend: bool,
     *     requirements: list<array{met: bool, detail: string, law: string}>,
     *     corporate_tax: float|int,
     *     withholding_tax: float|int,
     *     distributable_remainder: bool,
     *     cash_notice_by: string|null,
     *     payments: list<array{id: string, date: string, principal: float|int, interest: float|int, note: string|null}>,
     *     created_at: string,
     *     updated_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/get-partner-loan
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/partner_loans/' . rawurlencode($id), [], $options);
    }

    /**
     * Corregir un préstamo
     *
     * Cambia solo lo que manda.
     *
     * POST /v1/partner_loans/{id}
     *
     * @param string $id
     * @param array{
     *     type?: 'to_partner'|'from_partner'|'future_capital',
     *     legal_party?: string,
     *     amount?: float|int,
     *     date?: string,
     *     due_on?: string|null,
     *     monthly_rate_percent?: float|int,
     *     schedule?: 'single'|'monthly',
     *     ordinary_course?: bool,
     *     cash?: bool,
     *     purpose?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'partner_loan',
     *     issuer: string,
     *     type: 'to_partner'|'from_partner'|'future_capital',
     *     legal_party: string,
     *     name: string,
     *     amount: float|int,
     *     date: string,
     *     due_on: string|null,
     *     monthly_rate_percent: float|int,
     *     schedule: 'single'|'monthly',
     *     ordinary_course: bool,
     *     cash: bool,
     *     purpose: string|null,
     *     balance: float|int,
     *     interest_due: float|int,
     *     overdue_amount: float|int,
     *     overdue_since: string|null,
     *     dividend: bool,
     *     requirements: list<array{met: bool, detail: string, law: string}>,
     *     corporate_tax: float|int,
     *     withholding_tax: float|int,
     *     distributable_remainder: bool,
     *     cash_notice_by: string|null,
     *     payments: list<array{id: string, date: string, principal: float|int, interest: float|int, note: string|null}>,
     *     created_at: string,
     *     updated_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/update-partner-loan
     */
    public function update(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/partner_loans/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Borrar un préstamo
     *
     * Solo si se capturó por error: borra también sus pagos. Sus documentos se conservan.
     *
     * DELETE /v1/partner_loans/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, object: string, deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/delete-partner-loan
     */
    public function delete(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/partner_loans/' . rawurlencode($id), [], $options);
    }

    /**
     * Registrar un pago del préstamo
     *
     * Cuánto se pagó de capital y cuánto de interés. Contesta el préstamo. Es un registro: no
     * mueve dinero.
     *
     * POST /v1/partner_loans/{id}/payments
     *
     * @param string $id
     * @param array{
     *     date: string,
     *     principal?: float|int,
     *     interest?: float|int,
     *     note?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'partner_loan',
     *     issuer: string,
     *     type: 'to_partner'|'from_partner'|'future_capital',
     *     legal_party: string,
     *     name: string,
     *     amount: float|int,
     *     date: string,
     *     due_on: string|null,
     *     monthly_rate_percent: float|int,
     *     schedule: 'single'|'monthly',
     *     ordinary_course: bool,
     *     cash: bool,
     *     purpose: string|null,
     *     balance: float|int,
     *     interest_due: float|int,
     *     overdue_amount: float|int,
     *     overdue_since: string|null,
     *     dividend: bool,
     *     requirements: list<array{met: bool, detail: string, law: string}>,
     *     corporate_tax: float|int,
     *     withholding_tax: float|int,
     *     distributable_remainder: bool,
     *     cash_notice_by: string|null,
     *     payments: list<array{id: string, date: string, principal: float|int, interest: float|int, note: string|null}>,
     *     created_at: string,
     *     updated_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/create-partner-loan-payment
     */
    public function createPayment(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/partner_loans/' . rawurlencode($id) . '/payments', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Borrar un pago del préstamo
     *
     * Solo si se capturó por error. Contesta el préstamo sin ese pago.
     *
     * DELETE /v1/partner_loans/{id}/payments/{payment}
     *
     * @param string $id
     * @param string $payment
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'partner_loan',
     *     issuer: string,
     *     type: 'to_partner'|'from_partner'|'future_capital',
     *     legal_party: string,
     *     name: string,
     *     amount: float|int,
     *     date: string,
     *     due_on: string|null,
     *     monthly_rate_percent: float|int,
     *     schedule: 'single'|'monthly',
     *     ordinary_course: bool,
     *     cash: bool,
     *     purpose: string|null,
     *     balance: float|int,
     *     interest_due: float|int,
     *     overdue_amount: float|int,
     *     overdue_since: string|null,
     *     dividend: bool,
     *     requirements: list<array{met: bool, detail: string, law: string}>,
     *     corporate_tax: float|int,
     *     withholding_tax: float|int,
     *     distributable_remainder: bool,
     *     cash_notice_by: string|null,
     *     payments: list<array{id: string, date: string, principal: float|int, interest: float|int, note: string|null}>,
     *     created_at: string,
     *     updated_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/delete-partner-loan-payment
     */
    public function deletePayment(string $id, string $payment, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/partner_loans/' . rawurlencode($id) . '/payments/' . rawurlencode($payment), [], $options);
    }

    /**
     * Descargar el contrato del préstamo
     *
     * Un borrador en Word del contrato de mutuo, con las condiciones capturadas. Queda en la
     * bitácora.
     *
     * GET /v1/partner_loans/{id}/contract
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return string El XML.
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/get-partner-loan-contract
     */
    public function contract(string $id, array $options = []): string
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/partner_loans/' . rawurlencode($id) . '/contract', ['as' => 'text'], $options);
    }
}
