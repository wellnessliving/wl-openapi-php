<?php

namespace WlSdk\Wl\Reward\Prize;

/**
 * Response from POST
 */
class PrizeWritePostResponse
{
    /**
     * The prizes.
     *
     * GET: the active prizes of the business, sorted by the type and then by the key. POST: the prize that was
     * added or
     * changed, or all the prizes of the type that the add turned on again. Each prize:
     *
     * @var PrizeWritePostResponsePrize[]|null
     */
    public ?array $a_prize = null;

    /**
     * `true` if POST turned on again the old prizes of a type that was turned off, `false` if it added or changed
     * one
     * prize.
     *
     * @var bool|null
     */
    public ?bool $is_restore = null;

    public function __construct(array $data)
    {
        $this->a_prize = isset($data['a_prize']) ? array_map(static fn ($item) => new PrizeWritePostResponsePrize((array)$item), (array)$data['a_prize']) : null;
        $this->is_restore = isset($data['is_restore']) ? (bool)$data['is_restore'] : null;
    }
}
