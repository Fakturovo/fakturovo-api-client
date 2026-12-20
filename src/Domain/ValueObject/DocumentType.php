<?php

declare(strict_types=1);

namespace Fakturovo\ApiClient\Domain\ValueObject;

use InvalidArgumentException;

/**
 * Document types used by the payment and activity endpoints.
 */
final class DocumentType
{
    public const INVOICE = 'invoice';
    public const PROFORMA_INVOICE = 'proforma_invoice';
    public const CREDIT_NOTE = 'credit_note';
    public const EXPENSE = 'expense';
    public const ESTIMATE = 'estimate';
    public const SELF_BILLING_INVOICE = 'self_billing_invoice';
    public const SELF_BILLING_CREDIT_NOTE = 'self_billing_credit_note';

    private const PATHS = [
        self::INVOICE => 'invoices',
        self::PROFORMA_INVOICE => 'proforma-invoices',
        self::CREDIT_NOTE => 'credit-notes',
        self::EXPENSE => 'expenses',
        self::ESTIMATE => 'estimates',
        self::SELF_BILLING_INVOICE => 'self-billing-invoices',
        self::SELF_BILLING_CREDIT_NOTE => 'self-billing-credit-notes',
    ];

    public static function path(string $documentType): string
    {
        return self::PATHS[$documentType]
            ?? throw new InvalidArgumentException("Argument: [$documentType] is not a supported document type.");
    }
}
