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
     *     data: list<array{id: string, object: 'pos_register', livemode: bool, issuer: string, name: string, preset: string, branch: string|null, warehouse: string|null, close_mode: string, cashier_pin: 'off'|'optional'|'required', payment_methods: list<string>, default_opening_cash: float|int, variance_tolerance: float|int, max_cashier_discount_pct: float|int, tips_enabled: bool, split_payments_enabled: bool, free_items_enabled: bool, line_discounts_enabled: bool, global_discounts_enabled: bool, credit_sales_enabled: bool, layaways_enabled: bool, offline_enabled: bool, kds_enabled: bool, loyalty_enabled: bool, active: bool, created_at: string}>,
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
     * Crear una caja
     *
     * Como «Configurar caja»: una caja del emisor con su giro, sucursal, almacén, formas de pago y
     * reglas. Lo que no se manda queda como en su giro. La llave necesita ser de un administrador
     * o supervisor. Corte ciego, NIP de cajero, fiado, apartados, cocina y cobro sin internet, y
     * más de una caja, vienen con el complemento Punto de venta: sin él, `403`
     * `feature_not_in_plan`.
     *
     * POST /v1/pos/registers
     *
     * @param array{
     *     issuer?: string,
     *     name: string,
     *     preset?: 'retail'|'restaurant'|'boutique'|'services'|'wholesale',
     *     branch?: string|null,
     *     warehouse?: string|null,
     *     close_mode?: 'open'|'blind_reveal'|'blind_strict',
     *     cashier_pin?: 'off'|'optional'|'required',
     *     payment_methods?: list<'28'|'01'|'04'|'03'|'08'|'store_credit'|'credit'|'online_qr'>,
     *     default_opening_cash?: float|int,
     *     variance_tolerance?: float|int,
     *     max_cashier_discount_pct?: float|int,
     *     tips_enabled?: bool,
     *     split_payments_enabled?: bool,
     *     free_items_enabled?: bool,
     *     line_discounts_enabled?: bool,
     *     global_discounts_enabled?: bool,
     *     credit_sales_enabled?: bool,
     *     layaways_enabled?: bool,
     *     offline_enabled?: bool,
     *     kds_enabled?: bool,
     *     active?: bool,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'pos_register',
     *     livemode: bool,
     *     issuer: string,
     *     name: string,
     *     preset: string,
     *     branch: string|null,
     *     warehouse: string|null,
     *     close_mode: string,
     *     cashier_pin: 'off'|'optional'|'required',
     *     payment_methods: list<string>,
     *     default_opening_cash: float|int,
     *     variance_tolerance: float|int,
     *     max_cashier_discount_pct: float|int,
     *     tips_enabled: bool,
     *     split_payments_enabled: bool,
     *     free_items_enabled: bool,
     *     line_discounts_enabled: bool,
     *     global_discounts_enabled: bool,
     *     credit_sales_enabled: bool,
     *     layaways_enabled: bool,
     *     offline_enabled: bool,
     *     kds_enabled: bool,
     *     loyalty_enabled: bool,
     *     active: bool,
     *     created_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/punto-de-venta/create-pos-register
     */
    public function createRegister(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/pos/registers', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Configurar una caja
     *
     * Cambia solo lo que mande: por ejemplo `tips_enabled: true` para aceptar propinas,
     * `offline_enabled: true` para mandar ventas con su `sold_at`, o `active: false` para
     * desactivarla (sus cortes y ventas se conservan).
     *
     * POST /v1/pos/registers/{id}
     *
     * @param string $id
     * @param array{
     *     issuer?: string,
     *     name?: string,
     *     preset?: 'retail'|'restaurant'|'boutique'|'services'|'wholesale',
     *     branch?: string|null,
     *     warehouse?: string|null,
     *     close_mode?: 'open'|'blind_reveal'|'blind_strict',
     *     cashier_pin?: 'off'|'optional'|'required',
     *     payment_methods?: list<'28'|'01'|'04'|'03'|'08'|'store_credit'|'credit'|'online_qr'>,
     *     default_opening_cash?: float|int,
     *     variance_tolerance?: float|int,
     *     max_cashier_discount_pct?: float|int,
     *     tips_enabled?: bool,
     *     split_payments_enabled?: bool,
     *     free_items_enabled?: bool,
     *     line_discounts_enabled?: bool,
     *     global_discounts_enabled?: bool,
     *     credit_sales_enabled?: bool,
     *     layaways_enabled?: bool,
     *     offline_enabled?: bool,
     *     kds_enabled?: bool,
     *     active?: bool,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'pos_register',
     *     livemode: bool,
     *     issuer: string,
     *     name: string,
     *     preset: string,
     *     branch: string|null,
     *     warehouse: string|null,
     *     close_mode: string,
     *     cashier_pin: 'off'|'optional'|'required',
     *     payment_methods: list<string>,
     *     default_opening_cash: float|int,
     *     variance_tolerance: float|int,
     *     max_cashier_discount_pct: float|int,
     *     tips_enabled: bool,
     *     split_payments_enabled: bool,
     *     free_items_enabled: bool,
     *     line_discounts_enabled: bool,
     *     global_discounts_enabled: bool,
     *     credit_sales_enabled: bool,
     *     layaways_enabled: bool,
     *     offline_enabled: bool,
     *     kds_enabled: bool,
     *     loyalty_enabled: bool,
     *     active: bool,
     *     created_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/punto-de-venta/update-pos-register
     */
    public function updateRegister(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/pos/registers/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar turnos y cortes de caja
     *
     * Los turnos abiertos y cerrados de las cajas del emisor, con ventas brutas, fondo inicial y
     * diferencias de Corte Z. En una empresa, como los ve en la caja la persona que creó la llave:
     * pide su permiso «Ver tickets de autofactura», y en una caja con corte a ciegas, a quien no
     * es supervisor no le muestra lo esperado ni la diferencia (`null`).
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
     * Abrir un turno de caja
     *
     * Abre el turno de una caja con su fondo inicial, como «Abrir caja» en el punto de venta. La
     * llave cobra como la persona que la creó: necesita su permiso de Punto de venta y su RFC, y
     * si esa persona es un cajero (Configurar caja › Corte y cajeros), solo en sus cajas; una caja
     * con NIP de cajero obligatorio solo la abre uno de sus cajeros. Su corte muestra quién lo
     * abrió, marcado «vía API». En una empresa, un turno nuevo sigue su plan: sin un plan de pago,
     * o si la sucursal pasa de las que cubre su Punto de venta, responde `403`
     * `feature_not_in_plan`. Un turno ya abierto siempre se termina.
     *
     * POST /v1/pos/sessions
     *
     * @param array{
     *     issuer?: string,
     *     register_id?: string,
     *     opening_cash: float|int,
     *     notes?: string,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'pos_session',
     *     livemode: bool,
     *     issuer: string,
     *     register_id: string|null,
     *     register_name: string,
     *     status: 'open'|'closed',
     *     close_mode: string,
     *     opening_cash: float|int,
     *     expected_cash: float|int|null,
     *     counted_cash: float|int|null,
     *     cash_difference: float|int|null,
     *     ticket_count: int,
     *     gross_sales: float|int,
     *     opened_at: string,
     *     closed_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/punto-de-venta/open-pos-session
     */
    public function openSession(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/pos/sessions', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Registrar un ingreso o retiro de efectivo
     *
     * Un fondo o ingreso (`in`) o un retiro o sangría (`out`) del cajón en un turno abierto.
     * Cuenta en el efectivo esperado del corte.
     *
     * POST /v1/pos/sessions/{id}/cash_movements
     *
     * @param string $id
     * @param array{issuer?: string, kind: 'in'|'out', amount: float|int, reason: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'pos_cash_movement',
     *     livemode: bool,
     *     issuer: string,
     *     session_id: string,
     *     kind: 'in'|'out',
     *     amount: float|int,
     *     reason: string,
     *     created_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/punto-de-venta/create-pos-cash-movement
     */
    public function createCashMovement(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/pos/sessions/' . rawurlencode($id) . '/cash_movements', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Cobrar una venta
     *
     * Cobra una venta en un turno abierto, como en la caja: los precios, promociones, impuestos y
     * descuentos los calcula Fiscalisto con las reglas de la caja, descuenta existencias del
     * almacén del turno y crea su ticket, que el cliente factura en el portal de autofactura o
     * entra en la factura global. Un descuento o precio que la caja pide autorizar con NIP de
     * supervisor solo lo da una llave de un administrador.
     *
     * POST /v1/pos/sessions/{id}/sales
     *
     * @param string $id
     * @param array{
     *     issuer?: string,
     *     items: list<array{product?: string, product_id?: int, description?: string, quantity: float|int, unit_price?: float|int, price_includes_tax?: bool, product_key?: string, unit_key?: string, iva?: '0'|'0.16'|'0.08'|'exento', local_taxes?: list<array{retention: bool, name: string, rate: float|int}>, ieps?: float|int|null, ieps_factor?: 'Tasa'|'Cuota', discount_pct?: float|int, discount_amount?: float|int, variant_id?: string, modifier_option_ids?: list<string>, note?: string}>,
     *     payments: list<array{method: '28'|'01'|'03'|'04'|'08'|'store_credit'|'credit', amount: float|int, reference?: string, store_credit_code?: string, card_last4?: string, auth_code?: string}>,
     *     global_discount?: array{kind: 'percent'|'amount', value: float|int},
     *     customer_tax_id?: string,
     *     customer_name?: string,
     *     customer_email?: string,
     *     tip?: float|int,
     *     coupon_code?: string,
     *     loyalty_account_id?: string,
     *     loyalty_redeem_points?: int,
     *     sold_at?: string,
     *     receipt_email?: string,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'pos_sale',
     *     livemode: bool,
     *     issuer: string,
     *     ticket: string,
     *     session_id: string,
     *     register_id: string|null,
     *     folio: string,
     *     code: string,
     *     sold_at: string,
     *     customer_tax_id: string|null,
     *     customer_name: string|null,
     *     customer_email: string|null,
     *     lines: list<array{line_index: int, product: string|null, product_id: int|null, description: string, product_key: string, unit_key: string, quantity: float|int, unit_price: float|int, discount: float|int, subtotal: float|int, iva: float|int, ieps: float|int, total: float|int}>,
     *     subtotal: float|int,
     *     discount_total: float|int,
     *     ieps_total: float|int,
     *     iva_total: float|int,
     *     local_tax_total: float|int,
     *     total: float|int,
     *     tip: float|int,
     *     payments: list<array{method: string, amount: float|int, tendered: float|int, change: float|int, reference: string|null}>,
     *     amount_tendered: float|int,
     *     change: float|int,
     *     self_invoice_url: string|null,
     *     receipt_emailed_to: string|null,
     *     receipt_email_error: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/punto-de-venta/create-pos-sale
     */
    public function createSale(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/pos/sessions/' . rawurlencode($id) . '/sales', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Registrar una devolución
     *
     * Devuelve renglones de una venta en un turno abierto y reembolsa, como «Devolución» en la
     * caja: nunca más de lo que se pagó de esa forma. Si la venta ya se facturó, timbra la nota de
     * crédito, y para eso la persona de la llave necesita el permiso de timbrar.
     *
     * POST /v1/pos/sessions/{id}/returns
     *
     * @param string $id
     * @param array{
     *     issuer?: string,
     *     ticket_id: string,
     *     items: list<array{line_index: int, quantity: float|int, disposition: 'restock'|'merma'}>,
     *     refund_method: '28'|'01'|'03'|'04'|'store_credit'|'credit'|'exchange',
     *     reason: string,
     *     credit_note?: bool,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'pos_return',
     *     livemode: bool,
     *     issuer: string,
     *     session_id: string,
     *     ticket_id: string,
     *     items: list<array{line_index: int, product: string|null, product_id: int|null, description: string, quantity: float|int, refund_total: float|int, disposition: 'restock'|'merma'}>,
     *     refund_method: string,
     *     refund_amount: float|int,
     *     store_credit_code: string|null,
     *     credit_note_uuid: string|null,
     *     reason: string,
     *     created_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/punto-de-venta/create-pos-return
     */
    public function createReturn(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/pos/sessions/' . rawurlencode($id) . '/returns', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Cerrar un turno (corte de caja)
     *
     * Cierra el turno con el efectivo contado y guarda su Corte Z. El corte y el Historial de
     * cortes muestran quién lo cerró, marcado «vía API». Con corte ciego, quien no es supervisor
     * no ve el efectivo esperado ni la diferencia. Avisa con el webhook pos.shift_closed.
     *
     * POST /v1/pos/sessions/{id}/close
     *
     * @param string $id
     * @param array{
     *     issuer?: string,
     *     counted_cash: float|int,
     *     denominations?: array<string, mixed>,
     *     variance_reason?: string,
     *     notes?: string,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'pos_session',
     *     livemode: bool,
     *     issuer: string,
     *     register_id: string|null,
     *     register_name: string,
     *     status: 'open'|'closed',
     *     close_mode: string,
     *     opening_cash: float|int,
     *     expected_cash: float|int|null,
     *     counted_cash: float|int|null,
     *     cash_difference: float|int|null,
     *     ticket_count: int,
     *     gross_sales: float|int,
     *     opened_at: string,
     *     closed_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/punto-de-venta/close-pos-session
     */
    public function closeSession(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/pos/sessions/' . rawurlencode($id) . '/close', ['body' => $params, 'idempotent' => true], $options);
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
