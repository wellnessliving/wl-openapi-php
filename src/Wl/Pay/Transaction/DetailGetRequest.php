<?php

namespace WlSdk\Wl\Pay\Transaction;

class DetailGetRequest
{
    /**
     * Key of the business of the transaction.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of the transaction.
     *
     * @var string|null
     */
    public ?string $k_pay_transaction = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_pay_transaction' => $this->k_pay_transaction,
            ],
            static fn ($v) => $v !== null
        );
    }
}
