<?php

namespace WlSdk\Wl\Classes\ClassView;

class ElementGetResponseClassListMakeupClass
{
    /**
     * The key of the class or event.
     *
     * @var string|null
     */
    public ?string $k_class = null;

    /**
     * The title of the class or event. `null` if the class or event has no title.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->k_class = isset($data['k_class']) ? (string)$data['k_class'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
