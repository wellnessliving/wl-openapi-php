<?php

namespace WlSdk\Wl\Business\Custom\Terms;

class CustomTermsGetResponseTermWord
{
    /**
     * Term. One of {@link \WlSdk\Wl\Business\Custom\Terms\CustomTermSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Business\Custom\Terms\CustomTermSid
     */
    public ?int $id_term = null;

    /**
     * The indefinite article of the word: `a` or `an`.
     *
     * In a save it is optional: if it is not given, the article of the same word saved before is kept, and for a
     * new
     * word it is suggested by the first letter of the word (`an` before a vowel letter).
     *
     * @var string|null
     */
    public ?string $s_article = null;

    /**
     * The language of the word: `en`. Only English words are accepted now.
     *
     * @var string|null
     */
    public ?string $s_language = null;

    /**
     * The plural of the word ("Athletes").
     *
     * In a save it is optional for the word saved before, which keeps its plural, and required for a new word
     * typed by
     * a person. 1 to 50 characters: letters, spaces, hyphens and apostrophes.
     *
     * @var string|null
     */
    public ?string $s_many = null;

    /**
     * The singular of the word ("Athlete"). 1 to 50 characters: letters, spaces, hyphens and apostrophes; the
     * spaces at
     * both ends are removed. A word of the list of the term, in any case, is saved as that word of the list, with
     * its
     * own plural and article.
     *
     * @var string|null
     */
    public ?string $s_one = null;

    public function __construct(array $data)
    {
        $this->id_term = isset($data['id_term']) ? (int)$data['id_term'] : null;
        $this->s_article = isset($data['s_article']) ? (string)$data['s_article'] : null;
        $this->s_language = isset($data['s_language']) ? (string)$data['s_language'] : null;
        $this->s_many = isset($data['s_many']) ? (string)$data['s_many'] : null;
        $this->s_one = isset($data['s_one']) ? (string)$data['s_one'] : null;
    }
}
