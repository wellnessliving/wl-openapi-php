<?php

namespace WlSdk\Wl\Login\Type\Edit;

class LoginTypeEditPostRequest
{
    /**
     * Key of the business of the client type.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Discounts that the clients of the type get.
     *
     * Every element has the following structure:
     *
     * In a request of `put()`, `null` (not sent) keeps the stored discounts, and an empty list
     * removes all of them. In a request of `post()`, `null` creates the type without
     * discounts.
     *
     * @var array[]|null
     */
    public ?array $a_discount = null;

    /**
     * Kind of the client type.
     *
     * A request of `post()` takes a pass holder type or a member type. The kind of an existing
     * type is never changed.
     *
     * @var int|null
     * @see \WlSdk\Wl\Login\Type\ClientTypeSid
     */
    public ?int $id_client_type = null;

    /**
     * Shape of the icon of the type.
     *
     * Required in a request of `post()`. In a request of `put()`,
     * `null` (not sent) keeps the stored shape.
     *
     * @var int|null
     * @see \WlSdk\Wl\Login\Type\ShapeSid
     */
    public ?int $id_login_type_shape = null;

    /**
     * `true` if the clients of the type see their type in their profile, `false` otherwise.
     *
     * In a request of `put()`, `null` (not sent) keeps the stored value. In a request of
     * `post()`, `null` creates a type that its clients do not see.
     *
     * @var bool|null
     */
    public ?bool $is_client_visible = null;

    /**
     * `true` if the clients of the type have priority over the other clients when they are promoted from a wait
     * list, `false` otherwise.
     *
     * In a request of `put()`, `null` (not sent) keeps the stored value. In a request of
     * `post()`, `null` creates a type without this priority.
     *
     * @var bool|null
     */
    public ?bool $is_waitlist = null;

    /**
     * Color of the shape of the icon, a hexadecimal color: `ff8800`.
     *
     * A request may give the color with `#` in front: `#ff8800`. Required in a request of
     * `post()`. In a request of `put()`, `null` (not sent) keeps the
     * stored color.
     *
     * @var string|null
     */
    public ?string $s_color_background = null;

    /**
     * Color of the letter of the icon, a hexadecimal color: `000000`.
     *
     * A request may give the color with `#` in front: `#000000`. Required in a request of
     * `post()`. In a request of `put()`, `null` (not sent) keeps the
     * stored color.
     *
     * @var string|null
     */
    public ?string $s_color_foreground = null;

    /**
     * Description of the type, up to 2048 characters.
     *
     * In a request of `put()`, `null` (not sent) keeps the stored description. In a request
     * of `post()`, `null` creates a type without a description.
     *
     * @var string|null
     */
    public ?string $text_description = null;

    /**
     * Letter in the icon of the type: exactly one character.
     *
     * Required in a request of `post()`. In a request of `put()`,
     * `null` (not sent) keeps the stored letter.
     *
     * @var string|null
     */
    public ?string $text_letter = null;

    /**
     * Title of the type, from 1 to 256 characters.
     *
     * Required in a request of `post()`. In a request of `put()`,
     * `null` (not sent) keeps the stored title.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'a_discount' => $this->a_discount,
            'id_client_type' => $this->id_client_type,
            'id_login_type_shape' => $this->id_login_type_shape,
            'is_client_visible' => $this->is_client_visible,
            'is_waitlist' => $this->is_waitlist,
            's_color_background' => $this->s_color_background,
            's_color_foreground' => $this->s_color_foreground,
            'text_description' => $this->text_description,
            'text_letter' => $this->text_letter,
            'text_title' => $this->text_title,
            ],
            static fn ($v) => $v !== null
        );
    }
}
