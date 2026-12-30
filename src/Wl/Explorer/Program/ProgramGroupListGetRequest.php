<?php

namespace WlSdk\Wl\Explorer\Program;

class ProgramGroupListGetRequest
{
    /**
     * Keys of the locations to get the settings for.
     *
     * @var string[]|null
     */
    public ?array $a_location = null;

    /**
     * Program to get the settings of. One of {@link \WlSdk\Wl\Business\Promote\PromoteEnum} and {@link
     * \WlSdk\Wl\Business\Promote\PromoteEnum}, as a
     * value of the case. `0` to get both programs.
     *
     * @var int|null
     * @see \WlSdk\Wl\Business\Promote\PromoteEnum
     */
    public ?int $id_promote = null;

    public function params(): array
    {
        return array_filter(
            [
            'a_location' => $this->a_location,
            'id_promote' => $this->id_promote,
            ],
            static fn ($v) => $v !== null
        );
    }
}
