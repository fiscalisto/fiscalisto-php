<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Equipo: $fiscalisto->orgChart.
 */
final class OrgChart
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Ver el organigrama
     *
     * Como Equipo › Organigrama: las áreas de la empresa y el jefe, el área y el puesto de cada
     * persona, que los «Pasos de aprobación» usan (su jefe, quien encabeza su área). Pide que
     * quien creó la llave pueda ver el equipo.
     *
     * GET /v1/org_chart
     *
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'org_chart',
     *     livemode: bool,
     *     issuer: string,
     *     areas: list<array{id: string, name: string, parent: string|null, lead: string|null}>,
     *     people: list<array{member: string, manager: string|null, area: string|null, title: string|null}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/equipo/get-org-chart
     */
    public function get(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/org_chart', ['query' => $params], $options);
    }

    /**
     * Cambiar el lugar de una persona en el organigrama
     *
     * El jefe, el área o el puesto de un miembro (mem_…); lo que no mande queda igual. Un jefe que
     * le reporta a esa persona: 400 org_chart_invalid. Pide que quien creó la llave pueda cambiar
     * el acceso del equipo.
     *
     * POST /v1/org_chart/people/{id}
     *
     * @param string $id
     * @param array{
     *     issuer?: string,
     *     manager?: string|null,
     *     area?: string|null,
     *     title?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'org_chart',
     *     livemode: bool,
     *     issuer: string,
     *     areas: list<array{id: string, name: string, parent: string|null, lead: string|null}>,
     *     people: list<array{member: string, manager: string|null, area: string|null, title: string|null}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/equipo/update-org-chart-person
     */
    public function updatePerson(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/org_chart/people/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Crear un área
     *
     * Un área del organigrama, debajo de otra o hasta arriba, con quien la encabeza. Contesta el
     * organigrama completo.
     *
     * POST /v1/org_chart/areas
     *
     * @param array{issuer?: string, name: string, parent?: string|null, lead?: string|null} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'org_chart',
     *     livemode: bool,
     *     issuer: string,
     *     areas: list<array{id: string, name: string, parent: string|null, lead: string|null}>,
     *     people: list<array{member: string, manager: string|null, area: string|null, title: string|null}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/equipo/create-org-chart-area
     */
    public function createArea(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/org_chart/areas', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Actualizar un área
     *
     * Su nombre, el área de arriba o quien la encabeza; lo que no mande queda igual. Un área
     * dentro de sí misma: 400 org_chart_invalid.
     *
     * POST /v1/org_chart/areas/{id}
     *
     * @param string $id
     * @param array{name?: string, parent?: string|null, lead?: string|null} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'org_chart',
     *     livemode: bool,
     *     issuer: string,
     *     areas: list<array{id: string, name: string, parent: string|null, lead: string|null}>,
     *     people: list<array{member: string, manager: string|null, area: string|null, title: string|null}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/equipo/update-org-chart-area
     */
    public function updateArea(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/org_chart/areas/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Borrar un área
     *
     * Sus subáreas y su gente pasan al área de arriba (o a ninguna). Contesta el organigrama como
     * queda.
     *
     * DELETE /v1/org_chart/areas/{id}
     *
     * @param string $id
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'org_chart',
     *     livemode: bool,
     *     issuer: string,
     *     areas: list<array{id: string, name: string, parent: string|null, lead: string|null}>,
     *     people: list<array{member: string, manager: string|null, area: string|null, title: string|null}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/equipo/delete-org-chart-area
     */
    public function deleteArea(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/org_chart/areas/' . rawurlencode($id), ['query' => $params], $options);
    }
}
