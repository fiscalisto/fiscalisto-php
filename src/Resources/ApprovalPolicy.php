<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Equipo: $fiscalisto->approvalPolicy.
 */
final class ApprovalPolicy
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Ver las aprobaciones de facturas
     *
     * Como Aprobaciones › Facturas: si las facturas (de más de threshold) y las cancelaciones de
     * quien no puede aprobar esperan a quien sí antes de timbrarse.
     *
     * GET /v1/approval_policy
     *
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'approval_policy',
     *     livemode: bool,
     *     issuer: string,
     *     invoices: bool,
     *     threshold: float|int|null,
     *     cancellations: bool,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/equipo/get-approval-policy
     */
    public function get(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/approval_policy', ['query' => $params], $options);
    }

    /**
     * Cambiar las aprobaciones de facturas
     *
     * Cambia solo lo que manda. Pide que quien creó la llave pueda cambiar los datos de la empresa
     * y aprobar facturas; encenderlas, que el plan tenga Aprobaciones (feature_not_in_plan). Queda
     * en Ajustes › Cambios.
     *
     * POST /v1/approval_policy
     *
     * @param array{
     *     issuer?: string,
     *     invoices?: bool,
     *     threshold?: float|int|null,
     *     cancellations?: bool,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'approval_policy',
     *     livemode: bool,
     *     issuer: string,
     *     invoices: bool,
     *     threshold: float|int|null,
     *     cancellations: bool,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/equipo/update-approval-policy
     */
    public function update(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/approval_policy', ['body' => $params, 'idempotent' => true], $options);
    }
}
