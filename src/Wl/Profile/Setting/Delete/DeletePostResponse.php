<?php

namespace WlSdk\Wl\Profile\Setting\Delete;

/**
 * Response from POST
 */
class DeletePostResponse
{
    /**
     * The result of the deletion for every user.
     *
     * The key is a user key.  The value is:
     *
     * @var array|null
     */
    public ?array $a_delete_result = null;

    /**
     * The reasons why the account cannot be deleted, for every user.
     *
     * The key is a user key.  The value is:
     *
     * @var array|null
     */
    public ?array $a_error_info = null;

    /**
     * The keys of the users from {@link \WlSdk\Wl\Profile\Setting\Delete\Delete} that can be deleted.
     *
     * @var string[]|null
     */
    public ?array $a_uid_valid = null;

    /**
     * The reason why the account cannot be deleted, returned with the error.
     *
     * @var string|null
     */
    public ?string $text_reason = null;

    /**
     * The address to which the whole window must be redirected to sign the deleted user out of `FusionAuth`.
     *
     * Empty string if the user has not signed in through `FusionAuth`, was not deleted completely, or the client
     * cannot
     * redirect ({@link \WlSdk\Wl\Profile\Setting\Delete\Delete}). The user returns to the sign-in page after that.
     *
     * @var string|null
     */
    public ?string $url_sign_out = null;

    public function __construct(array $data)
    {
        $this->a_delete_result = isset($data['a_delete_result']) ? (array)$data['a_delete_result'] : null;
        $this->a_error_info = isset($data['a_error_info']) ? (array)$data['a_error_info'] : null;
        $this->a_uid_valid = isset($data['a_uid_valid']) ? (array)$data['a_uid_valid'] : null;
        $this->text_reason = isset($data['text_reason']) ? (string)$data['text_reason'] : null;
        $this->url_sign_out = isset($data['url_sign_out']) ? (string)$data['url_sign_out'] : null;
    }
}
