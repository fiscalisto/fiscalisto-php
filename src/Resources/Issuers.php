<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto\Resources;

use Fiscalisto\Collection;
use Fiscalisto\Core;
use Fiscalisto\FiscalistoException;

/**
 * Emisores: $fiscalisto->issuers.
 */
final class Issuers
{
    public function __construct(private readonly Core $client)
    {
    }

    /**
     * Crear un emisor
     *
     * Agrega un RFC que va a timbrar. Después suba su CSD (POST /v1/issuers/{id}/certificates) y,
     * solo en producción, firme una vez el contrato con el PAC con su e.firma (POST
     * /v1/issuers/{id}/efirma).
     *
     * POST /v1/issuers
     *
     * @param array{
     *     tax_id: string,
     *     legal_name: string,
     *     tax_system: string,
     *     zip: string,
     *     employer_registration?: string|null,
     *     employer_registrations?: list<array{registration: string, label?: string|null, imss_guide?: string|null, risk_premium?: float|int|null, is_default?: bool}>,
     *     curp?: string|null,
     *     donation_authorization?: array{number: string, date: string}|null,
     *     metadata?: array<string, mixed>,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'issuer',
     *     source: 'api'|'empresa',
     *     type: 'own'|'connected'|'portal',
     *     tax_id: string,
     *     legal_name: string|null,
     *     tax_system: string|null,
     *     zip: string|null,
     *     status: 'active'|'needs_certificate'|'certificate_expired'|'needs_efirma'|'archived',
     *     requirement: string|null,
     *     certificate: array{serial_number: string|null, expires_at: string|null}|null,
     *     sat_downloads: array{available: bool, efirma_expires_at: string|null},
     *     employer_registration: string|null,
     *     employer_registrations: list<array{registration: string, label: string|null, imss_guide: string|null, risk_premium: float|int|null, is_default: bool}>,
     *     curp: string|null,
     *     donation_authorization: array{number: string, date: string|null}|null,
     *     stamps_as: string,
     *     sandbox: string|null,
     *     test_clock: array{frozen_time: string}|null,
     *     created_at: string|null,
     *     archived_at: string|null,
     *     metadata: array<string, mixed>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/emisores/create-issuer
     */
    public function create(array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/issuers', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Listar emisores
     *
     * Los emisores de la cuenta en el modo de la llave, los más recientes primero. Una llave
     * limitada a algunos emisores solo ve los suyos.
     *
     * GET /v1/issuers
     *
     * @param array{
     *     limit?: int,
     *     starting_after?: string,
     *     tax_id?: string,
     *     include_archived?: bool,
     *     'created[gte]'?: string,
     *     'created[gt]'?: string,
     *     'created[lte]'?: string,
     *     'created[lt]'?: string,
     *     metadata?: array<string, mixed>,
     * } $params
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return Collection<array{id: string, livemode: bool, object: 'issuer', source: 'api'|'empresa', type: 'own'|'connected'|'portal', tax_id: string, legal_name: string|null, tax_system: string|null, zip: string|null, status: 'active'|'needs_certificate'|'certificate_expired'|'needs_efirma'|'archived', requirement: string|null, certificate: array<string, mixed>|null, sat_downloads: array<string, mixed>, employer_registration: string|null, employer_registrations: list<array<string, mixed>>, curp: string|null, donation_authorization: array<string, mixed>|null, stamps_as: string, sandbox: string|null, test_clock: array<string, mixed>|null, created_at: string|null, archived_at: string|null, metadata: array<string, mixed>}>
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/emisores/list-issuers
     */
    public function list(array $params = [], array $options = []): Collection
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->list('/v1/issuers', $params, $options);
    }

    /**
     * Ver un emisor
     *
     * Un emisor: sus datos fiscales, si ya puede timbrar (status, CSD y contrato con el PAC) y su
     * registro patronal.
     *
     * GET /v1/issuers/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'issuer',
     *     source: 'api'|'empresa',
     *     type: 'own'|'connected'|'portal',
     *     tax_id: string,
     *     legal_name: string|null,
     *     tax_system: string|null,
     *     zip: string|null,
     *     status: 'active'|'needs_certificate'|'certificate_expired'|'needs_efirma'|'archived',
     *     requirement: string|null,
     *     certificate: array{serial_number: string|null, expires_at: string|null}|null,
     *     sat_downloads: array{available: bool, efirma_expires_at: string|null},
     *     employer_registration: string|null,
     *     employer_registrations: list<array{registration: string, label: string|null, imss_guide: string|null, risk_premium: float|int|null, is_default: bool}>,
     *     curp: string|null,
     *     donation_authorization: array{number: string, date: string|null}|null,
     *     stamps_as: string,
     *     sandbox: string|null,
     *     test_clock: array{frozen_time: string}|null,
     *     created_at: string|null,
     *     archived_at: string|null,
     *     metadata: array<string, mixed>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/emisores/get-issuer
     */
    public function get(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/issuers/' . rawurlencode($id), [], $options);
    }

    /**
     * Actualizar un emisor
     *
     * Solo cambia lo que mande. El RFC no cambia: cree otro emisor.
     *
     * POST /v1/issuers/{id}
     *
     * @param string $id
     * @param array{
     *     legal_name?: string,
     *     tax_system?: string,
     *     zip?: string,
     *     employer_registration?: string|null,
     *     employer_registrations?: list<array{registration: string, label?: string|null, imss_guide?: string|null, risk_premium?: float|int|null, is_default?: bool}>,
     *     curp?: string|null,
     *     donation_authorization?: array{number: string, date: string}|null,
     *     metadata?: array<string, mixed>|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'issuer',
     *     source: 'api'|'empresa',
     *     type: 'own'|'connected'|'portal',
     *     tax_id: string,
     *     legal_name: string|null,
     *     tax_system: string|null,
     *     zip: string|null,
     *     status: 'active'|'needs_certificate'|'certificate_expired'|'needs_efirma'|'archived',
     *     requirement: string|null,
     *     certificate: array{serial_number: string|null, expires_at: string|null}|null,
     *     sat_downloads: array{available: bool, efirma_expires_at: string|null},
     *     employer_registration: string|null,
     *     employer_registrations: list<array{registration: string, label: string|null, imss_guide: string|null, risk_premium: float|int|null, is_default: bool}>,
     *     curp: string|null,
     *     donation_authorization: array{number: string, date: string|null}|null,
     *     stamps_as: string,
     *     sandbox: string|null,
     *     test_clock: array{frozen_time: string}|null,
     *     created_at: string|null,
     *     archived_at: string|null,
     *     metadata: array<string, mixed>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/emisores/update-issuer
     */
    public function update(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/issuers/' . rawurlencode($id), ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Archivar un emisor
     *
     * Deja de timbrar; sus comprobantes se quedan. Archivarlo no borra su CSD ni su e.firma:
     * siguen guardados, cifrados, para poder cancelar sus facturas. Para borrarlos, antes o
     * después de archivarlo, use DELETE /v1/issuers/{id}/certificates y DELETE
     * /v1/issuers/{id}/efirma.
     *
     * DELETE /v1/issuers/{id}
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'issuer',
     *     source: 'api'|'empresa',
     *     type: 'own'|'connected'|'portal',
     *     tax_id: string,
     *     legal_name: string|null,
     *     tax_system: string|null,
     *     zip: string|null,
     *     status: 'active'|'needs_certificate'|'certificate_expired'|'needs_efirma'|'archived',
     *     requirement: string|null,
     *     certificate: array{serial_number: string|null, expires_at: string|null}|null,
     *     sat_downloads: array{available: bool, efirma_expires_at: string|null},
     *     employer_registration: string|null,
     *     employer_registrations: list<array{registration: string, label: string|null, imss_guide: string|null, risk_premium: float|int|null, is_default: bool}>,
     *     curp: string|null,
     *     donation_authorization: array{number: string, date: string|null}|null,
     *     stamps_as: string,
     *     sandbox: string|null,
     *     test_clock: array{frozen_time: string}|null,
     *     created_at: string|null,
     *     archived_at: string|null,
     *     metadata: array<string, mixed>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/emisores/archive-issuer
     */
    public function archive(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/issuers/' . rawurlencode($id), [], $options);
    }

    /**
     * Subir el CSD
     *
     * El certificado de sello digital (.cer y .key en base64) y la contraseña de la llave. Se
     * guarda cifrado y solo se usa para sellar; puede borrarlo con DELETE. En pruebas se revisa
     * pero se timbra con el CSD de pruebas del SAT.
     *
     * POST /v1/issuers/{id}/certificates
     *
     * @param string $id
     * @param array{cer: string, key: string, password: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'issuer',
     *     source: 'api'|'empresa',
     *     type: 'own'|'connected'|'portal',
     *     tax_id: string,
     *     legal_name: string|null,
     *     tax_system: string|null,
     *     zip: string|null,
     *     status: 'active'|'needs_certificate'|'certificate_expired'|'needs_efirma'|'archived',
     *     requirement: string|null,
     *     certificate: array{serial_number: string|null, expires_at: string|null}|null,
     *     sat_downloads: array{available: bool, efirma_expires_at: string|null},
     *     employer_registration: string|null,
     *     employer_registrations: list<array{registration: string, label: string|null, imss_guide: string|null, risk_premium: float|int|null, is_default: bool}>,
     *     curp: string|null,
     *     donation_authorization: array{number: string, date: string|null}|null,
     *     stamps_as: string,
     *     sandbox: string|null,
     *     test_clock: array{frozen_time: string}|null,
     *     created_at: string|null,
     *     archived_at: string|null,
     *     metadata: array<string, mixed>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/emisores/upload-certificate
     */
    public function uploadCertificate(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/issuers/' . rawurlencode($id) . '/certificates', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Borrar el CSD
     *
     * Borra para siempre el CSD del emisor: el certificado, la llave y la contraseña, y la copia
     * registrada con el PAC deja de poder usarse. Desde ese momento no timbra ni cancela, tampoco
     * lo programado, lo recurrente ni lo que esté en cola, que falla con el aviso de que falta el
     * CSD; lo que ya se estaba enviando termina. Sus comprobantes se quedan. También funciona con
     * un emisor archivado. Repetirla contesta lo mismo. Para volver a timbrar suba otro CSD. Manda
     * el evento issuer.certificate_deleted. En pruebas el emisor queda en needs_certificate hasta
     * que mande un CSD.
     *
     * DELETE /v1/issuers/{id}/certificates
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'issuer',
     *     source: 'api'|'empresa',
     *     type: 'own'|'connected'|'portal',
     *     tax_id: string,
     *     legal_name: string|null,
     *     tax_system: string|null,
     *     zip: string|null,
     *     status: 'active'|'needs_certificate'|'certificate_expired'|'needs_efirma'|'archived',
     *     requirement: string|null,
     *     certificate: array{serial_number: string|null, expires_at: string|null}|null,
     *     sat_downloads: array{available: bool, efirma_expires_at: string|null},
     *     employer_registration: string|null,
     *     employer_registrations: list<array{registration: string, label: string|null, imss_guide: string|null, risk_premium: float|int|null, is_default: bool}>,
     *     curp: string|null,
     *     donation_authorization: array{number: string, date: string|null}|null,
     *     stamps_as: string,
     *     sandbox: string|null,
     *     test_clock: array{frozen_time: string}|null,
     *     created_at: string|null,
     *     archived_at: string|null,
     *     metadata: array<string, mixed>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/emisores/delete-certificate
     */
    public function deleteCertificate(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/issuers/' . rawurlencode($id) . '/certificates', [], $options);
    }

    /**
     * Ver el diseño del PDF
     *
     * Cómo se ven los documentos del emisor: su nombre comercial, el estilo y el color del PDF y
     * su logo. Es lo mismo que Ajustes › Marca y documentos en la app.
     *
     * GET /v1/issuers/{id}/branding
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'issuer_branding',
     *     issuer: string,
     *     livemode: bool,
     *     trade_name: string|null,
     *     pdf_style: 'clasico'|'moderno'|'compacto'|'minimalista'|null,
     *     pdf_color: string|null,
     *     pdf_payment_note: bool,
     *     pdf_show_address: bool,
     *     logo_url: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/emisores/get-issuer-branding
     */
    public function getBranding(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/issuers/' . rawurlencode($id) . '/branding', [], $options);
    }

    /**
     * Cambiar el diseño del PDF
     *
     * Cambia el nombre comercial, el estilo (clasico, moderno, compacto o minimalista) y el color
     * del PDF de las facturas, notas, pagos, recibos y cotizaciones del emisor, y de sus correos.
     * Lo que no mande se queda como está; null vuelve al de omisión. Se ve en el siguiente PDF que
     * pida, también de lo ya timbrado. Una sucursal puede tener el suyo (POST /v1/branches/{id}).
     *
     * POST /v1/issuers/{id}/branding
     *
     * @param string $id
     * @param array{
     *     trade_name?: string|null,
     *     pdf_style?: 'clasico'|'moderno'|'compacto'|'minimalista'|null,
     *     pdf_color?: string|null,
     *     pdf_payment_note?: bool,
     *     pdf_show_address?: bool,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'issuer_branding',
     *     issuer: string,
     *     livemode: bool,
     *     trade_name: string|null,
     *     pdf_style: 'clasico'|'moderno'|'compacto'|'minimalista'|null,
     *     pdf_color: string|null,
     *     pdf_payment_note: bool,
     *     pdf_show_address: bool,
     *     logo_url: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/emisores/update-issuer-branding
     */
    public function updateBranding(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/issuers/' . rawurlencode($id) . '/branding', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Ver las cuentas bancarias
     *
     * Dónde le pagan al emisor por transferencia: el banco, la CLABE, el beneficiario y la
     * referencia que salen en el PDF y en la página de sus facturas. Es lo mismo que Ajustes ›
     * Cuentas bancarias en la app.
     *
     * GET /v1/issuers/{id}/bank_accounts
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'issuer_bank_accounts',
     *     issuer: string,
     *     livemode: bool,
     *     clabe_grouping: 'cuenta'|'tarjeta'|'tercias'|'partes',
     *     accounts: list<array{clabe: string, bank_name: string|null, beneficiary: string|null, reference: string|null, on_pdf: bool, show_logo: bool}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/emisores/get-issuer-bank-accounts
     */
    public function getBankAccounts(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/issuers/' . rawurlencode($id) . '/bank_accounts', [], $options);
    }

    /**
     * Cambiar las cuentas bancarias
     *
     * Reemplaza las cuentas donde le pagan al emisor: mande la lista completa, en el orden en que
     * se muestran. Se ven en el siguiente PDF que pida, también de lo ya timbrado. En producción
     * avisamos por correo a los administradores de su cuenta cuando cambia la CLABE, el banco o el
     * beneficiario, y queda en Desarrolladores › Actividad. En un RFC de su propia empresa,
     * agregar una CLABE o cambiar su banco o beneficiario se hace en la app (403
     * bank_account_requires_app). En pruebas, los emisores comparten el RFC del SAT pero cada uno
     * guarda sus cuentas.
     *
     * POST /v1/issuers/{id}/bank_accounts
     *
     * @param string $id
     * @param array{
     *     accounts: list<array{clabe: string, bank_name?: string|null, beneficiary?: string|null, reference?: string|null, on_pdf?: bool, show_logo?: bool}>,
     *     clabe_grouping?: 'cuenta'|'tarjeta'|'tercias'|'partes'|null,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'issuer_bank_accounts',
     *     issuer: string,
     *     livemode: bool,
     *     clabe_grouping: 'cuenta'|'tarjeta'|'tercias'|'partes',
     *     accounts: list<array{clabe: string, bank_name: string|null, beneficiary: string|null, reference: string|null, on_pdf: bool, show_logo: bool}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/emisores/update-issuer-bank-accounts
     */
    public function updateBankAccounts(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/issuers/' . rawurlencode($id) . '/bank_accounts', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Subir el logo
     *
     * El logo del emisor (PNG o JPG de hasta 1 MB, en base64): va en sus PDF, sus correos y la
     * página de la factura que ve su cliente. Reemplaza el anterior.
     *
     * POST /v1/issuers/{id}/logo
     *
     * @param string $id
     * @param array{file: string} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'issuer_branding',
     *     issuer: string,
     *     livemode: bool,
     *     trade_name: string|null,
     *     pdf_style: 'clasico'|'moderno'|'compacto'|'minimalista'|null,
     *     pdf_color: string|null,
     *     pdf_payment_note: bool,
     *     pdf_show_address: bool,
     *     logo_url: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/emisores/upload-issuer-logo
     */
    public function uploadLogo(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/issuers/' . rawurlencode($id) . '/logo', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Quitar el logo
     *
     * Sus PDF y correos van sin logo, con su nombre.
     *
     * DELETE /v1/issuers/{id}/logo
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'issuer_branding',
     *     issuer: string,
     *     livemode: bool,
     *     trade_name: string|null,
     *     pdf_style: 'clasico'|'moderno'|'compacto'|'minimalista'|null,
     *     pdf_color: string|null,
     *     pdf_payment_note: bool,
     *     pdf_show_address: bool,
     *     logo_url: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/emisores/delete-issuer-logo
     */
    public function deleteLogo(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/issuers/' . rawurlencode($id) . '/logo', [], $options);
    }

    /**
     * Firmar el contrato con el PAC
     *
     * Una sola vez por RFC antes de timbrar en producción: firma el contrato de servicio del PAC
     * con la e.firma del emisor. La e.firma se usa en memoria para esa firma y no se guarda, salvo
     * que mande keep_for_downloads: true para pedirle al SAT las facturas del emisor (POST
     * /v1/sat_downloads); entonces se guarda cifrada y puede borrarla con DELETE. En pruebas no
     * firma nada ni se guarda, pero se revisa igual (también acepta las e.firma de prueba del
     * SAT): con keep_for_downloads queda su vencimiento en sat_downloads.efirma_expires_at.
     *
     * POST /v1/issuers/{id}/efirma
     *
     * @param string $id
     * @param array{cer: string, key: string, password: string, keep_for_downloads?: bool} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'issuer',
     *     source: 'api'|'empresa',
     *     type: 'own'|'connected'|'portal',
     *     tax_id: string,
     *     legal_name: string|null,
     *     tax_system: string|null,
     *     zip: string|null,
     *     status: 'active'|'needs_certificate'|'certificate_expired'|'needs_efirma'|'archived',
     *     requirement: string|null,
     *     certificate: array{serial_number: string|null, expires_at: string|null}|null,
     *     sat_downloads: array{available: bool, efirma_expires_at: string|null},
     *     employer_registration: string|null,
     *     employer_registrations: list<array{registration: string, label: string|null, imss_guide: string|null, risk_premium: float|int|null, is_default: bool}>,
     *     curp: string|null,
     *     donation_authorization: array{number: string, date: string|null}|null,
     *     stamps_as: string,
     *     sandbox: string|null,
     *     test_clock: array{frozen_time: string}|null,
     *     created_at: string|null,
     *     archived_at: string|null,
     *     metadata: array<string, mixed>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/emisores/sign-efirma
     */
    public function signEfirma(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/issuers/' . rawurlencode($id) . '/efirma', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Borrar la e.firma guardada
     *
     * Borra para siempre la e.firma que guardó con keep_for_downloads: el certificado, la llave y
     * la contraseña. El emisor sigue timbrando; ya no puede pedir descargas al SAT hasta que la
     * mande de nuevo. También funciona con un emisor archivado, que la conserva hasta que la
     * borre. Repetirla contesta lo mismo.
     *
     * DELETE /v1/issuers/{id}/efirma
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     id: string,
     *     livemode: bool,
     *     object: 'issuer',
     *     source: 'api'|'empresa',
     *     type: 'own'|'connected'|'portal',
     *     tax_id: string,
     *     legal_name: string|null,
     *     tax_system: string|null,
     *     zip: string|null,
     *     status: 'active'|'needs_certificate'|'certificate_expired'|'needs_efirma'|'archived',
     *     requirement: string|null,
     *     certificate: array{serial_number: string|null, expires_at: string|null}|null,
     *     sat_downloads: array{available: bool, efirma_expires_at: string|null},
     *     employer_registration: string|null,
     *     employer_registrations: list<array{registration: string, label: string|null, imss_guide: string|null, risk_premium: float|int|null, is_default: bool}>,
     *     curp: string|null,
     *     donation_authorization: array{number: string, date: string|null}|null,
     *     stamps_as: string,
     *     sandbox: string|null,
     *     test_clock: array{frozen_time: string}|null,
     *     created_at: string|null,
     *     archived_at: string|null,
     *     metadata: array<string, mixed>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/emisores/delete-efirma
     */
    public function deleteEfirma(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('DELETE', '/v1/issuers/' . rawurlencode($id) . '/efirma', [], $options);
    }

    /**
     * Crear un enlace de alta
     *
     * Una página en fiscalisto.com donde el dueño del emisor sube su CSD y firma el contrato con
     * el PAC con su e.firma, sin que esos archivos ni sus contraseñas pasen por su plataforma. Con
     * keep_efirma: true la página también le pide autorización para guardar su e.firma cifrada,
     * para consultar el SAT (descargas, declaraciones, opinión, constancia y buzón); con
     * efirma_only: true pide solo la e.firma, sin el CSD. Mande a su cliente a url; al terminar
     * vuelve a return_url y llega issuer.ready. Cada enlace sirve para un emisor, hasta que vence.
     *
     * POST /v1/issuers/{id}/onboarding_links
     *
     * @param string $id
     * @param array{
     *     return_url?: string,
     *     expires_in_hours?: int,
     *     keep_efirma?: bool,
     *     efirma_only?: bool,
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'issuer_onboarding_link',
     *     livemode: bool,
     *     issuer: string,
     *     url: string,
     *     return_url: string|null,
     *     keep_efirma: bool,
     *     efirma_only: bool,
     *     expires_at: string|null,
     *     created_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/emisores/create-issuer-onboarding-link
     */
    public function createOnboardingLink(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/issuers/' . rawurlencode($id) . '/onboarding_links', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Ver la opinión de cumplimiento (32-D)
     *
     * La última opinión que trajo del SAT: positiva, negativa (con sus motivos), sin obligaciones
     * o en suspensión. result es null hasta la primera consulta. No usa timbres.
     *
     * GET /v1/issuers/{id}/compliance_opinion
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'compliance_opinion',
     *     livemode: bool,
     *     issuer: string,
     *     result: 'positive'|'negative'|'no_obligations'|'suspended'|null,
     *     date: string|null,
     *     folio: string|null,
     *     reasons: list<string>,
     *     pdf: bool,
     *     checked_at: string|null,
     *     last_error: string|null,
     *     last_error_cause: 'sat_unavailable'|'sat_refused'|'account'|'internal'|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/get-compliance-opinion
     */
    public function complianceOpinion(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/issuers/' . rawurlencode($id) . '/compliance_opinion', [], $options);
    }

    /**
     * Pedir la opinión de cumplimiento al SAT
     *
     * La pide al SAT con la e.firma guardada del emisor (POST /v1/issuers/{id}/efirma con
     * keep_for_downloads: true); llega a GET /v1/issuers/{id}/compliance_opinion. 1 timbre en
     * producción, una vez cada 10 minutos. Contesta 202 en cuanto la acepta (status processing) y
     * consulta al SAT en segundo plano: sat_refresh.completed o sat_refresh.failed dicen cómo
     * terminó, y GET /v1/sat_refreshes/{id} también. Su timbre se aparta al aceptarla (sin timbres
     * contesta 402 de inmediato), se usa cuando el SAT contesta y regresa si no contesta. En
     * pruebas da una positiva de ejemplo al instante (la consulta ya viene completed y también
     * llega sat_refresh.completed).
     *
     * POST /v1/issuers/{id}/compliance_opinion/refresh
     *
     * @param string $id
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'sat_refresh',
     *     id: string,
     *     livemode: bool,
     *     issuer: string,
     *     document: 'declarations'|'compliance_opinion'|'tax_status_certificate'|'sat_mailbox'|'cancellations'|'viewers'|'imss_compliance_opinion',
     *     status: 'processing'|'completed'|'failed',
     *     result: array{found: int, downloaded: int, pending: int, warning: string|null, completes_at: string|null}|array{url: string, viewers: list<'income'|'payroll'|'annual_preload'>}|array{url: string}|null,
     *     error: string|null,
     *     charged: bool,
     *     timbre_held: bool,
     *     created_at: string,
     *     completed_at: string|null,
     *     refreshed_at: string,
     *     next_refresh_at: string,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/refresh-compliance-opinion
     */
    public function refreshComplianceOpinion(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/issuers/' . rawurlencode($id) . '/compliance_opinion/refresh', ['idempotent' => true], $options);
    }

    /**
     * Descargar el PDF de la opinión de cumplimiento
     *
     * El PDF de la última opinión, como lo da el SAT. No usa timbres.
     *
     * GET /v1/issuers/{id}/compliance_opinion/pdf
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return string Los bytes del PDF.
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/get-compliance-opinion-pdf
     */
    public function complianceOpinionPdf(string $id, array $options = []): string
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/issuers/' . rawurlencode($id) . '/compliance_opinion/pdf', ['as' => 'bytes'], $options);
    }

    /**
     * Ver la opinión de cumplimiento del IMSS
     *
     * La última opinión que trajo del Buzón IMSS: positiva, negativa o sin opinión, con su
     * vigencia y los trabajadores activos. result es null hasta la primera consulta. No usa
     * timbres.
     *
     * GET /v1/issuers/{id}/imss_compliance_opinion
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'imss_compliance_opinion',
     *     livemode: bool,
     *     issuer: string,
     *     result: 'positive'|'negative'|'no_opinion'|null,
     *     folio: string|null,
     *     issued_at: string|null,
     *     valid_until: string|null,
     *     valid: bool,
     *     active_workers: int|null,
     *     pdf: bool,
     *     checked_at: string|null,
     *     last_error: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/get-imss-compliance-opinion
     */
    public function imssComplianceOpinion(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/issuers/' . rawurlencode($id) . '/imss_compliance_opinion', [], $options);
    }

    /**
     * Pedir la opinión de cumplimiento al IMSS
     *
     * La pide en el Buzón IMSS con la e.firma guardada del emisor (POST /v1/issuers/{id}/efirma
     * con keep_for_downloads: true); llega a GET /v1/issuers/{id}/imss_compliance_opinion. Mande
     * owner_authorized: true para confirmar que el titular de la e.firma lo autorizó. Si el RFC es
     * de una empresa de Fiscalisto, un administrador debe haberlo autorizado además en
     * Cumplimiento SAT. Cada consulta deja una opinión nueva en el historial del IMSS, vigente
     * solo ese día. 1 timbre en producción, una vez cada 10 minutos. Contesta 202 en cuanto la
     * acepta (status processing) y consulta en segundo plano: sat_refresh.completed o
     * sat_refresh.failed dicen cómo terminó, y GET /v1/sat_refreshes/{id} también. Su timbre se
     * aparta al aceptarla (sin timbres contesta 402 de inmediato), se usa cuando el IMSS entrega
     * la opinión, cualquiera que sea su sentido, y regresa si no la entrega. En pruebas da una
     * positiva de ejemplo al instante, sin e.firma.
     *
     * POST /v1/issuers/{id}/imss_compliance_opinion/refresh
     *
     * @param string $id
     * @param array{owner_authorized: true} $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'sat_refresh',
     *     id: string,
     *     livemode: bool,
     *     issuer: string,
     *     document: 'declarations'|'compliance_opinion'|'tax_status_certificate'|'sat_mailbox'|'cancellations'|'viewers'|'imss_compliance_opinion',
     *     status: 'processing'|'completed'|'failed',
     *     result: array{found: int, downloaded: int, pending: int, warning: string|null, completes_at: string|null}|array{url: string, viewers: list<'income'|'payroll'|'annual_preload'>}|array{url: string}|null,
     *     error: string|null,
     *     charged: bool,
     *     timbre_held: bool,
     *     created_at: string,
     *     completed_at: string|null,
     *     refreshed_at: string,
     *     next_refresh_at: string,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/refresh-imss-compliance-opinion
     */
    public function refreshImssComplianceOpinion(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/issuers/' . rawurlencode($id) . '/imss_compliance_opinion/refresh', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Descargar el PDF de la opinión de cumplimiento del IMSS
     *
     * El PDF de la última opinión, como lo da el IMSS. No usa timbres.
     *
     * GET /v1/issuers/{id}/imss_compliance_opinion/pdf
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return string Los bytes del PDF.
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/get-imss-compliance-opinion-pdf
     */
    public function imssComplianceOpinionPdf(string $id, array $options = []): string
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/issuers/' . rawurlencode($id) . '/imss_compliance_opinion/pdf', ['as' => 'bytes'], $options);
    }

    /**
     * Ver la constancia de situación fiscal
     *
     * Lo que dice la última constancia generada: razón social, regímenes, código postal, estatus
     * en el padrón e idCIF. No usa timbres.
     *
     * GET /v1/issuers/{id}/tax_status_certificate
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'tax_status_certificate',
     *     livemode: bool,
     *     issuer: string,
     *     issued_on: string|null,
     *     id_cif: string|null,
     *     tax_id: string,
     *     legal_name: string|null,
     *     tax_systems: list<array{code: string, name: string}>,
     *     zip: string|null,
     *     status: string|null,
     *     pdf: bool,
     *     created_at: string|null,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/get-tax-status-certificate
     */
    public function taxStatusCertificate(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/issuers/' . rawurlencode($id) . '/tax_status_certificate', [], $options);
    }

    /**
     * Generar la constancia de situación fiscal en el SAT
     *
     * Genera una constancia nueva con la e.firma guardada del emisor; llega a GET
     * /v1/issuers/{id}/tax_status_certificate. 1 timbre en producción, una vez cada 10 minutos.
     * Contesta 202 en cuanto la acepta (status processing) y consulta al SAT en segundo plano:
     * sat_refresh.completed o sat_refresh.failed dicen cómo terminó, y GET /v1/sat_refreshes/{id}
     * también. Su timbre se aparta al aceptarla (sin timbres contesta 402 de inmediato), se usa
     * cuando el SAT contesta y regresa si no contesta. En pruebas hace una con los datos del
     * emisor al instante.
     *
     * POST /v1/issuers/{id}/tax_status_certificate/refresh
     *
     * @param string $id
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'sat_refresh',
     *     id: string,
     *     livemode: bool,
     *     issuer: string,
     *     document: 'declarations'|'compliance_opinion'|'tax_status_certificate'|'sat_mailbox'|'cancellations'|'viewers'|'imss_compliance_opinion',
     *     status: 'processing'|'completed'|'failed',
     *     result: array{found: int, downloaded: int, pending: int, warning: string|null, completes_at: string|null}|array{url: string, viewers: list<'income'|'payroll'|'annual_preload'>}|array{url: string}|null,
     *     error: string|null,
     *     charged: bool,
     *     timbre_held: bool,
     *     created_at: string,
     *     completed_at: string|null,
     *     refreshed_at: string,
     *     next_refresh_at: string,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/refresh-tax-status-certificate
     */
    public function refreshTaxStatusCertificate(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/issuers/' . rawurlencode($id) . '/tax_status_certificate/refresh', ['idempotent' => true], $options);
    }

    /**
     * Descargar el PDF de la constancia
     *
     * El PDF de la última constancia, como lo da el SAT. No usa timbres.
     *
     * GET /v1/issuers/{id}/tax_status_certificate/pdf
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return string Los bytes del PDF.
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/get-tax-status-certificate-pdf
     */
    public function taxStatusCertificatePdf(string $id, array $options = []): string
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/issuers/' . rawurlencode($id) . '/tax_status_certificate/pdf', ['as' => 'bytes'], $options);
    }

    /**
     * Revisar el buzón tributario en el SAT
     *
     * Lee los avisos del buzón tributario del emisor con su e.firma guardada; nunca abre
     * notificaciones (abrirlas firma el acuse y corren los plazos). Llegan a GET
     * /v1/sat_mailbox_messages. 1 timbre en producción, una vez cada 10 minutos. Contesta 202 en
     * cuanto la acepta (status processing) y consulta al SAT en segundo plano:
     * sat_refresh.completed o sat_refresh.failed dicen cómo terminó, y GET /v1/sat_refreshes/{id}
     * también. Su timbre se aparta al aceptarla (sin timbres contesta 402 de inmediato), se usa
     * cuando el SAT contesta y regresa si no contesta. En pruebas deja dos avisos de ejemplo al
     * instante.
     *
     * POST /v1/issuers/{id}/sat_mailbox/refresh
     *
     * @param string $id
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'sat_refresh',
     *     id: string,
     *     livemode: bool,
     *     issuer: string,
     *     document: 'declarations'|'compliance_opinion'|'tax_status_certificate'|'sat_mailbox'|'cancellations'|'viewers'|'imss_compliance_opinion',
     *     status: 'processing'|'completed'|'failed',
     *     result: array{found: int, downloaded: int, pending: int, warning: string|null, completes_at: string|null}|array{url: string, viewers: list<'income'|'payroll'|'annual_preload'>}|array{url: string}|null,
     *     error: string|null,
     *     charged: bool,
     *     timbre_held: bool,
     *     created_at: string,
     *     completed_at: string|null,
     *     refreshed_at: string,
     *     next_refresh_at: string,
     *     url: string,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/cumplimiento-sat/refresh-sat-mailbox
     */
    public function refreshSatMailbox(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/issuers/' . rawurlencode($id) . '/sat_mailbox/refresh', ['idempotent' => true], $options);
    }

    /**
     * Ver las series y folios de un emisor
     *
     * Como Ajustes › Series y folios: la serie predeterminada de cada tipo de CFDI y, de cada
     * serie en uso, su tipo, su siguiente folio y el más alto ya emitido.
     *
     * GET /v1/issuers/{id}/numbering
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'invoice_numbering',
     *     livemode: bool,
     *     issuer: string,
     *     default_series: array{income: string|null, credit_note: string|null, payment: string|null, payroll: string|null},
     *     series: list<array{series: string, type: 'income'|'credit_note'|'payment'|'payroll'|null, random_folios: bool, next_folio: int|null, highest_issued: int|null}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/emisores/get-invoice-numbering
     */
    public function getNumbering(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/issuers/' . rawurlencode($id) . '/numbering', [], $options);
    }

    /**
     * Cambiar una serie y su folio
     *
     * El siguiente folio de una serie (mayor que el último emitido en ella; una serie nueva
     * empieza ahí) o si toma folios al azar, el tipo de CFDI para el que es y si es la
     * predeterminada de un tipo. Un valor que no se puede contesta 400 numbering_invalid con el
     * motivo.
     *
     * POST /v1/issuers/{id}/numbering
     *
     * @param string $id
     * @param array{
     *     series: string,
     *     next_folio?: int,
     *     random_folios?: bool,
     *     type?: 'income'|'credit_note'|'payment'|'payroll'|null,
     *     default_for?: 'income'|'credit_note'|'payment'|'payroll',
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'invoice_numbering',
     *     livemode: bool,
     *     issuer: string,
     *     default_series: array{income: string|null, credit_note: string|null, payment: string|null, payroll: string|null},
     *     series: list<array{series: string, type: 'income'|'credit_note'|'payment'|'payroll'|null, random_folios: bool, next_folio: int|null, highest_issued: int|null}>,
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/emisores/update-invoice-numbering
     */
    public function updateNumbering(string $id, array $params, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/issuers/' . rawurlencode($id) . '/numbering', ['body' => $params, 'idempotent' => true], $options);
    }

    /**
     * Ver el portal de autofactura de un emisor
     *
     * El portal de autofactura del emisor: su dirección, hasta cuándo se puede facturar un ticket
     * y cómo se arma la factura global.
     *
     * GET /v1/issuers/{id}/self_invoicing
     *
     * @param string $id
     * @param array{timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'self_invoicing',
     *     livemode: bool,
     *     issuer: string,
     *     portal_url: string,
     *     window: 'month'|'days',
     *     window_days: int,
     *     global_periodicity: '01'|'02'|'04',
     *     global_invoice: 'auto'|'off',
     *     ask_total: bool,
     *     portal_title: string|null,
     *     portal_message: string|null,
     *     code_hint: string|null,
     *     portal_theme: 'auto'|'light'|'dark',
     *     portal_accent: string|null,
     *     portal_radius: int|null,
     *     portal_style: array{layout: 'checkout'|'compact'|'card', density: 'comfortable'|'compact', header: 'logo'|'name'|'name_rfc'|'logo_name', logo_size: 's'|'m'|'l', logo_shape: 'square'|'rounded'|'circle', font: string, heading_font: string|null, heading_size: 's'|'m'|'l', borders: 'none'|'subtle'|'strong', shadow: 'none'|'soft'|'strong', ways: array<string, mixed>, email_required: bool, show_deadline: bool, back: array<string, mixed>|null, css: string, colors: array<string, mixed>, noun: 'ticket'|'nota'|'cuenta'|'compra'|'pedido'|'orden'|'reservacion'|'estancia'|'boleto', texts: array<string, mixed>},
     *     invoice_concepts: array{mode: 'itemized'|'single'|'grouped', customer_choice: bool, customer_options: list<'itemized'|'single'|'grouped'>, description: string, product_key: string|null, unit_key: string|null, groups: list<array<string, mixed>>, ungrouped: 'itemized'|'group', ungrouped_name: string, line_detail: 'customer'|'always'|'never'},
     *     retention_mode: 'keep_total'|'subtract',
     *     invoice_series: string|null,
     *     customer_notes: bool,
     *     failure_email: bool,
     *     split_max: int,
     *     split_min: float|int,
     *     split_same: bool,
     *     global_concepts: 'ticket'|'summary',
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/autofactura/get-self-invoicing
     */
    public function getSelfInvoicing(string $id, array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('GET', '/v1/issuers/' . rawurlencode($id) . '/self_invoicing', [], $options);
    }

    /**
     * Cambiar las reglas de autofactura
     *
     * Hasta cuándo se puede facturar un ticket y cada cuánto se timbra la factura global.
     *
     * POST /v1/issuers/{id}/self_invoicing
     *
     * @param string $id
     * @param array{
     *     window?: 'month'|'days',
     *     window_days?: int,
     *     global_periodicity?: '01'|'02'|'04',
     *     global_invoice?: 'auto'|'off',
     *     ask_total?: bool,
     *     portal_title?: string|null,
     *     portal_message?: string|null,
     *     code_hint?: string|null,
     *     portal_theme?: 'auto'|'light'|'dark',
     *     portal_accent?: string|null,
     *     portal_radius?: int|null,
     *     portal_style?: array{layout?: 'checkout'|'compact'|'card', density?: 'comfortable'|'compact', header?: 'logo'|'name'|'name_rfc'|'logo_name', logo_size?: 's'|'m'|'l', logo_shape?: 'square'|'rounded'|'circle', colors?: array{background?: string|null, card?: string|null, text?: string|null, button_text?: string|null}, font?: 'system'|'inter'|'manrope'|'dm-sans'|'work-sans'|'nunito'|'space-grotesk'|'montserrat'|'lora'|'merriweather'|'playfair-display'|'cormorant-garamond', heading_font?: 'system'|'cormorant-garamond'|null, heading_size?: 's'|'l', borders?: 'none'|'subtle'|'strong', shadow?: 'none'|'soft'|'strong', noun?: 'ticket'|'nota'|'cuenta'|'compra'|'pedido'|'orden'|'reservacion'|'estancia'|'boleto', texts?: array{title?: array<string, mixed>|null, message?: array<string, mixed>|null, code_hint?: array<string, mixed>|null, step_ticket?: array<string, mixed>|null, step_data?: array<string, mixed>|null, step_invoice?: array<string, mixed>|null, find_button?: array<string, mixed>|null, how_question?: array<string, mixed>|null, submit?: array<string, mixed>|null, success_title?: array<string, mixed>|null, success_message?: array<string, mixed>|null, error_help?: array<string, mixed>|null, concepts_title?: array<string, mixed>|null, concepts_itemized?: array<string, mixed>|null, concepts_single?: array<string, mixed>|null, concepts_grouped?: array<string, mixed>|null, detail_label?: array<string, mixed>|null}, ways?: array{constancia?: bool, qr?: bool, cif?: bool, recall?: bool, abroad?: bool, norfc?: bool}, email_required?: bool, show_deadline?: bool, back?: array{label: string, url: string}|null, css?: string}|null,
     *     retention_mode?: 'keep_total'|'subtract',
     *     invoice_series?: string|null,
     *     customer_notes?: bool,
     *     failure_email?: bool,
     *     split_max?: int,
     *     split_min?: float|int,
     *     split_same?: bool,
     *     invoice_concepts?: array{mode?: 'itemized'|'single'|'grouped', customer_choice?: bool, customer_options?: list<'itemized'|'grouped'>, description?: string, product_key?: string|null, unit_key?: string|null, groups?: list<array{name: string, product_key?: string|null, sat_keys?: list<string>, categories?: list<string>}>, ungrouped?: 'itemized'|'group', ungrouped_name?: string, line_detail?: 'customer'|'always'|'never'}|null,
     *     global_concepts?: 'ticket'|'summary',
     * } $params
     * @param array{idempotency_key?: string, timeout?: float|int, max_retries?: int} $options
     * @return array{
     *     object: 'self_invoicing',
     *     livemode: bool,
     *     issuer: string,
     *     portal_url: string,
     *     window: 'month'|'days',
     *     window_days: int,
     *     global_periodicity: '01'|'02'|'04',
     *     global_invoice: 'auto'|'off',
     *     ask_total: bool,
     *     portal_title: string|null,
     *     portal_message: string|null,
     *     code_hint: string|null,
     *     portal_theme: 'auto'|'light'|'dark',
     *     portal_accent: string|null,
     *     portal_radius: int|null,
     *     portal_style: array{layout: 'checkout'|'compact'|'card', density: 'comfortable'|'compact', header: 'logo'|'name'|'name_rfc'|'logo_name', logo_size: 's'|'m'|'l', logo_shape: 'square'|'rounded'|'circle', font: string, heading_font: string|null, heading_size: 's'|'m'|'l', borders: 'none'|'subtle'|'strong', shadow: 'none'|'soft'|'strong', ways: array<string, mixed>, email_required: bool, show_deadline: bool, back: array<string, mixed>|null, css: string, colors: array<string, mixed>, noun: 'ticket'|'nota'|'cuenta'|'compra'|'pedido'|'orden'|'reservacion'|'estancia'|'boleto', texts: array<string, mixed>},
     *     invoice_concepts: array{mode: 'itemized'|'single'|'grouped', customer_choice: bool, customer_options: list<'itemized'|'single'|'grouped'>, description: string, product_key: string|null, unit_key: string|null, groups: list<array<string, mixed>>, ungrouped: 'itemized'|'group', ungrouped_name: string, line_detail: 'customer'|'always'|'never'},
     *     retention_mode: 'keep_total'|'subtract',
     *     invoice_series: string|null,
     *     customer_notes: bool,
     *     failure_email: bool,
     *     split_max: int,
     *     split_min: float|int,
     *     split_same: bool,
     *     global_concepts: 'ticket'|'summary',
     * }
     * @throws FiscalistoException
     * @see https://fiscalisto.com/docs/api/referencia/autofactura/update-self-invoicing
     */
    public function updateSelfInvoicing(string $id, array $params = [], array $options = []): array
    {
        // @phpstan-ignore return.type (lo que contesta la API, documentado arriba)
        return $this->client->request('POST', '/v1/issuers/' . rawurlencode($id) . '/self_invoicing', ['body' => $params, 'idempotent' => true], $options);
    }
}
