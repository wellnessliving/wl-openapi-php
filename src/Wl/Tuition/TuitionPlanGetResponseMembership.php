<?php

namespace WlSdk\Wl\Tuition;

class TuitionPlanGetResponseMembership
{
    /**
     * Key of the event.
     *
     * @var string|null
     */
    public ?string $k_class = null;

    /**
     * Key of the purchase option.
     *
     * @var string|null
     */
    public ?string $k_promotion = null;

    /**
     * Title of the purchase option. Empty if the purchase option is not found in the business.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->k_class = isset($data['k_class']) ? (string)$data['k_class'] : null;
        $this->k_promotion = isset($data['k_promotion']) ? (string)$data['k_promotion'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
