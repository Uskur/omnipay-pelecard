<?php
declare(strict_types=1);

namespace Omnipay\Pelecard\Message;

use Exception;
use Omnipay\Common\Message\AbstractResponse;
use Omnipay\Common\Message\RequestInterface;
use RuntimeException;

/**
 * Response
 */
class Response extends AbstractResponse
{
    /**
     * @inheritDoc
     */
    public function __construct(RequestInterface $request, $data)
    {
        $this->request = $request;
        $this->data = $data;
    }

    /**
     * @inheritDoc
     */
    public function isSuccessful()
    {
        if (isset($this->data['StatusCode']) && $this->data['StatusCode'] === '000') {
            // do confirmation as suggested by the api documentation ValidateByUniqueKey.
            $url = 'https://gateway20.pelecard.biz/PaymentGW/ValidateByUniqueKey';
            // Confirmation uses TransactionId as the UniqueKey when the original request has no UserKey.
            $uniqueKey = $this->request->getTransactionId() ?: $this->data['ResultData']['TransactionId'];
            $request = [
                'ConfirmationKey' => $this->data['ResultData']['ConfirmationKey'],
                'UniqueKey' => $uniqueKey,
                'TotalX100' => $this->data['ResultData']['DebitTotal'],
            ];
            if (!method_exists($this->request, 'sendJsonRequest')) {
                throw new RuntimeException('Pelecard request object does not support JSON requests.');
            }

            return $this->request->sendJsonRequest($url, $request) == 1;
        }

        return false;
    }

    /**
     * @inheritDoc
     */
    public function isCancelled()
    {
        // Customer cancellation is conveyed by the browser visiting CancelURL.
        // A status response cannot distinguish it safely from other failures.
        return false;
    }

    /**
     * @inheritDoc
     */
    public function isPending()
    {
        return false;
    }

    /**
     * @inheritDoc
     */
    public function getTransactionReference()
    {
        if (!empty($this->data['ResultData']['TransactionId'])) {
            return $this->data['ResultData']['TransactionId'];
        }
        if (!empty($this->data['PelecardTransactionId'])) {
            return $this->data['PelecardTransactionId'];
        }
        if (!empty($this->data['TransactionId'])) {
            return $this->data['TransactionId'];
        }
        if (isset($this->data['URL']) && ! empty($this->data['URL'])) {
            $url = parse_url($this->data['URL']);
            if (! empty($url['query'])) {
                parse_str($url['query'], $query);
                if (! empty($query['transactionId'])) {
                    return $query['transactionId'];
                }
            }
        }
        if (!empty($this->request->getTransactionReference())) {
            return $this->request->getTransactionReference();
        }
        throw new Exception('Unable to parse query to extract transaction reference.');
    }

    /**
     * @inheritDoc
     */
    public function getRedirectUrl()
    {
        if (isset($this->data['URL'])) {
            return $this->data['URL'];
        }
    }

    /**
     * @inheritDoc
     */
    public function isRedirect()
    {
        if (isset($this->data['URL']) && ! empty($this->data['URL'])) {
            return true;
        }

        return false;
    }

    /**
     * @inheritDoc
     */
    public function getMessage()
    {
        return $this->data['Error']['ErrMsg'] ?? null;
    }

    /**
     * @return string|null
     */
    public function getCode(): ?string
    {
        $code = $this->data['StatusCode'] ?? $this->data['Error']['ErrCode'] ?? null;

        return is_string($code) || is_int($code) ? (string)$code : null;
    }
}
