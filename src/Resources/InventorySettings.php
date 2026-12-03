<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Inventario: $fiscalisto->inventorySettings.
 */
final class InventorySettings
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Ver la configuración del inventario
     *
     * Como Inventario › Configurar inventario: las funciones encendidas, qué pasa al facturar más
     * de lo que hay, desde cuánto un ajuste espera aprobación, a quién se avisa del stock bajo y
     * el método de valuación del emisor.
     *
     * GET /v1/inventory_settings
     *
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'inventory_settings',
     *     livemode: bool,
     *     issuer: string,
     *     enabled: bool,
     *     features: list<string>,
     *     negative_stock: 'allow'|'warn'|'block',
     *     approval_over: float|int|null,
     *     low_stock_emails: list<string>,
     *     valuation_method: 'average'|'fifo',
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/inventario/get-inventory-settings
     */
    public function get(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/inventory_settings', ['query' => $params], $options);
    }

    /**
     * Cambiar la configuración del inventario
     *
     * Cambia solo lo que manda. Las funciones y reglas son de toda la empresa: una llave limitada
     * a algunos emisores no las cambia (issuer_not_allowed). Encender una de Inventario avanzado
     * sin ese plan: feature_not_in_plan. valuation_method es del emisor; con movimientos, la ley
     * lo mantiene cinco ejercicios (400 inventory_refused). Los cambios quedan en Ajustes ›
     * Cambios.
     *
     * POST /v1/inventory_settings
     *
     * @param array{
     *     issuer?: string,
     *     features?: list<'brands_tags'|'warehouses'|'lots'|'serials'|'variants'|'kits'|'production'|'units'|'counts'|'reservations'|'bins'|'landed_costs'|'approvals'|'custom_fields'>,
     *     negative_stock?: 'allow'|'warn'|'block',
     *     approval_over?: float|int|null,
     *     low_stock_emails?: list<string>,
     *     valuation_method?: 'average'|'fifo',
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'inventory_settings',
     *     livemode: bool,
     *     issuer: string,
     *     enabled: bool,
     *     features: list<string>,
     *     negative_stock: 'allow'|'warn'|'block',
     *     approval_over: float|int|null,
     *     low_stock_emails: list<string>,
     *     valuation_method: 'average'|'fifo',
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/inventario/update-inventory-settings
     */
    public function update(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/inventory_settings', ['body' => $params, 'idempotent' => true], $options);
    }
}
