<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Inventario: $fiscalisto->inventoryReport.
 */
final class InventoryReport
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Ver un reporte de inventario
     *
     * Como Inventario › Reportes: valuation (existencias y su valor al cierre de date, LISR art.
     * 76), rotation (lo vendido, días de existencia y vueltas en days), slow_moving (lo que no
     * salió en days), expiring (lotes que caducan en days) o abc (los productos por su costo de
     * ventas en days: A el 80 %, B el 15 %, C el resto).
     *
     * GET /v1/inventory_report
     *
     * @param array{
     *     type: 'valuation'|'rotation'|'slow_moving'|'expiring'|'abc',
     *     issuer?: string,
     *     warehouse?: string,
     *     date?: string,
     *     days?: int,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'inventory_report',
     *     livemode: bool,
     *     issuer: string,
     *     type: 'valuation'|'rotation'|'slow_moving'|'expiring'|'abc',
     *     warehouse: string|null,
     *     date: string|null,
     *     days: int|null,
     *     total_rows: int,
     *     total_value: float|int,
     *     rows: list<array{product: string, name: string, sku: string|null, quantity: float|int, value: float|int, unit_price: float|int|null, sold: float|int|null, cost_of_sales: float|int|null, days_of_stock: float|int|null, turns: float|int|null, last_exit: string|null, suggested_min: float|int|null, lot: string|null, expires_on: string|null, warehouse: string|null, share: float|int|null, cumulative_share: float|int|null, group: 'A'|'B'|'C'|null}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/inventario/get-inventory-report
     */
    public function get(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/inventory_report', ['query' => $params], $options);
    }
}
