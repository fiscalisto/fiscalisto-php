<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Facturas: $fiscalisto->pendingItems.
 */
final class PendingItems
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Listar pendientes
     *
     * Como Pendientes en la app: lo que ya pasó y necesita una factura o una decisión, con por qué
     * y cuánto: borradores listos (se timbran con POST /v1/invoices/{id}/stamp), recurrentes que
     * fallaron, cotizaciones aceptadas, facturas globales de tickets, ajustes por INPC, pagos y
     * correcciones que pidieron sus clientes, y clientes que toca facturar. Del RFC del emisor.
     *
     * GET /v1/pending_items
     *
     * @param array{issuer?: string, group?: 'ready'|'ask'|'waiting'|'scheduled'|'suggested'} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{id: string, object: 'pending_item', livemode: bool, issuer: string, kind: 'recurring'|'approved'|'repeat'|'data'|'recurring_error'|'quote'|'portal_payment'|'portal_correction'|'scheduled'|'global'|'inpc'|'advance_note', group: 'ready'|'ask'|'waiting'|'scheduled'|'suggested', label: string, title: string, why: string, amount: float|int|null, currency: string, customer: array<string, mixed>|null, lines: list<array<string, mixed>>, invoice: string|null, recurring_invoice: string|null, quote: string|null, inpc_adjustment: string|null, scheduled_at: string|null, error: string|null, dismissible: bool, dismissed_until?: 'next_month'|'one_week'}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas/list-pending-items
     */
    public function list(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/pending_items', ['query' => $params], $options);
    }

    /**
     * Esconder un pendiente
     *
     * Como «Este mes no» o «Todavía no»: lo esconde hasta el mes que entra o por 7 días, sin
     * cambiar nada más. En una empresa, lo hace la persona que creó la llave si puede hacer
     * borradores (facturar:borradores).
     *
     * POST /v1/pending_items/{id}/dismiss
     *
     * @param string $id
     * @param array{issuer?: string, until: 'next_month'|'one_week'} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'pending_item',
     *     livemode: bool,
     *     issuer: string,
     *     kind: 'recurring'|'approved'|'repeat'|'data'|'recurring_error'|'quote'|'portal_payment'|'portal_correction'|'scheduled'|'global'|'inpc'|'advance_note',
     *     group: 'ready'|'ask'|'waiting'|'scheduled'|'suggested',
     *     label: string,
     *     title: string,
     *     why: string,
     *     amount: float|int|null,
     *     currency: string,
     *     customer: array{tax_id: string|null, legal_name: string|null}|null,
     *     lines: list<array{description: string, product_key: string|null, quantity: float|int, amount: float|int}>,
     *     invoice: string|null,
     *     recurring_invoice: string|null,
     *     quote: string|null,
     *     inpc_adjustment: string|null,
     *     scheduled_at: string|null,
     *     error: string|null,
     *     dismissible: bool,
     *     dismissed_until?: 'next_month'|'one_week',
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas/dismiss-pending-item
     */
    public function dismiss(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/pending_items/' . rawurlencode($id) . '/dismiss', ['body' => $params, 'idempotent' => true], $options);
    }
}
