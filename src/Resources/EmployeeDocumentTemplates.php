<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Nómina: $fiscalisto->employeeDocumentTemplates.
 */
final class EmployeeDocumentTemplates
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Guardar un texto para documentos
     *
     * Guarda un texto de su empresa para hacer documentos con él. Sus campos, como {{empleado}},
     * se llenan con los datos de cada empleado.
     *
     * POST /v1/employee_document_templates
     *
     * @param array{
     *     issuer?: string,
     *     kind: 'contrato'|'anexo'|'teletrabajo'|'aviso'|'convenio'|'rescision'|'constancia'|'otro',
     *     name: string,
     *     text: string,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'employee_document_template',
     *     livemode: bool,
     *     issuer: string,
     *     kind: 'contrato'|'anexo'|'teletrabajo'|'aviso'|'convenio'|'rescision'|'constancia'|'otro',
     *     name: string,
     *     text: string,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/create-employee-document-template
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/employee_document_templates', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar los textos para documentos
     *
     * Los textos que guardó para hacer documentos, por nombre.
     *
     * GET /v1/employee_document_templates
     *
     * @param array{limit?: int, starting_after?: string, issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, object: 'employee_document_template', livemode: bool, issuer: string, kind: 'contrato'|'anexo'|'teletrabajo'|'aviso'|'convenio'|'rescision'|'constancia'|'otro', name: string, text: string, updated_at: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/list-employee-document-templates
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/employee_document_templates', $params, $options);
    }

    /**
     * Ver un texto para documentos
     *
     * Un texto con sus campos entre llaves.
     *
     * GET /v1/employee_document_templates/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'employee_document_template',
     *     livemode: bool,
     *     issuer: string,
     *     kind: 'contrato'|'anexo'|'teletrabajo'|'aviso'|'convenio'|'rescision'|'constancia'|'otro',
     *     name: string,
     *     text: string,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/get-employee-document-template
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/employee_document_templates/' . rawurlencode($id), [], $options);
    }

    /**
     * Cambiar un texto para documentos
     *
     * Cambia lo que mande. Los documentos ya hechos con él quedan como están.
     *
     * POST /v1/employee_document_templates/{id}
     *
     * @param string $id
     * @param array{
     *     kind?: 'contrato'|'anexo'|'teletrabajo'|'aviso'|'convenio'|'rescision'|'constancia'|'otro',
     *     name?: string,
     *     text?: string,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     object: 'employee_document_template',
     *     livemode: bool,
     *     issuer: string,
     *     kind: 'contrato'|'anexo'|'teletrabajo'|'aviso'|'convenio'|'rescision'|'constancia'|'otro',
     *     name: string,
     *     text: string,
     *     updated_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/update-employee-document-template
     */
    public function update(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/employee_document_templates/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Borrar un texto para documentos
     *
     * Lo quita de la lista. Los documentos hechos con él quedan como están.
     *
     * DELETE /v1/employee_document_templates/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, object: string, deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/nomina/delete-employee-document-template
     */
    public function delete(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/employee_document_templates/' . rawurlencode($id), [], $options);
    }
}
