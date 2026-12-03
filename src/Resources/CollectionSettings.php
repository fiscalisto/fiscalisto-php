<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Cuentas por cobrar: $fiscalisto->collectionSettings.
 */
final class CollectionSettings
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Ver la cobranza automática
     *
     * Como Ajustes › Cobranza automática en la app: si manda recordatorios de pago a sus clientes,
     * sus días de crédito, los avisos (días antes o después del vencimiento) y las opciones del
     * correo. Vale para toda la empresa: cualquiera de sus emisores lee la misma.
     *
     * GET /v1/collection_settings
     *
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'collection_settings',
     *     issuer: string,
     *     livemode: bool,
     *     enabled: bool,
     *     credit_days: int,
     *     steps: list<int>,
     *     repeat_days: int|null,
     *     repeat_times: int,
     *     min_balance: float|int,
     *     business_days_only: bool,
     *     include_pue: bool,
     *     pue_unpaid_by_default: bool,
     *     attach_statement: bool,
     *     portal_link: bool,
     *     thank_you: bool,
     *     whatsapp_only: bool,
     *     min_days_between: int,
     *     since: string|null,
     *     cc: list<string>,
     *     reply_to: string|null,
     *     templates: array{before_due: array<string, mixed>|null, due_today: array<string, mixed>|null, overdue: array<string, mixed>|null, thank_you: array<string, mixed>|null},
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cuentas-por-cobrar/get-collection-settings
     */
    public function get(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/collection_settings', ['query' => $params], $options);
    }

    /**
     * Cambiar la cobranza automática
     *
     * Enciende o apaga los recordatorios y cambia sus días de crédito, avisos y opciones. Lo que
     * no mande se queda como está. Es de toda la empresa: en una empresa, lo cambia la persona que
     * creó la llave si puede enviar facturas (facturar:enviar) y trabaja con todos sus RFC, con
     * una llave de todos sus emisores. Antes de encenderla, vea a quién le escribiría con GET
     * /v1/collection_reminders.
     *
     * POST /v1/collection_settings
     *
     * @param array{
     *     issuer?: string,
     *     enabled?: bool,
     *     credit_days?: int,
     *     steps?: list<int>,
     *     repeat_days?: int|null,
     *     repeat_times?: int,
     *     min_balance?: float|int,
     *     business_days_only?: bool,
     *     include_pue?: bool,
     *     pue_unpaid_by_default?: bool,
     *     attach_statement?: bool,
     *     portal_link?: bool,
     *     thank_you?: bool,
     *     whatsapp_only?: bool,
     *     min_days_between?: int,
     *     since?: string|null,
     *     cc?: list<string>,
     *     reply_to?: string|null,
     *     templates?: array{before_due?: array{subject: string, body: string}|null, due_today?: array{subject: string, body: string}|null, overdue?: array{subject: string, body: string}|null, thank_you?: array{subject: string, body: string}|null},
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'collection_settings',
     *     issuer: string,
     *     livemode: bool,
     *     enabled: bool,
     *     credit_days: int,
     *     steps: list<int>,
     *     repeat_days: int|null,
     *     repeat_times: int,
     *     min_balance: float|int,
     *     business_days_only: bool,
     *     include_pue: bool,
     *     pue_unpaid_by_default: bool,
     *     attach_statement: bool,
     *     portal_link: bool,
     *     thank_you: bool,
     *     whatsapp_only: bool,
     *     min_days_between: int,
     *     since: string|null,
     *     cc: list<string>,
     *     reply_to: string|null,
     *     templates: array{before_due: array<string, mixed>|null, due_today: array<string, mixed>|null, overdue: array<string, mixed>|null, thank_you: array<string, mixed>|null},
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cuentas-por-cobrar/update-collection-settings
     */
    public function update(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/collection_settings', ['body' => $params, 'idempotent' => true], $options);
    }
}
