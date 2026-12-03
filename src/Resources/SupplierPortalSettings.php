<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Portal de proveedores: $fiscalisto->supplierPortalSettings.
 */
final class SupplierPortalSettings
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Ver la configuración del portal
     *
     * Si el portal del RFC del emisor está encendido, su mensaje, su correo de contacto y sus
     * reglas (Requisitos y reglas).
     *
     * GET /v1/supplier_portal_settings
     *
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'supplier_portal_settings',
     *     livemode: bool,
     *     issuer: string,
     *     enabled: bool,
     *     welcome_message: string|null,
     *     contact_email: string|null,
     *     rules: array<string, mixed>,
     *     open_signup_url: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/get-supplier-portal-settings
     */
    public function get(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/supplier_portal_settings', ['query' => $params], $options);
    }

    /**
     * Cambiar la configuración del portal
     *
     * Enciende o pausa el portal, cambia su mensaje y sus reglas (solo las que mande; se revisan
     * como en la app) o agrega un conjunto listo de requisitos. Pide que quien creó la llave pueda
     * configurar el portal (proveedores:configurar).
     *
     * POST /v1/supplier_portal_settings
     *
     * @param array{
     *     issuer?: string,
     *     enabled?: bool,
     *     welcome_message?: string|null,
     *     contact_email?: string|null,
     *     rules?: array<string, mixed>,
     *     template?: 'basico'|'repse'|'mercancia',
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'supplier_portal_settings',
     *     livemode: bool,
     *     issuer: string,
     *     enabled: bool,
     *     welcome_message: string|null,
     *     contact_email: string|null,
     *     rules: array<string, mixed>,
     *     open_signup_url: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/update-supplier-portal-settings
     */
    public function update(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/supplier_portal_settings', ['body' => $params, 'idempotent' => true], $options);
    }
}
