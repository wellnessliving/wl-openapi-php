<?php

namespace WlSdk\Wl\Location;

use WlSdk\WlSdkClient;

/**
 * Returns the fields of a location that a POST request takes.
 */
class Location
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the fields of a location that a POST request takes.
     *
     * Takes the keys in {@link \WlSdk\Wl\Location\Location} and {@link \WlSdk\Wl\Location\Location}, and returns
     * every field that a POST request takes, in the same form, so the answer can be posted back as it is: the keys
     * in
     * {@link \WlSdk\Wl\Location\LocationGetResponse::$k_business} and {@link
     * \WlSdk\Wl\Location\LocationGetResponse::$k_location}, the stored values of the location, and an
     * empty string for a text that the location does not have. The links to the social networks are empty strings
     * while the links are off. The current user must have the access to edit the location.
     *
     * A user without the privilege to manage the general information of locations must leave the city, the
     * address,
     * the mail address, the phone, the postal code, the title and the second line of the address out of the answer
     * before posting it back.
     *
     * @return LocationGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(LocationGetRequest $request): LocationGetResponse
    {
        return new LocationGetResponse($this->client->request('/Wl/Location/Location.json', $request->params(), 'GET'));
    }

    /**
     * Creates new location or edits the existing location.
     *
     * When {@link \WlSdk\Wl\Location\LocationGetResponse::$k_location} is omitted, creates a new location
     * requiring {@link \WlSdk\Wl\Location\LocationGetResponse::$k_city},
     * {@link \WlSdk\Wl\Location\LocationGetResponse::$text_address}, and {@link
     * \WlSdk\Wl\Location\LocationGetResponse::$text_title}.
     * When {@link \WlSdk\Wl\Location\LocationGetResponse::$k_location} is provided, updates only the supplied
     * fields of the existing location.
     * Returns the key of the created or updated location.
     * An empty string in {@link \WlSdk\Wl\Location\LocationGetResponse::$text_email}, {@link
     * \WlSdk\Wl\Location\LocationGetResponse::$text_phone} or
     * {@link \WlSdk\Wl\Location\LocationGetResponse::$text_postal} removes the stored value of that field.
     * A location of a business that takes payments through Stripe, in a country where Stripe requires the postal
     * code,
     * cannot be created or saved without the postal code: the error `postal-required` on
     * {@link \WlSdk\Wl\Location\LocationGetResponse::$text_postal} is returned, also when another field of the
     * general information is edited
     * while the stored postal code is empty.
     * Changing or clearing the city, address, mail address, phone, postal code or title of an existing location
     * needs
     * the privilege to manage the general information of locations.
     *
     * An empty string in a field of the page of the location clears it: the description, the contract, the first
     * name,
     * the last name and the job title of the contact person, the second line of the address and the name of the
     * page.
     * Changing or clearing the second line of the address of an existing location needs the privilege to manage
     * the
     * general information of locations too. A location listed in Explorer needs the name of its page, also after a
     * new
     * title makes a new name of the page: the error `alias-empty` otherwise. A sent name of the page wins over a
     * sent title. The links to the social networks are
     * taken only while {@link \WlSdk\Wl\Location\LocationGetResponse::$is_social} is on: a link that is not empty
     * gives the error `social-off`
     * otherwise. {@link \WlSdk\Wl\Location\LocationGetResponse::$is_social} sent as `false` clears all the links.
     * A link that is sent replaces
     * the stored one, and the other links are kept.
     *
     * When {@link \WlSdk\Wl\Location\LocationGetResponse::$k_timezone} of an existing location changes, the dates
     * of its visits, appointments
     * and staff and resource busy times are converted to the new time zone, so that their local time stays the
     * same.
     * This can take long for a big business. If the dates cannot be converted, the error `timezone-change-fail` is
     * returned and nothing is changed.
     *
     * @return LocationPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(LocationPostRequest $request): LocationPostResponse
    {
        return new LocationPostResponse($this->client->request('/Wl/Location/Location.json', $request->params(), 'POST'));
    }
}
