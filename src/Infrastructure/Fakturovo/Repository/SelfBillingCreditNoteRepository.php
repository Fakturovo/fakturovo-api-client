<?php

declare(strict_types=1);

namespace Fakturovo\ApiClient\Infrastructure\Fakturovo\Repository;

use Fakturovo\ApiClient\Domain\Query\SelfBillingCreditNotesListQuery;
use Fakturovo\ApiClient\Domain\Repository\AbstractRepository;
use Fakturovo\ApiClient\Domain\Repository\SelfBillingCreditNoteRepositoryInterface;
use Fakturovo\ApiClient\Domain\Response\DomainResponseInterface;
use Fakturovo\ApiClient\Domain\ValueObject\HttpMethod;
use Fakturovo\ApiClient\Infrastructure\Fakturovo\Exception\SelfBillingCreditNoteException;

final class SelfBillingCreditNoteRepository extends AbstractRepository implements SelfBillingCreditNoteRepositoryInterface
{
    private const PATH = '/v1/self-billing-credit-notes';

    public function getSelfBillingCreditNotes(SelfBillingCreditNotesListQuery $query = new SelfBillingCreditNotesListQuery()): DomainResponseInterface
    {
        return $this->send(
            $this->jsonRequest(HttpMethod::HTTP_METHOD_GET, self::PATH, query: $query->toArray()),
            fn (\Throwable $e) => SelfBillingCreditNoteException::failed('list self-billing credit notes', $e),
        );
    }

    public function getSelfBillingCreditNote(int $id): DomainResponseInterface
    {
        return $this->send(
            $this->jsonRequest(HttpMethod::HTTP_METHOD_GET, self::PATH . '/' . $id),
            fn (\Throwable $e) => SelfBillingCreditNoteException::failed("get self-billing credit note [{$id}]", $e),
        );
    }

    public function createSelfBillingCreditNote(array $data, ?string $idempotencyKey = null): DomainResponseInterface
    {
        return $this->send(
            $this->jsonRequest(
                HttpMethod::HTTP_METHOD_POST,
                self::PATH,
                $data,
                headers: $idempotencyKey !== null ? ['Idempotency-Key' => $idempotencyKey] : [],
            ),
            fn (\Throwable $e) => SelfBillingCreditNoteException::failed('create self-billing credit note', $e),
        );
    }

    public function updateSelfBillingCreditNote(int $id, array $data): DomainResponseInterface
    {
        return $this->send(
            $this->jsonRequest(HttpMethod::HTTP_METHOD_PATCH, self::PATH . '/' . $id, $data),
            fn (\Throwable $e) => SelfBillingCreditNoteException::failed("update self-billing credit note [{$id}]", $e),
        );
    }

    public function deleteSelfBillingCreditNote(int $id): DomainResponseInterface
    {
        return $this->send(
            $this->jsonRequest(HttpMethod::HTTP_METHOD_DELETE, self::PATH . '/' . $id),
            fn (\Throwable $e) => SelfBillingCreditNoteException::failed("delete self-billing credit note [{$id}]", $e),
        );
    }

    public function getSelfBillingCreditNotePdf(int $id, ?string $language = null): DomainResponseInterface
    {
        return $this->send(
            $this->jsonRequest(HttpMethod::HTTP_METHOD_GET, self::PATH . '/' . $id . '/pdf', query: $language !== null ? ['language' => $language] : []),
            fn (\Throwable $e) => SelfBillingCreditNoteException::failed("get PDF of self-billing credit note [{$id}]", $e),
        );
    }

    public function sendSelfBillingCreditNote(int $id, ?array $channels = null): DomainResponseInterface
    {
        return $this->send(
            $this->jsonRequest(HttpMethod::HTTP_METHOD_POST, self::PATH . '/' . $id . '/send', $channels === null ? [] : ['channels' => $channels]),
            fn (\Throwable $e) => SelfBillingCreditNoteException::failed("send self-billing credit note [{$id}]", $e),
        );
    }

    public function sendSelfBillingCreditNoteEmail(int $id): DomainResponseInterface
    {
        return $this->send(
            $this->jsonRequest(HttpMethod::HTTP_METHOD_POST, self::PATH . '/' . $id . '/send-email'),
            fn (\Throwable $e) => SelfBillingCreditNoteException::failed("e-mail self-billing credit note [{$id}]", $e),
        );
    }

    public function sendSelfBillingCreditNoteToPeppol(int $id): DomainResponseInterface
    {
        return $this->send(
            $this->jsonRequest(HttpMethod::HTTP_METHOD_POST, self::PATH . '/' . $id . '/send-to-peppol'),
            fn (\Throwable $e) => SelfBillingCreditNoteException::failed("send self-billing credit note [{$id}] to Peppol", $e),
        );
    }

    public function getSelfBillingCreditNotePeppolEvidence(int $id): DomainResponseInterface
    {
        return $this->send(
            $this->jsonRequest(HttpMethod::HTTP_METHOD_GET, self::PATH . '/' . $id . '/peppol-evidence'),
            fn (\Throwable $e) => SelfBillingCreditNoteException::failed("get Peppol evidence of self-billing credit note [{$id}]", $e),
        );
    }
}
