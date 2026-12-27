<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Cuentas por cobrar: $fiscalisto->collectionReminders.
 */
final class CollectionReminders
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Listar recordatorios de cobro
     *
     * Con status upcoming (por omisión), como Próximos en la app: a quién le escribiría la
     * cobranza automática en los próximos 14 días, con qué mensaje, qué facturas y cuánto, o por
     * qué no le sale (reason); también con la cobranza apagada, para verlo antes de encenderla.
     * Con not_sent, los que tocaban y no salieron, con por qué. Del RFC del emisor.
     *
     * GET /v1/collection_reminders
     *
     * @param array{issuer?: string, status?: 'upcoming'|'not_sent'} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{object: 'collection_reminder', issuer: string, livemode: bool, status: 'upcoming'|'not_sent', date: string, customer: array<string, mixed>, message: 'before_due'|'due_today'|'overdue'|'thank_you', emails: list<string>, whatsapp: string|null, amount_due: float|int, amounts_by_currency?: array<string, mixed>, missing_fx?: int, due_date: string|null, days_late: int|null, invoice_count: int, invoices: list<array<string, mixed>>, reason: 'off'|'paused'|'no_email'|'no_whatsapp'|'below_minimum'|'missing_fx'|'recently'|'whatsapp'|'no_mail'|'failed'|null, paused_until: string|null}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cuentas-por-cobrar/list-collection-reminders
     */
    public function list(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/collection_reminders', ['query' => $params], $options);
    }

    /**
     * Consultar el historial de recordatorios de cobro
     *
     * Avisos registrados, avisos omitidos e intentos fallidos, del día más reciente al más
     * antiguo. El registro no confirma envío, entrega ni lectura. Consulte email_status para ver
     * el seguimiento del correo principal. En WhatsApp, usted manda el mensaje. La consulta no
     * envía avisos ni cambia su estado.
     *
     * GET /v1/collection_reminders/history
     *
     * @param array{limit?: int, starting_after?: string, issuer?: string, customer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'collection_reminder_history_entry', issuer: string, status: 'recorded'|'not_sent'|'failed', date: string, recorded_at: string|null, request_status: 'open'|'resolved'|'canceled'|null, email_status: 'sent'|'delayed'|'delivered'|'opened'|'bounced'|'complained'|null, channel: 'email'|'whatsapp'|null, customer: array<string, mixed>, message: 'before_due'|'due_today'|'overdue'|'thank_you', invoice_count: int, reason: 'off'|'paused'|'no_email'|'no_whatsapp'|'below_minimum'|'missing_fx'|'recently'|'whatsapp'|'no_mail'|'failed'|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cuentas-por-cobrar/list-collection-reminder-history
     */
    public function history(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/collection_reminders/history', $params, $options);
    }

    /**
     * Mandar un recordatorio por WhatsApp
     *
     * Como «Mandar por WhatsApp» en Próximos: el recordatorio de un cliente sin correo pero con
     * WhatsApp (reason whatsapp en GET /v1/collection_reminders). Fiscalisto no lo envía: contesta
     * el enlace de WhatsApp con el mensaje escrito para que usted lo mande, y queda registrado
     * como enviado (no vuelve a salir). En una empresa, lo hace la persona que creó la llave si
     * puede enviar facturas (facturar:enviar).
     *
     * POST /v1/collection_reminders/whatsapp
     *
     * @param array{issuer?: string, customer: string, date?: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'collection_whatsapp',
     *     issuer: string,
     *     livemode: bool,
     *     customer: string,
     *     to: string,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cuentas-por-cobrar/whatsapp-collection-reminder
     */
    public function whatsapp(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/collection_reminders/whatsapp', ['body' => $params, 'idempotent' => true], $options);
    }
}
