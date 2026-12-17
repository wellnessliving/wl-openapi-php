<?php

namespace WlSdk\Wl\Location;

/**
 * Response from GET
 */
class LocationGetResponse
{
    /**
     * The contract of the location, in HTML.
     *
     * It is HTML because the page of the location edit takes it from an HTML editor and stores it compressed, and
     * a
     * GET request returns it in the same form as a POST request takes it.
     *
     * In a POST request: an empty string clears the contract. `null` if the field is not sent: an edit keeps the
     * stored contract, and a new location gets none.
     *
     * In a GET result: the stored contract. An empty string if the location has none.
     *
     * @var string|null
     */
    public ?string $html_contract = null;

    /**
     * The description of the location, in HTML.
     *
     * It is HTML because the description of the location is stored and shown on the page of the location as HTML,
     * the form the page of the location edit saves it in, and a GET request returns it in the same form as a POST
     * request takes it.
     *
     * In a POST request: at most 102400 bytes, and at most 2000 characters of text without the HTML tags on the
     * plan
     * `Advanced` or a higher one of the business, 1000 characters on a lower plan. An empty string clears the
     * description. `null` if the field is not sent: an edit keeps the stored value, and a new location gets no
     * description.
     *
     * In a GET result: the stored description. An empty string if the location has none.
     *
     * @var string|null
     */
    public ?string $html_description = null;

    /**
     * `true` to list the location in Explorer, `false` to remove it from there.
     *
     * In a POST request: a location listed in Explorer needs the name of its page, see
     * {@link \WlSdk\Wl\Location\LocationGetResponse::$text_alias}. `null` if the field is not sent: an edit keeps
     * the listing as it is, and a new
     * location is not listed.
     *
     * In a GET result: whether the location is listed in Explorer.
     *
     * @var bool|null
     */
    public ?bool $is_directory = null;

    /**
     * `true` to show the phone number of the location on its page, `false` to hide it.
     *
     * In a POST request: `null` if the field is not sent: an edit keeps the stored value, and a new location does
     * not
     * show the phone number.
     *
     * In a GET result: the stored value.
     *
     * @var bool|null
     */
    public ?bool $is_phone = null;

    /**
     * `true` to turn on the links to the social networks of the location, `false` to turn them off.
     *
     * In a POST request: the links in {@link \WlSdk\Wl\Location\LocationGetResponse::$url_facebook}, {@link
     * \WlSdk\Wl\Location\LocationGetResponse::$url_instagram},
     * {@link \WlSdk\Wl\Location\LocationGetResponse::$url_linkedin}, {@link
     * \WlSdk\Wl\Location\LocationGetResponse::$url_site}, {@link
     * \WlSdk\Wl\Location\LocationGetResponse::$url_twitter} and
     * {@link \WlSdk\Wl\Location\LocationGetResponse::$url_youtube} are taken only while the links are on: sending
     * a link does not turn them on.
     * `false` clears all the links. `null` if the field is not sent: an edit keeps the stored value, and a new
     * location
     * has the links off.
     *
     * In a GET result: the stored value.
     *
     * @var bool|null
     */
    public ?bool $is_social = null;

    /**
     * The key of the business.
     * This field is required for a POST request. A GET request takes the key of the business in
     * {@link \WlSdk\Wl\Location\Location}.
     *
     * In a GET result: the key of the business of the location.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The key of the city.
     * This field is required for creating a new location.
     *
     * In a GET result: the key of the city of the location.
     *
     * @var string|null
     */
    public ?string $k_city = null;

    /**
     * The key of the location.
     * This will be `null` if it's being used to create a new location.
     *
     * In a GET result: the key of the location, the one sent in {@link \WlSdk\Wl\Location\Location}.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * The key of the time zone.
     * This field is optional.
     *
     * When the time zone of an existing location changes, the dates of its visits, appointments and staff and
     * resource
     * busy times are converted to the new time zone, so that their local time stays the same. This can take long
     * for a
     * big business.
     *
     * In a GET result: the key of the time zone of the location.
     *
     * @var string|null
     */
    public ?string $k_timezone = null;

    /**
     * The address of the location.
     * This field is required for creating a new location.
     *
     * In a GET result: the stored address. An empty string if the location has none.
     *
     * @var string|null
     */
    public ?string $text_address = null;

    /**
     * The name of the page of the location in the address of the page, for example `my-location`.
     *
     * In a POST request: at most 255 characters, only Latin letters, digits and `_`, `.`, `-`; the spaces around
     * it are
     * removed and the letters are made small. The name must not be used by another location: the error
     * `alias-busy`
     * otherwise. An empty string clears the name; then the location can not be listed in Explorer. When this field
     * is
     * sent, the name is not made from a title sent in the same request. `null` if the field is not sent: an edit
     * keeps
     * the stored name, a new title of an existing location makes a new name from the title, and a new location
     * gets a
     * name made from its title.
     *
     * In a GET result: the stored name. An empty string if the location has none.
     *
     * @var string|null
     */
    public ?string $text_alias = null;

    /**
     * The mail address.
     * `null` if the field is not sent: an edit keeps the stored value, and a new location gets no mail address.
     * An empty string removes the stored value.
     *
     * In a GET result: the stored value. An empty string if the location has none.
     *
     * @var string|null
     */
    public ?string $text_email = null;

    /**
     * The first name of the contact person of the location.
     *
     * In a POST request: at most 255 bytes, the error `contact-long` otherwise. An empty string clears it. `null`
     * if the field is not sent: an edit
     * keeps the stored value, and a new location gets none.
     *
     * In a GET result: the stored value. An empty string if the location has none.
     *
     * @var string|null
     */
    public ?string $text_firstname = null;

    /**
     * The second line of the address of the location, for example the directions to it.
     *
     * In a POST request: at most 2048 characters. An empty string clears it. Changing or clearing it for an
     * existing
     * location needs the privilege to manage the general information of locations. `null` if the field is not
     * sent:
     * an edit keeps the stored value, and a new location gets none.
     *
     * In a GET result: the stored value. An empty string if the location has none.
     *
     * @var string|null
     */
    public ?string $text_guide = null;

    /**
     * The job title of the contact person of the location.
     *
     * In a POST request: at most 255 bytes, the error `contact-long` otherwise. An empty string clears it. `null`
     * if the field is not sent: an edit
     * keeps the stored value, and a new location gets none.
     *
     * In a GET result: the stored value. An empty string if the location has none.
     *
     * @var string|null
     */
    public ?string $text_job = null;

    /**
     * The last name of the contact person of the location.
     *
     * In a POST request: at most 255 bytes, the error `contact-long` otherwise. An empty string clears it. `null`
     * if the field is not sent: an edit
     * keeps the stored value, and a new location gets none.
     *
     * In a GET result: the stored value. An empty string if the location has none.
     *
     * @var string|null
     */
    public ?string $text_lastname = null;

    /**
     * The phone number.
     * `null` if the field is not sent: an edit keeps the stored value, and a new location gets no phone number.
     * An empty string removes the stored value.
     *
     * In a GET result: the stored value. An empty string if the location has none.
     *
     * @var string|null
     */
    public ?string $text_phone = null;

    /**
     * The postal code.
     * `null` if the field is not sent: an edit keeps the stored value, and a new location gets no postal code.
     * An empty string removes the stored value, unless the location needs the postal code for Stripe: then the
     * error
     * `postal-required` is returned, see `post()`.
     *
     * In a GET result: the stored value. An empty string if the location has none.
     *
     * @var string|null
     */
    public ?string $text_postal = null;

    /**
     * The title of the location.
     * This field is required for creating a new location.
     *
     * In a GET result: the stored title. An empty string if the location has none.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    /**
     * The link to the Facebook page of the location, for example `http://facebook.com/my-location`.
     *
     * In a POST request: a link to a page on `facebook.com`, with a path after the host. The spaces around it are
     * removed, and `http://` is added to a link without a scheme; the result is at most 255 bytes. A link that is
     * not
     * empty is taken only while the links to the social networks are on, see {@link
     * \WlSdk\Wl\Location\LocationGetResponse::$is_social}. An empty
     * string clears the link. `null` if the field is not sent: the stored link is kept.
     *
     * In a GET result: the stored link. An empty string if the location has none, or while the links are off.
     *
     * @var string|null
     */
    public ?string $url_facebook = null;

    /**
     * The link to the Instagram page of the location, for example `http://instagram.com/my-location`.
     *
     * In a POST request: a link to a page on `instagram.com`, with a path after the host. The spaces around it are
     * removed, and `http://` is added to a link without a scheme; the result is at most 255 bytes. A link that is
     * not
     * empty is taken only while the links to the social networks are on, see {@link
     * \WlSdk\Wl\Location\LocationGetResponse::$is_social}. An empty
     * string clears the link. `null` if the field is not sent: the stored link is kept.
     *
     * In a GET result: the stored link. An empty string if the location has none, or while the links are off.
     *
     * @var string|null
     */
    public ?string $url_instagram = null;

    /**
     * The link to the `LinkedIn` page of the location, for example `http://linkedin.com/my-location`.
     *
     * In a POST request: a link to a page on `linkedin.com`, with a path after the host. The spaces around it are
     * removed, and `http://` is added to a link without a scheme; the result is at most 255 bytes. A link that is
     * not
     * empty is taken only while the links to the social networks are on, see {@link
     * \WlSdk\Wl\Location\LocationGetResponse::$is_social}. An empty
     * string clears the link. `null` if the field is not sent: the stored link is kept.
     *
     * In a GET result: the stored link. An empty string if the location has none, or while the links are off.
     *
     * @var string|null
     */
    public ?string $url_linkedin = null;

    /**
     * The link to the website of the location, for example `http://example.com`.
     *
     * In a POST request: a link on any host. The spaces around it are removed, and `http://` is added to a link
     * without a scheme; the result is at most 255 bytes. A link that is not empty is taken only while the links to
     * the
     * social networks are on, see {@link \WlSdk\Wl\Location\LocationGetResponse::$is_social}. An empty string
     * clears the link. `null` if the field
     * is not sent: the stored link is kept.
     *
     * In a GET result: the stored link. An empty string if the location has none, or while the links are off.
     *
     * @var string|null
     */
    public ?string $url_site = null;

    /**
     * The link to the Twitter (X) page of the location, for example `http://x.com/my-location`.
     *
     * In a POST request: a link to a page on `twitter.com` or `x.com`, with a path after the host. The spaces
     * around
     * it are removed, and `http://` is added to a link without a scheme; the result is at most 255 bytes. A link
     * that
     * is not empty is taken only while the links to the social networks are on, see {@link
     * \WlSdk\Wl\Location\LocationGetResponse::$is_social}.
     * An empty string clears the link. `null` if the field is not sent: the stored link is kept.
     *
     * In a GET result: the stored link. An empty string if the location has none, or while the links are off.
     *
     * @var string|null
     */
    public ?string $url_twitter = null;

    /**
     * The link to the `YouTube` page of the location, for example `http://youtube.com/my-location`.
     *
     * In a POST request: a link to a page on `youtube.com`, with a path after the host. The spaces around it are
     * removed, and `http://` is added to a link without a scheme; the result is at most 255 bytes. A link that is
     * not
     * empty is taken only while the links to the social networks are on, see {@link
     * \WlSdk\Wl\Location\LocationGetResponse::$is_social}. An empty
     * string clears the link. `null` if the field is not sent: the stored link is kept.
     *
     * In a GET result: the stored link. An empty string if the location has none, or while the links are off.
     *
     * @var string|null
     */
    public ?string $url_youtube = null;

    public function __construct(array $data)
    {
        $this->html_contract = isset($data['html_contract']) ? (string)$data['html_contract'] : null;
        $this->html_description = isset($data['html_description']) ? (string)$data['html_description'] : null;
        $this->is_directory = isset($data['is_directory']) ? (bool)$data['is_directory'] : null;
        $this->is_phone = isset($data['is_phone']) ? (bool)$data['is_phone'] : null;
        $this->is_social = isset($data['is_social']) ? (bool)$data['is_social'] : null;
        $this->k_business = isset($data['k_business']) ? (string)$data['k_business'] : null;
        $this->k_city = isset($data['k_city']) ? (string)$data['k_city'] : null;
        $this->k_location = isset($data['k_location']) ? (string)$data['k_location'] : null;
        $this->k_timezone = isset($data['k_timezone']) ? (string)$data['k_timezone'] : null;
        $this->text_address = isset($data['text_address']) ? (string)$data['text_address'] : null;
        $this->text_alias = isset($data['text_alias']) ? (string)$data['text_alias'] : null;
        $this->text_email = isset($data['text_email']) ? (string)$data['text_email'] : null;
        $this->text_firstname = isset($data['text_firstname']) ? (string)$data['text_firstname'] : null;
        $this->text_guide = isset($data['text_guide']) ? (string)$data['text_guide'] : null;
        $this->text_job = isset($data['text_job']) ? (string)$data['text_job'] : null;
        $this->text_lastname = isset($data['text_lastname']) ? (string)$data['text_lastname'] : null;
        $this->text_phone = isset($data['text_phone']) ? (string)$data['text_phone'] : null;
        $this->text_postal = isset($data['text_postal']) ? (string)$data['text_postal'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
        $this->url_facebook = isset($data['url_facebook']) ? (string)$data['url_facebook'] : null;
        $this->url_instagram = isset($data['url_instagram']) ? (string)$data['url_instagram'] : null;
        $this->url_linkedin = isset($data['url_linkedin']) ? (string)$data['url_linkedin'] : null;
        $this->url_site = isset($data['url_site']) ? (string)$data['url_site'] : null;
        $this->url_twitter = isset($data['url_twitter']) ? (string)$data['url_twitter'] : null;
        $this->url_youtube = isset($data['url_youtube']) ? (string)$data['url_youtube'] : null;
    }
}
