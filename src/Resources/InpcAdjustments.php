<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Facturas recurrentes: $fiscalisto->inpcAdjustments.
 */
final class InpcAdjustments
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Listar ajustes por INPC por decidir
     *
     * Los ajustes anuales por INPC que esperan su decisión (también en Pendientes): de cuánto a
     * cuánto sube cada recurrente y cómo se calculó; waiting_for_index si falta el INPC (acéptelo
     * con factor).
     *
     * GET /v1/inpc_adjustments
     *
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{id: string, object: 'inpc_adjustment', livemode: bool, issuer: string, recurring_invoice: string, name: string, status: 'proposed'|'waiting_for_index'|'applied'|'kept', customer: array<string, mixed>, invoice_date: string, old_amount: float|int, new_amount: float|int|null, new_total: float|int|null, percent: float|int|null, factor: float|int|null, base_period: string, latest_period: string|null, headline: string, explanation: list<string>, customer_notice_error: string|null}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas-recurrentes/list-inpc-adjustments
     */
    public function list(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/inpc_adjustments', ['query' => $params], $options);
    }

    /**
     * Aceptar un ajuste por INPC
     *
     * «Aceptar» (el del INPC) o «Cambiar…» (con factor o new_amount). La recurrente se repite con
     * el precio nuevo y, si así está, se le escribe al cliente. En una empresa, lo hace la persona
     * que creó la llave si puede cambiar precios (productos:editar) y, si la recurrente se timbra
     * sola, puede timbrarla sin aprobación.
     *
     * POST /v1/inpc_adjustments/{id}/accept
     *
     * @param string $id
     * @param array{factor?: float|int, new_amount?: float|int} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'inpc_adjustment',
     *     livemode: bool,
     *     issuer: string,
     *     recurring_invoice: string,
     *     name: string,
     *     status: 'proposed'|'waiting_for_index'|'applied'|'kept',
     *     customer: array{tax_id: string, legal_name: string|null},
     *     invoice_date: string,
     *     old_amount: float|int,
     *     new_amount: float|int|null,
     *     new_total: float|int|null,
     *     percent: float|int|null,
     *     factor: float|int|null,
     *     base_period: string,
     *     latest_period: string|null,
     *     headline: string,
     *     explanation: list<string>,
     *     customer_notice_error: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas-recurrentes/accept-inpc-adjustment
     */
    public function accept(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/inpc_adjustments/' . rawurlencode($id) . '/accept', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Mantener el precio
     *
     * «Mantener el precio» este año: no cambia nada y el próximo ajuste parte de este mes.
     *
     * POST /v1/inpc_adjustments/{id}/keep
     *
     * @param string $id
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'inpc_adjustment',
     *     livemode: bool,
     *     issuer: string,
     *     recurring_invoice: string,
     *     name: string,
     *     status: 'proposed'|'waiting_for_index'|'applied'|'kept',
     *     customer: array{tax_id: string, legal_name: string|null},
     *     invoice_date: string,
     *     old_amount: float|int,
     *     new_amount: float|int|null,
     *     new_total: float|int|null,
     *     percent: float|int|null,
     *     factor: float|int|null,
     *     base_period: string,
     *     latest_period: string|null,
     *     headline: string,
     *     explanation: list<string>,
     *     customer_notice_error: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/facturas-recurrentes/keep-inpc-adjustment
     */
    public function keep(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/inpc_adjustments/' . rawurlencode($id) . '/keep', ['idempotent' => true], $options);
    }
}
