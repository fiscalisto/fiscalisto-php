<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Cumplimiento SAT: $fiscalisto->materialityDossiers.
 */
final class MaterialityDossiers
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Armar el expediente de materialidad
     *
     * Como «Armar expediente» en Materialidad: arma en segundo plano un ZIP con el PDF y XML de
     * las facturas que el proveedor le hizo al emisor en un periodo, toda su evidencia y
     * Expediente.pdf, con lo que prueba cada factura y la huella SHA-256 de cada archivo. Contesta
     * una exportación (xpt_…): consulte GET /v1/exports/{id} hasta que status sea completed y
     * descárguela con /download. No usa timbres.
     *
     * POST /v1/materiality_dossiers
     *
     * @param array{issuer?: string, supplier_tax_id: string, from: string, to: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'export',
     *     livemode: bool,
     *     issuer: string,
     *     format: 'zip'|'xlsx',
     *     files: 'xml'|'pdf'|'xml_and_pdf'|null,
     *     direction: 'issued'|'received',
     *     from: string|null,
     *     to: string|null,
     *     materiality_supplier: string|null,
     *     type: 'I'|'E'|'P'|'T'|'N'|null,
     *     status: 'processing'|'completed'|'failed'|'expired',
     *     invoice_count: float|int,
     *     size_bytes: float|int|null,
     *     error: string|null,
     *     created_at: string|null,
     *     completed_at: string|null,
     *     expires_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/create-materiality-dossier
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/materiality_dossiers', ['body' => $params, 'idempotent' => true], $options);
    }
}
