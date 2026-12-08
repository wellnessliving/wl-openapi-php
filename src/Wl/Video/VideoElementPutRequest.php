<?php

namespace WlSdk\Wl\Video;

class VideoElementPutRequest
{
    /**
     * The video embed code.
     *
     * In POST requests, on an edit the stored embed code is kept if this field is not sent or is an empty string.
     *
     * @var string|null
     */
    public ?string $html_embed = null;

    public function params(): array
    {
        return array_filter(
            [
            'html_embed' => $this->html_embed,
            ],
            static fn ($v) => $v !== null
        );
    }
}
