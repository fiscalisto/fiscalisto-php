<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Portal de proveedores: $fiscalisto->portalSuppliers.
 */
final class PortalSuppliers
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Ver lo que subió un proveedor
     *
     * Los requisitos del alta que le aplican al proveedor y lo que subió de cada uno, con su
     * revisión.
     *
     * GET /v1/portal_suppliers/{id}/requirements
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{object: 'portal_supplier_requirement', requirement: array<string, mixed>, status: 'missing'|'pending'|'rejected'|'approved'|'expiring'|'expired', value: string|null, file_name: string|null, problem: string|null, issued_on: string|null, expires_on: string|null, note: string|null, submitted_at: string|null, reviewed_at: string|null, revision: string|null}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/list-portal-supplier-requirements
     */
    public function listRequirements(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/portal_suppliers/' . rawurlencode($id) . '/requirements', [], $options);
    }

    /**
     * Aprobar lo que subió un proveedor
     *
     * Aprueba lo que subió para ese requisito (srq_…). Con revision (el de lo que revisó) solo se
     * aprueba ese archivo: si el proveedor subió otro después, contesta 409
     * supplier_requirement_changed. Pide que quien creó la llave pueda revisar proveedores
     * (proveedores:revisar). Contesta sus requisitos.
     *
     * POST /v1/portal_suppliers/{id}/requirements/{requirement}/approve
     *
     * @param string $id
     * @param string $requirement
     * @param array{note?: string|null, revision?: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{object: 'portal_supplier_requirement', requirement: array<string, mixed>, status: 'missing'|'pending'|'rejected'|'approved'|'expiring'|'expired', value: string|null, file_name: string|null, problem: string|null, issued_on: string|null, expires_on: string|null, note: string|null, submitted_at: string|null, reviewed_at: string|null, revision: string|null}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/approve-portal-supplier-requirement
     */
    public function approveRequirement(string $id, string $requirement, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/portal_suppliers/' . rawurlencode($id) . '/requirements/' . rawurlencode($requirement) . '/approve', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Rechazar lo que subió un proveedor
     *
     * Lo rechaza con su motivo (note): al proveedor le llega por correo para subirlo de nuevo. Con
     * revision solo se rechaza el archivo que revisó (si cambió, 409
     * supplier_requirement_changed). En pruebas el correo solo va a la gente de su Cuenta API.
     * Contesta sus requisitos.
     *
     * POST /v1/portal_suppliers/{id}/requirements/{requirement}/reject
     *
     * @param string $id
     * @param string $requirement
     * @param array{note?: string|null, revision?: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{object: 'portal_supplier_requirement', requirement: array<string, mixed>, status: 'missing'|'pending'|'rejected'|'approved'|'expiring'|'expired', value: string|null, file_name: string|null, problem: string|null, issued_on: string|null, expires_on: string|null, note: string|null, submitted_at: string|null, reviewed_at: string|null, revision: string|null}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/reject-portal-supplier-requirement
     */
    public function rejectRequirement(string $id, string $requirement, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/portal_suppliers/' . rawurlencode($id) . '/requirements/' . rawurlencode($requirement) . '/reject', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar proveedores del portal
     *
     * Los proveedores invitados o registrados en el Portal de proveedores del emisor, los más
     * recientes primero: su alta, sus documentos, la cuenta a la que se le paga y su calificación.
     *
     * GET /v1/portal_suppliers
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     status?: 'invited'|'onboarding'|'in_review'|'approved'|'rejected'|'suspended',
     *     tax_id?: string,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'portal_supplier', issuer: string, tax_id: string, name: string|null, emails: list<string>, phone: string|null, status: 'invited'|'onboarding'|'in_review'|'approved'|'rejected'|'suspended', repse: bool, documents: array<string, mixed>, bank_account: array<string, mixed>|null, score: array<string, mixed>, last_seen_at: string|null, created_at: string|null, updated_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/list-portal-suppliers
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/portal_suppliers', $params, $options);
    }

    /**
     * Invitar un proveedor al portal
     *
     * Como «Invitar proveedores» en la app: lo da de alta en el portal del emisor y, con send (por
     * omisión), le manda la invitación a sus correos para que suba sus documentos y su cuenta. Uno
     * que ya estaba contesta ese mismo proveedor (y le vuelve a mandar la invitación con send).
     *
     * POST /v1/portal_suppliers
     *
     * @param array{
     *     issuer?: string,
     *     tax_id: string,
     *     name?: string|null,
     *     emails?: list<string>,
     *     repse?: bool,
     *     send?: bool,
     *     message?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'portal_supplier',
     *     issuer: string,
     *     tax_id: string,
     *     name: string|null,
     *     emails: list<string>,
     *     phone: string|null,
     *     status: 'invited'|'onboarding'|'in_review'|'approved'|'rejected'|'suspended',
     *     repse: bool,
     *     documents: array{complete: bool, missing: int, pending: int, expired: int, expiring: int, revision: string|null},
     *     bank_account: array{clabe: string, bank: string|null, holder: string|null, status: 'pending'|'approved'|'rejected', previous_clabe: string|null}|null,
     *     score: array{value: int|null, level: 'excellent'|'good'|'fair'|'poor'|null, parts: list<array<string, mixed>>},
     *     last_seen_at: string|null,
     *     created_at: string|null,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/invite-portal-supplier
     */
    public function invite(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/portal_suppliers', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Ver un proveedor del portal
     *
     * Su alta, sus documentos, su cuenta bancaria y su calificación por partes.
     *
     * GET /v1/portal_suppliers/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'portal_supplier',
     *     issuer: string,
     *     tax_id: string,
     *     name: string|null,
     *     emails: list<string>,
     *     phone: string|null,
     *     status: 'invited'|'onboarding'|'in_review'|'approved'|'rejected'|'suspended',
     *     repse: bool,
     *     documents: array{complete: bool, missing: int, pending: int, expired: int, expiring: int, revision: string|null},
     *     bank_account: array{clabe: string, bank: string|null, holder: string|null, status: 'pending'|'approved'|'rejected', previous_clabe: string|null}|null,
     *     score: array{value: int|null, level: 'excellent'|'good'|'fair'|'poor'|null, parts: list<array<string, mixed>>},
     *     last_seen_at: string|null,
     *     created_at: string|null,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/get-portal-supplier
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/portal_suppliers/' . rawurlencode($id), [], $options);
    }

    /**
     * Aprobar, rechazar o suspender un proveedor
     *
     * Su alta, como en la app: approve la aprueba si ya tiene todos sus documentos (un alta
     * incompleta solo la aprueba en la app quien configura el portal) y aprueba los que esperan
     * revisión; con revision (su documents.revision, de lo que revisó) solo si el proveedor no
     * subió otro archivo después: si lo hizo, contesta 409 supplier_requirement_changed. reject y
     * suspend piden el motivo, que el proveedor ve; reactivate lo vuelve a activar. Llega
     * portal_supplier.approved al aprobarlo.
     *
     * POST /v1/portal_suppliers/{id}/decision
     *
     * @param string $id
     * @param array{
     *     decision: 'approve'|'reject'|'suspend'|'reactivate',
     *     note?: string|null,
     *     revision?: string,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'portal_supplier',
     *     issuer: string,
     *     tax_id: string,
     *     name: string|null,
     *     emails: list<string>,
     *     phone: string|null,
     *     status: 'invited'|'onboarding'|'in_review'|'approved'|'rejected'|'suspended',
     *     repse: bool,
     *     documents: array{complete: bool, missing: int, pending: int, expired: int, expiring: int, revision: string|null},
     *     bank_account: array{clabe: string, bank: string|null, holder: string|null, status: 'pending'|'approved'|'rejected', previous_clabe: string|null}|null,
     *     score: array{value: int|null, level: 'excellent'|'good'|'fair'|'poor'|null, parts: list<array<string, mixed>>},
     *     last_seen_at: string|null,
     *     created_at: string|null,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/decide-portal-supplier
     */
    public function decide(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/portal_suppliers/' . rawurlencode($id) . '/decision', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Rechazar la cuenta bancaria nueva de un proveedor
     *
     * No se le paga a la cuenta nueva que dio el proveedor; si tenía una aprobada, se le sigue
     * pagando ahí. Se le avisa por correo. Aprobar una cuenta se hace en la app: deja salir dinero
     * a ella, así que una persona confirma quién es.
     *
     * POST /v1/portal_suppliers/{id}/reject_bank_account
     *
     * @param string $id
     * @param array{clabe: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'portal_supplier',
     *     issuer: string,
     *     tax_id: string,
     *     name: string|null,
     *     emails: list<string>,
     *     phone: string|null,
     *     status: 'invited'|'onboarding'|'in_review'|'approved'|'rejected'|'suspended',
     *     repse: bool,
     *     documents: array{complete: bool, missing: int, pending: int, expired: int, expiring: int, revision: string|null},
     *     bank_account: array{clabe: string, bank: string|null, holder: string|null, status: 'pending'|'approved'|'rejected', previous_clabe: string|null}|null,
     *     score: array{value: int|null, level: 'excellent'|'good'|'fair'|'poor'|null, parts: list<array<string, mixed>>},
     *     last_seen_at: string|null,
     *     created_at: string|null,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/portal-de-proveedores/reject-portal-supplier-bank-account
     */
    public function rejectBankAccount(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/portal_suppliers/' . rawurlencode($id) . '/reject_bank_account', ['body' => $params, 'idempotent' => true], $options);
    }
}
