<?php

declare(strict_types=1);

namespace Fakturovo\ApiClient\Domain\Repository;

use Fakturovo\ApiClient\Domain\Query\SelfBillingInvoicesListQuery;
use Fakturovo\ApiClient\Domain\Response\DomainResponseInterface;

/**
 * Self-billing invoices (Slovak companies only). Issued ones are created by the company in the name
 * of the supplier; received ones arrive over Peppol and are read-only apart from payments.
 */
interface SelfBillingInvoiceRepositoryInterface
{
    /**
     * List self-billing invoices (paginated). Filter issued/received with `direction`.
     *
     * @see https://api.fakturovo.sk/docs/api#/operations/selfBillingInvoices.getSelfBillingInvoices
     */
    public function getSelfBillingInvoices(SelfBillingInvoicesListQuery $query = new SelfBillingInvoicesListQuery()): DomainResponseInterface;

    /**
     * Get a single self-billing invoice by ID.
     *
     * @see https://api.fakturovo.sk/docs/api#/operations/selfBillingInvoices.getSelfBillingInvoice
     */
    public function getSelfBillingInvoice(int $id): DomainResponseInterface;

    /**
     * Create a new self-billing invoice.
     *
     * @param array<string, mixed> $data Payload (payment_form, customer, items required). The customer is the supplier
     *                                   (partner); pass supplier_iban to override the supplier's company IBAN.
     *                                   bank_account and is_scheduled are not allowed.
     * @param string|null $idempotencyKey Optional Idempotency-Key header — retrying with the same
     *                                    key returns the original response instead of creating a duplicate.
     * @see https://api.fakturovo.sk/docs/api#/operations/selfBillingInvoices.createSelfBillingInvoice
     */
    public function createSelfBillingInvoice(array $data, ?string $idempotencyKey = null): DomainResponseInterface;

    /**
     * Update an issued self-billing invoice (metadata fields and supplier_iban). 409 for received ones.
     *
     * @param array<string, mixed> $data Partial payload
     * @see https://api.fakturovo.sk/docs/api#/operations/selfBillingInvoices.updateSelfBillingInvoice
     */
    public function updateSelfBillingInvoice(int $id, array $data): DomainResponseInterface;

    /**
     * Delete an issued self-billing invoice. 409 for received or Peppol-locked ones.
     *
     * @see https://api.fakturovo.sk/docs/api#/operations/selfBillingInvoices.deleteSelfBillingInvoice
     */
    public function deleteSelfBillingInvoice(int $id): DomainResponseInterface;

    /**
     * Download the self-billing invoice PDF (body: ['content' => bytes, 'content_type' => 'application/pdf']).
     * The PDF is generated on demand, so it is always ready.
     *
     * @param string|null $language Optional language override (SK, EN, CZ).
     * @see https://api.fakturovo.sk/docs/api#/operations/selfBillingInvoices.getSelfBillingInvoicePdf
     */
    public function getSelfBillingInvoicePdf(int $id, ?string $language = null): DomainResponseInterface;

    /**
     * Send the self-billing invoice to the supplier: by e-mail and/or via Peppol. Pass channels to pick explicitly.
     *
     * @param list<string>|null $channels 'email' and/or 'peppol'; null = automatic
     * @see https://api.fakturovo.sk/docs/api#/operations/selfBillingInvoices.sendSelfBillingInvoice
     */
    public function sendSelfBillingInvoice(int $id, ?array $channels = null): DomainResponseInterface;

    /**
     * E-mail the self-billing invoice to the supplier.
     * @see https://api.fakturovo.sk/docs/api#/operations/selfBillingInvoices.sendSelfBillingInvoiceEmail
     */
    public function sendSelfBillingInvoiceEmail(int $id): DomainResponseInterface;

    /**
     * Send the self-billing invoice via Peppol only. 409 when already submitted or received.
     * @see https://api.fakturovo.sk/docs/api#/operations/selfBillingInvoices.sendSelfBillingInvoiceToPeppol
     */
    public function sendSelfBillingInvoiceToPeppol(int $id): DomainResponseInterface;

    /**
     * Peppol delivery evidence (receipts) of the self-billing invoice.
     * @see https://api.fakturovo.sk/docs/api#/operations/selfBillingInvoices.getSelfBillingInvoicePeppolEvidence
     */
    public function getSelfBillingInvoicePeppolEvidence(int $id): DomainResponseInterface;
}
