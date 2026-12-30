<?php

namespace WlSdk\Wl\Tuition;

class TuitionPlanGetRequest
{
    /**
     * Key of the business of the plan.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of the plan in the tuition service.
     *
     * @var string|null
     */
    public ?string $s_tuition_id = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            's_tuition_id' => $this->s_tuition_id,
            ],
            static fn ($v) => $v !== null
        );
    }
}
