<?php

declare(strict_types=1);

namespace Fakturovo\ApiClient\Infrastructure\Fakturovo\Repository;

use Fakturovo\ApiClient\Domain\Query\SelfBillingInvoicesListQuery;
use Fakturovo\ApiClient\Domain\Repository\AbstractRepository;
use Fakturovo\ApiClient\Domain\Repository\SelfBillingInvoiceRepositoryInterface;
use Fakturovo\ApiClient\Domain\Response\DomainResponseInterface;
use Fakturovo\ApiClient\Domain\ValueObject\HttpMethod;
use Fakturovo\ApiClient\Infrastructure\Fakturovo\Exception\SelfBillingInvoiceException;

final class SelfBillingInvoiceRepository extends AbstractRepository implements SelfBillingInvoiceRepositoryInterface
{
    private const PATH = '/v1/self-billing-invoices';

    public function getSelfBillingInvoices(SelfBillingInvoicesListQuery $query = new SelfBillingInvoicesListQuery()): DomainResponseInterface
    {
        return $this->send(
            $this->jsonRequest(HttpMethod::HTTP_METHOD_GET, self::PATH, query: $query->toArray()),
            fn (\Throwable $e) => SelfBillingInvoiceException::failed('list self-billing invoices', $e),
        );
    }

    public function getSelfBillingInvoice(int $id): DomainResponseInterface
    {
        return $this->send(
            $this->jsonRequest(HttpMethod::HTTP_METHOD_GET, self::PATH . '/' . $id),
            fn (\Throwable $e) => SelfBillingInvoiceException::failed("get self-billing invoice [{$id}]", $e),
        );
    }

    public function createSelfBillingInvoice(array $data, ?string $idempotencyKey = null): DomainResponseInterface
    {
        return $this->send(
            $this->jsonRequest(
                HttpMethod::HTTP_METHOD_POST,
                self::PATH,
                $data,
                headers: $idempotencyKey !== null ? ['Idempotency-Key' => $idempotencyKey] : [],
            ),
            fn (\Throwable $e) => SelfBillingInvoiceException::failed('create self-billing invoice', $e),
        );
    }

    public function updateSelfBillingInvoice(int $id, array $data): DomainResponseInterface
    {
        return $this->send(
            $this->jsonRequest(HttpMethod::HTTP_METHOD_PATCH, self::PATH . '/' . $id, $data),
            fn (\Throwable $e) => SelfBillingInvoiceException::failed("update self-billing invoice [{$id}]", $e),
        );
    }

    public function deleteSelfBillingInvoice(int $id): DomainResponseInterface
    {
        return $this->send(
            $this->jsonRequest(HttpMethod::HTTP_METHOD_DELETE, self::PATH . '/' . $id),
            fn (\Throwable $e) => SelfBillingInvoiceException::failed("delete self-billing invoice [{$id}]", $e),
        );
    }

    public function getSelfBillingInvoicePdf(int $id, ?string $language = null): DomainResponseInterface
    {
        return $this->send(
            $this->jsonRequest(HttpMethod::HTTP_METHOD_GET, self::PATH . '/' . $id . '/pdf', query: $language !== null ? ['language' => $language] : []),
            fn (\Throwable $e) => SelfBillingInvoiceException::failed("get PDF of self-billing invoice [{$id}]", $e),
        );
    }

    public function sendSelfBillingInvoice(int $id, ?array $channels = null): DomainResponseInterface
    {
        return $this->send(
            $this->jsonRequest(HttpMethod::HTTP_METHOD_POST, self::PATH . '/' . $id . '/send', $channels === null ? [] : ['channels' => $channels]),
            fn (\Throwable $e) => SelfBillingInvoiceException::failed("send self-billing invoice [{$id}]", $e),
        );
    }

    public function sendSelfBillingInvoiceEmail(int $id): DomainResponseInterface
    {
        return $this->send(
            $this->jsonRequest(HttpMethod::HTTP_METHOD_POST, self::PATH . '/' . $id . '/send-email'),
            fn (\Throwable $e) => SelfBillingInvoiceException::failed("e-mail self-billing invoice [{$id}]", $e),
        );
    }

    public function sendSelfBillingInvoiceToPeppol(int $id): DomainResponseInterface
    {
        return $this->send(
            $this->jsonRequest(HttpMethod::HTTP_METHOD_POST, self::PATH . '/' . $id . '/send-to-peppol'),
            fn (\Throwable $e) => SelfBillingInvoiceException::failed("send self-billing invoice [{$id}] to Peppol", $e),
        );
    }

    public function getSelfBillingInvoicePeppolEvidence(int $id): DomainResponseInterface
    {
        return $this->send(
            $this->jsonRequest(HttpMethod::HTTP_METHOD_GET, self::PATH . '/' . $id . '/peppol-evidence'),
            fn (\Throwable $e) => SelfBillingInvoiceException::failed("get Peppol evidence of self-billing invoice [{$id}]", $e),
        );
    }
}
