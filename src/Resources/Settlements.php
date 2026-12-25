<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Conciliación bancaria: $fiscalisto->settlements.
 */
final class Settlements
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Mandar una liquidación
     *
     * Lo que explica un depósito de una plataforma, un procesador de pagos o una terminal: sus
     * ventas, comisiones, envíos, devoluciones e impuestos retenidos, cada importe con su signo.
     * opening_balance más la suma de las operaciones, menos payout y closing_balance, debe dar
     * cero; si no, difference dice cuánto falta y no se puede registrar. Lo que ya mandó con el
     * mismo reference no se repite, y una operación que cambió de importe se queda como estaba y
     * sale en warnings.
     *
     * POST /v1/settlements
     *
     * @param array{
     *     issuer?: string,
     *     origin: 'stripe'|'mercado_pago'|'clip'|'card_terminal'|'mercado_libre'|'amazon'|'tiktok_shop'|'uber_eats'|'rappi'|'didi'|'other',
     *     account?: string,
     *     reference: string,
     *     date: string,
     *     payout: float|int,
     *     currency?: string,
     *     opening_balance?: float|int,
     *     closing_balance?: float|int,
     *     operations: list<array{type: 'sale'|'refund'|'chargeback'|'fee'|'fee_tax'|'shipping'|'isr_withheld'|'iva_withheld'|'reserve'|'adjustment'|'unclassified', amount: float|int, description?: string, date?: string, operation_id?: string, order_id?: string}>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'settlement_import',
     *     livemode: bool,
     *     issuer: string,
     *     added: int,
     *     duplicates: int,
     *     warnings: list<string>,
     *     settlement: array{id: string, livemode: bool, object: 'settlement', issuer: string, origin: 'stripe'|'mercado_pago'|'clip'|'card_terminal'|'mercado_libre'|'amazon'|'tiktok_shop'|'uber_eats'|'rappi'|'didi'|'other', account: string|null, reference: string, date: string|null, currency: string, opening_balance: float|int, payout: float|int, closing_balance: float|int, operations_count: int, totals: array<string, mixed>, difference: float|int, status: 'unbalanced'|'awaiting_deposit'|'returned'|'ready_to_post'|'outdated'|'posted'|'reconciled', deposit: array<string, mixed>|null, suggested_deposits: list<array<string, mixed>>|null, sale_invoices: list<array<string, mixed>>, sale_invoices_count: int, fee_invoices: list<array<string, mixed>>, suggested_fee_invoices: list<array<string, mixed>>|null, missing: array<string, mixed>, manual_entry: string|null, proposed_entry: list<array<string, mixed>>, notices: list<string>, created_at: string|null},
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/conciliacion-bancaria/create-settlement
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/settlements', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar liquidaciones
     *
     * Las más recientes primero. suggested_deposits y suggested_fee_invoices solo vienen al pedir
     * una (null aquí).
     *
     * GET /v1/settlements
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     origin?: 'stripe'|'mercado_pago'|'clip'|'card_terminal'|'mercado_libre'|'amazon'|'tiktok_shop'|'uber_eats'|'rappi'|'didi'|'other',
     *     stage?: 'awaiting_deposit'|'unposted'|'posted',
     *     'date[gte]'?: string,
     *     'date[gt]'?: string,
     *     'date[lte]'?: string,
     *     'date[lt]'?: string,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'settlement', issuer: string, origin: 'stripe'|'mercado_pago'|'clip'|'card_terminal'|'mercado_libre'|'amazon'|'tiktok_shop'|'uber_eats'|'rappi'|'didi'|'other', account: string|null, reference: string, date: string|null, currency: string, opening_balance: float|int, payout: float|int, closing_balance: float|int, operations_count: int, totals: array<string, mixed>, difference: float|int, status: 'unbalanced'|'awaiting_deposit'|'returned'|'ready_to_post'|'outdated'|'posted'|'reconciled', deposit: array<string, mixed>|null, suggested_deposits: list<array<string, mixed>>|null, sale_invoices: list<array<string, mixed>>, sale_invoices_count: int, fee_invoices: list<array<string, mixed>>, suggested_fee_invoices: list<array<string, mixed>>|null, missing: array<string, mixed>, manual_entry: string|null, proposed_entry: list<array<string, mixed>>, notices: list<string>, created_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/conciliacion-bancaria/list-settlements
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/settlements', $params, $options);
    }

    /**
     * Ver una liquidación
     *
     * Con su depósito o los que encajan (suggested_deposits), las facturas de sus ventas y de su
     * comisión, lo que falta y la póliza que se registraría.
     *
     * GET /v1/settlements/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'settlement',
     *     issuer: string,
     *     origin: 'stripe'|'mercado_pago'|'clip'|'card_terminal'|'mercado_libre'|'amazon'|'tiktok_shop'|'uber_eats'|'rappi'|'didi'|'other',
     *     account: string|null,
     *     reference: string,
     *     date: string|null,
     *     currency: string,
     *     opening_balance: float|int,
     *     payout: float|int,
     *     closing_balance: float|int,
     *     operations_count: int,
     *     totals: array{sale: float|int, refund: float|int, chargeback: float|int, fee: float|int, fee_tax: float|int, shipping: float|int, isr_withheld: float|int, iva_withheld: float|int, reserve: float|int, adjustment: float|int, unclassified: float|int},
     *     difference: float|int,
     *     status: 'unbalanced'|'awaiting_deposit'|'returned'|'ready_to_post'|'outdated'|'posted'|'reconciled',
     *     deposit: array{bank_transaction: string, date: string, amount: float|int, description: string}|null,
     *     suggested_deposits: list<array{bank_transaction: string, date: string, amount: float|int, description: string, confidence: 'high'|'medium'}>|null,
     *     sale_invoices: list<array{uuid: string, tax_id: string|null, legal_name: string|null, folio: string|null, amount: float|int, covered: float|int, operations: int, unavailable: bool, payment_pending: bool}>,
     *     sale_invoices_count: int,
     *     fee_invoices: list<array{uuid: string, tax_id: string|null, legal_name: string|null, folio: string|null, amount: float|int, covered: float|int, operations: int, unavailable: bool, payment_pending: bool}>,
     *     suggested_fee_invoices: list<array{uuid: string, legal_name: string, folio: string|null, date: string, total: float|int}>|null,
     *     missing: array{sales_without_invoice: float|int, refunds_without_credit_note: float|int, fees_without_invoice: float|int, unclassified: float|int, payment_complements: int, unavailable_invoices: int},
     *     manual_entry: string|null,
     *     proposed_entry: list<array{account: string, account_name: string, debit: float|int, credit: float|int}>,
     *     notices: list<string>,
     *     created_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/conciliacion-bancaria/get-settlement
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/settlements/' . rawurlencode($id), [], $options);
    }

    /**
     * Eliminar una liquidación
     *
     * La borra con sus operaciones, y su depósito vuelve a open. Con póliza contesta
     * settlement_invalid: quítela antes.
     *
     * DELETE /v1/settlements/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, livemode: bool, object: 'settlement', deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/conciliacion-bancaria/delete-settlement
     */
    public function delete(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/settlements/' . rawurlencode($id), [], $options);
    }

    /**
     * Listar las operaciones de una liquidación
     *
     * En el orden en que se mandaron, cada una con la factura que la ampara.
     *
     * GET /v1/settlements/{id}/operations
     *
     * @param string $id
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     type?: 'sale'|'refund'|'chargeback'|'fee'|'fee_tax'|'shipping'|'isr_withheld'|'iva_withheld'|'reserve'|'adjustment'|'unclassified',
     *     without_invoice?: bool,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'settlement_operation', settlement: string, type: 'sale'|'refund'|'chargeback'|'fee'|'fee_tax'|'shipping'|'isr_withheld'|'iva_withheld'|'reserve'|'adjustment'|'unclassified', amount: float|int, description: string, date: string, operation_id: string|null, order_id: string|null, invoice: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/conciliacion-bancaria/list-settlement-operations
     */
    public function operations(string $id, array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/settlements/' . rawurlencode($id) . '/operations', $params, $options);
    }

    /**
     * Ligar el depósito del banco
     *
     * El depósito (btx_…) que esta liquidación explica: del mismo emisor, sin conciliar, en pesos
     * y por el mismo importe. Queda classified como liquidacion. No registra nada.
     *
     * POST /v1/settlements/{id}/deposit
     *
     * @param string $id
     * @param array{bank_transaction: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'settlement',
     *     issuer: string,
     *     origin: 'stripe'|'mercado_pago'|'clip'|'card_terminal'|'mercado_libre'|'amazon'|'tiktok_shop'|'uber_eats'|'rappi'|'didi'|'other',
     *     account: string|null,
     *     reference: string,
     *     date: string|null,
     *     currency: string,
     *     opening_balance: float|int,
     *     payout: float|int,
     *     closing_balance: float|int,
     *     operations_count: int,
     *     totals: array{sale: float|int, refund: float|int, chargeback: float|int, fee: float|int, fee_tax: float|int, shipping: float|int, isr_withheld: float|int, iva_withheld: float|int, reserve: float|int, adjustment: float|int, unclassified: float|int},
     *     difference: float|int,
     *     status: 'unbalanced'|'awaiting_deposit'|'returned'|'ready_to_post'|'outdated'|'posted'|'reconciled',
     *     deposit: array{bank_transaction: string, date: string, amount: float|int, description: string}|null,
     *     suggested_deposits: list<array{bank_transaction: string, date: string, amount: float|int, description: string, confidence: 'high'|'medium'}>|null,
     *     sale_invoices: list<array{uuid: string, tax_id: string|null, legal_name: string|null, folio: string|null, amount: float|int, covered: float|int, operations: int, unavailable: bool, payment_pending: bool}>,
     *     sale_invoices_count: int,
     *     fee_invoices: list<array{uuid: string, tax_id: string|null, legal_name: string|null, folio: string|null, amount: float|int, covered: float|int, operations: int, unavailable: bool, payment_pending: bool}>,
     *     suggested_fee_invoices: list<array{uuid: string, legal_name: string, folio: string|null, date: string, total: float|int}>|null,
     *     missing: array{sales_without_invoice: float|int, refunds_without_credit_note: float|int, fees_without_invoice: float|int, unclassified: float|int, payment_complements: int, unavailable_invoices: int},
     *     manual_entry: string|null,
     *     proposed_entry: list<array{account: string, account_name: string, debit: float|int, credit: float|int}>,
     *     notices: list<string>,
     *     created_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/conciliacion-bancaria/link-settlement-deposit
     */
    public function linkDeposit(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/settlements/' . rawurlencode($id) . '/deposit', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Quitar el depósito
     *
     * El depósito vuelve a open. Con póliza contesta settlement_invalid: quítela antes.
     *
     * DELETE /v1/settlements/{id}/deposit
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'settlement',
     *     issuer: string,
     *     origin: 'stripe'|'mercado_pago'|'clip'|'card_terminal'|'mercado_libre'|'amazon'|'tiktok_shop'|'uber_eats'|'rappi'|'didi'|'other',
     *     account: string|null,
     *     reference: string,
     *     date: string|null,
     *     currency: string,
     *     opening_balance: float|int,
     *     payout: float|int,
     *     closing_balance: float|int,
     *     operations_count: int,
     *     totals: array{sale: float|int, refund: float|int, chargeback: float|int, fee: float|int, fee_tax: float|int, shipping: float|int, isr_withheld: float|int, iva_withheld: float|int, reserve: float|int, adjustment: float|int, unclassified: float|int},
     *     difference: float|int,
     *     status: 'unbalanced'|'awaiting_deposit'|'returned'|'ready_to_post'|'outdated'|'posted'|'reconciled',
     *     deposit: array{bank_transaction: string, date: string, amount: float|int, description: string}|null,
     *     suggested_deposits: list<array{bank_transaction: string, date: string, amount: float|int, description: string, confidence: 'high'|'medium'}>|null,
     *     sale_invoices: list<array{uuid: string, tax_id: string|null, legal_name: string|null, folio: string|null, amount: float|int, covered: float|int, operations: int, unavailable: bool, payment_pending: bool}>,
     *     sale_invoices_count: int,
     *     fee_invoices: list<array{uuid: string, tax_id: string|null, legal_name: string|null, folio: string|null, amount: float|int, covered: float|int, operations: int, unavailable: bool, payment_pending: bool}>,
     *     suggested_fee_invoices: list<array{uuid: string, legal_name: string, folio: string|null, date: string, total: float|int}>|null,
     *     missing: array{sales_without_invoice: float|int, refunds_without_credit_note: float|int, fees_without_invoice: float|int, unclassified: float|int, payment_complements: int, unavailable_invoices: int},
     *     manual_entry: string|null,
     *     proposed_entry: list<array{account: string, account_name: string, debit: float|int, credit: float|int}>,
     *     notices: list<string>,
     *     created_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/conciliacion-bancaria/unlink-settlement-deposit
     */
    public function unlinkDeposit(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/settlements/' . rawurlencode($id) . '/deposit', [], $options);
    }

    /**
     * Ligar una factura a la liquidación
     *
     * Con operation, la factura (o nota de crédito) que ampara esa venta o devolución; sin él, la
     * factura que el origen le dio por su comisión. Una factura global ampara muchas ventas, y
     * ninguna más de su total.
     *
     * POST /v1/settlements/{id}/invoices
     *
     * @param string $id
     * @param array{invoice: string, operation?: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'settlement',
     *     issuer: string,
     *     origin: 'stripe'|'mercado_pago'|'clip'|'card_terminal'|'mercado_libre'|'amazon'|'tiktok_shop'|'uber_eats'|'rappi'|'didi'|'other',
     *     account: string|null,
     *     reference: string,
     *     date: string|null,
     *     currency: string,
     *     opening_balance: float|int,
     *     payout: float|int,
     *     closing_balance: float|int,
     *     operations_count: int,
     *     totals: array{sale: float|int, refund: float|int, chargeback: float|int, fee: float|int, fee_tax: float|int, shipping: float|int, isr_withheld: float|int, iva_withheld: float|int, reserve: float|int, adjustment: float|int, unclassified: float|int},
     *     difference: float|int,
     *     status: 'unbalanced'|'awaiting_deposit'|'returned'|'ready_to_post'|'outdated'|'posted'|'reconciled',
     *     deposit: array{bank_transaction: string, date: string, amount: float|int, description: string}|null,
     *     suggested_deposits: list<array{bank_transaction: string, date: string, amount: float|int, description: string, confidence: 'high'|'medium'}>|null,
     *     sale_invoices: list<array{uuid: string, tax_id: string|null, legal_name: string|null, folio: string|null, amount: float|int, covered: float|int, operations: int, unavailable: bool, payment_pending: bool}>,
     *     sale_invoices_count: int,
     *     fee_invoices: list<array{uuid: string, tax_id: string|null, legal_name: string|null, folio: string|null, amount: float|int, covered: float|int, operations: int, unavailable: bool, payment_pending: bool}>,
     *     suggested_fee_invoices: list<array{uuid: string, legal_name: string, folio: string|null, date: string, total: float|int}>|null,
     *     missing: array{sales_without_invoice: float|int, refunds_without_credit_note: float|int, fees_without_invoice: float|int, unclassified: float|int, payment_complements: int, unavailable_invoices: int},
     *     manual_entry: string|null,
     *     proposed_entry: list<array{account: string, account_name: string, debit: float|int, credit: float|int}>,
     *     notices: list<string>,
     *     created_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/conciliacion-bancaria/link-settlement-invoice
     */
    public function linkInvoice(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/settlements/' . rawurlencode($id) . '/invoices', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Quitar una factura de la liquidación
     *
     * Sin operation, quita la factura de la comisión; con él, la de esa venta o devolución. La
     * factura no cambia.
     *
     * DELETE /v1/settlements/{id}/invoices/{uuid}
     *
     * @param string $id
     * @param string $uuid
     * @param array{operation?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'settlement',
     *     issuer: string,
     *     origin: 'stripe'|'mercado_pago'|'clip'|'card_terminal'|'mercado_libre'|'amazon'|'tiktok_shop'|'uber_eats'|'rappi'|'didi'|'other',
     *     account: string|null,
     *     reference: string,
     *     date: string|null,
     *     currency: string,
     *     opening_balance: float|int,
     *     payout: float|int,
     *     closing_balance: float|int,
     *     operations_count: int,
     *     totals: array{sale: float|int, refund: float|int, chargeback: float|int, fee: float|int, fee_tax: float|int, shipping: float|int, isr_withheld: float|int, iva_withheld: float|int, reserve: float|int, adjustment: float|int, unclassified: float|int},
     *     difference: float|int,
     *     status: 'unbalanced'|'awaiting_deposit'|'returned'|'ready_to_post'|'outdated'|'posted'|'reconciled',
     *     deposit: array{bank_transaction: string, date: string, amount: float|int, description: string}|null,
     *     suggested_deposits: list<array{bank_transaction: string, date: string, amount: float|int, description: string, confidence: 'high'|'medium'}>|null,
     *     sale_invoices: list<array{uuid: string, tax_id: string|null, legal_name: string|null, folio: string|null, amount: float|int, covered: float|int, operations: int, unavailable: bool, payment_pending: bool}>,
     *     sale_invoices_count: int,
     *     fee_invoices: list<array{uuid: string, tax_id: string|null, legal_name: string|null, folio: string|null, amount: float|int, covered: float|int, operations: int, unavailable: bool, payment_pending: bool}>,
     *     suggested_fee_invoices: list<array{uuid: string, legal_name: string, folio: string|null, date: string, total: float|int}>|null,
     *     missing: array{sales_without_invoice: float|int, refunds_without_credit_note: float|int, fees_without_invoice: float|int, unclassified: float|int, payment_complements: int, unavailable_invoices: int},
     *     manual_entry: string|null,
     *     proposed_entry: list<array{account: string, account_name: string, debit: float|int, credit: float|int}>,
     *     notices: list<string>,
     *     created_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/conciliacion-bancaria/unlink-settlement-invoice
     */
    public function unlinkInvoice(string $id, string $uuid, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/settlements/' . rawurlencode($id) . '/invoices/' . rawurlencode($uuid), ['query' => $params], $options);
    }

    /**
     * Registrar la póliza de una liquidación
     *
     * Registra la póliza de proposed_entry con la fecha del depósito. Las ventas y la comisión ya
     * están en la contabilidad por sus CFDI: la póliza pasa el neto a la cuenta de banco y los
     * impuestos retenidos a su cuenta. Repetirla no crea otra. En un mes cerrado contesta
     * period_closed.
     *
     * POST /v1/settlements/{id}/post
     *
     * @param string $id
     * @param array{rebuild?: bool} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'settlement',
     *     issuer: string,
     *     origin: 'stripe'|'mercado_pago'|'clip'|'card_terminal'|'mercado_libre'|'amazon'|'tiktok_shop'|'uber_eats'|'rappi'|'didi'|'other',
     *     account: string|null,
     *     reference: string,
     *     date: string|null,
     *     currency: string,
     *     opening_balance: float|int,
     *     payout: float|int,
     *     closing_balance: float|int,
     *     operations_count: int,
     *     totals: array{sale: float|int, refund: float|int, chargeback: float|int, fee: float|int, fee_tax: float|int, shipping: float|int, isr_withheld: float|int, iva_withheld: float|int, reserve: float|int, adjustment: float|int, unclassified: float|int},
     *     difference: float|int,
     *     status: 'unbalanced'|'awaiting_deposit'|'returned'|'ready_to_post'|'outdated'|'posted'|'reconciled',
     *     deposit: array{bank_transaction: string, date: string, amount: float|int, description: string}|null,
     *     suggested_deposits: list<array{bank_transaction: string, date: string, amount: float|int, description: string, confidence: 'high'|'medium'}>|null,
     *     sale_invoices: list<array{uuid: string, tax_id: string|null, legal_name: string|null, folio: string|null, amount: float|int, covered: float|int, operations: int, unavailable: bool, payment_pending: bool}>,
     *     sale_invoices_count: int,
     *     fee_invoices: list<array{uuid: string, tax_id: string|null, legal_name: string|null, folio: string|null, amount: float|int, covered: float|int, operations: int, unavailable: bool, payment_pending: bool}>,
     *     suggested_fee_invoices: list<array{uuid: string, legal_name: string, folio: string|null, date: string, total: float|int}>|null,
     *     missing: array{sales_without_invoice: float|int, refunds_without_credit_note: float|int, fees_without_invoice: float|int, unclassified: float|int, payment_complements: int, unavailable_invoices: int},
     *     manual_entry: string|null,
     *     proposed_entry: list<array{account: string, account_name: string, debit: float|int, credit: float|int}>,
     *     notices: list<string>,
     *     created_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/conciliacion-bancaria/post-settlement
     */
    public function post(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/settlements/' . rawurlencode($id) . '/post', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Quitar la póliza de una liquidación
     *
     * La póliza sale de la contabilidad; el depósito y las facturas siguen ligados.
     *
     * DELETE /v1/settlements/{id}/post
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'settlement',
     *     issuer: string,
     *     origin: 'stripe'|'mercado_pago'|'clip'|'card_terminal'|'mercado_libre'|'amazon'|'tiktok_shop'|'uber_eats'|'rappi'|'didi'|'other',
     *     account: string|null,
     *     reference: string,
     *     date: string|null,
     *     currency: string,
     *     opening_balance: float|int,
     *     payout: float|int,
     *     closing_balance: float|int,
     *     operations_count: int,
     *     totals: array{sale: float|int, refund: float|int, chargeback: float|int, fee: float|int, fee_tax: float|int, shipping: float|int, isr_withheld: float|int, iva_withheld: float|int, reserve: float|int, adjustment: float|int, unclassified: float|int},
     *     difference: float|int,
     *     status: 'unbalanced'|'awaiting_deposit'|'returned'|'ready_to_post'|'outdated'|'posted'|'reconciled',
     *     deposit: array{bank_transaction: string, date: string, amount: float|int, description: string}|null,
     *     suggested_deposits: list<array{bank_transaction: string, date: string, amount: float|int, description: string, confidence: 'high'|'medium'}>|null,
     *     sale_invoices: list<array{uuid: string, tax_id: string|null, legal_name: string|null, folio: string|null, amount: float|int, covered: float|int, operations: int, unavailable: bool, payment_pending: bool}>,
     *     sale_invoices_count: int,
     *     fee_invoices: list<array{uuid: string, tax_id: string|null, legal_name: string|null, folio: string|null, amount: float|int, covered: float|int, operations: int, unavailable: bool, payment_pending: bool}>,
     *     suggested_fee_invoices: list<array{uuid: string, legal_name: string, folio: string|null, date: string, total: float|int}>|null,
     *     missing: array{sales_without_invoice: float|int, refunds_without_credit_note: float|int, fees_without_invoice: float|int, unclassified: float|int, payment_complements: int, unavailable_invoices: int},
     *     manual_entry: string|null,
     *     proposed_entry: list<array{account: string, account_name: string, debit: float|int, credit: float|int}>,
     *     notices: list<string>,
     *     created_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/conciliacion-bancaria/unpost-settlement
     */
    public function unpost(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/settlements/' . rawurlencode($id) . '/post', [], $options);
    }

    /**
     * Listar las conexiones automáticas de liquidaciones
     *
     * Las cuentas de Stripe y Mercado Pago que el emisor ya conectó en Cobros en línea, y si sus
     * depósitos llegan solos. Con skipped_deposits, los que no se pudieron traer y por qué.
     *
     * GET /v1/settlement_connections
     *
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{object: 'settlement_connection', livemode: bool, issuer: string, origin: 'stripe'|'mercado_pago', connected: bool, account: string|null, enabled: bool, since: string|null, last_read_at: string|null, preparing: bool, problem: array<string, mixed>|null, skipped_deposits: list<array<string, mixed>>}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/conciliacion-bancaria/list-settlement-connections
     */
    public function connections(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/settlement_connections', ['query' => $params], $options);
    }

    /**
     * Encender una conexión automática
     *
     * Desde since, cada depósito de la cuenta llega como liquidación con sus ventas, comisiones e
     * impuestos. Fiscalisto solo lee: no confirma depósitos ni registra pólizas. Sin una cuenta
     * conectada contesta settlement_invalid. Repetirla con otro since vuelve a leer desde ese día
     * sin duplicar.
     *
     * POST /v1/settlement_connections/{origin}
     *
     * @param string $origin
     * @param array{issuer?: string, since: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'settlement_connection',
     *     livemode: bool,
     *     issuer: string,
     *     origin: 'stripe'|'mercado_pago',
     *     connected: bool,
     *     account: string|null,
     *     enabled: bool,
     *     since: string|null,
     *     last_read_at: string|null,
     *     preparing: bool,
     *     problem: array{code: 'reconnect'|'account_changed'|'report_columns'|'origin_unavailable', message: string}|null,
     *     skipped_deposits: list<array{reference: string, date: string, amount: float|int, currency: string, reason: 'manual_payout'|'unbalanced'|'currency'|'too_large'}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/conciliacion-bancaria/enable-settlement-connection
     */
    public function enableConnection(string $origin, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/settlement_connections/' . rawurlencode($origin), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Apagar una conexión automática
     *
     * Las liquidaciones que ya trajo se quedan.
     *
     * DELETE /v1/settlement_connections/{origin}
     *
     * @param string $origin
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'settlement_connection',
     *     livemode: bool,
     *     issuer: string,
     *     origin: 'stripe'|'mercado_pago',
     *     connected: bool,
     *     account: string|null,
     *     enabled: bool,
     *     since: string|null,
     *     last_read_at: string|null,
     *     preparing: bool,
     *     problem: array{code: 'reconnect'|'account_changed'|'report_columns'|'origin_unavailable', message: string}|null,
     *     skipped_deposits: list<array{reference: string, date: string, amount: float|int, currency: string, reason: 'manual_payout'|'unbalanced'|'currency'|'too_large'}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/conciliacion-bancaria/disable-settlement-connection
     */
    public function disableConnection(string $origin, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/settlement_connections/' . rawurlencode($origin), ['query' => $params], $options);
    }

    /**
     * Traer los depósitos ahora
     *
     * Lee la cuenta en ese momento, hasta 20 segundos; lo que falte sigue solo. Mercado Pago tarda
     * unos minutos en preparar su reporte: mientras, preparing es true. Si ya se está leyendo
     * contesta settlement_invalid.
     *
     * POST /v1/settlement_connections/{origin}/run
     *
     * @param string $origin
     * @param array{issuer?: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'settlement_connection',
     *     livemode: bool,
     *     issuer: string,
     *     origin: 'stripe'|'mercado_pago',
     *     connected: bool,
     *     account: string|null,
     *     enabled: bool,
     *     since: string|null,
     *     last_read_at: string|null,
     *     preparing: bool,
     *     problem: array{code: 'reconnect'|'account_changed'|'report_columns'|'origin_unavailable', message: string}|null,
     *     skipped_deposits: list<array{reference: string, date: string, amount: float|int, currency: string, reason: 'manual_payout'|'unbalanced'|'currency'|'too_large'}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/conciliacion-bancaria/run-settlement-connection
     */
    public function runConnection(string $origin, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/settlement_connections/' . rawurlencode($origin) . '/run', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Ver los impuestos retenidos por plataformas
     *
     * Mes por mes, el ISR y el IVA que dicen las liquidaciones contra las constancias de
     * retenciones que recibió (clave 26). En la declaración se acredita lo que dice la constancia.
     *
     * GET /v1/settlement_withholdings
     *
     * @param array{issuer?: string, year: int} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'settlement_withholdings',
     *     livemode: bool,
     *     issuer: string,
     *     year: int,
     *     months: list<array{month: string, reported: array<string, mixed>, certified: array<string, mixed>, certificates: int, status: 'matched'|'missing'|'different'}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/conciliacion-bancaria/get-settlement-withholdings
     */
    public function withholdings(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/settlement_withholdings', ['query' => $params], $options);
    }
}
