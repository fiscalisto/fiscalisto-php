<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Retenciones: $fiscalisto->retentionBatches.
 */
final class RetentionBatches
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Timbrar muchas constancias (lote)
     *
     * Muchas constancias de un emisor en una solicitud: hasta 1,000 (o las de los límites de su
     * cuenta, GET /v1/account limits.retention_batch_items), timbradas en segundo plano al ritmo
     * de lotes de retenciones por emisor de su cuenta (GET /v1/account
     * limits.retention_batch_stamps_per_issuer), sin el límite de una sola solicitud. Cada una es
     * el cuerpo de POST /v1/retentions sin issuer ni replaces, con su reference opcional; con
     * send_email y email se manda al receptor como con POST /v1/retentions. Todo lo que se puede
     * revisar antes se revisa antes: si algo falla, no se timbra ninguna y el error dice cuál
     * (param retentions.3.recipient.tax_id). Lo que solo se sabe al timbrar (el SAT que rechaza un
     * RFC) queda en esa constancia, con su error. Responde 202; cada constancia manda
     * retention.stamped o retention.failed, y el lote retention_batch.completed.
     *
     * POST /v1/retention_batches
     *
     * @param array{
     *     issuer?: string,
     *     name?: string,
     *     retentions: list<array{code: string, description?: string|null, recipient: array{foreign?: bool, tax_id?: string|null, legal_name: string, zip?: string, curp?: string|null}, period: array{year: int, month?: int, from_month?: int, to_month?: int}, totals?: array{operation: float|int, taxed?: float|int, exempt?: float|int}, taxes?: list<array{tax: string, base: float|int, amount: float|int, payment_type?: string}>, platform?: array{type: string, periodicity?: string, isr_definitive?: bool, foreign_account?: bool, services: list<array<string, mixed>>}, dividends?: array{type: '01'|'02'|'03'|'04'|'05'|'06', isr_mexico: float|int, isr_foreign: float|int, foreign_retention?: float|int|null, company: 'nacional'|'extranjera', national_credit?: float|int|null, accumulated_national?: float|int|null, accumulated_foreign?: float|int|null}, interest?: array{financial_system: bool, retirement: bool, derivatives: bool, nominal: float|int, real: float|int, loss: float|int}, foreign_payment?: array{beneficiary: bool, country?: string|null, concept: '1'|'2'|'3'|'4'|'5'|'6'|'7'|'8'|'9', description: string, beneficiary_tax_id?: string|null, beneficiary_curp?: string|null, beneficiary_name?: string|null}, distributable_remainder?: array{proportion?: float|int|null}, trust_lease?: array{trustee_payment: float|int, income: float|int, deductions: float|int, withheld_total?: float|int|null, fibra_result?: float|int|null, other_amount?: float|int|null, other_description?: string|null}, share_sale?: array{contract: string, gain: float|int, loss: float|int}, prize?: array{state: string}, trust?: array{income: array<string, mixed>, deductions: array<string, mixed>, withholding: array<string, mixed>}, retirement_plan?: array{financial_system: bool, contributions_last_year?: float|int|null, real_interest: float|int, early_withdrawals: bool, early_withdrawn?: float|int|null, exempt_withdrawn?: float|int|null, excess_withdrawn?: float|int|null, withdrawals: bool, withdrawn?: float|int|null, reference?: string|null, contributions?: list<array<string, mixed>>}, mortgage_interest?: array{financial_institution: bool, outstanding_balance: float|int, deductible_proportion?: float|int|null, nominal_accrued?: float|int|null, nominal_accrued_paid?: float|int|null, real_deductible?: float|int|null, contract?: string|null}, financial_derivatives?: array{gain: float|int, loss: float|int}, send_email?: bool, email?: string, metadata?: array<string, mixed>, reference?: string}>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'retention_batch',
     *     issuer: string,
     *     name: string,
     *     status: 'processing'|'completed',
     *     total: int,
     *     stamped: int,
     *     failed: int,
     *     processing: int,
     *     created_at: string|null,
     *     completed_at: string|null,
     *     retentions?: list<array{index: int, reference: string|null, tax_id: string|null, status: 'processing'|'valid'|'failed', retention: string|null, uuid: string|null, email_error: string|null, warnings: list<string>, error: array<string, mixed>|null}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/retenciones/create-retention-batch
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/retention_batches', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar lotes de constancias
     *
     * Los lotes de constancias del emisor, los más recientes primero, con cuántas se timbraron y
     * cuántas no.
     *
     * GET /v1/retention_batches
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'retention_batch', issuer: string, name: string, status: 'processing'|'completed', total: int, stamped: int, failed: int, processing: int, created_at: string|null, completed_at: string|null, retentions?: list<array<string, mixed>>}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/retenciones/list-retention-batches
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/retention_batches', $params, $options);
    }

    /**
     * Ver un lote de constancias
     *
     * Con cada constancia: timbrada (su ret_… y UUID) o por qué no (error.code y error.message).
     * Con include_retentions=false devuelve solo los totales, sin el arreglo retentions.
     *
     * GET /v1/retention_batches/{id}
     *
     * @param string $id
     * @param array{include_retentions?: bool} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'retention_batch',
     *     issuer: string,
     *     name: string,
     *     status: 'processing'|'completed',
     *     total: int,
     *     stamped: int,
     *     failed: int,
     *     processing: int,
     *     created_at: string|null,
     *     completed_at: string|null,
     *     retentions?: list<array{index: int, reference: string|null, tax_id: string|null, status: 'processing'|'valid'|'failed', retention: string|null, uuid: string|null, email_error: string|null, warnings: list<string>, error: array<string, mixed>|null}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/retenciones/get-retention-batch
     */
    public function get(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/retention_batches/' . rawurlencode($id), ['query' => $params], $options);
    }
}
