<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Órdenes de compra: $fiscalisto->purchaseOrderPayments.
 */
final class PurchaseOrderPayments
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Registrar un pago de una orden
     *
     * Un pago al proveedor contra la orden: los parciales se suman en amount_paid y
     * payment_status. Solo en los estados de orden que Configurar compras › Pagos acepta, sin
     * pasar de lo que falta (salvo que la empresa lo permita). No mueve dinero: para pagar por
     * SPEI use Pagos a proveedores.
     *
     * POST /v1/purchase_orders/{id}/payments
     *
     * @param string $id
     * @param array{
     *     amount: float|int,
     *     paid_on: string,
     *     method: string,
     *     reference?: string|null,
     *     note?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'purchase_order_payment',
     *     purchase_order: string,
     *     amount: float|int,
     *     paid_on: string,
     *     method: string,
     *     reference: string|null,
     *     note: string|null,
     *     status: 'valid'|'voided',
     *     void_reason: string|null,
     *     created_at: string|null,
     *     voided_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/create-purchase-order-payment
     */
    public function create(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/purchase_orders/' . rawurlencode($id) . '/payments', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar los pagos de una orden
     *
     * Todos los pagos registrados en la orden, también los anulados, el más reciente primero.
     *
     * GET /v1/purchase_orders/{id}/payments
     *
     * @param string $id
     * @param array{
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{id: string, livemode: bool, object: 'purchase_order_payment', purchase_order: string, amount: float|int, paid_on: string, method: string, reference: string|null, note: string|null, status: 'valid'|'voided', void_reason: string|null, created_at: string|null, voided_at: string|null}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/list-purchase-order-payments
     */
    public function list(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/purchase_orders/' . rawurlencode($id) . '/payments', ['query' => $params], $options);
    }

    /**
     * Anular un pago de una orden
     *
     * Un pago registrado por error deja de contar (status voided) y se queda en el historial con
     * su motivo.
     *
     * POST /v1/purchase_orders/{id}/payments/{payment}/void
     *
     * @param string $id
     * @param string $payment
     * @param array{reason: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'purchase_order_payment',
     *     purchase_order: string,
     *     amount: float|int,
     *     paid_on: string,
     *     method: string,
     *     reference: string|null,
     *     note: string|null,
     *     status: 'valid'|'voided',
     *     void_reason: string|null,
     *     created_at: string|null,
     *     voided_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/ordenes-de-compra/void-purchase-order-payment
     */
    public function cancel(string $id, string $payment, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/purchase_orders/' . rawurlencode($id) . '/payments/' . rawurlencode($payment) . '/void', ['body' => $params, 'idempotent' => true], $options);
    }
}
