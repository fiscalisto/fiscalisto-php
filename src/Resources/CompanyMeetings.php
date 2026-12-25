<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Cumplimiento SAT: $fiscalisto->companyMeetings.
 */
final class CompanyMeetings
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Convocar o registrar una asamblea
     *
     * Fecha, orden del día, quién asistió y qué se decidió. checks dice si la convocatoria, el
     * quórum y los votos cumplen la ley de su tipo de sociedad (LGSM 186 a 194; 77 a 83 en una S.
     * de R.L.; 268 a 273 en una S.A.S.) o sus estatutos.
     *
     * POST /v1/company_meetings
     *
     * @param array{
     *     issuer?: string,
     *     type: 'ordinary'|'extraordinary'|'written',
     *     status?: 'scheduled'|'held'|'canceled',
     *     date: string,
     *     time?: string|null,
     *     place?: string|null,
     *     year?: int|null,
     *     call?: 1|2,
     *     noticed_on?: string|null,
     *     agenda?: list<array{topic: 'financial_statements'|'results'|'legal_reserve'|'dividends'|'administrators'|'compensation'|'share_capital'|'bylaws'|'dissolution'|'share_transfer'|'other', text?: string, resolution?: string, in_favor_percent?: float|int|null}>,
     *     present?: list<array{legal_party: string, proxy?: string|null}>,
     *     chair?: string|null,
     *     secretary?: string|null,
     *     deed?: string|null,
     *     notes?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'company_meeting',
     *     issuer: string,
     *     type: 'ordinary'|'extraordinary'|'written',
     *     status: 'scheduled'|'held'|'canceled',
     *     date: string,
     *     time: string|null,
     *     place: string|null,
     *     year: int|null,
     *     call: int,
     *     noticed_on: string|null,
     *     notice_by: string|null,
     *     agenda: list<array{topic: 'financial_statements'|'results'|'legal_reserve'|'dividends'|'administrators'|'compensation'|'share_capital'|'bylaws'|'dissolution'|'share_transfer'|'other', text: string, resolution: string|null, in_favor_percent: float|int|null}>,
     *     attendees: list<array{legal_party: string, name: string, capital_percent: float|int, votes_percent: float|int, present: bool, proxy: string|null}>,
     *     chair: string|null,
     *     secretary: string|null,
     *     deed: string|null,
     *     notes: string|null,
     *     checks: list<array{result: 'ok'|'review'|'may_be_void', detail: string, law: string}>,
     *     created_at: string,
     *     updated_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/create-company-meeting
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/company_meetings', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar asambleas
     *
     * Las asambleas y resoluciones por escrito, primero las más recientes. Una página, hasta 500.
     *
     * GET /v1/company_meetings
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
     *     data: list<array{id: string, livemode: bool, object: 'company_meeting', issuer: string, type: 'ordinary'|'extraordinary'|'written', status: 'scheduled'|'held'|'canceled', date: string, time: string|null, place: string|null, year: int|null, call: int, noticed_on: string|null, notice_by: string|null, agenda: list<array<string, mixed>>, attendees: list<array<string, mixed>>, chair: string|null, secretary: string|null, deed: string|null, notes: string|null, checks: list<array<string, mixed>>, created_at: string, updated_at: string}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/list-company-meetings
     */
    public function list(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/company_meetings', ['query' => $params], $options);
    }

    /**
     * Ver una asamblea
     *
     * Una asamblea con su revisión contra la ley.
     *
     * GET /v1/company_meetings/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'company_meeting',
     *     issuer: string,
     *     type: 'ordinary'|'extraordinary'|'written',
     *     status: 'scheduled'|'held'|'canceled',
     *     date: string,
     *     time: string|null,
     *     place: string|null,
     *     year: int|null,
     *     call: int,
     *     noticed_on: string|null,
     *     notice_by: string|null,
     *     agenda: list<array{topic: 'financial_statements'|'results'|'legal_reserve'|'dividends'|'administrators'|'compensation'|'share_capital'|'bylaws'|'dissolution'|'share_transfer'|'other', text: string, resolution: string|null, in_favor_percent: float|int|null}>,
     *     attendees: list<array{legal_party: string, name: string, capital_percent: float|int, votes_percent: float|int, present: bool, proxy: string|null}>,
     *     chair: string|null,
     *     secretary: string|null,
     *     deed: string|null,
     *     notes: string|null,
     *     checks: list<array{result: 'ok'|'review'|'may_be_void', detail: string, law: string}>,
     *     created_at: string,
     *     updated_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/get-company-meeting
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/company_meetings/' . rawurlencode($id), [], $options);
    }

    /**
     * Actualizar una asamblea
     *
     * Cambia solo lo que manda; agenda y present reemplazan la lista. Al celebrarse, mande status
     * held con las resoluciones y quién asistió.
     *
     * POST /v1/company_meetings/{id}
     *
     * @param string $id
     * @param array{
     *     type?: 'ordinary'|'extraordinary'|'written',
     *     status?: 'scheduled'|'held'|'canceled',
     *     date?: string,
     *     time?: string|null,
     *     place?: string|null,
     *     year?: int|null,
     *     call?: 1|2,
     *     noticed_on?: string|null,
     *     agenda?: list<array{topic: 'financial_statements'|'results'|'legal_reserve'|'dividends'|'administrators'|'compensation'|'share_capital'|'bylaws'|'dissolution'|'share_transfer'|'other', text?: string, resolution?: string, in_favor_percent?: float|int|null}>,
     *     present?: list<array{legal_party: string, proxy?: string|null}>,
     *     chair?: string|null,
     *     secretary?: string|null,
     *     deed?: string|null,
     *     notes?: string|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'company_meeting',
     *     issuer: string,
     *     type: 'ordinary'|'extraordinary'|'written',
     *     status: 'scheduled'|'held'|'canceled',
     *     date: string,
     *     time: string|null,
     *     place: string|null,
     *     year: int|null,
     *     call: int,
     *     noticed_on: string|null,
     *     notice_by: string|null,
     *     agenda: list<array{topic: 'financial_statements'|'results'|'legal_reserve'|'dividends'|'administrators'|'compensation'|'share_capital'|'bylaws'|'dissolution'|'share_transfer'|'other', text: string, resolution: string|null, in_favor_percent: float|int|null}>,
     *     attendees: list<array{legal_party: string, name: string, capital_percent: float|int, votes_percent: float|int, present: bool, proxy: string|null}>,
     *     chair: string|null,
     *     secretary: string|null,
     *     deed: string|null,
     *     notes: string|null,
     *     checks: list<array{result: 'ok'|'review'|'may_be_void', detail: string, law: string}>,
     *     created_at: string,
     *     updated_at: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/update-company-meeting
     */
    public function update(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/company_meetings/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Borrar una asamblea
     *
     * Solo si se capturó por error; si no se celebró, use status canceled. No se puede si aprobó
     * movimientos de capital.
     *
     * DELETE /v1/company_meetings/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{id: string, object: string, deleted: true}
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/delete-company-meeting
     */
    public function delete(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/company_meetings/' . rawurlencode($id), [], $options);
    }

    /**
     * Descargar un documento de la asamblea
     *
     * Un borrador en Word de la convocatoria, la lista de asistencia o el acta, con lo capturado.
     * Queda en la bitácora.
     *
     * GET /v1/company_meetings/{id}/document
     *
     * @param string $id
     * @param array{type?: 'notice'|'attendance'|'minutes'} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return string El XML.
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/get-company-meeting-document
     */
    public function document(string $id, array $params = [], array $options = []): string
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/company_meetings/' . rawurlencode($id) . '/document', ['query' => $params, 'as' => 'text'], $options);
    }
}
