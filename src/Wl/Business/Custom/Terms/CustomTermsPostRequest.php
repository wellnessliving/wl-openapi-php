<?php

namespace WlSdk\Wl\Business\Custom\Terms;

class CustomTermsPostRequest
{
    /**
     * Business key.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Current value of every term slot whose word is a word of the list of the term. Returned by
     * `get()`, posted to `post()` to save.
     *
     * A term whose word is typed by a person has no entry here: its word is in {@link
     * \WlSdk\Wl\Business\Custom\Terms\CustomTermsGetResponse::$a_term_word}.
     * While the business does not use its own words, every term has the word of WellnessLiving.
     *
     * @var array[]|null
     */
    public ?array $a_term_option = null;

    /**
     * The words of the terms with their forms: one entry per term and language whose word differs from the word of
     * WellnessLiving, a word of the list or a word typed by a person. Returned by `get()`, posted
     * to `post()` to save.
     *
     * Empty while the business does not use its own words.
     *
     * @var array[]|null
     */
    public ?array $a_term_word = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'a_term_option' => $this->a_term_option,
            'a_term_word' => $this->a_term_word,
            ],
            static fn ($v) => $v !== null
        );
    }
}
