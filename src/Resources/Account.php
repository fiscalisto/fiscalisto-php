<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Cuenta: $fiscalisto->account.
 */
final class Account
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Ver la cuenta
     *
     * La cuenta API y la llave con que se hizo la solicitud. Útil para probar la llave.
     *
     * GET /v1/account
     *
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'account',
     *     name: string,
     *     api_version: string,
     *     latest_api_version: string,
     *     key: array{id: string, name: string, issuers: list<string>|null, read_only: bool, permissions: array<string, mixed>|null, allowed_ips: list<string>|null, expires_at: string|null, sandbox: string|null},
     *     limits: array{window_seconds: int, requests: int, stamps_per_issuer: int, retention_batch_stamps_per_issuer: int, retention_batch_items: int, retention_batch_only_events: bool, event_retention_days: int, test_stamps_per_day: int},
     *     go_live: array{ready: bool, missing: list<'issuer'|'certificate'|'efirma'|'tax_profile'|'key'|'timbres'>, url: string}|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cuenta/get-account
     */
    public function get(array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/account', [], $options);
    }

    /**
     * Cambiar la versión de la API
     *
     * Mueve la versión de la API de la cuenta: la que reciben sus solicitudes sin el encabezado
     * Fiscalisto-Version y sus webhooks sin api_version propio. Antes, pruebe la nueva mandando
     * Fiscalisto-Version en sus solicitudes. Con una llave de la cuenta con todos los permisos (no
     * de un entorno de prueba). Queda en Desarrolladores › Actividad.
     *
     * POST /v1/account
     *
     * @param array{api_version: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'account',
     *     name: string,
     *     api_version: string,
     *     latest_api_version: string,
     *     key: array{id: string, name: string, issuers: list<string>|null, read_only: bool, permissions: array<string, mixed>|null, allowed_ips: list<string>|null, expires_at: string|null, sandbox: string|null},
     *     limits: array{window_seconds: int, requests: int, stamps_per_issuer: int, retention_batch_stamps_per_issuer: int, retention_batch_items: int, retention_batch_only_events: bool, event_retention_days: int, test_stamps_per_day: int},
     *     go_live: array{ready: bool, missing: list<'issuer'|'certificate'|'efirma'|'tax_profile'|'key'|'timbres'>, url: string}|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cuenta/update-account
     */
    public function update(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/account', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Consultar el uso y los límites de la API
     *
     * Muestra cuántas solicitudes y operaciones quedan en la cuenta. Los límites diarios siguen el
     * modo de la llave. La ventana móvil siempre cuenta producción. Use una llave con lectura de
     * Cuenta y sin límite de emisores. Quien la creó debe ser miembro activo, poder ver el plan y
     * tener acceso a todos los RFC y sucursales. Si un asistente abrió la cuenta, primero complete
     * el registro. En producción, esta consulta también cuenta para la cuota de solicitudes.
     *
     * GET /v1/usage
     *
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'api_usage',
     *     livemode: bool,
     *     live_requests: array{days: int, from: string, through: string, used: int, limit: int|null, remaining: int|null, policy: 'blocked'|'throttled'|'unlimited', planned: int, manual: array<string, mixed>|null},
     *     live_services: array{month: string, items: list<array<string, mixed>>},
     *     order_balance: array{month: string, resets_on: string, included: int, used: int, remaining: int, prepaid: int, threshold: int, channels: list<array<string, mixed>>, can_buy: bool}|null,
     *     daily: array{day: string, resets_at: string, metrics: list<array<string, mixed>>},
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cuenta/get-api-usage
     */
    public function usage(array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/usage', [], $options);
    }

    /**
     * Consultar la simulación de automatizaciones
     *
     * Consulte el mes de la empresa titular sin descontar timbres. Use una llave con lectura de
     * Cuenta sin límite de emisores. Quien la creó debe administrar el plan y tener acceso a todos
     * los RFC y sucursales. En pruebas, sin plan de pago propio o en una cuenta API independiente,
     * simulation es null. En producción cuenta para la cuota de solicitudes.
     *
     * GET /v1/usage/automations
     *
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'automation_usage',
     *     livemode: bool,
     *     simulation: array{mode: 'simulation', month: string, plan: string, prepaid?: array<string, mixed>, capacity?: list<array<string, mixed>>, limits?: list<array<string, mixed>>, purchases?: list<array<string, mixed>>, sales: array<string, mixed>, readings: array<string, mixed>|null, questions: array<string, mixed>, mail: int, integrations: list<array<string, mixed>>}|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cuenta/get-automation-usage
     */
    public function automationUsage(array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/usage/automations', [], $options);
    }
}
