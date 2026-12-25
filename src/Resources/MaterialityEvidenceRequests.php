<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Cumplimiento SAT: $fiscalisto->materialityEvidenceRequests.
 */
final class MaterialityEvidenceRequests
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Pedir evidencia a un proveedor
     *
     * Como «Pedir evidencia» en Materialidad: le pide al proveedor la evidencia de una o varias
     * facturas recibidas. La ve en su portal, en cada factura, y le llega por correo; lo que suba
     * queda en la factura y cuenta en GET /v1/materiality_invoices. El proveedor debe estar en el
     * Portal de proveedores. No usa timbres.
     *
     * POST /v1/materiality_evidence_requests
     *
     * @param array{
     *     issuer?: string,
     *     supplier_tax_id: string,
     *     invoices: list<string>,
     *     kinds: list<'contract'|'delivery'|'photo'|'payment'>,
     *     note?: string,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'materiality_evidence_request',
     *     issuer: string,
     *     supplier_tax_id: string,
     *     invoices: list<string>,
     *     kinds: list<'contract'|'delivery'|'photo'|'payment'>,
     *     note: string|null,
     *     emailed: bool,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/create-materiality-evidence-request
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/materiality_evidence_requests', ['body' => $params, 'idempotent' => true], $options);
    }
}
