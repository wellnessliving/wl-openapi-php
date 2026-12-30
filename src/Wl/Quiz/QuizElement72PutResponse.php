<?php

namespace WlSdk\Wl\Quiz;

/**
 * Response from PUT
 */
class QuizElement72PutResponse
{
    /**
     * Quiz settings.
     *
     *
     * In a POST request that edits a form (`k_quiz` is given) a key that is not sent keeps its stored value, and a
     * key
     * that is sent replaces the whole stored value: `a_service` and `a_notify_additional` are replaced as whole
     * lists.
     *
     * @var QuizElement72PutResponseSetting|null
     */
    public ?QuizElement72PutResponseSetting $a_setting = null;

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
        $this->a_setting = isset($data['a_setting']) ? new QuizElement72PutResponseSetting((array)$data['a_setting']) : null;
        $this->url_quiz = isset($data['url_quiz']) ? (string)$data['url_quiz'] : null;
        $this->url_quiz_kiosk = isset($data['url_quiz_kiosk']) ? (string)$data['url_quiz_kiosk'] : null;
    }
}
