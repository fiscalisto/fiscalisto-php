<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Cuentas por cobrar: $fiscalisto->onlinePaymentSettings.
 */
final class OnlinePaymentSettings
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Ver los cobros en línea
     *
     * Como Ajustes › Cobros en línea en la app, del RFC del emisor: si tiene Stripe y Mercado Pago
     * conectados y encendidos, y sus reglas (en qué canales, montos, monedas, métodos de pago,
     * series y desde qué atraso aparece «Pagar en línea»). Conectar o encender un procesador se
     * hace en la app.
     *
     * GET /v1/online_payment_settings
     *
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'online_payment_settings',
     *     issuer: string,
     *     livemode: bool,
     *     stripe: array{connected: bool, enabled: bool, charges_enabled: bool},
     *     mercadopago: array{connected: bool, enabled: bool},
     *     auto_payment_complement: bool,
     *     pdf_pay_link: bool,
     *     rules: array{stripe: array<string, mixed>, mercadopago: array<string, mixed>, payment_method: 'all'|'PPD'|'PUE', series_mode: 'all'|'include'|'exclude', series: list<string>, timing: 'always'|'overdue', overdue_min_days: int, primary_provider: 'stripe'|'mercadopago', provider_display: 'both'|'primary_only', portal_multi_invoice: bool},
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cuentas-por-cobrar/get-online-payment-settings
     */
    public function get(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/online_payment_settings', ['query' => $params], $options);
    }

    /**
     * Cambiar las reglas de cobros en línea
     *
     * Cambia las reglas de «Pagar en línea» del RFC del emisor y si el PDF trae el enlace de pago.
     * Solo lo que mande cambia. No conecta, enciende ni desconecta procesadores: eso pide la
     * segunda verificación de la persona, en la app. En una empresa, lo hace la persona que creó
     * la llave si administra las cuentas (empresa:cuentas) y trabaja con ese RFC.
     *
     * POST /v1/online_payment_settings
     *
     * @param array{
     *     issuer?: string,
     *     pdf_pay_link?: bool,
     *     rules?: array{stripe?: array{channels?: array<string, mixed>, currencies?: 'all'|'MXN'|'USD', min_amount?: float|int|null, max_amount?: float|int|null}, mercadopago?: array{channels?: array<string, mixed>, min_amount?: float|int|null, max_amount?: float|int|null, allow_cash?: bool, allow_transfer?: bool, max_installments?: int|null}, payment_method?: 'all'|'PPD'|'PUE', series_mode?: 'all'|'include'|'exclude', series?: list<string>, timing?: 'always'|'overdue', overdue_min_days?: int, primary_provider?: 'stripe'|'mercadopago', provider_display?: 'both'|'primary_only', portal_multi_invoice?: bool},
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'online_payment_settings',
     *     issuer: string,
     *     livemode: bool,
     *     stripe: array{connected: bool, enabled: bool, charges_enabled: bool},
     *     mercadopago: array{connected: bool, enabled: bool},
     *     auto_payment_complement: bool,
     *     pdf_pay_link: bool,
     *     rules: array{stripe: array<string, mixed>, mercadopago: array<string, mixed>, payment_method: 'all'|'PPD'|'PUE', series_mode: 'all'|'include'|'exclude', series: list<string>, timing: 'always'|'overdue', overdue_min_days: int, primary_provider: 'stripe'|'mercadopago', provider_display: 'both'|'primary_only', portal_multi_invoice: bool},
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cuentas-por-cobrar/update-online-payment-settings
     */
    public function update(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/online_payment_settings', ['body' => $params, 'idempotent' => true], $options);
    }
}
