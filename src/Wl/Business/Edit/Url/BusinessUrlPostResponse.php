<?php

namespace WlSdk\Wl\Business\Edit\Url;

/**
 * Response from POST
 */
class BusinessUrlPostResponse
{
    /**
     * Custom URL of the business: the name that the links of the sign-up, sign-in, schedule and catalog pages of
     * the
     * business end with, for example `my-studio`.
     *
     * In a POST request: the new name, at most 255 characters. The spaces around it are removed, and the letters
     * are
     * made small. Only Latin letters, digits and the characters `_`, `.` and `-` are allowed; the name may not
     * start or
     * end with `.` or `-`, nor have two dots or two dashes in a row. A name that another business has is refused,
     * and
     * so is an empty name. `null` if it is not sent: the name is kept.
     *
     * In the result: the saved name. An empty string if the business has no Custom URL.
     *
     * @var string|null
     */
    public ?string $text_file = null;

    /**
     * Link to the Facebook page of the business, for example `http://facebook.com/my-business`.
     *
     * In a POST request: the new link, at most 1024 characters, to a page on `facebook.com`, with a path after the
     * host. The spaces around it are removed, and `http://` is added to a link without a scheme. An empty string
     * removes the link. `null` if it is not sent: the link is kept.
     *
     * In the result: the saved link. An empty string if the business has no link.
     *
     * @var string|null
     */
    public ?string $url_facebook = null;

    /**
     * Link to the Instagram page of the business, for example `http://instagram.com/my-business`.
     *
     * In a POST request: the new link, at most 1024 characters, to a page on `instagram.com`, with a path after
     * the
     * host. The spaces around it are removed, and `http://` is added to a link without a scheme. An empty string
     * removes the link. `null` if it is not sent: the link is kept.
     *
     * In the result: the saved link. An empty string if the business has no link.
     *
     * @var string|null
     */
    public ?string $url_instagram = null;

    /**
     * Link to the `LinkedIn` page of the business, for example `http://linkedin.com/my-business`.
     *
     * In a POST request: the new link, at most 1024 characters, to a page on `linkedin.com`, with a path after the
     * host. The spaces around it are removed, and `http://` is added to a link without a scheme. An empty string
     * removes the link. `null` if it is not sent: the link is kept.
     *
     * In the result: the saved link. An empty string if the business has no link.
     *
     * @var string|null
     */
    public ?string $url_linkedin = null;

    /**
     * Link to the Twitter (X) page of the business, for example `http://x.com/my-business`.
     *
     * In a POST request: the new link, at most 1024 characters, to a page on `twitter.com` or `x.com`, with a path
     * after the host. The spaces around it are removed, and `http://` is added to a link without a scheme. An
     * empty
     * string removes the link. `null` if it is not sent: the link is kept.
     *
     * In the result: the saved link. An empty string if the business has no link.
     *
     * @var string|null
     */
    public ?string $url_twitter = null;

    /**
     * Link to the website of the business, for example `http://example.com`.
     *
     * In a POST request: the new link, at most 1024 characters, on any domain. The spaces around it are removed,
     * and
     * `http://` is added to a link without a scheme. An empty string removes the link. `null` if it is not sent:
     * the
     * link is kept.
     *
     * In the result: the saved link. An empty string if the business has no link.
     *
     * @var string|null
     */
    public ?string $url_website = null;

    /**
     * Link to the YouTube page of the business, for example `http://youtube.com/my-business`.
     *
     * In a POST request: the new link, at most 1024 characters, to a page on `youtube.com`, with a path after the
     * host. The spaces around it are removed, and `http://` is added to a link without a scheme. An empty string
     * removes the link. `null` if it is not sent: the link is kept.
     *
     * In the result: the saved link. An empty string if the business has no link.
     *
     * @var string|null
     */
    public ?string $url_youtube = null;

    public function __construct(array $data)
    {
        $this->text_file = isset($data['text_file']) ? (string)$data['text_file'] : null;
        $this->url_facebook = isset($data['url_facebook']) ? (string)$data['url_facebook'] : null;
        $this->url_instagram = isset($data['url_instagram']) ? (string)$data['url_instagram'] : null;
        $this->url_linkedin = isset($data['url_linkedin']) ? (string)$data['url_linkedin'] : null;
        $this->url_twitter = isset($data['url_twitter']) ? (string)$data['url_twitter'] : null;
        $this->url_website = isset($data['url_website']) ? (string)$data['url_website'] : null;
        $this->url_youtube = isset($data['url_youtube']) ? (string)$data['url_youtube'] : null;
    }
}
