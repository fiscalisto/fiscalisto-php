<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Punto de venta: $fiscalisto->pos.
 */
final class Pos
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Listar cajas de Punto de venta
     *
     * Las cajas registradoras configuradas del emisor, con su giro, modo de corte y banderas de
     * KDS y lealtad.
     *
     * GET /v1/pos/registers
     *
     * @param array{
     *     issuer?: string,
     *     limit?: int,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{id: string, object: 'pos_register', livemode: bool, issuer: string, name: string, preset: string, close_mode: string, kds_enabled: bool, loyalty_enabled: bool, active: bool, created_at: string}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/punto-de-venta/list-pos-registers
     */
    public function listRegisters(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/pos/registers', ['query' => $params], $options);
    }

    /**
     * Listar turnos y cortes de caja
     *
     * Los turnos abiertos y cerrados de las cajas del emisor, con ventas brutas, fondo inicial y
     * diferencias de Corte Z.
     *
     * GET /v1/pos/sessions
     *
     * @param array{issuer?: string, limit?: int} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{id: string, object: 'pos_session', livemode: bool, issuer: string, register_id: string|null, register_name: string, status: 'open'|'closed', close_mode: string, opening_cash: float|int, expected_cash: float|int|null, counted_cash: float|int|null, cash_difference: float|int|null, ticket_count: int, gross_sales: float|int, opened_at: string, closed_at: string|null}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/punto-de-venta/list-pos-sessions
     */
    public function listSessions(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/pos/sessions', ['query' => $params], $options);
    }

    /**
     * Consultar reporte operativo de Punto de venta
     *
     * Resumen de ventas brutas, ventas netas, devoluciones, descuentos, propinas, ticket promedio
     * y alertas antifraude del periodo.
     *
     * GET /v1/pos/reports
     *
     * @param array{
     *     issuer?: string,
     *     period?: 'today'|'7d'|'30d'|'month',
     *     register_id?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'pos_report',
     *     livemode: bool,
     *     issuer: string,
     *     period: 'today'|'7d'|'30d'|'month',
     *     from_date: string,
     *     to_date: string,
     *     gross_sales: float|int,
     *     net_sales: float|int,
     *     returns_total: float|int,
     *     discounts_total: float|int,
     *     tips_total: float|int,
     *     ticket_count: int,
     *     average_ticket: float|int,
     *     cash_variance_abs: float|int,
     *     void_count: int,
     *     alert_count: int,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/punto-de-venta/get-pos-report
     */
    public function getReport(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/pos/reports', ['query' => $params], $options);
    }

    /**
     * Listar comandas activas en cocina y barra (KDS)
     *
     * Las comandas pendientes, en preparación o listas en la pantalla de cocina y barra (KDS),
     * filtrables por estación.
     *
     * GET /v1/pos/kds
     *
     * @param array{
     *     issuer?: string,
     *     station?: 'all'|'cocina'|'barra',
     *     include_bumped?: bool,
     *     limit?: int,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{id: string, object: 'pos_kds_order', livemode: bool, issuer: string, order_number: int, label: string, station: 'all'|'cocina'|'barra', status: 'pending'|'preparing'|'ready'|'bumped'|'cancelled', priority: 'normal'|'rush', register_name: string|null, note: string|null, items: list<array<string, mixed>>, started_at: string|null, ready_at: string|null, bumped_at: string|null, created_at: string}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/punto-de-venta/list-pos-kds-orders
     */
    public function listKdsOrders(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/pos/kds', ['query' => $params], $options);
    }

    /**
     * Enviar comanda a la pantalla de cocina o barra (KDS)
     *
     * Crea una nueva comanda en el tablero KDS y clasifica automáticamente cada platillo entre
     * cocina y barra.
     *
     * POST /v1/pos/kds
     *
     * @param array{
     *     issuer?: string,
     *     label: string,
     *     station?: 'all'|'cocina'|'barra',
     *     priority?: 'normal'|'rush',
     *     register_name?: string,
     *     note?: string,
     *     items: list<array{description: string, quantity: float|int, category?: string, note?: string}>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'pos_kds_order',
     *     livemode: bool,
     *     issuer: string,
     *     order_number: int,
     *     label: string,
     *     station: 'all'|'cocina'|'barra',
     *     status: 'pending'|'preparing'|'ready'|'bumped'|'cancelled',
     *     priority: 'normal'|'rush',
     *     register_name: string|null,
     *     note: string|null,
     *     items: list<array{description: string, quantity: float|int, station: 'cocina'|'barra', note: string|null, done: bool}>,
     *     started_at: string|null,
     *     ready_at: string|null,
     *     bumped_at: string|null,
     *     created_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/punto-de-venta/create-pos-kds-order
     */
    public function createKdsOrder(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/pos/kds', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Actualizar estado o prioridad de una comanda KDS
     *
     * Cambia el estado de la comanda (`pending`, `preparing`, `ready`, `bumped`, `cancelled`), su
     * prioridad o marca un artículo individual.
     *
     * POST /v1/pos/kds/{id}/status
     *
     * @param string $id
     * @param array{
     *     issuer?: string,
     *     status?: 'pending'|'preparing'|'ready'|'bumped'|'cancelled',
     *     priority?: 'normal'|'rush',
     *     toggle_item_index?: int,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'pos_kds_order',
     *     livemode: bool,
     *     issuer: string,
     *     order_number: int,
     *     label: string,
     *     station: 'all'|'cocina'|'barra',
     *     status: 'pending'|'preparing'|'ready'|'bumped'|'cancelled',
     *     priority: 'normal'|'rush',
     *     register_name: string|null,
     *     note: string|null,
     *     items: list<array{description: string, quantity: float|int, station: 'cocina'|'barra', note: string|null, done: bool}>,
     *     started_at: string|null,
     *     ready_at: string|null,
     *     bumped_at: string|null,
     *     created_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/punto-de-venta/update-pos-kds-order
     */
    public function updateKdsOrder(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/pos/kds/' . rawurlencode($id) . '/status', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar tarjetas de regalo y monederos
     *
     * Devuelve las tarjetas de regalo recargables (`GC-…`) o monederos de tienda (`SC-…`) del
     * emisor con su saldo e historial.
     *
     * GET /v1/pos/gift_cards
     *
     * @param array{
     *     issuer?: string,
     *     kind?: 'gift_card'|'store_credit'|'all',
     *     limit?: int,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{id: string, object: 'pos_gift_card', livemode: bool, issuer: string, code: string, kind: 'gift_card'|'store_credit', status: 'active'|'redeemed'|'expired'|'cancelled', customer_name: string|null, customer_email: string|null, customer_phone: string|null, initial_amount: float|int, balance: float|int, expires_at: string|null, transactions: list<array<string, mixed>>, created_at: string}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/punto-de-venta/list-pos-gift-cards
     */
    public function listGiftCards(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/pos/gift_cards', ['query' => $params], $options);
    }

    /**
     * Emitir una tarjeta de regalo recargable
     *
     * Genera una tarjeta de regalo recargable (`GC-XXXXXX`) con saldo inicial e historial
     * inmutable de movimientos.
     *
     * POST /v1/pos/gift_cards
     *
     * @param array{
     *     issuer?: string,
     *     amount: float|int,
     *     method?: string,
     *     customer_name?: string,
     *     customer_email?: string,
     *     customer_phone?: string,
     *     note?: string,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'pos_gift_card',
     *     livemode: bool,
     *     issuer: string,
     *     code: string,
     *     kind: 'gift_card'|'store_credit',
     *     status: 'active'|'redeemed'|'expired'|'cancelled',
     *     customer_name: string|null,
     *     customer_email: string|null,
     *     customer_phone: string|null,
     *     initial_amount: float|int,
     *     balance: float|int,
     *     expires_at: string|null,
     *     transactions: list<array{id: string, kind: 'issue'|'reload'|'redeem'|'refund', amount: float|int, balance_after: float|int, method: string|null, note: string|null, at: string}>,
     *     created_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/punto-de-venta/create-pos-gift-card
     */
    public function createGiftCard(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/pos/gift_cards', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Recargar saldo a una tarjeta de regalo
     *
     * Suma saldo de forma atómica a una tarjeta de regalo existente (`GC-XXXXXX`) y registra la
     * recarga en su historial.
     *
     * POST /v1/pos/gift_cards/{code}/reload
     *
     * @param string $code
     * @param array{issuer?: string, amount: float|int, method?: string, note?: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'pos_gift_card',
     *     livemode: bool,
     *     issuer: string,
     *     code: string,
     *     kind: 'gift_card'|'store_credit',
     *     status: 'active'|'redeemed'|'expired'|'cancelled',
     *     customer_name: string|null,
     *     customer_email: string|null,
     *     customer_phone: string|null,
     *     initial_amount: float|int,
     *     balance: float|int,
     *     expires_at: string|null,
     *     transactions: list<array{id: string, kind: 'issue'|'reload'|'redeem'|'refund', amount: float|int, balance_after: float|int, method: string|null, note: string|null, at: string}>,
     *     created_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/punto-de-venta/reload-pos-gift-card
     */
    public function reloadGiftCard(string $code, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/pos/gift_cards/' . rawurlencode($code) . '/reload', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar cuentas de puntos de lealtad
     *
     * Consulta los clientes frecuentes inscritos al programa de puntos de Punto de venta
     * (`LY-XXXXXX`).
     *
     * GET /v1/pos/loyalty
     *
     * @param array{
     *     issuer?: string,
     *     search?: string,
     *     limit?: int,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{id: string, object: 'pos_loyalty_account', livemode: bool, issuer: string, code: string, customer_name: string, customer_email: string|null, customer_phone: string|null, customer_tax_id: string|null, points_balance: int, lifetime_earned: int, lifetime_redeemed: int, visits: int, last_visit_at: string|null, status: 'active'|'suspended', created_at: string}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/punto-de-venta/list-pos-loyalty-accounts
     */
    public function listLoyaltyAccounts(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/pos/loyalty', ['query' => $params], $options);
    }

    /**
     * Inscribir un cliente al programa de lealtad
     *
     * Registra una cuenta de puntos de lealtad (`LY-XXXXXX`) de forma idempotente por correo,
     * teléfono o RFC.
     *
     * POST /v1/pos/loyalty
     *
     * @param array{
     *     issuer?: string,
     *     customer_name: string,
     *     customer_email?: string,
     *     customer_phone?: string,
     *     customer_tax_id?: string,
     *     initial_points?: int,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'pos_loyalty_account',
     *     livemode: bool,
     *     issuer: string,
     *     code: string,
     *     customer_name: string,
     *     customer_email: string|null,
     *     customer_phone: string|null,
     *     customer_tax_id: string|null,
     *     points_balance: int,
     *     lifetime_earned: int,
     *     lifetime_redeemed: int,
     *     visits: int,
     *     last_visit_at: string|null,
     *     status: 'active'|'suspended',
     *     created_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/punto-de-venta/create-pos-loyalty-account
     */
    public function createLoyaltyAccount(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/pos/loyalty', ['body' => $params, 'idempotent' => true], $options);
    }
}
