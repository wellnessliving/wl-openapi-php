<?php

namespace WlSdk\Wl\Explorer\Circle;

class CircleSearchGetResponsePodMember
{
    /**
     * Whether the member is the warm-anchor of the pod: an existing member of the studio.
     *
     * @var bool|null
     */
    public ?bool $is_warm_anchor = null;

    /**
     * The initials of the member: the first letters of the first and of the last name. Empty if no name is
     * known.
     *
     * @var string|null
     */
    public ?string $text_initials = null;

    /**
     * The first name of the member. Empty if it is not known.
     *
     * @var string|null
     */
    public ?string $text_name_first = null;

    public function __construct(array $data)
    {
        $this->is_warm_anchor = isset($data['is_warm_anchor']) ? (bool)$data['is_warm_anchor'] : null;
        $this->text_initials = isset($data['text_initials']) ? (string)$data['text_initials'] : null;
        $this->text_name_first = isset($data['text_name_first']) ? (string)$data['text_name_first'] : null;
    }
}
