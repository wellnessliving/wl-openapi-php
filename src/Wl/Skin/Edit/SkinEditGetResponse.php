<?php

namespace WlSdk\Wl\Skin\Edit;

/**
 * Response from GET
 */
class SkinEditGetResponse
{
    /**
     * The values of the skin elements.
     *
     * A key is the name of a skin value and the name of its element, separated by `/`: `filter-show/show_combo`. A
     * value is the value of that element, a string.
     *
     * The result of `get()` lists every element of the skin with its stored value. To save, send
     * only the elements to change: the elements that are not sent keep their values. `null` on
     * `post()` means that no element is changed.
     *
     * @var array|null
     */
    public ?array $a_field = null;

    /**
     * Type of the skin. One of {@link \WlSdk\RsSkinSid} constants.
     *
     * `null` until `get()` fills it.
     *
     * @var int|null
     * @see \WlSdk\RsSkinSid
     */
    public ?int $id_skin = null;

    /**
     * Whether the redirect after the form is made in the same tab: `true` in the same tab, `false` in a new one.
     *
     * Only for a skin that redirects after the form, the skin of the lead capture widget. `null` on
     * `post()` keeps the stored value.
     *
     * @var bool|null
     */
    public ?bool $is_redirect_self = null;

    /**
     * Key of the location of the skin. The location belongs to the business of the skin.
     *
     *
     *
     * In the result of `get()` `null` means that the skin has no location. On
     * `post()` `null` keeps the stored location, and an empty string takes the location away. Not
     * for the skin of the lead capture widget.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * Custom LESS of the skin. At most 131072 bytes, and `@import` is not allowed.
     *
     * Only for a skin whose LESS may be edited. `null` on `post()` keeps the stored LESS.
     *
     * @var string|null
     */
    public ?string $s_less = null;

    /**
     * Name of the skin. Not blank, at most 32 characters.
     *
     * Only for a skin whose name may be edited. `null` on `post()` keeps the stored name.
     *
     * @var string|null
     */
    public ?string $s_skin = null;

    /**
     * Thank-you text shown after the form.
     *
     * Only for a skin with a thank-you text, the skin of the lead capture widget. A blank text is the default
     * text.
     * A text longer than the limit of the skin, 250 characters for the lead capture widget, is refused when the
     * skin
     * does not redirect, and is not kept when it does. At most 65535 characters are accepted. An empty string in
     * the
     * result of `get()` means the default text. `null` on `post()` keeps the
     * stored text.
     *
     * @var string|null
     */
    public ?string $text_confirmation = null;

    /**
     * URL of the redirect after the form, at most 65535 characters. An empty string for no redirect.
     *
     * Only for a skin that redirects after the form, the skin of the lead capture widget. `null` on
     * `post()` keeps the stored URL.
     *
     * @var string|null
     */
    public ?string $url_redirect = null;

    public function __construct(array $data)
    {
        $this->a_field = isset($data['a_field']) ? (array)$data['a_field'] : null;
        $this->id_skin = isset($data['id_skin']) ? (int)$data['id_skin'] : null;
        $this->is_redirect_self = isset($data['is_redirect_self']) ? (bool)$data['is_redirect_self'] : null;
        $this->k_location = isset($data['k_location']) ? (string)$data['k_location'] : null;
        $this->s_less = isset($data['s_less']) ? (string)$data['s_less'] : null;
        $this->s_skin = isset($data['s_skin']) ? (string)$data['s_skin'] : null;
        $this->text_confirmation = isset($data['text_confirmation']) ? (string)$data['text_confirmation'] : null;
        $this->url_redirect = isset($data['url_redirect']) ? (string)$data['url_redirect'] : null;
    }
}
