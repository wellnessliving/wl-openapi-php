<?php

namespace WlSdk\Wl\Appointment\Phone;

use WlSdk\WlSdkClient;

/**
 * Checks a phone number for a Phone Call booking and returns it in the form that the booking stores.
 */
class PhoneValidate
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Checks a phone number for a Phone Call booking and returns it in the form that the booking stores.
     *
     * The number is checked by the same rule and refused with the same error as `text_phone` of an entry of
     * `a_provider` of {@link \WlSdk\Wl\Appointment\Book\Finish\FinishMultiple}: the code `phone-invalid`, the
     * field `text_phone` and the
     * same message. `put()` accepts a number by the same rule as well, and refuses it with another
     * message. An empty number is refused too.
     * The number is also checked by Twilio Lookup, exactly as the booking checks it, and is refused with the
     * message of
     * the reason that Twilio gives; it is accepted when Twilio does not answer. Nothing is saved.
     * The number is checked for the current user, who must have the {@link \WlSdk\Wl\Privilege\PrivilegeSid}
     * privilege
     * for themselves in the business.
     *
     * @return PhoneValidateGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(PhoneValidateGetRequest $request): PhoneValidateGetResponse
    {
        return new PhoneValidateGetResponse($this->client->request('/Wl/Appointment/Phone/PhoneValidate.json', $request->params(), 'GET'));
    }
}
