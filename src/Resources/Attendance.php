<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Asistencia: $fiscalisto->attendance.
 */
final class Attendance
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Ver la asistencia de un periodo
     *
     * El registro de jornada del emisor (LFT art. 132) del periodo, por empleado: minutos
     * trabajados contra su horario, faltas, retardos, días sin salida, marcas con notas y horas
     * extra dobles y triples por semana. Con employee, también cada día y cada marca (con sus
     * correcciones). Hasta 366 días (un año) a la vez.
     *
     * GET /v1/attendance
     *
     * @param array{issuer?: string, from: string, to: string, employee?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'attendance_report',
     *     livemode: bool,
     *     issuer: string,
     *     from: string,
     *     to: string,
     *     overtime_approval: bool,
     *     overtime_policy: 'approval'|'all'|'none',
     *     ordinary_week_hours: int,
     *     weekly_hours: int|null,
     *     daily_jornada: 'agreed'|'law',
     *     lates_per_absence: int|null,
     *     lates_scope: 'period'|'month',
     *     employees: list<array{employee: string, name: string, number: string|null, place: string|null, worked_minutes: int, scheduled_minutes: int, absences: int, disability_days: int, disability_by_type: array<string, mixed>, vacation_days: int, late_count: int, late_minutes: int, lates_absences: int, early_leave_count: int, early_leave_minutes: int, incomplete_days: int, flagged_marks: int, overtime_double_minutes: int, overtime_triple_minutes: int, overtime_minutes: int, week_excess_minutes: int, guardia_excess_minutes: int, unapproved_overtime_minutes: int, rejected_overtime_minutes: int, rest_days_worked: int, holidays_worked: int, sundays_worked: int, weeks_confirmed: int, weeks_disputed: list<array<string, mixed>>, days: list<array<string, mixed>>|null, marks: list<array<string, mixed>>|null}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/get-attendance
     */
    public function get(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/attendance', ['query' => $params], $options);
    }

    /**
     * Registrar una marca
     *
     * Una entrada o salida que viene de otro reloj checador. Queda con method api y su motivo, y
     * el empleado la ve en su enlace. Una marca igual del mismo empleado dentro de 60 segundos no
     * se duplica.
     *
     * POST /v1/attendance/marks
     *
     * @param array{employee: string, kind: 'in'|'out', at: string, reason?: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'attendance_mark',
     *     employee: string,
     *     kind: 'in'|'out',
     *     at: string,
     *     date: string,
     *     time: string,
     *     method: 'kiosk_qr'|'kiosk_pin'|'printed_qr'|'remote'|'manual'|'api',
     *     place: string|null,
     *     distance_m: float|int|null,
     *     flags: list<'no_location'|'far'|'imprecise'|'remote'|'new_device'|'offline'|'code_time'|'clock_skew'|'no_photo'>,
     *     reason: string|null,
     *     created_by: string|null,
     *     voided: bool,
     *     void_reason: string|null,
     *     voided_by: string|null,
     *     voided_at: string|null,
     *     photo: bool,
     *     photo_taken_at: string|null,
     *     kiosk: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/create-attendance-mark
     */
    public function createMark(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/attendance/marks', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Quitar una marca
     *
     * La marca deja de contar y queda tachada con su motivo, quién y cuándo (nunca se borra). En
     * la app se puede restaurar.
     *
     * POST /v1/attendance/marks/{id}/void
     *
     * @param string $id
     * @param array{reason: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'attendance_mark',
     *     employee: string,
     *     kind: 'in'|'out',
     *     at: string,
     *     date: string,
     *     time: string,
     *     method: 'kiosk_qr'|'kiosk_pin'|'printed_qr'|'remote'|'manual'|'api',
     *     place: string|null,
     *     distance_m: float|int|null,
     *     flags: list<'no_location'|'far'|'imprecise'|'remote'|'new_device'|'offline'|'code_time'|'clock_skew'|'no_photo'>,
     *     reason: string|null,
     *     created_by: string|null,
     *     voided: bool,
     *     void_reason: string|null,
     *     voided_by: string|null,
     *     voided_at: string|null,
     *     photo: bool,
     *     photo_taken_at: string|null,
     *     kiosk: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/void-attendance-mark
     */
    public function voidMark(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/attendance/marks/' . rawurlencode($id) . '/void', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Autorizar o rechazar horas extra
     *
     * Hasta cuántos minutos de horas extra de un día de un empleado cuentan para la nómina, antes
     * o después de ese día, o rechazarlas todas (rejected: true, con comment). minutes null quita
     * la decisión. Con la regla de horas extra «Necesitan autorización», lo que nadie autorizó
     * queda en el registro como sin autorizar.
     *
     * POST /v1/attendance/overtime
     *
     * @param array{
     *     employee: string,
     *     date: string,
     *     minutes: int|null,
     *     rejected?: bool,
     *     comment?: string,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'attendance_overtime',
     *     livemode: bool,
     *     employee: string,
     *     date: string,
     *     minutes: int|null,
     *     rejected: bool,
     *     comment: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/approve-attendance-overtime
     */
    public function approveOvertime(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/attendance/overtime', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar los turnos
     *
     * Los turnos de Asistencia › Turnos (ats_…), los archivados también: sus tramos, sus minutos y
     * su jornada por ley (diurna, nocturna o mixta, LFT art. 60) con lo que dice la ley de ellos.
     *
     * GET /v1/attendance/shifts
     *
     * @param array{limit?: int, starting_after?: string, issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'attendance_shift', name: string, color: 'teal'|'blue'|'violet'|'amber'|'rose'|'slate', segments: list<array<string, mixed>>, break_minutes: int, break_paid: bool, long_shift: bool, minutes: int, jornada: 'diurna'|'nocturna'|'mixta', overnight: bool, warnings: list<string>, archived: bool}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/list-attendance-shifts
     */
    public function listShifts(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/attendance/shifts', $params, $options);
    }

    /**
     * Crear un turno
     *
     * Un turno con uno a tres tramos (con dos o tres es partido: el tiempo entre tramos no es
     * jornada); un tramo puede pasar de la medianoche. Se guarda aunque pase de la jornada del
     * art. 61 (con el acuerdo del trabajador, art. 58) y lo dice en warnings.
     *
     * POST /v1/attendance/shifts
     *
     * @param array{
     *     issuer?: string,
     *     name: string,
     *     segments: list<array{start: string, end: string}>,
     *     break_minutes?: int,
     *     break_paid?: bool,
     *     color?: 'teal'|'blue'|'violet'|'amber'|'rose'|'slate',
     *     long_shift?: bool,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'attendance_shift',
     *     name: string,
     *     color: 'teal'|'blue'|'violet'|'amber'|'rose'|'slate',
     *     segments: list<array{start: string, end: string}>,
     *     break_minutes: int,
     *     break_paid: bool,
     *     long_shift: bool,
     *     minutes: int,
     *     jornada: 'diurna'|'nocturna'|'mixta',
     *     overnight: bool,
     *     warnings: list<string>,
     *     archived: bool,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/create-attendance-shift
     */
    public function createShift(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/attendance/shifts', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Cambiar un turno
     *
     * Cambia lo que mande y deja lo demás. Cambiar sus horas cambia los días que lo tienen desde
     * hoy; archived: true lo archiva.
     *
     * POST /v1/attendance/shifts/{id}
     *
     * @param string $id
     * @param array{
     *     name?: string,
     *     segments?: list<array{start: string, end: string}>,
     *     break_minutes?: int,
     *     break_paid?: bool,
     *     color?: 'teal'|'blue'|'violet'|'amber'|'rose'|'slate',
     *     long_shift?: bool,
     *     archived?: bool,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'attendance_shift',
     *     name: string,
     *     color: 'teal'|'blue'|'violet'|'amber'|'rose'|'slate',
     *     segments: list<array{start: string, end: string}>,
     *     break_minutes: int,
     *     break_paid: bool,
     *     long_shift: bool,
     *     minutes: int,
     *     jornada: 'diurna'|'nocturna'|'mixta',
     *     overnight: bool,
     *     warnings: list<string>,
     *     archived: bool,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/update-attendance-shift
     */
    public function updateShift(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/attendance/shifts/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar los roles de turnos
     *
     * Los roles de turnos (atr_…), los archivados también: el ciclo de turnos y descansos, el
     * promedio a la semana y el aviso del art. 69 si pasan más de seis días de trabajo sin
     * descanso.
     *
     * GET /v1/attendance/rotations
     *
     * @param array{limit?: int, starting_after?: string, issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'attendance_rotation', name: string, days: list<string|null>, week_minutes: int, warning: string|null, archived: bool}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/list-attendance-rotations
     */
    public function listRotations(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/attendance/rotations', $params, $options);
    }

    /**
     * Crear un rol de turnos
     *
     * Un ciclo de turnos y descansos en orden que vuelve a empezar al terminar (4×4: cuatro días
     * un turno y cuatro null). A cada empleado se le pone en la app, en Asistencia › Personas, con
     * el día en que cae su día 1.
     *
     * POST /v1/attendance/rotations
     *
     * @param array{issuer?: string, name: string, days: list<string|null>} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'attendance_rotation',
     *     name: string,
     *     days: list<string|null>,
     *     week_minutes: int,
     *     warning: string|null,
     *     archived: bool,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/create-attendance-rotation
     */
    public function createRotation(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/attendance/rotations', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Cambiar un rol de turnos
     *
     * Cambia su nombre o su ciclo; archived: true lo archiva.
     *
     * POST /v1/attendance/rotations/{id}
     *
     * @param string $id
     * @param array{name?: string, days?: list<string|null>, archived?: bool} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'attendance_rotation',
     *     name: string,
     *     days: list<string|null>,
     *     week_minutes: int,
     *     warning: string|null,
     *     archived: bool,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/update-attendance-rotation
     */
    public function updateRotation(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/attendance/rotations/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Ver las reglas de asistencia
     *
     * Como Asistencia › Horario y reglas y Reloj checador: la tolerancia, la jornada de la
     * empresa, cómo llegan las horas extra a la nómina, los días festivos propios, cuánto se
     * aceptan las marcas sin conexión, cómo se checa (formas, ubicación, foto), si solo funcionan
     * checadores aprobados y la apariencia del checador.
     *
     * GET /v1/attendance/settings
     *
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'attendance_settings',
     *     livemode: bool,
     *     issuer: string,
     *     tolerance_minutes: int,
     *     default_schedule: list<array{start: string, end: string, break_minutes: int, segments: list<array<string, mixed>>, break_paid: bool}|null>,
     *     extra_holidays: array<string, mixed>,
     *     week_confirm: bool,
     *     overtime_policy: 'approval'|'all'|'none',
     *     weekly_hours: int|null,
     *     daily_jornada: 'agreed'|'law',
     *     offline_hours: int,
     *     methods: list<'kiosk_qr'|'printed_qr'|'kiosk_pin'|'remote'>,
     *     location_policy: 'off'|'flag'|'block',
     *     photo_policy: 'off'|'optional'|'required',
     *     photo_days: int,
     *     photo_privacy_accepted_at: string|null,
     *     approved_kiosks_only: bool,
     *     brand_logo: bool,
     *     brand_color: 'teal'|'blue'|'violet'|'amber'|'rose'|'slate'|null,
     *     welcome_message: string|null,
     *     overtime_tolerance_minutes: int|null,
     *     early_leave_tolerance_minutes: int|null,
     *     round_minutes: int,
     *     round_mode: 'nearest'|'company'|'employee',
     *     early_arrival_overtime: bool,
     *     overtime_block_minutes: int,
     *     lates_per_absence: int|null,
     *     lates_scope: 'period'|'month',
     *     pair_hours: int,
     *     guardia_overtime: bool,
     *     correction_requests: bool,
     *     correction_days: int,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/get-attendance-settings
     */
    public function getSettings(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/attendance/settings', ['query' => $params], $options);
    }

    /**
     * Cambiar las reglas de asistencia
     *
     * Cambia solo lo que manda. Son de toda la empresa: una llave limitada a algunos emisores no
     * las cambia (issuer_not_allowed). Un horario que la ley no permite, o pedir foto sin aceptar
     * antes el aviso de privacidad (photo_privacy_ack): 400 attendance_invalid.
     *
     * POST /v1/attendance/settings
     *
     * @param array{
     *     issuer?: string,
     *     tolerance_minutes?: int,
     *     default_schedule?: list<array{start: string, end: string, break_minutes: int, segments?: list<array{start: string, end: string}>, break_paid?: bool}|null>,
     *     extra_holidays?: array<string, mixed>,
     *     week_confirm?: bool,
     *     overtime_policy?: 'approval'|'all'|'none',
     *     weekly_hours?: int|null,
     *     daily_jornada?: 'agreed'|'law',
     *     offline_hours?: int,
     *     methods?: list<'kiosk_qr'|'printed_qr'|'kiosk_pin'|'remote'>,
     *     location_policy?: 'off'|'flag'|'block',
     *     photo_policy?: 'off'|'optional'|'required',
     *     photo_days?: int,
     *     photo_privacy_ack?: bool,
     *     approved_kiosks_only?: bool,
     *     brand_logo?: bool,
     *     brand_color?: 'teal'|'blue'|'violet'|'amber'|'rose'|'slate'|null,
     *     welcome_message?: string|null,
     *     overtime_tolerance_minutes?: int|null,
     *     early_leave_tolerance_minutes?: int|null,
     *     round_minutes?: int,
     *     round_mode?: 'nearest'|'company'|'employee',
     *     early_arrival_overtime?: bool,
     *     overtime_block_minutes?: int,
     *     lates_per_absence?: int|null,
     *     lates_scope?: 'period'|'month',
     *     pair_hours?: int,
     *     guardia_overtime?: bool,
     *     correction_requests?: bool,
     *     correction_days?: int,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'attendance_settings',
     *     livemode: bool,
     *     issuer: string,
     *     tolerance_minutes: int,
     *     default_schedule: list<array{start: string, end: string, break_minutes: int, segments: list<array<string, mixed>>, break_paid: bool}|null>,
     *     extra_holidays: array<string, mixed>,
     *     week_confirm: bool,
     *     overtime_policy: 'approval'|'all'|'none',
     *     weekly_hours: int|null,
     *     daily_jornada: 'agreed'|'law',
     *     offline_hours: int,
     *     methods: list<'kiosk_qr'|'printed_qr'|'kiosk_pin'|'remote'>,
     *     location_policy: 'off'|'flag'|'block',
     *     photo_policy: 'off'|'optional'|'required',
     *     photo_days: int,
     *     photo_privacy_accepted_at: string|null,
     *     approved_kiosks_only: bool,
     *     brand_logo: bool,
     *     brand_color: 'teal'|'blue'|'violet'|'amber'|'rose'|'slate'|null,
     *     welcome_message: string|null,
     *     overtime_tolerance_minutes: int|null,
     *     early_leave_tolerance_minutes: int|null,
     *     round_minutes: int,
     *     round_mode: 'nearest'|'company'|'employee',
     *     early_arrival_overtime: bool,
     *     overtime_block_minutes: int,
     *     lates_per_absence: int|null,
     *     lates_scope: 'period'|'month',
     *     pair_hours: int,
     *     guardia_overtime: bool,
     *     correction_requests: bool,
     *     correction_days: int,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/update-attendance-settings
     */
    public function updateSettings(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/attendance/settings', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar lugares de asistencia
     *
     * Los lugares donde se marca (una planta, una tienda), con su ubicación y radio, su checador y
     * los archivados. Todos en una página.
     *
     * GET /v1/attendance/sites
     *
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{id: string, livemode: bool, object: 'attendance_site', name: string, branch: string|null, zone: string, latitude: float|int|null, longitude: float|int|null, radius_m: int, ask_location: bool, kiosk_pin: bool, methods: list<'kiosk_qr'|'printed_qr'|'kiosk_pin'|'remote'>|null, location_policy: 'off'|'flag'|'block'|null, photo_policy: 'off'|'optional'|'required'|null, offline_hours: int|null, rules: array<string, mixed>, tolerance_minutes: int|null, overtime_tolerance_minutes: int|null, early_leave_tolerance_minutes: int|null, round_minutes: int|null, round_mode: 'nearest'|'company'|'employee'|null, calculation_rules: array<string, mixed>, kiosk_url: string|null, archived: bool}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/list-attendance-sites
     */
    public function listSites(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/attendance/sites', ['query' => $params], $options);
    }

    /**
     * Crear un lugar de asistencia
     *
     * Un lugar donde se marca: con latitude y longitude, las marcas por teléfono deben estar a
     * menos de radius_m. Hasta 200.
     *
     * POST /v1/attendance/sites
     *
     * @param array{
     *     issuer?: string,
     *     name: string,
     *     branch?: string|null,
     *     zone?: 'America/Mexico_City'|'America/Cancun'|'America/Hermosillo'|'America/Mazatlan'|'America/Tijuana'|'America/Chihuahua'|'America/Ciudad_Juarez'|'America/Matamoros',
     *     latitude?: float|int|null,
     *     longitude?: float|int|null,
     *     radius_m?: int,
     *     ask_location?: bool,
     *     kiosk_pin?: bool,
     *     methods?: list<'kiosk_qr'|'printed_qr'|'kiosk_pin'|'remote'>|null,
     *     location_policy?: 'off'|'flag'|'block'|null,
     *     photo_policy?: 'off'|'optional'|'required'|null,
     *     offline_hours?: int|null,
     *     tolerance_minutes?: int|null,
     *     overtime_tolerance_minutes?: int|null,
     *     early_leave_tolerance_minutes?: int|null,
     *     round_minutes?: int|null,
     *     round_mode?: 'nearest'|'company'|'employee'|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'attendance_site',
     *     name: string,
     *     branch: string|null,
     *     zone: string,
     *     latitude: float|int|null,
     *     longitude: float|int|null,
     *     radius_m: int,
     *     ask_location: bool,
     *     kiosk_pin: bool,
     *     methods: list<'kiosk_qr'|'printed_qr'|'kiosk_pin'|'remote'>|null,
     *     location_policy: 'off'|'flag'|'block'|null,
     *     photo_policy: 'off'|'optional'|'required'|null,
     *     offline_hours: int|null,
     *     rules: array{methods: list<'kiosk_qr'|'printed_qr'|'kiosk_pin'|'remote'>, location_policy: 'off'|'flag'|'block', photo_policy: 'off'|'optional'|'required', offline_hours: int},
     *     tolerance_minutes: int|null,
     *     overtime_tolerance_minutes: int|null,
     *     early_leave_tolerance_minutes: int|null,
     *     round_minutes: int|null,
     *     round_mode: 'nearest'|'company'|'employee'|null,
     *     calculation_rules: array{tolerance_minutes: int, overtime_tolerance_minutes: int, early_leave_tolerance_minutes: int, round_minutes: int, round_mode: 'nearest'|'company'|'employee'},
     *     kiosk_url: string|null,
     *     archived: bool,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/create-attendance-site
     */
    public function createSite(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/attendance/sites', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Actualizar un lugar de asistencia
     *
     * Cambia solo lo que manda; con archived: true lo archiva y su checador deja de funcionar. Sus
     * reglas (methods, location_policy, photo_policy, offline_hours) son suyas; null vuelve a las
     * de la empresa.
     *
     * POST /v1/attendance/sites/{id}
     *
     * @param string $id
     * @param array{
     *     name?: string,
     *     branch?: string|null,
     *     zone?: 'America/Mexico_City'|'America/Cancun'|'America/Hermosillo'|'America/Mazatlan'|'America/Tijuana'|'America/Chihuahua'|'America/Ciudad_Juarez'|'America/Matamoros',
     *     latitude?: float|int|null,
     *     longitude?: float|int|null,
     *     radius_m?: int,
     *     ask_location?: bool,
     *     kiosk_pin?: bool,
     *     methods?: list<'kiosk_qr'|'printed_qr'|'kiosk_pin'|'remote'>|null,
     *     location_policy?: 'off'|'flag'|'block'|null,
     *     photo_policy?: 'off'|'optional'|'required'|null,
     *     offline_hours?: int|null,
     *     tolerance_minutes?: int|null,
     *     overtime_tolerance_minutes?: int|null,
     *     early_leave_tolerance_minutes?: int|null,
     *     round_minutes?: int|null,
     *     round_mode?: 'nearest'|'company'|'employee'|null,
     *     archived?: bool,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'attendance_site',
     *     name: string,
     *     branch: string|null,
     *     zone: string,
     *     latitude: float|int|null,
     *     longitude: float|int|null,
     *     radius_m: int,
     *     ask_location: bool,
     *     kiosk_pin: bool,
     *     methods: list<'kiosk_qr'|'printed_qr'|'kiosk_pin'|'remote'>|null,
     *     location_policy: 'off'|'flag'|'block'|null,
     *     photo_policy: 'off'|'optional'|'required'|null,
     *     offline_hours: int|null,
     *     rules: array{methods: list<'kiosk_qr'|'printed_qr'|'kiosk_pin'|'remote'>, location_policy: 'off'|'flag'|'block', photo_policy: 'off'|'optional'|'required', offline_hours: int},
     *     tolerance_minutes: int|null,
     *     overtime_tolerance_minutes: int|null,
     *     early_leave_tolerance_minutes: int|null,
     *     round_minutes: int|null,
     *     round_mode: 'nearest'|'company'|'employee'|null,
     *     calculation_rules: array{tolerance_minutes: int, overtime_tolerance_minutes: int, early_leave_tolerance_minutes: int, round_minutes: int, round_mode: 'nearest'|'company'|'employee'},
     *     kiosk_url: string|null,
     *     archived: bool,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/update-attendance-site
     */
    public function updateSite(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/attendance/sites/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Ver la asistencia de un empleado
     *
     * Dónde marca un empleado (emp_…), su horario (el propio o el de la empresa), su rol de turnos
     * y si puede marcar desde casa.
     *
     * GET /v1/attendance/people/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'attendance_person',
     *     livemode: bool,
     *     employee: string,
     *     site: string|null,
     *     own_schedule: bool,
     *     schedule: list<array{start: string, end: string, break_minutes: int, segments: list<array<string, mixed>>, break_paid: bool}|null>,
     *     rotation: string|null,
     *     rotation_start: string|null,
     *     remote_allowed: bool,
     *     exempt: bool,
     *     methods: list<'kiosk_qr'|'printed_qr'|'kiosk_pin'>|null,
     *     photo_policy: 'off'|'optional'|'required'|null,
     *     rules: array{methods: list<'kiosk_qr'|'printed_qr'|'kiosk_pin'|'remote'>, location_policy: 'off'|'flag'|'block', photo_policy: 'off'|'optional'|'required', offline_hours: int, remote: bool},
     *     has_link: bool,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/get-attendance-person
     */
    public function getPerson(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/attendance/people/' . rawurlencode($id), [], $options);
    }

    /**
     * Cambiar la asistencia de un empleado
     *
     * Su lugar, su horario propio (null: el de la empresa), su rol de turnos (desde un día), home
     * office, sus formas de checar y su foto al checar (null: las de su lugar); lo que no mande
     * queda igual.
     *
     * POST /v1/attendance/people/{id}
     *
     * @param string $id
     * @param array{
     *     site?: string|null,
     *     schedule?: list<array{start: string, end: string, break_minutes: int, segments?: list<array{start: string, end: string}>, break_paid?: bool}|null>|null,
     *     rotation?: array{id: string, start: string}|null,
     *     remote_allowed?: bool,
     *     exempt?: bool,
     *     methods?: list<'kiosk_qr'|'printed_qr'|'kiosk_pin'>|null,
     *     photo_policy?: 'off'|'optional'|'required'|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'attendance_person',
     *     livemode: bool,
     *     employee: string,
     *     site: string|null,
     *     own_schedule: bool,
     *     schedule: list<array{start: string, end: string, break_minutes: int, segments: list<array<string, mixed>>, break_paid: bool}|null>,
     *     rotation: string|null,
     *     rotation_start: string|null,
     *     remote_allowed: bool,
     *     exempt: bool,
     *     methods: list<'kiosk_qr'|'printed_qr'|'kiosk_pin'>|null,
     *     photo_policy: 'off'|'optional'|'required'|null,
     *     rules: array{methods: list<'kiosk_qr'|'printed_qr'|'kiosk_pin'|'remote'>, location_policy: 'off'|'flag'|'block', photo_policy: 'off'|'optional'|'required', offline_hours: int, remote: bool},
     *     has_link: bool,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/update-attendance-person
     */
    public function updatePerson(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/attendance/people/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar los checadores
     *
     * Las tabletas de Reloj checador › Checadores (akc_…): las aprobadas, las que esperan
     * aprobación (con el código que muestran) y las dadas de baja. Todas en una página.
     *
     * GET /v1/attendance/kiosks
     *
     * @param array{issuer?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'list',
     *     data: list<array{id: string, livemode: bool, object: 'attendance_kiosk', site: string, place: string|null, name: string|null, status: 'pending'|'approved'|'revoked', code: string|null, user_agent: string|null, requested_at: string, approved_at: string|null, approved_by: string|null, revoked_at: string|null, last_seen_at: string|null}>,
     *     has_more: bool,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/list-attendance-kiosks
     */
    public function listKiosks(array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/attendance/kiosks', ['query' => $params], $options);
    }

    /**
     * Aprobar un checador
     *
     * Aprueba la tableta que muestra code al abrir el checador de un lugar (el código dura 30
     * minutos), con un nombre. Desde ahí acepta NIP y marcas sin conexión aunque «Solo checadores
     * aprobados» esté activo.
     *
     * POST /v1/attendance/kiosks/approve
     *
     * @param array{issuer?: string, code: string, name?: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'attendance_kiosk',
     *     site: string,
     *     place: string|null,
     *     name: string|null,
     *     status: 'pending'|'approved'|'revoked',
     *     code: string|null,
     *     user_agent: string|null,
     *     requested_at: string,
     *     approved_at: string|null,
     *     approved_by: string|null,
     *     revoked_at: string|null,
     *     last_seen_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/approve-attendance-kiosk
     */
    public function approveKiosk(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/attendance/kiosks/approve', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Cambiar o dar de baja un checador
     *
     * Le cambia el nombre, o con revoked: true lo da de baja (o rechaza uno que espera): deja de
     * funcionar al momento y hay que aprobarlo de nuevo.
     *
     * POST /v1/attendance/kiosks/{id}
     *
     * @param string $id
     * @param array{name?: string, revoked?: true} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'attendance_kiosk',
     *     site: string,
     *     place: string|null,
     *     name: string|null,
     *     status: 'pending'|'approved'|'revoked',
     *     code: string|null,
     *     user_agent: string|null,
     *     requested_at: string,
     *     approved_at: string|null,
     *     approved_by: string|null,
     *     revoked_at: string|null,
     *     last_seen_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/update-attendance-kiosk
     */
    public function updateKiosk(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/attendance/kiosks/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar las marcas rechazadas
     *
     * Las marcas que el Reloj checador rechazó por sus reglas (forma de checar no permitida, fuera
     * del radio, sin ubicación, sin foto, checador no aprobado), de la más nueva a la más vieja.
     * Por omisión los últimos 30 días.
     *
     * GET /v1/attendance/refusals
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     from?: string,
     *     employee?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'attendance_refusal', employee: string|null, name: string|null, at: string, date: string, time: string, site: string|null, place: string|null, kiosk: string|null, method: 'kiosk_qr'|'kiosk_pin'|'printed_qr'|'remote'|'manual'|'api', reason: 'method'|'far'|'no_location'|'photo'|'kiosk', message: string, distance_m: float|int|null, accuracy_m: float|int|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/list-attendance-refusals
     */
    public function listRefusals(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/attendance/refusals', $params, $options);
    }

    /**
     * Listar el historial de cambios
     *
     * Cada cambio al registro y a sus reglas, del más nuevo al más viejo: marcas agregadas,
     * cambiadas, quitadas o restauradas, notas de día (vacaciones, incapacidades…), horas extra
     * autorizadas o rechazadas, correcciones pedidas por el empleado, semanas confirmadas y
     * cambios de reglas, lugares, turnos y checadores, con quién, cuándo y por qué. Solo se lee:
     * nadie lo puede cambiar ni borrar.
     *
     * GET /v1/attendance/audit
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     employee?: string,
     *     kind?: string,
     *     from?: string,
     *     to?: string,
     *     day_from?: string,
     *     day_to?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'attendance_change', at: string, employee: string|null, name: string|null, date: string|null, kind: 'marks'|'days'|'overtime'|'requests'|'weeks'|'rules'|'kiosks', entity: 'mark'|'day'|'overtime'|'settings'|'site'|'person'|'kiosk'|'week'|'request'|'shift', action: string, text: string, before: array<string, mixed>|null, after: array<string, mixed>|null, reason: string|null, by: string|null, source: 'app'|'api'|'employee'|'system'}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/list-attendance-audit
     */
    public function listAudit(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/attendance/audit', $params, $options);
    }

    /**
     * Listar las correcciones pedidas
     *
     * Las correcciones que los empleados pidieron desde su enlace (una marca que olvidaron o que
     * hicieron mal, con su motivo), de la más nueva a la más vieja. Por omisión solo las que
     * esperan respuesta.
     *
     * GET /v1/attendance/requests
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     issuer?: string,
     *     status?: string,
     *     employee?: string,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'attendance_request', employee: string, name: string|null, date: string, kind: 'in'|'out', at: string, time: string, type: 'forgot'|'wrong'|'elsewhere', mark: string|null, reason: string, status: 'pending'|'approved'|'rejected', created_at: string, resolved_at: string|null, resolved_by: string|null, comment: string|null, result_mark: string|null}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/list-attendance-requests
     */
    public function listRequests(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/attendance/requests', $params, $options);
    }

    /**
     * Aprobar o rechazar una corrección
     *
     * Aprobada, se hace la marca que pidió el empleado (o se cambia la que estaba mal, que queda
     * tachada) con su motivo; rechazada, no se hace nada y el empleado ve comment en su enlace.
     * Las dos quedan en el historial y le llega un aviso al empleado. Una corrección se resuelve
     * una sola vez.
     *
     * POST /v1/attendance/requests/{id}
     *
     * @param string $id
     * @param array{status: 'approved'|'rejected', comment?: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'attendance_request',
     *     employee: string,
     *     name: string|null,
     *     date: string,
     *     kind: 'in'|'out',
     *     at: string,
     *     time: string,
     *     type: 'forgot'|'wrong'|'elsewhere',
     *     mark: string|null,
     *     reason: string,
     *     status: 'pending'|'approved'|'rejected',
     *     created_at: string,
     *     resolved_at: string|null,
     *     resolved_by: string|null,
     *     comment: string|null,
     *     result_mark: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/resolve-attendance-request
     */
    public function resolveRequest(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/attendance/requests/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Ver el calendario de turnos
     *
     * El turno de cada empleado cada día de un mes y de dónde sale: un cambio puesto en el
     * calendario, su rol de turnos o su horario de la semana.
     *
     * GET /v1/attendance/calendar
     *
     * @param array{issuer?: string, month: string, employee?: string} $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'attendance_calendar',
     *     livemode: bool,
     *     issuer: string,
     *     month: string,
     *     from: string,
     *     to: string,
     *     daily_jornada: 'agreed'|'law',
     *     employees: list<array{employee: string, name: string, number: string|null, rotation: string|null, warning: string|null, days: list<array<string, mixed>>}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/get-attendance-calendar
     */
    public function getCalendar(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/attendance/calendar', ['query' => $params], $options);
    }

    /**
     * Poner turnos en el calendario
     *
     * Pone un turno (o descanso, shift null) en unos días de unos empleados, y gana sobre su rol y
     * su horario: un cambio de turno, un descanso extra. clear: true lo quita y esos días vuelven
     * a su rol u horario. Hasta 62 días y 500 empleados a la vez.
     *
     * POST /v1/attendance/calendar
     *
     * @param array{
     *     employees: list<string>,
     *     dates: list<string>,
     *     shift: string|null,
     *     clear?: bool,
     *     comment?: string,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'attendance_calendar_change',
     *     livemode: bool,
     *     issuer: string,
     *     employees: int,
     *     days: int,
     *     shift: string|null,
     *     cleared: bool,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/asistencia/set-attendance-calendar
     */
    public function setCalendar(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/attendance/calendar', ['body' => $params, 'idempotent' => true], $options);
    }
}
