<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Órdenes de compra: $fiscalisto->purchaseApprovalSteps.
 */
final class PurchaseApprovalSteps
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Ver los pasos de aprobación de compras
     *
     * Los «Pasos de aprobación» de las órdenes de compra de la empresa (Configurar compras): en
     * qué orden y quién aprueba una orden antes de enviarla. Solo de una empresa (un emisor
     * propio): un emisor de la API no tiene equipo (400 issuer_has_no_team).
     *
     * GET /v1/purchase_approval_steps
     *
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'purchase_approval_steps',
     *     livemode: bool,
     *     separate_duties: bool,
     *     steps: list<array{name: string, min_amount: float|int|null, max_amount: float|int|null, conditions: array<string, mixed>, exclude: array<string, mixed>, price_rise: bool, foreign_supplier: bool, new_supplier: bool, groups: list<array<string, mixed>>, match: 'all'|'any', approvers: 'members'|'roles'|'manager'|'anyone', members: list<string>, roles: list<string>, levels: int, mode: 'any'|'all', remind_after_days: int|null, escalate_after_days: int|null, escalate_to: list<string>, parallel: bool, auto: bool}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/get-purchase-approval-steps
     */
    public function get(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/purchase_approval_steps', ['query' => $params], $options);
    }

    /**
     * Cambiar los pasos de aprobación de compras
     *
     * Reemplaza todos los pasos, como «Guardar» en Configurar compras: las órdenes que ya esperan
     * conservan los suyos. Son de toda la empresa: necesita una llave de todos sus RFC y que quien
     * creó la llave pueda configurar compras (inventario:configurar).
     *
     * POST /v1/purchase_approval_steps
     *
     * @param array{
     *     issuer?: string,
     *     separate_duties?: bool,
     *     steps: list<array{name: string, min_amount?: float|int|null, max_amount?: float|int|null, conditions?: array{categories?: list<string>, products?: list<string>, suppliers?: list<string>, rfcs?: list<string>, warehouses?: list<string>, projects?: list<string>, members?: list<string>, areas?: list<string>, currencies?: list<string>, payment?: list<'contado'|'credito'|'anticipo'>}, exclude?: array{categories?: list<string>, products?: list<string>, suppliers?: list<string>, rfcs?: list<string>, warehouses?: list<string>, projects?: list<string>, members?: list<string>, areas?: list<string>, currencies?: list<string>, payment?: list<'contado'|'credito'|'anticipo'>}, price_rise?: bool, foreign_supplier?: bool, new_supplier?: bool, groups?: list<array{match: 'all'|'any', rows: list<array<string, mixed>>}>, match?: 'all'|'any', approvers: 'members'|'roles'|'manager'|'anyone', members?: list<string>, roles?: list<string>, levels?: int, mode?: 'any'|'all', remind_after_days?: int|null, escalate_after_days?: int|null, escalate_to?: list<string>, parallel?: bool, auto?: bool}>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'purchase_approval_steps',
     *     livemode: bool,
     *     separate_duties: bool,
     *     steps: list<array{name: string, min_amount: float|int|null, max_amount: float|int|null, conditions: array<string, mixed>, exclude: array<string, mixed>, price_rise: bool, foreign_supplier: bool, new_supplier: bool, groups: list<array<string, mixed>>, match: 'all'|'any', approvers: 'members'|'roles'|'manager'|'anyone', members: list<string>, roles: list<string>, levels: int, mode: 'any'|'all', remind_after_days: int|null, escalate_after_days: int|null, escalate_to: list<string>, parallel: bool, auto: bool}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/set-purchase-approval-steps
     */
    public function update(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/purchase_approval_steps', ['body' => $params, 'idempotent' => true], $options);
    }
}
