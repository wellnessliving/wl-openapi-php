<?php

namespace WlSdk\Wl\Reward\Prize;

/**
 * Response from GET
 */
class PrizeWriteGetResponse
{
    /**
     * The prizes.
     *
     * GET: the active prizes of the business, sorted by the type and then by the key. POST: the prize that was
     * added or
     * changed, or all the prizes of the type that the add turned on again. Each prize:
     *
     * @var PrizeWriteGetResponsePrize[]|null
     */
    public ?array $a_prize = null;

    public function __construct(array $data)
    {
        $this->a_prize = isset($data['a_prize']) ? array_map(static fn ($item) => new PrizeWriteGetResponsePrize((array)$item), (array)$data['a_prize']) : null;
    }
}
