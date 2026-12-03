<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Órdenes de compra: $fiscalisto->paymentPlanTemplates.
 */
final class PaymentPlanTemplates
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Listar los planes de pago
     *
     * Los planes listos de Fiscalisto (built_in) y los de la empresa (Configurar compras › Planes
     * de pago), para template en POST /v1/purchase_orders/{id}/payment_plan.
     *
     * GET /v1/payment_plan_templates
     *
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{id: string, object: 'payment_plan_template', livemode: bool, name: string, built_in: bool, steps: list<array<string, mixed>>}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/list-payment-plan-templates
     */
    public function list(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/payment_plan_templates', ['query' => $params], $options);
    }

    /**
     * Guardar un plan de pagos de la empresa
     *
     * Agrega un plan a los de la empresa, o reemplaza el que tiene ese nombre. Son de toda la
     * empresa: necesita una llave de todos sus RFC y, en una empresa, que quien creó la llave
     * pueda configurar compras (inventario:configurar).
     *
     * POST /v1/payment_plan_templates
     *
     * @param array{
     *     issuer?: string,
     *     name: string,
     *     steps: list<array{label: string, share: 'percent'|'amount'|'rest', value?: float|int, from: 'confirmation'|'delivery'|'date', offset?: int, unit?: 'days'|'months', date?: string, invoice?: 'advance'|'partial'}>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'payment_plan_template',
     *     livemode: bool,
     *     name: string,
     *     built_in: bool,
     *     steps: list<array{label: string, share: 'percent'|'amount'|'rest', value: float|int|null, from: 'confirmation'|'delivery'|'date', offset: int, unit: 'days'|'months', date: string|null, invoice: 'advance'|'partial'}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/save-payment-plan-template
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/payment_plan_templates', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Borrar un plan de pagos de la empresa
     *
     * Las órdenes que ya lo usan conservan sus pagos. Los planes listos no se borran.
     *
     * DELETE /v1/payment_plan_templates/{id}
     *
     * @param string $id
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, object: string, deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/delete-payment-plan-template
     */
    public function delete(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/payment_plan_templates/' . rawurlencode($id), ['query' => $params], $options);
    }
}
