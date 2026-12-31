<?php

namespace WlSdk\Wl\Purchase\Item;

class PurchaseItemListGetRequest
{
    /**
     * Accounting method selected in the All Sales report from which the purchase is opened.
     *
     * It matters only when {@link \WlSdk\Wl\Purchase\Item\PurchaseItemList} is `false` and the first payment of a
     * payment plan was
     * taken at checkout of the purchase: with {@link \WlSdk\Wl\Report\Filter\Purchase\AccrualCashSid} the amounts
     * are those of the whole
     * purchase, with any other method they are those of the first payment only.
     *
     * @var int|null
     * @see \WlSdk\Wl\Report\Filter\Purchase\AccrualCashSid
     */
    public ?int $id_accrual_cash = 2;

    /**
     * Define a different type result of API. For economy of traffic `false` it means in response will less data.
     * Otherwise, more detailed data will be returned.
     *
     * @var bool|null
     */
    public ?bool $is_web = null;

    /**
     * Purchase ID.
     *
     * @var string|null
     */
    public ?string $k_purchase = null;

    public function params(): array
    {
        return array_filter(
            [
            'id_accrual_cash' => $this->id_accrual_cash,
            'is_web' => $this->is_web,
            'k_purchase' => $this->k_purchase,
            ],
            static fn ($v) => $v !== null
        );
    }
}
