<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Portal de proveedores: $fiscalisto->supplierPortalRequirements.
 */
final class SupplierPortalRequirements
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Listar los requisitos del portal
     *
     * Lo que el portal pide a los proveedores: documentos y datos, en su alta y con cada factura.
     *
     * GET /v1/supplier_portal_requirements
     *
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{id: string, livemode: bool, object: 'supplier_portal_requirement', issuer: string, scope: 'onboarding'|'invoice', kind: 'document'|'field', preset: string|null, label: string, help: string|null, field_type: string|null, options: list<string>, validation: array<string, mixed>|null, required: bool, applies_to: 'todos'|'morales'|'fisicas'|'repse', renewal: 'nunca'|'mensual'|'trimestral'|'anual'|'dias', renewal_days: int|null, formats: list<string>}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/list-supplier-portal-requirements
     */
    public function list(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/supplier_portal_requirements', ['query' => $params], $options);
    }

    /**
     * Pedir algo nuevo en el portal
     *
     * Un documento (preset) o un dato (field_type) que se pide en el alta o con cada factura, a
     * quién y cada cuánto vence.
     *
     * POST /v1/supplier_portal_requirements
     *
     * @param array{
     *     issuer?: string,
     *     scope: 'onboarding'|'invoice',
     *     kind: 'document'|'field',
     *     preset?: 'csf'|'opinion_32d'|'opinion_imss'|'opinion_infonavit'|'repse'|'icsoe'|'sisub'|'caratula'|'acta'|'poder'|'ine'|'domicilio'|'contrato'|'evidencia'|'otro'|null,
     *     label?: string|null,
     *     help?: string|null,
     *     field_type?: 'text'|'number'|'date'|'select'|'yesno'|'email'|'phone'|null,
     *     options?: list<string>|null,
     *     validation?: array<string, mixed>|null,
     *     required?: bool,
     *     applies_to?: 'todos'|'morales'|'fisicas'|'repse',
     *     renewal?: 'nunca'|'mensual'|'trimestral'|'anual'|'dias',
     *     renewal_days?: int|null,
     *     formats?: list<'pdf'|'imagen'|'word'|'excel'|'xml'|'zip'>|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'supplier_portal_requirement',
     *     issuer: string,
     *     scope: 'onboarding'|'invoice',
     *     kind: 'document'|'field',
     *     preset: string|null,
     *     label: string,
     *     help: string|null,
     *     field_type: string|null,
     *     options: list<string>,
     *     validation: array<string, mixed>|null,
     *     required: bool,
     *     applies_to: 'todos'|'morales'|'fisicas'|'repse',
     *     renewal: 'nunca'|'mensual'|'trimestral'|'anual'|'dias',
     *     renewal_days: int|null,
     *     formats: list<string>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/create-supplier-portal-requirement
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/supplier_portal_requirements', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Cambiar un requisito del portal
     *
     * Lo que mande cambia; lo demás se queda.
     *
     * POST /v1/supplier_portal_requirements/{id}
     *
     * @param string $id
     * @param array{
     *     preset?: 'csf'|'opinion_32d'|'opinion_imss'|'opinion_infonavit'|'repse'|'icsoe'|'sisub'|'caratula'|'acta'|'poder'|'ine'|'domicilio'|'contrato'|'evidencia'|'otro'|null,
     *     label?: string|null,
     *     help?: string|null,
     *     field_type?: 'text'|'number'|'date'|'select'|'yesno'|'email'|'phone'|null,
     *     options?: list<string>|null,
     *     validation?: array<string, mixed>|null,
     *     required?: bool,
     *     applies_to?: 'todos'|'morales'|'fisicas'|'repse',
     *     renewal?: 'nunca'|'mensual'|'trimestral'|'anual'|'dias',
     *     renewal_days?: int|null,
     *     formats?: list<'pdf'|'imagen'|'word'|'excel'|'xml'|'zip'>|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'supplier_portal_requirement',
     *     issuer: string,
     *     scope: 'onboarding'|'invoice',
     *     kind: 'document'|'field',
     *     preset: string|null,
     *     label: string,
     *     help: string|null,
     *     field_type: string|null,
     *     options: list<string>,
     *     validation: array<string, mixed>|null,
     *     required: bool,
     *     applies_to: 'todos'|'morales'|'fisicas'|'repse',
     *     renewal: 'nunca'|'mensual'|'trimestral'|'anual'|'dias',
     *     renewal_days: int|null,
     *     formats: list<string>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/update-supplier-portal-requirement
     */
    public function update(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/supplier_portal_requirements/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Dejar de pedir un requisito
     *
     * Deja de pedirse a todos los proveedores; lo que ya subieron se queda.
     *
     * DELETE /v1/supplier_portal_requirements/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, object: string, deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/delete-supplier-portal-requirement
     */
    public function delete(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/supplier_portal_requirements/' . rawurlencode($id), [], $options);
    }
}
