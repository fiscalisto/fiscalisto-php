<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Descargas del SAT: $fiscalisto->invoiceUploads.
 */
final class InvoiceUploads
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Subir el XML de facturas de otro proveedor
     *
     * Las facturas que el emisor timbró con otro proveedor, o que le hicieron, cuando tiene su XML
     * y no quiere guardar la e.firma para descargarlas del SAT: como Subir XML en la app. Una vez
     * dentro, un anticipo aparece en GET /v1/advances y se aplica con POST
     * /v1/advances/{uuid}/apply. Cada archivo entra como emitido o recibido según el RFC del
     * emisor; el de otro RFC no entra. Se puede repetir: un folio fiscal que ya estaba solo se
     * cuenta. Entran sin verificar (sat_status null) y Fiscalisto consulta cada una en el SAT en
     * segundo plano, normalmente en minutos: la cancelada queda marcada. En pruebas no se le
     * pregunta al SAT y toda factura entra como active. Una llave restringida necesita
     * sat_downloads con write; en un RFC de su empresa, quien creó la llave necesita el permiso
     * sat:descargar. No usa timbres.
     *
     * POST /v1/invoice_uploads
     *
     * @param array{
     *     issuer?: string,
     *     files: list<array{name?: string, xml?: string, content_base64?: string}>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'invoice_upload',
     *     livemode: bool,
     *     issuer: string,
     *     added: int,
     *     already: int,
     *     rejected: int,
     *     files: list<array{name: string|null, status: 'added'|'already'|'rejected', uuid: string|null, document: 'invoice'|'retention'|null, type: 'I'|'E'|'P'|'T'|'N'|null, direction: 'issued'|'received'|null, sat_invoice: string|null, sat_status: 'active'|'canceled'|'not_found'|'data_mismatch'|null, error: array<string, mixed>|null}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/descargas-del-sat/create-invoice-upload
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/invoice_uploads', ['body' => $params, 'idempotent' => true], $options);
    }
}
