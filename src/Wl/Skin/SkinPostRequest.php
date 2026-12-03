<?php

namespace WlSdk\Wl\Skin;

class SkinPostRequest
{
    /**
     * Skin key.
     *
     * @var string|null
     */
    public ?string $k_skin = null;

    /**
     * Skin fields to save.
     * Key is full name of the skin field, it is separated string containing field name and element name.
     *
     * Value is new field value.
     * The keys that a skin accepts, with their stored values, are listed by `a_field` of
     * `get()`.
     *
     * The deprecated option `a_staff` of the field `filter-show` of the skin of a schedule widget, by staff keys,
     * is
     * still taken: it is saved as the option `a_uid_staff`, by user keys.
     *
     * @var array|null
     */
    public ?array $a_field = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_skin' => $this->k_skin,
            'a_field' => $this->a_field,
            ],
            static fn ($v) => $v !== null
        );
    }
}
