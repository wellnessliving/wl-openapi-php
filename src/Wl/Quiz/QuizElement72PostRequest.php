<?php

namespace WlSdk\Wl\Quiz;

class QuizElement72PostRequest
{
    /**
     * Checks whether unauthorized user should be permitted to operate with form and make a response.
     * In general all quizzes should have users in response but it some cases such as registration process
     *  user might not exist yet, and we need ability to ignore check for user existence.
     * `true` - add possibility load form and accept response for non-registered user, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $can_anonymous = null;

    /**
     * Whether quiz response received by kiosk or direct mode link.
     *
     * `true` quiz response received by kiosk mode.
     * `false` quiz response received by direct or direct mode.
     *
     * @var bool|null
     */
    public ?bool $is_simple = null;

    /**
     * Business key within which quiz is managed.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Quiz key.
     *
     * @var string|null
     */
    public ?string $k_quiz = null;

    /**
     * Quiz login key.
     *
     * @var string|null
     */
    public ?string $k_quiz_login = null;

    /**
     * List of quiz elements.
     *
     * Each element responsible for one quiz element and structure of each value depend
     * on type of element and contains public arguments of responsible class element.
     *
     * Order of the elements in array corresponds to order of elements on the form.
     *
     * In a POST request an edit of a quiz (`k_quiz` is given) with an empty list, or without the list, keeps the
     * questions of the quiz as they are stored.
     *
     * @var array[]|null
     */
    public ?array $a_element = null;

    /**
     * Quiz settings.
     *
     *
     * In a POST request that edits a form (`k_quiz` is given) a key that is not sent keeps its stored value, and a
     * key
     * that is sent replaces the whole stored value: `a_service` and `a_notify_additional` are replaced as whole
     * lists.
     *
     * @var array|null
     */
    public ?array $a_setting = null;

    /**
     * Quiz active status.
     *
     * `true` if quiz is active.
     * `false` if quiz is not active.
     * `null` if it is not sent in a POST or a PUT request. A POST request then keeps the stored status on an edit
     * of a
     * quiz (`k_quiz` is given) and makes a new quiz active; a PUT request makes the quiz active.
     * A GET request always returns `true` or `false`.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    /**
     * List of quiz elements in json format.
     *
     * Order of the element in array corresponds to order of elements on the form.
     *
     * In a POST request an edit of a quiz (`k_quiz` is given) without the list keeps the questions of the quiz as
     * they
     * are stored.
     *
     * @var string|null
     */
    public ?string $json_element = null;

    /**
     * Business type key. Used only for forms in the system business.
     *
     * `null` if not initialized.
     *
     * @var string|null
     */
    public ?string $k_business_type = null;

    /**
     * Whether to show numbering of the form elements that supports numbering.
     *
     * `true` to show numbering on the form for elements that supports numbering.
     * `false` to not show numbering.
     * `null` if it is not sent in a POST request: an edit of a quiz (`k_quiz` is given) then keeps the stored
     * value,
     * and a new quiz shows numbering. A GET request always returns `true` or `false`.
     *
     * @var bool|null
     */
    public ?bool $show_numbering = null;

    /**
     * Quiz form title.
     *
     * `null` if it is not sent in a POST request: an edit of a quiz (`k_quiz` is given) then keeps the stored
     * title,
     * and a new quiz gets an empty title, which is not valid. A GET request always returns the title.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function params(): array
    {
        return array_filter(
            [
            'can_anonymous' => $this->can_anonymous,
            'is_simple' => $this->is_simple,
            'k_business' => $this->k_business,
            'k_quiz' => $this->k_quiz,
            'k_quiz_login' => $this->k_quiz_login,
            'a_element' => $this->a_element,
            'a_setting' => $this->a_setting,
            'is_active' => $this->is_active,
            'json_element' => $this->json_element,
            'k_business_type' => $this->k_business_type,
            'show_numbering' => $this->show_numbering,
            'text_title' => $this->text_title,
            ],
            static fn ($v) => $v !== null
        );
    }
}
