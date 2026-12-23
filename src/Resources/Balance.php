<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Cuenta: $fiscalisto->balance.
 */
final class Balance
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Ver los timbres
     *
     * Los timbres de producción que le quedan, por paquete. En pruebas se timbra gratis.
     *
     * GET /v1/balance
     *
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'balance',
     *     livemode: bool,
     *     available: int,
     *     unlimited: bool,
     *     low_balance_at: int,
     *     auto_recharge: array{timbres: int, at: int, max_per_month: int}|null,
     *     use_plan_timbres: bool,
     *     plan_timbres: array{plan: string, remaining: int, included: int, resets_on: string}|null,
     *     cfdi_storage: array{stored: int, limit: int, blocks: int, renews_on: string|null, renewal_blocks: int, renewal_total: float|int, payment_due: string|null, auto_grow_max_blocks: int}|null,
     *     packs: list<array{type: 'welcome'|'purchase'|'referral', timbres: int, remaining: int, purchased_at: string|null, expires_at: string|null}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cuenta/get-balance
     */
    public function get(array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/balance', [], $options);
    }
}
