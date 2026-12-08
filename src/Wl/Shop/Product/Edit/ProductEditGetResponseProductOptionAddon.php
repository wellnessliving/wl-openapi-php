<?php

namespace WlSdk\Wl\Shop\Product\Edit;

class ProductEditGetResponseProductOptionAddon
{
    /**
     * The time that the add-on adds to the appointment, in minutes, from 0 to 779.
     *
     * @var int|null
     */
    public ?int $i_duration = null;

    /**
     * Whether the add-on is offered. Not sent: `true`.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    /**
     * The key of the appointment type.
     *
     * @var string|null
     */
    public ?string $k_service = null;

    /**
     * The price that the add-on adds to the appointment, not negative.
     *
     * @var string|null
     */
    public ?string $m_amount = null;

    public function __construct(array $data)
    {
        $this->i_duration = isset($data['i_duration']) ? (int)$data['i_duration'] : null;
        $this->is_active = isset($data['is_active']) ? (bool)$data['is_active'] : null;
        $this->k_service = isset($data['k_service']) ? (string)$data['k_service'] : null;
        $this->m_amount = isset($data['m_amount']) ? (string)$data['m_amount'] : null;
    }
}
