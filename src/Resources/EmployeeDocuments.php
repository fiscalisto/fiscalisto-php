<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Nómina: $fiscalisto->employeeDocuments.
 */
final class EmployeeDocuments
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Preparar un documento de un empleado
     *
     * Hace un borrador, como «Nómina › Documentos › Nuevo documento» en la app: un contrato, un
     * anexo, un aviso, un convenio. Parte de text o de un texto guardado en template, y sus campos
     * toman los datos de la nómina. missing_fields dice los que faltan. El empleado no lo ve hasta
     * que lo envíe. Por la API nadie firma: cada parte lo hace en su propia sesión.
     *
     * POST /v1/employee_documents
     *
     * @param array{
     *     employee: string,
     *     kind: 'contrato'|'anexo'|'teletrabajo'|'aviso'|'convenio'|'rescision'|'constancia'|'otro',
     *     title?: string|null,
     *     text?: string,
     *     representative?: string|null,
     *     signers?: list<'employee'|'employer'>,
     *     dated_on?: string|null,
     *     expires_on?: string|null,
     *     note?: string|null,
     *     template?: string,
     *     replaces?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'employee_document',
     *     livemode: bool,
     *     issuer: string,
     *     employee: string,
     *     employee_name: string,
     *     kind: 'contrato'|'anexo'|'teletrabajo'|'aviso'|'convenio'|'rescision'|'constancia'|'otro'|'renuncia'|'identificacion'|'curp'|'constancia_fiscal'|'nss'|'domicilio'|'acta'|'cuenta'|'infonavit'|'estudios'|'licencia'|'medico'|'alta_imss'|'acuse_rescision'|'convenio_ratificado'|'aviso_pension'|'otro_archivo',
     *     title: string,
     *     status: 'draft'|'sent'|'signed'|'paper'|'file'|'void',
     *     text: string|null,
     *     template_text: string|null,
     *     missing_fields: list<string>,
     *     content_hash: string|null,
     *     signers: list<array{party: 'employee'|'employer', name: string|null, signed_name: string|null, signed_at: string|null}>,
     *     has_file: bool,
     *     dated_on: string|null,
     *     expires_on: string|null,
     *     note: string|null,
     *     replaces: string|null,
     *     sent_at: string|null,
     *     completed_at: string|null,
     *     withdrawn_at: string|null,
     *     withdrawn_reason: string|null,
     *     created_at: string|null,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/create-employee-document
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/employee_documents', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar documentos de los empleados
     *
     * Los documentos y archivos del expediente, los más recientes primero y sin su texto: para
     * leerlo, pida cada uno.
     *
     * GET /v1/employee_documents
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     employee?: string,
     *     status?: 'draft'|'sent'|'signed'|'paper'|'file'|'void',
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, object: 'employee_document', livemode: bool, issuer: string, employee: string, employee_name: string, kind: 'contrato'|'anexo'|'teletrabajo'|'aviso'|'convenio'|'rescision'|'constancia'|'otro'|'renuncia'|'identificacion'|'curp'|'constancia_fiscal'|'nss'|'domicilio'|'acta'|'cuenta'|'infonavit'|'estudios'|'licencia'|'medico'|'alta_imss'|'acuse_rescision'|'convenio_ratificado'|'aviso_pension'|'otro_archivo', title: string, status: 'draft'|'sent'|'signed'|'paper'|'file'|'void', text: string|null, template_text: string|null, missing_fields: list<string>, content_hash: string|null, signers: list<array<string, mixed>>, has_file: bool, dated_on: string|null, expires_on: string|null, note: string|null, replaces: string|null, sent_at: string|null, completed_at: string|null, withdrawn_at: string|null, withdrawn_reason: string|null, created_at: string|null, updated_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/list-employee-documents
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/employee_documents', $params, $options);
    }

    /**
     * Subir un archivo al expediente
     *
     * Guarda un archivo del empleado, como su identificación, o un documento que ya se firmó en
     * papel. Uno en papel queda con el estado paper, nunca como firmado en Fiscalisto. Los
     * certificados médicos (medico) se suben en la app: ninguna llave los abre, guarda ni quita.
     *
     * POST /v1/employee_documents/upload
     *
     * @param array{
     *     employee: string,
     *     kind: 'identificacion'|'curp'|'constancia_fiscal'|'nss'|'domicilio'|'acta'|'cuenta'|'infonavit'|'estudios'|'licencia'|'medico'|'alta_imss'|'acuse_rescision'|'convenio_ratificado'|'aviso_pension'|'otro_archivo'|'contrato'|'anexo'|'teletrabajo'|'aviso'|'convenio'|'rescision'|'constancia'|'otro'|'renuncia',
     *     file: string,
     *     file_name: string,
     *     title?: string|null,
     *     dated_on?: string|null,
     *     expires_on?: string|null,
     *     note?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'employee_document',
     *     livemode: bool,
     *     issuer: string,
     *     employee: string,
     *     employee_name: string,
     *     kind: 'contrato'|'anexo'|'teletrabajo'|'aviso'|'convenio'|'rescision'|'constancia'|'otro'|'renuncia'|'identificacion'|'curp'|'constancia_fiscal'|'nss'|'domicilio'|'acta'|'cuenta'|'infonavit'|'estudios'|'licencia'|'medico'|'alta_imss'|'acuse_rescision'|'convenio_ratificado'|'aviso_pension'|'otro_archivo',
     *     title: string,
     *     status: 'draft'|'sent'|'signed'|'paper'|'file'|'void',
     *     text: string|null,
     *     template_text: string|null,
     *     missing_fields: list<string>,
     *     content_hash: string|null,
     *     signers: list<array{party: 'employee'|'employer', name: string|null, signed_name: string|null, signed_at: string|null}>,
     *     has_file: bool,
     *     dated_on: string|null,
     *     expires_on: string|null,
     *     note: string|null,
     *     replaces: string|null,
     *     sent_at: string|null,
     *     completed_at: string|null,
     *     withdrawn_at: string|null,
     *     withdrawn_reason: string|null,
     *     created_at: string|null,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/upload-employee-document
     */
    public function upload(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/employee_documents/upload', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Ver qué archivos faltan de cada empleado
     *
     * Los archivos que pide a todos y, por empleado, cuáles faltan, el estado de su contrato y
     * cuántos documentos esperan una firma.
     *
     * GET /v1/employee_documents/required_files
     *
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'employee_required_files',
     *     livemode: bool,
     *     issuer: string,
     *     kinds: list<'identificacion'|'curp'|'constancia_fiscal'|'nss'|'domicilio'|'acta'|'cuenta'|'infonavit'|'estudios'|'licencia'|'medico'|'alta_imss'|'acuse_rescision'|'convenio_ratificado'|'aviso_pension'|'otro_archivo'>,
     *     employees: list<array{employee: string, name: string, contract: 'draft'|'sent'|'signed'|'paper'|null, waiting_signature: int, missing: list<'identificacion'|'curp'|'constancia_fiscal'|'nss'|'domicilio'|'acta'|'cuenta'|'infonavit'|'estudios'|'licencia'|'medico'|'alta_imss'|'acuse_rescision'|'convenio_ratificado'|'aviso_pension'|'otro_archivo'>}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/get-employee-required-files
     */
    public function getRequiredFiles(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/employee_documents/required_files', ['query' => $params], $options);
    }

    /**
     * Elegir qué archivos pide a los empleados
     *
     * Reemplaza la lista de archivos que pide a todos los empleados del emisor. Los que ya tiene
     * no se borran.
     *
     * POST /v1/employee_documents/required_files
     *
     * @param array{
     *     issuer?: string,
     *     kinds: list<'identificacion'|'curp'|'constancia_fiscal'|'nss'|'domicilio'|'acta'|'cuenta'|'infonavit'|'estudios'|'licencia'|'medico'|'alta_imss'|'acuse_rescision'|'convenio_ratificado'|'aviso_pension'|'otro_archivo'>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'employee_required_files',
     *     livemode: bool,
     *     issuer: string,
     *     kinds: list<'identificacion'|'curp'|'constancia_fiscal'|'nss'|'domicilio'|'acta'|'cuenta'|'infonavit'|'estudios'|'licencia'|'medico'|'alta_imss'|'acuse_rescision'|'convenio_ratificado'|'aviso_pension'|'otro_archivo'>,
     *     employees: list<array{employee: string, name: string, contract: 'draft'|'sent'|'signed'|'paper'|null, waiting_signature: int, missing: list<'identificacion'|'curp'|'constancia_fiscal'|'nss'|'domicilio'|'acta'|'cuenta'|'infonavit'|'estudios'|'licencia'|'medico'|'alta_imss'|'acuse_rescision'|'convenio_ratificado'|'aviso_pension'|'otro_archivo'>}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/update-employee-required-files
     */
    public function updateRequiredFiles(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/employee_documents/required_files', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Ver un documento de un empleado
     *
     * El documento con su texto, quién lo firmó y cuándo. Mientras es borrador, el texto lleva los
     * datos de hoy.
     *
     * GET /v1/employee_documents/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'employee_document',
     *     livemode: bool,
     *     issuer: string,
     *     employee: string,
     *     employee_name: string,
     *     kind: 'contrato'|'anexo'|'teletrabajo'|'aviso'|'convenio'|'rescision'|'constancia'|'otro'|'renuncia'|'identificacion'|'curp'|'constancia_fiscal'|'nss'|'domicilio'|'acta'|'cuenta'|'infonavit'|'estudios'|'licencia'|'medico'|'alta_imss'|'acuse_rescision'|'convenio_ratificado'|'aviso_pension'|'otro_archivo',
     *     title: string,
     *     status: 'draft'|'sent'|'signed'|'paper'|'file'|'void',
     *     text: string|null,
     *     template_text: string|null,
     *     missing_fields: list<string>,
     *     content_hash: string|null,
     *     signers: list<array{party: 'employee'|'employer', name: string|null, signed_name: string|null, signed_at: string|null}>,
     *     has_file: bool,
     *     dated_on: string|null,
     *     expires_on: string|null,
     *     note: string|null,
     *     replaces: string|null,
     *     sent_at: string|null,
     *     completed_at: string|null,
     *     withdrawn_at: string|null,
     *     withdrawn_reason: string|null,
     *     created_at: string|null,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/get-employee-document
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/employee_documents/' . rawurlencode($id), [], $options);
    }

    /**
     * Cambiar un borrador
     *
     * Cambia lo que mande; lo demás queda. Solo mientras es borrador: lo enviado no cambia. Para
     * corregirlo, retírelo y haga otro con replaces.
     *
     * POST /v1/employee_documents/{id}
     *
     * @param string $id
     * @param array{
     *     kind?: 'contrato'|'anexo'|'teletrabajo'|'aviso'|'convenio'|'rescision'|'constancia'|'otro',
     *     title?: string|null,
     *     text?: string,
     *     representative?: string|null,
     *     signers?: list<'employee'|'employer'>,
     *     dated_on?: string|null,
     *     expires_on?: string|null,
     *     note?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'employee_document',
     *     livemode: bool,
     *     issuer: string,
     *     employee: string,
     *     employee_name: string,
     *     kind: 'contrato'|'anexo'|'teletrabajo'|'aviso'|'convenio'|'rescision'|'constancia'|'otro'|'renuncia'|'identificacion'|'curp'|'constancia_fiscal'|'nss'|'domicilio'|'acta'|'cuenta'|'infonavit'|'estudios'|'licencia'|'medico'|'alta_imss'|'acuse_rescision'|'convenio_ratificado'|'aviso_pension'|'otro_archivo',
     *     title: string,
     *     status: 'draft'|'sent'|'signed'|'paper'|'file'|'void',
     *     text: string|null,
     *     template_text: string|null,
     *     missing_fields: list<string>,
     *     content_hash: string|null,
     *     signers: list<array{party: 'employee'|'employer', name: string|null, signed_name: string|null, signed_at: string|null}>,
     *     has_file: bool,
     *     dated_on: string|null,
     *     expires_on: string|null,
     *     note: string|null,
     *     replaces: string|null,
     *     sent_at: string|null,
     *     completed_at: string|null,
     *     withdrawn_at: string|null,
     *     withdrawn_reason: string|null,
     *     created_at: string|null,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/update-employee-document
     */
    public function update(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/employee_documents/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Borrar un borrador o un archivo
     *
     * Borra un borrador o un archivo del expediente. Lo que se envió, o se firmó en papel, se
     * retira en lugar de borrarse.
     *
     * DELETE /v1/employee_documents/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, object: string, deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/delete-employee-document
     */
    public function delete(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/employee_documents/' . rawurlencode($id), [], $options);
    }

    /**
     * Enviar un documento a firmar
     *
     * Fija el texto y lo manda a «Mi nómina», donde el empleado lo lee y lo firma. Mande el
     * content_hash del borrador que revisó: si cambió, no se envía. No se envía con datos por
     * llenar ni sin el nombre de quien firma por la empresa.
     *
     * POST /v1/employee_documents/{id}/send
     *
     * @param string $id
     * @param array{content_hash: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'employee_document',
     *     livemode: bool,
     *     issuer: string,
     *     employee: string,
     *     employee_name: string,
     *     kind: 'contrato'|'anexo'|'teletrabajo'|'aviso'|'convenio'|'rescision'|'constancia'|'otro'|'renuncia'|'identificacion'|'curp'|'constancia_fiscal'|'nss'|'domicilio'|'acta'|'cuenta'|'infonavit'|'estudios'|'licencia'|'medico'|'alta_imss'|'acuse_rescision'|'convenio_ratificado'|'aviso_pension'|'otro_archivo',
     *     title: string,
     *     status: 'draft'|'sent'|'signed'|'paper'|'file'|'void',
     *     text: string|null,
     *     template_text: string|null,
     *     missing_fields: list<string>,
     *     content_hash: string|null,
     *     signers: list<array{party: 'employee'|'employer', name: string|null, signed_name: string|null, signed_at: string|null}>,
     *     has_file: bool,
     *     dated_on: string|null,
     *     expires_on: string|null,
     *     note: string|null,
     *     replaces: string|null,
     *     sent_at: string|null,
     *     completed_at: string|null,
     *     withdrawn_at: string|null,
     *     withdrawn_reason: string|null,
     *     created_at: string|null,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/send-employee-document
     */
    public function send(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/employee_documents/' . rawurlencode($id) . '/send', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Retirar un documento
     *
     * Retira un documento al que le falta una firma, o uno en papel, con su motivo. Ya no se puede
     * firmar y queda en la historia. Uno firmado por todos no se retira: haga otro que lo
     * reemplace.
     *
     * POST /v1/employee_documents/{id}/withdraw
     *
     * @param string $id
     * @param array{reason: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'employee_document',
     *     livemode: bool,
     *     issuer: string,
     *     employee: string,
     *     employee_name: string,
     *     kind: 'contrato'|'anexo'|'teletrabajo'|'aviso'|'convenio'|'rescision'|'constancia'|'otro'|'renuncia'|'identificacion'|'curp'|'constancia_fiscal'|'nss'|'domicilio'|'acta'|'cuenta'|'infonavit'|'estudios'|'licencia'|'medico'|'alta_imss'|'acuse_rescision'|'convenio_ratificado'|'aviso_pension'|'otro_archivo',
     *     title: string,
     *     status: 'draft'|'sent'|'signed'|'paper'|'file'|'void',
     *     text: string|null,
     *     template_text: string|null,
     *     missing_fields: list<string>,
     *     content_hash: string|null,
     *     signers: list<array{party: 'employee'|'employer', name: string|null, signed_name: string|null, signed_at: string|null}>,
     *     has_file: bool,
     *     dated_on: string|null,
     *     expires_on: string|null,
     *     note: string|null,
     *     replaces: string|null,
     *     sent_at: string|null,
     *     completed_at: string|null,
     *     withdrawn_at: string|null,
     *     withdrawn_reason: string|null,
     *     created_at: string|null,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/withdraw-employee-document
     */
    public function withdraw(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/employee_documents/' . rawurlencode($id) . '/withdraw', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Descargar un documento
     *
     * El PDF con las firmas y la huella del texto, el mismo que descarga el empleado. De un
     * archivo subido, ese archivo, menos los certificados médicos: ninguna llave los abre.
     *
     * GET /v1/employee_documents/{id}/file
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return string El XML.
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/download-employee-document
     */
    public function download(string $id, array $options = []): string
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/employee_documents/' . rawurlencode($id) . '/file', ['as' => 'text'], $options);
    }
}
