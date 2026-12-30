<?php

namespace WlSdk\Wl\Mail\Pattern\Edit;

/**
 * Response from POST
 */
class MailPatternEditorPostResponse
{
    /**
     * The template as it is stored, after the change for a POST request:
     *
     * @var MailPatternEditorPostResponseTemplate|null
     */
    public ?MailPatternEditorPostResponseTemplate $a_template = null;

    /**
     * Key of the template of the business that holds {@link
     * \WlSdk\Wl\Mail\Pattern\Edit\MailPatternEditorGetResponse::$a_template}.
     *
     * `null` if the business has no template of its own yet: the result then holds the template that the business
     * uses now.
     *
     * @var string|null
     */
    public ?string $k_mail_pattern_business = null;

    public function __construct(array $data)
    {
        $this->a_template = isset($data['a_template']) ? new MailPatternEditorPostResponseTemplate((array)$data['a_template']) : null;
        $this->k_mail_pattern_business = isset($data['k_mail_pattern_business']) ? (string)$data['k_mail_pattern_business'] : null;
    }
}
