<?php

namespace WlSdk\Wl\Business\Config\Edit\StoreSetting;

class StoreSettingPostResponseCardSystemAvailable
{
    /**
     * The card type. One of {@link \WlSdk\ACardSystemSid} constants.
     *
     * @var int|null
     * @see \WlSdk\ACardSystemSid
     */
    public ?int $id_card_system = null;

    /**
     * The name of the card type, in the language of the user.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->id_card_system = isset($data['id_card_system']) ? (int)$data['id_card_system'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
