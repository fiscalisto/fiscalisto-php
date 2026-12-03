<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Inventario: $fiscalisto->reorderSuggestions.
 */
final class ReorderSuggestions
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Listar lo que hay que surtir
     *
     * Como «Por surtir»: los productos bajo su mínimo en cada almacén, sin contar lo que ya viene
     * en órdenes de compra abiertas, con cuánto pedir y a qué proveedor. Hasta 500, en una página.
     *
     * GET /v1/reorder_suggestions
     *
     * @param array{issuer?: string, warehouse?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{object: 'reorder_suggestion', livemode: bool, product: string, warehouse: string, on_hand: float|int, min_stock: float|int, on_order: float|int, suggested_quantity: float|int, supplier: array<string, mixed>|null, last_cost: float|int|null}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/inventario/list-reorder-suggestions
     */
    public function list(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/reorder_suggestions', ['query' => $params], $options);
    }
}
