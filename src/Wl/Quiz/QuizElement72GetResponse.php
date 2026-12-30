<?php

namespace WlSdk\Wl\Quiz;

/**
 * Response from GET
 */
class QuizElement72GetResponse
{
    /**
     * Access log data.
     *
     * @var QuizElement72GetResponseAccessLog[]|null
     */
    public ?array $a_access_log = null;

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
     * @var QuizElement72GetResponseElementA[]|QuizElement72GetResponseElementB[]|QuizElement72GetResponseElementC[]|QuizElement72GetResponseElementD[]|QuizElement72GetResponseElementE[]|QuizElement72GetResponseElementF[]|QuizElement72GetResponseElementG[]|QuizElement72GetResponseElementH[]|QuizElement72GetResponseElementI[]|QuizElement72GetResponseElementJ[]|QuizElement72GetResponseElementK[]|QuizElement72GetResponseElementL[]|QuizElement72GetResponseElementM[]|QuizElement72GetResponseElementN[]|null
     */
    public ?array $a_element = null;

    /**
     * Send rules of the custom confirmation of the form: how many client types and client groups it is sent to.
     *
     * Empty for a form of the main business, and for a user who may not manage forms (a client who fills the
     * form).
     * Otherwise:
     *
     * @var QuizElement72GetResponseNotificationCustom|null
     */
    public ?QuizElement72GetResponseNotificationCustom $a_notification_custom = null;

    /**
     * Quiz settings.
     *
     *
     * In a POST request that edits a form (`k_quiz` is given) a key that is not sent keeps its stored value, and a
     * key
     * that is sent replaces the whole stored value: `a_service` and `a_notify_additional` are replaced as whole
     * lists.
     *
     * @var QuizElement72GetResponseSetting|null
     */
    public ?QuizElement72GetResponseSetting $a_setting = null;

    /**
     * Whether user has privileges to amend form.
     *
     * @var bool|null
     */
    public ?bool $can_amend = null;

    /**
     * Number of responses for specific quiz.
     *
     * @var int|null
     */
    public ?int $i_responses = null;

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
     * `true` if quiz is imported, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_imported = null;

    /**
     * Whether form can be edited by franchisee.
     * `true` prevent franchisees from editing this form, `false` - otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_prevent_franchisee = null;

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

    /**
     * URL of the page of the global form submission notification, which the custom confirmation of the form
     * replaces.
     *
     * Empty for a form of the main business, and for a user who may not manage forms.
     *
     * @var string|null
     */
    public ?string $url_notification = null;

    /**
     * Direct URL to quiz.
     *
     * @var string|null
     */
    public ?string $url_quiz = null;

    /**
     * Kiosk direct URL to quiz.
     *
     * @var string|null
     */
    public ?string $url_quiz_kiosk = null;

    public function __construct(array $data)
    {
        $this->a_access_log = isset($data['a_access_log']) ? array_map(static fn ($item) => new QuizElement72GetResponseAccessLog((array)$item), (array)$data['a_access_log']) : null;
        $this->a_element = $data['a_element'] ?? null;
        $this->a_notification_custom = isset($data['a_notification_custom']) ? new QuizElement72GetResponseNotificationCustom((array)$data['a_notification_custom']) : null;
        $this->a_setting = isset($data['a_setting']) ? new QuizElement72GetResponseSetting((array)$data['a_setting']) : null;
        $this->can_amend = isset($data['can_amend']) ? (bool)$data['can_amend'] : null;
        $this->i_responses = isset($data['i_responses']) ? (int)$data['i_responses'] : null;
        $this->is_active = isset($data['is_active']) ? (bool)$data['is_active'] : null;
        $this->is_imported = isset($data['is_imported']) ? (bool)$data['is_imported'] : null;
        $this->is_prevent_franchisee = isset($data['is_prevent_franchisee']) ? (bool)$data['is_prevent_franchisee'] : null;
        $this->k_business_type = isset($data['k_business_type']) ? (string)$data['k_business_type'] : null;
        $this->show_numbering = isset($data['show_numbering']) ? (bool)$data['show_numbering'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
        $this->url_notification = isset($data['url_notification']) ? (string)$data['url_notification'] : null;
        $this->url_quiz = isset($data['url_quiz']) ? (string)$data['url_quiz'] : null;
        $this->url_quiz_kiosk = isset($data['url_quiz_kiosk']) ? (string)$data['url_quiz_kiosk'] : null;
    }
}
