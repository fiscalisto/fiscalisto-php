<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Cumplimiento SAT: $fiscalisto->companyFile.
 */
final class CompanyFile
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Ver el expediente de la empresa
     *
     * Como Expediente de la empresa: los datos de la sociedad, sus socios y capital social,
     * quiénes son sus beneficiarios controladores hoy y por qué (CFF 32-B Ter y regla 2.8.1.19 de
     * la RMF 2027), qué datos les faltan y sus pendientes, cada uno con su fecha y su artículo.
     * started es false mientras no se ha capturado nada: empiece con POST /v1/company_file/start.
     *
     * GET /v1/company_file
     *
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'company_file',
     *     livemode: bool,
     *     issuer: string,
     *     name: string,
     *     tax_id: string,
     *     started: bool,
     *     type: 'sa'|'sapi'|'srl'|'sas'|'sc'|'ac'|'cooperative'|'other'|null,
     *     variable_capital: bool,
     *     incorporated_on: string|null,
     *     deed: string|null,
     *     registry: string|null,
     *     administration: 'sole'|'board',
     *     share_classes: list<array{name: string, nominal_value: float|int|null, votes_per_share: float|int, variable: bool}>,
     *     share_custody: string|null,
     *     notice_days: int|null,
     *     written_resolutions: bool,
     *     procedure: string|null,
     *     share_capital: float|int,
     *     shareholders: list<array{legal_party: string, name: string, shares: int, amount: float|int, capital_percent: float|int, votes_percent: float|int}>,
     *     beneficial_owners: list<array{legal_party: string, name: string, tax_id: string|null, reasons: list<array<string, mixed>>, capital_percent: float|int|null, votes_percent: float|int, direct: bool, indirect: bool, chains: list<list<string>>, missing: list<array<string, mixed>>}>,
     *     administrators: list<array{legal_party: string, name: string, roles: list<'administrator'|'director'|'secretary'|'examiner'|'legal_representative'>, missing: list<array<string, mixed>>}>,
     *     entities: list<array{legal_party: string, name: string, missing: list<array<string, mixed>>}>,
     *     open_chains: list<array{legal_party: string, name: string, missing_percent: float|int}>,
     *     confirmed_on: string|null,
     *     changed_on: string|null,
     *     confirmations: list<array{id: string, confirmed_on: string}>,
     *     duties: list<array{key: string, type: 'confirm_owners'|'update_owners'|'complete_data'|'complete_chain'|'partners_notice'|'foreign_partners'|'registry_notice'|'reduction_notice'|'annual_meeting'|'notarize'|'partner_count'|'cash_notice'|'overdue_loan', title: string, detail: string, due_on: string|null, law: string, files: bool}>,
     *     filings: list<array{key: string, filed_on: string, receipt: string|null}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/get-company-file
     */
    public function get(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/company_file', ['query' => $params], $options);
    }

    /**
     * Actualizar los datos de la sociedad
     *
     * Cambia solo lo que manda: tipo, escritura, folio mercantil, administración, series de
     * acciones, días de convocatoria de sus estatutos o su procedimiento para identificar a los
     * beneficiarios controladores. share_classes reemplaza la lista.
     *
     * POST /v1/company_file
     *
     * @param array{
     *     issuer?: string,
     *     type?: 'sa'|'sapi'|'srl'|'sas'|'sc'|'ac'|'cooperative'|'other',
     *     variable_capital?: bool,
     *     incorporated_on?: string|null,
     *     deed?: string|null,
     *     registry?: string|null,
     *     administration?: 'sole'|'board',
     *     share_classes?: list<array{name?: string, nominal_value?: float|int|null, votes_per_share?: float|int, variable?: bool}>,
     *     share_custody?: string|null,
     *     notice_days?: int|null,
     *     written_resolutions?: bool,
     *     procedure?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'company_file',
     *     livemode: bool,
     *     issuer: string,
     *     name: string,
     *     tax_id: string,
     *     started: bool,
     *     type: 'sa'|'sapi'|'srl'|'sas'|'sc'|'ac'|'cooperative'|'other'|null,
     *     variable_capital: bool,
     *     incorporated_on: string|null,
     *     deed: string|null,
     *     registry: string|null,
     *     administration: 'sole'|'board',
     *     share_classes: list<array{name: string, nominal_value: float|int|null, votes_per_share: float|int, variable: bool}>,
     *     share_custody: string|null,
     *     notice_days: int|null,
     *     written_resolutions: bool,
     *     procedure: string|null,
     *     share_capital: float|int,
     *     shareholders: list<array{legal_party: string, name: string, shares: int, amount: float|int, capital_percent: float|int, votes_percent: float|int}>,
     *     beneficial_owners: list<array{legal_party: string, name: string, tax_id: string|null, reasons: list<array<string, mixed>>, capital_percent: float|int|null, votes_percent: float|int, direct: bool, indirect: bool, chains: list<list<string>>, missing: list<array<string, mixed>>}>,
     *     administrators: list<array{legal_party: string, name: string, roles: list<'administrator'|'director'|'secretary'|'examiner'|'legal_representative'>, missing: list<array<string, mixed>>}>,
     *     entities: list<array{legal_party: string, name: string, missing: list<array<string, mixed>>}>,
     *     open_chains: list<array{legal_party: string, name: string, missing_percent: float|int}>,
     *     confirmed_on: string|null,
     *     changed_on: string|null,
     *     confirmations: list<array{id: string, confirmed_on: string}>,
     *     duties: list<array{key: string, type: 'confirm_owners'|'update_owners'|'complete_data'|'complete_chain'|'partners_notice'|'foreign_partners'|'registry_notice'|'reduction_notice'|'annual_meeting'|'notarize'|'partner_count'|'cash_notice'|'overdue_loan', title: string, detail: string, due_on: string|null, law: string, files: bool}>,
     *     filings: list<array{key: string, filed_on: string, receipt: string|null}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/update-company-file
     */
    public function update(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/company_file', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Iniciar el expediente
     *
     * Como «Iniciar expediente»: guarda de una vez el tipo de sociedad, la constitución, los
     * socios con lo que tienen desde entonces y quién la administra. Solo cuando el expediente
     * está vacío; después, use /v1/legal_parties y /v1/share_movements. En una sociedad por
     * acciones dé shares y nominal_value; en las demás, amount.
     *
     * POST /v1/company_file/start
     *
     * @param array{
     *     issuer?: string,
     *     type: 'sa'|'sapi'|'srl'|'sas'|'sc'|'ac'|'cooperative'|'other',
     *     variable_capital?: bool,
     *     incorporated_on: string,
     *     administration?: 'sole'|'board',
     *     nominal_value?: float|int|null,
     *     people: list<array{type?: 'individual'|'company'|'trust', name: string, tax_id?: string|null, shares?: int, amount?: float|int, administers?: bool}>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'company_file',
     *     livemode: bool,
     *     issuer: string,
     *     name: string,
     *     tax_id: string,
     *     started: bool,
     *     type: 'sa'|'sapi'|'srl'|'sas'|'sc'|'ac'|'cooperative'|'other'|null,
     *     variable_capital: bool,
     *     incorporated_on: string|null,
     *     deed: string|null,
     *     registry: string|null,
     *     administration: 'sole'|'board',
     *     share_classes: list<array{name: string, nominal_value: float|int|null, votes_per_share: float|int, variable: bool}>,
     *     share_custody: string|null,
     *     notice_days: int|null,
     *     written_resolutions: bool,
     *     procedure: string|null,
     *     share_capital: float|int,
     *     shareholders: list<array{legal_party: string, name: string, shares: int, amount: float|int, capital_percent: float|int, votes_percent: float|int}>,
     *     beneficial_owners: list<array{legal_party: string, name: string, tax_id: string|null, reasons: list<array<string, mixed>>, capital_percent: float|int|null, votes_percent: float|int, direct: bool, indirect: bool, chains: list<list<string>>, missing: list<array<string, mixed>>}>,
     *     administrators: list<array{legal_party: string, name: string, roles: list<'administrator'|'director'|'secretary'|'examiner'|'legal_representative'>, missing: list<array<string, mixed>>}>,
     *     entities: list<array{legal_party: string, name: string, missing: list<array<string, mixed>>}>,
     *     open_chains: list<array{legal_party: string, name: string, missing_percent: float|int}>,
     *     confirmed_on: string|null,
     *     changed_on: string|null,
     *     confirmations: list<array{id: string, confirmed_on: string}>,
     *     duties: list<array{key: string, type: 'confirm_owners'|'update_owners'|'complete_data'|'complete_chain'|'partners_notice'|'foreign_partners'|'registry_notice'|'reduction_notice'|'annual_meeting'|'notarize'|'partner_count'|'cash_notice'|'overdue_loan', title: string, detail: string, due_on: string|null, law: string, files: bool}>,
     *     filings: list<array{key: string, filed_on: string, receipt: string|null}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/start-company-file
     */
    public function start(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/company_file/start', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Confirmar los beneficiarios controladores
     *
     * Como «Confirmar»: deja constancia de quiénes son hoy, con sus datos como están, como parte
     * de la contabilidad (CFF 32-B Ter y 32-B Quinquies). Si algo cambia después, changed_on dice
     * desde cuándo: hay 15 días naturales para actualizarlos. No manda nada al SAT.
     *
     * POST /v1/company_file/confirm
     *
     * @param array{issuer?: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'company_file',
     *     livemode: bool,
     *     issuer: string,
     *     name: string,
     *     tax_id: string,
     *     started: bool,
     *     type: 'sa'|'sapi'|'srl'|'sas'|'sc'|'ac'|'cooperative'|'other'|null,
     *     variable_capital: bool,
     *     incorporated_on: string|null,
     *     deed: string|null,
     *     registry: string|null,
     *     administration: 'sole'|'board',
     *     share_classes: list<array{name: string, nominal_value: float|int|null, votes_per_share: float|int, variable: bool}>,
     *     share_custody: string|null,
     *     notice_days: int|null,
     *     written_resolutions: bool,
     *     procedure: string|null,
     *     share_capital: float|int,
     *     shareholders: list<array{legal_party: string, name: string, shares: int, amount: float|int, capital_percent: float|int, votes_percent: float|int}>,
     *     beneficial_owners: list<array{legal_party: string, name: string, tax_id: string|null, reasons: list<array<string, mixed>>, capital_percent: float|int|null, votes_percent: float|int, direct: bool, indirect: bool, chains: list<list<string>>, missing: list<array<string, mixed>>}>,
     *     administrators: list<array{legal_party: string, name: string, roles: list<'administrator'|'director'|'secretary'|'examiner'|'legal_representative'>, missing: list<array<string, mixed>>}>,
     *     entities: list<array{legal_party: string, name: string, missing: list<array<string, mixed>>}>,
     *     open_chains: list<array{legal_party: string, name: string, missing_percent: float|int}>,
     *     confirmed_on: string|null,
     *     changed_on: string|null,
     *     confirmations: list<array{id: string, confirmed_on: string}>,
     *     duties: list<array{key: string, type: 'confirm_owners'|'update_owners'|'complete_data'|'complete_chain'|'partners_notice'|'foreign_partners'|'registry_notice'|'reduction_notice'|'annual_meeting'|'notarize'|'partner_count'|'cash_notice'|'overdue_loan', title: string, detail: string, due_on: string|null, law: string, files: bool}>,
     *     filings: list<array{key: string, filed_on: string, receipt: string|null}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/confirm-beneficial-owners
     */
    public function confirm(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/company_file/confirm', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Descargar los beneficiarios controladores
     *
     * El PDF que pide el SAT: cada beneficiario controlador con los datos de la regla 2.8.1.21, su
     * cadena y el procedimiento con que se identificó. Con confirmation, como estaba ese día.
     * Queda en la bitácora.
     *
     * GET /v1/company_file/beneficial_owners/pdf
     *
     * @param array{issuer?: string, confirmation?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return string Los bytes del PDF.
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/get-beneficial-owners-pdf
     */
    public function beneficialOwnersPdf(array $params = [], array $options = []): string
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/company_file/beneficial_owners/pdf', ['query' => $params, 'as' => 'bytes'], $options);
    }

    /**
     * Descargar el libro de socios
     *
     * El PDF del registro de acciones o libro de socios (LGSM 73 y 128) y del libro de variaciones
     * de capital (LGSM 219). Queda en la bitácora.
     *
     * GET /v1/company_file/share_registry/pdf
     *
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return string Los bytes del PDF.
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/get-share-registry-pdf
     */
    public function shareRegistryPdf(array $params = [], array $options = []): string
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/company_file/share_registry/pdf', ['query' => $params, 'as' => 'bytes'], $options);
    }

    /**
     * Descargar el expediente completo
     *
     * Un ZIP con los PDF, las actas, los contratos y los documentos que se subieron en la app.
     * Queda en la bitácora.
     *
     * GET /v1/company_file/download
     *
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return string Los bytes del PDF.
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/download-company-file
     */
    public function download(array $params = [], array $options = []): string
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/company_file/download', ['query' => $params, 'as' => 'bytes'], $options);
    }

    /**
     * Marcar un aviso como presentado
     *
     * Como «Ya lo presenté»: el pendiente deja de pedirse y de avisarse. Fiscalisto no presenta
     * nada: el aviso se hace en el SAT o en la Secretaría de Economía.
     *
     * POST /v1/company_file/filings
     *
     * @param array{issuer?: string, key: string, filed_on?: string, receipt?: string|null} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'company_file',
     *     livemode: bool,
     *     issuer: string,
     *     name: string,
     *     tax_id: string,
     *     started: bool,
     *     type: 'sa'|'sapi'|'srl'|'sas'|'sc'|'ac'|'cooperative'|'other'|null,
     *     variable_capital: bool,
     *     incorporated_on: string|null,
     *     deed: string|null,
     *     registry: string|null,
     *     administration: 'sole'|'board',
     *     share_classes: list<array{name: string, nominal_value: float|int|null, votes_per_share: float|int, variable: bool}>,
     *     share_custody: string|null,
     *     notice_days: int|null,
     *     written_resolutions: bool,
     *     procedure: string|null,
     *     share_capital: float|int,
     *     shareholders: list<array{legal_party: string, name: string, shares: int, amount: float|int, capital_percent: float|int, votes_percent: float|int}>,
     *     beneficial_owners: list<array{legal_party: string, name: string, tax_id: string|null, reasons: list<array<string, mixed>>, capital_percent: float|int|null, votes_percent: float|int, direct: bool, indirect: bool, chains: list<list<string>>, missing: list<array<string, mixed>>}>,
     *     administrators: list<array{legal_party: string, name: string, roles: list<'administrator'|'director'|'secretary'|'examiner'|'legal_representative'>, missing: list<array<string, mixed>>}>,
     *     entities: list<array{legal_party: string, name: string, missing: list<array<string, mixed>>}>,
     *     open_chains: list<array{legal_party: string, name: string, missing_percent: float|int}>,
     *     confirmed_on: string|null,
     *     changed_on: string|null,
     *     confirmations: list<array{id: string, confirmed_on: string}>,
     *     duties: list<array{key: string, type: 'confirm_owners'|'update_owners'|'complete_data'|'complete_chain'|'partners_notice'|'foreign_partners'|'registry_notice'|'reduction_notice'|'annual_meeting'|'notarize'|'partner_count'|'cash_notice'|'overdue_loan', title: string, detail: string, due_on: string|null, law: string, files: bool}>,
     *     filings: list<array{key: string, filed_on: string, receipt: string|null}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/create-company-filing
     */
    public function createFiling(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/company_file/filings', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Volver a poner pendiente un aviso
     *
     * Quita la marca de presentado; {id} es su key, como viene en filings.
     *
     * DELETE /v1/company_file/filings/{id}
     *
     * @param string $id
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, object: string, deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/delete-company-filing
     */
    public function deleteFiling(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/company_file/filings/' . rawurlencode($id), ['query' => $params], $options);
    }
}
