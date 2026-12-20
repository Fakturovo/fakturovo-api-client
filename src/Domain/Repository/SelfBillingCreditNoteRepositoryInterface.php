<?php

declare(strict_types=1);

namespace Fakturovo\ApiClient\Domain\Repository;

use Fakturovo\ApiClient\Domain\Query\SelfBillingCreditNotesListQuery;
use Fakturovo\ApiClient\Domain\Response\DomainResponseInterface;

/**
 * Self-billing credit notes (Slovak companies only). Issued ones are created by the company in the name
 * of the supplier; received ones arrive over Peppol and are read-only apart from payments.
 */
interface SelfBillingCreditNoteRepositoryInterface
{
    /**
     * List self-billing credit notes (paginated). Filter issued/received with `direction`.
     *
     * @see https://api.fakturovo.sk/docs/api#/operations/selfBillingCreditNotes.getSelfBillingCreditNotes
     */
    public function getSelfBillingCreditNotes(SelfBillingCreditNotesListQuery $query = new SelfBillingCreditNotesListQuery()): DomainResponseInterface;

    /**
     * Get a single self-billing credit note by ID.
     *
     * @see https://api.fakturovo.sk/docs/api#/operations/selfBillingCreditNotes.getSelfBillingCreditNote
     */
    public function getSelfBillingCreditNote(int $id): DomainResponseInterface;

    /**
     * Create a new self-billing credit note.
     *
     * @param array<string, mixed> $data Payload (payment_form, customer, items required). The customer is the supplier
     *                                   (partner). Link the corrected self-billing invoice with
     *                                   linked_documents: [['id' => 123, 'type' => 'self_billing_invoice']].
     * @param string|null $idempotencyKey Optional Idempotency-Key header — retrying with the same
     *                                    key returns the original response instead of creating a duplicate.
     * @see https://api.fakturovo.sk/docs/api#/operations/selfBillingCreditNotes.createSelfBillingCreditNote
     */
    public function createSelfBillingCreditNote(array $data, ?string $idempotencyKey = null): DomainResponseInterface;

    /**
     * Update an issued self-billing credit note (metadata fields and supplier_iban). 409 for received ones.
     *
     * @param array<string, mixed> $data Partial payload
     * @see https://api.fakturovo.sk/docs/api#/operations/selfBillingCreditNotes.updateSelfBillingCreditNote
     */
    public function updateSelfBillingCreditNote(int $id, array $data): DomainResponseInterface;

    /**
     * Delete an issued self-billing credit note. 409 for received or Peppol-locked ones.
     *
     * @see https://api.fakturovo.sk/docs/api#/operations/selfBillingCreditNotes.deleteSelfBillingCreditNote
     */
    public function deleteSelfBillingCreditNote(int $id): DomainResponseInterface;

    /**
     * Download the self-billing credit note PDF (body: ['content' => bytes, 'content_type' => 'application/pdf']).
     * The PDF is generated on demand, so it is always ready.
     *
     * @param string|null $language Optional language override (SK, EN, CZ).
     * @see https://api.fakturovo.sk/docs/api#/operations/selfBillingCreditNotes.getSelfBillingCreditNotePdf
     */
    public function getSelfBillingCreditNotePdf(int $id, ?string $language = null): DomainResponseInterface;

    /**
     * Send the self-billing credit note to the supplier: by e-mail and/or via Peppol. Pass channels to pick explicitly.
     *
     * @param list<string>|null $channels 'email' and/or 'peppol'; null = automatic
     * @see https://api.fakturovo.sk/docs/api#/operations/selfBillingCreditNotes.sendSelfBillingCreditNote
     */
    public function sendSelfBillingCreditNote(int $id, ?array $channels = null): DomainResponseInterface;

    /**
     * E-mail the self-billing credit note to the supplier.
     * @see https://api.fakturovo.sk/docs/api#/operations/selfBillingCreditNotes.sendSelfBillingCreditNoteEmail
     */
    public function sendSelfBillingCreditNoteEmail(int $id): DomainResponseInterface;

    /**
     * Send the self-billing credit note via Peppol only. 409 when already submitted or received.
     * @see https://api.fakturovo.sk/docs/api#/operations/selfBillingCreditNotes.sendSelfBillingCreditNoteToPeppol
     */
    public function sendSelfBillingCreditNoteToPeppol(int $id): DomainResponseInterface;

    /**
     * Peppol delivery evidence (receipts) of the self-billing credit note.
     * @see https://api.fakturovo.sk/docs/api#/operations/selfBillingCreditNotes.getSelfBillingCreditNotePeppolEvidence
     */
    public function getSelfBillingCreditNotePeppolEvidence(int $id): DomainResponseInterface;
}
