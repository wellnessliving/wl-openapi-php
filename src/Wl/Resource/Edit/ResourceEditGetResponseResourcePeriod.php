<?php

namespace WlSdk\Wl\Resource\Edit;

class ResourceEditGetResponseResourcePeriod
{
    /**
     * Kind of the price. One of {@link \WlSdk\RsServicePriceSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsServicePriceSid
     */
    public ?int $id_price = null;

    /**
     * Price of the duration. `0.00` for a free duration.
     *
     * @var string|null
     */
    public ?string $m_price = null;

    public function __construct(array $data)
    {
        $this->id_price = isset($data['id_price']) ? (int)$data['id_price'] : null;
        $this->m_price = isset($data['m_price']) ? (string)$data['m_price'] : null;
    }
}
