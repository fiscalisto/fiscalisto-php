<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Cumplimiento SAT: $fiscalisto->legalParties.
 */
final class LegalParties
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Agregar una persona al expediente
     *
     * Un socio, beneficiario controlador, administrador o empresa de la cadena, con lo que pide la
     * regla 2.8.1.21 de la RMF 2027. Mande lo que tenga: GET /v1/company_file dice qué falta. Lo
     * que tiene de la empresa va en /v1/share_movements, y quién está detrás de una empresa, en
     * /v1/ownership_links.
     *
     * POST /v1/legal_parties
     *
     * @param array{
     *     issuer?: string,
     *     type?: 'individual'|'company'|'trust',
     *     name: string,
     *     tax_id?: string|null,
     *     alias?: string|null,
     *     birth_date?: string|null,
     *     death_date?: string|null,
     *     sex?: 'female'|'male'|'other'|null,
     *     birth_country?: string|null,
     *     nationalities?: list<string>|null,
     *     curp?: string|null,
     *     tax_residence_country?: string|null,
     *     id_type?: string|null,
     *     id_number?: string|null,
     *     foreign_tax_id?: string|null,
     *     marital_status?: 'single'|'married'|'domestic_partnership'|'divorced'|'widowed'|null,
     *     partner_name?: string|null,
     *     partner_tax_id?: string|null,
     *     property_regime?: 'community_property'|'separate_property'|'other'|null,
     *     email?: string|null,
     *     phone?: string|null,
     *     home_address?: string|null,
     *     tax_address?: string|null,
     *     relationship?: string|null,
     *     share_custody?: string|null,
     *     incorporation_country?: string|null,
     *     representative?: string|null,
     *     chain_end_reason?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'legal_party',
     *     issuer: string,
     *     type: 'individual'|'company'|'trust',
     *     name: string,
     *     tax_id: string|null,
     *     alias: string|null,
     *     birth_date: string|null,
     *     death_date: string|null,
     *     sex: 'female'|'male'|'other'|null,
     *     birth_country: string|null,
     *     nationalities: list<string>|null,
     *     curp: string|null,
     *     tax_residence_country: string|null,
     *     id_type: string|null,
     *     id_number: string|null,
     *     foreign_tax_id: string|null,
     *     marital_status: 'single'|'married'|'domestic_partnership'|'divorced'|'widowed'|null,
     *     partner_name: string|null,
     *     partner_tax_id: string|null,
     *     property_regime: 'community_property'|'separate_property'|'other'|null,
     *     email: string|null,
     *     phone: string|null,
     *     home_address: string|null,
     *     tax_address: string|null,
     *     relationship: string|null,
     *     share_custody: string|null,
     *     incorporation_country: string|null,
     *     representative: string|null,
     *     chain_end_reason: string|null,
     *     created_at: string,
     *     updated_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/create-legal-party
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/legal_parties', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar personas del expediente
     *
     * Socios, beneficiarios controladores, administradores y las empresas o fideicomisos de la
     * cadena. Una página.
     *
     * GET /v1/legal_parties
     *
     * @param array{
     *     issuer?: string,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{id: string, livemode: bool, object: 'legal_party', issuer: string, type: 'individual'|'company'|'trust', name: string, tax_id: string|null, alias: string|null, birth_date: string|null, death_date: string|null, sex: 'female'|'male'|'other'|null, birth_country: string|null, nationalities: list<string>|null, curp: string|null, tax_residence_country: string|null, id_type: string|null, id_number: string|null, foreign_tax_id: string|null, marital_status: 'single'|'married'|'domestic_partnership'|'divorced'|'widowed'|null, partner_name: string|null, partner_tax_id: string|null, property_regime: 'community_property'|'separate_property'|'other'|null, email: string|null, phone: string|null, home_address: string|null, tax_address: string|null, relationship: string|null, share_custody: string|null, incorporation_country: string|null, representative: string|null, chain_end_reason: string|null, created_at: string, updated_at: string}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/list-legal-parties
     */
    public function list(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/legal_parties', ['query' => $params], $options);
    }

    /**
     * Ver una persona del expediente
     *
     * Una persona, empresa o fideicomiso con sus datos.
     *
     * GET /v1/legal_parties/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'legal_party',
     *     issuer: string,
     *     type: 'individual'|'company'|'trust',
     *     name: string,
     *     tax_id: string|null,
     *     alias: string|null,
     *     birth_date: string|null,
     *     death_date: string|null,
     *     sex: 'female'|'male'|'other'|null,
     *     birth_country: string|null,
     *     nationalities: list<string>|null,
     *     curp: string|null,
     *     tax_residence_country: string|null,
     *     id_type: string|null,
     *     id_number: string|null,
     *     foreign_tax_id: string|null,
     *     marital_status: 'single'|'married'|'domestic_partnership'|'divorced'|'widowed'|null,
     *     partner_name: string|null,
     *     partner_tax_id: string|null,
     *     property_regime: 'community_property'|'separate_property'|'other'|null,
     *     email: string|null,
     *     phone: string|null,
     *     home_address: string|null,
     *     tax_address: string|null,
     *     relationship: string|null,
     *     share_custody: string|null,
     *     incorporation_country: string|null,
     *     representative: string|null,
     *     chain_end_reason: string|null,
     *     created_at: string,
     *     updated_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/get-legal-party
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/legal_parties/' . rawurlencode($id), [], $options);
    }

    /**
     * Actualizar una persona del expediente
     *
     * Cambia solo lo que manda; null borra el dato.
     *
     * POST /v1/legal_parties/{id}
     *
     * @param string $id
     * @param array{
     *     name?: string,
     *     tax_id?: string|null,
     *     alias?: string|null,
     *     birth_date?: string|null,
     *     death_date?: string|null,
     *     sex?: 'female'|'male'|'other'|null,
     *     birth_country?: string|null,
     *     nationalities?: list<string>|null,
     *     curp?: string|null,
     *     tax_residence_country?: string|null,
     *     id_type?: string|null,
     *     id_number?: string|null,
     *     foreign_tax_id?: string|null,
     *     marital_status?: 'single'|'married'|'domestic_partnership'|'divorced'|'widowed'|null,
     *     partner_name?: string|null,
     *     partner_tax_id?: string|null,
     *     property_regime?: 'community_property'|'separate_property'|'other'|null,
     *     email?: string|null,
     *     phone?: string|null,
     *     home_address?: string|null,
     *     tax_address?: string|null,
     *     relationship?: string|null,
     *     share_custody?: string|null,
     *     incorporation_country?: string|null,
     *     representative?: string|null,
     *     chain_end_reason?: string|null,
     *     type?: 'individual'|'company'|'trust',
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'legal_party',
     *     issuer: string,
     *     type: 'individual'|'company'|'trust',
     *     name: string,
     *     tax_id: string|null,
     *     alias: string|null,
     *     birth_date: string|null,
     *     death_date: string|null,
     *     sex: 'female'|'male'|'other'|null,
     *     birth_country: string|null,
     *     nationalities: list<string>|null,
     *     curp: string|null,
     *     tax_residence_country: string|null,
     *     id_type: string|null,
     *     id_number: string|null,
     *     foreign_tax_id: string|null,
     *     marital_status: 'single'|'married'|'domestic_partnership'|'divorced'|'widowed'|null,
     *     partner_name: string|null,
     *     partner_tax_id: string|null,
     *     property_regime: 'community_property'|'separate_property'|'other'|null,
     *     email: string|null,
     *     phone: string|null,
     *     home_address: string|null,
     *     tax_address: string|null,
     *     relationship: string|null,
     *     share_custody: string|null,
     *     incorporation_country: string|null,
     *     representative: string|null,
     *     chain_end_reason: string|null,
     *     created_at: string,
     *     updated_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/update-legal-party
     */
    public function update(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/legal_parties/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Quitar una persona del expediente
     *
     * Solo si se agregó por error: una persona con movimientos, participaciones, cargos o
     * préstamos no se puede quitar. Si dejó de ser socia, registre la transmisión.
     *
     * DELETE /v1/legal_parties/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, object: string, deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/delete-legal-party
     */
    public function delete(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/legal_parties/' . rawurlencode($id), [], $options);
    }
}
