<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Nómina: $fiscalisto->idseLotes.
 */
final class IdseLotes
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Listar lotes del IDSE
     *
     * Todos los lotes registrados en el IDSE del emisor —tanto los enviados por Fiscalisto como
     * los subidos directo en el portal del IMSS—, con sus totales y resultado por movimiento.
     *
     * GET /v1/idse_lotes
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     state?: 'sent'|'processed',
     *     lote?: string,
     *     employer_registration?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, object: 'idse_lote', livemode: bool, issuer: string, employer_registration: string, lote: string, source: 'fiscalisto'|'portal', submission: string|null, state: 'sent'|'processed', received_at: string|null, applied_at: string|null, total: int|null, accepted: int|null, rejected: int|null, constancia_pdf: bool, constancia_csv: bool, rows: list<array<string, mixed>>}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/list-idse-lotes
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/idse_lotes', $params, $options);
    }

    /**
     * Ver un lote del IDSE
     *
     * Un lote del IDSE con el resultado renglón por renglón (aceptado o rechazado con código y
     * motivo del IMSS) y disponibilidad de sus constancias PDF y CSV.
     *
     * GET /v1/idse_lotes/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'idse_lote',
     *     livemode: bool,
     *     issuer: string,
     *     employer_registration: string,
     *     lote: string,
     *     source: 'fiscalisto'|'portal',
     *     submission: string|null,
     *     state: 'sent'|'processed',
     *     received_at: string|null,
     *     applied_at: string|null,
     *     total: int|null,
     *     accepted: int|null,
     *     rejected: int|null,
     *     constancia_pdf: bool,
     *     constancia_csv: bool,
     *     rows: list<array{nss: string, name: string, curp: string|null, kind_code: string, date: string|null, integrated_daily_salary: float|int|null, status: 'accepted'|'rejected', error_code: string|null, error_message: string|null, movement_id: string|null}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/get-idse-lote
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/idse_lotes/' . rawurlencode($id), [], $options);
    }

    /**
     * Descargar constancia PDF de un lote
     *
     * La constancia de presentación en PDF entregada por el IMSS cuando procesa el lote.
     *
     * GET /v1/idse_lotes/{id}/pdf
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return string Los bytes del PDF.
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/get-idse-lote-pdf
     */
    public function pdf(string $id, array $options = []): string
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/idse_lotes/' . rawurlencode($id) . '/pdf', ['as' => 'bytes'], $options);
    }

    /**
     * Descargar constancia CSV de un lote
     *
     * La constancia de presentación en CSV entregada por el IMSS cuando procesa el lote.
     *
     * GET /v1/idse_lotes/{id}/csv
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return string El XML.
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/get-idse-lote-csv
     */
    public function csv(string $id, array $options = []): string
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/idse_lotes/' . rawurlencode($id) . '/csv', ['as' => 'text'], $options);
    }
}
