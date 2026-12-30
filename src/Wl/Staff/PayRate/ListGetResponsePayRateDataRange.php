<?php

namespace WlSdk\Wl\Staff\PayRate;

class ListGetResponsePayRateDataRange
{
    /**
     * Sum to pay per client in this range.
     *
     * @var string|null
     */
    public ?string $f_rate = null;

    /**
     * The first count of clients of the range.
     *
     * @var int|null
     */
    public ?int $i_from = null;

    /**
     * The last count of clients of the range.
     *
     * @var int|null
     */
    public ?int $i_to = null;

    public function __construct(array $data)
    {
        $this->f_rate = isset($data['f_rate']) ? (string)$data['f_rate'] : null;
        $this->i_from = isset($data['i_from']) ? (int)$data['i_from'] : null;
        $this->i_to = isset($data['i_to']) ? (int)$data['i_to'] : null;
    }
}
