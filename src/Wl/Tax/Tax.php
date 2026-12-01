<?php

namespace WlSdk\Wl\Tax;

use WlSdk\WlSdkClient;

/**
 * Returns the title for the specified tax.
 */
class Tax
{
    /** @var WlSdkClient */
    private $client;

    public function __construct(WlSdkClient $client)
    {
        $this->client = $client;
    }

    /**
     * Returns the title for the specified tax.
     *
     * Returns the human-readable display name for the given tax record. Throws if the tax
     * key is invalid or if the tax has been marked as removed.
     *
     * @return TaxGetResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function get(TaxGetRequest $request): TaxGetResponse
    {
        return new TaxGetResponse($this->client->request('/Wl/Tax/Tax.json', $request->params(), 'GET'));
    }

    /**
     * Creates or changes a sales tax of a business.
     *
     * A new tax is created when {@link \WlSdk\Wl\Tax\Tax} is `''` or `'0'`: then the name, the value, the type and
     * the
     * locations are required. For an existing tax, every field that is not sent keeps its stored value. The rules
     * are
     * the ones of the Store settings page: the name is required, 64 characters at most and unique among the active
     * taxes of the business; the value is at least `0.001` and not greater than `1000`; the locations are either
     * all the locations of the business or a list of its active locations. The other taxes of the business are not
     * changed. The key of the saved tax is returned in {@link \WlSdk\Wl\Tax\TaxPostResponse::$k_tax_save}.
     *
     * @return TaxPostResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function post(TaxPostRequest $request): TaxPostResponse
    {
        return new TaxPostResponse($this->client->request('/Wl/Tax/Tax.json', $request->params(), 'POST'));
    }

    /**
     * Removes a sales tax of a business.
     *
     * The tax is marked as removed, the same way as the Store settings page removes a tax: it is no longer applied
     * to
     * the purchase options, the products and the services of the business. The other taxes of the business are not
     * changed. A tax of another business, or a tax that is already removed, is refused.
     *
     * @return TaxDeleteResponse
     * @throws \WlSdk\WlSdkException On non-2xx HTTP response.
     * @throws \RuntimeException On network or cURL error.
     */
    public function delete(TaxDeleteRequest $request): TaxDeleteResponse
    {
        return new TaxDeleteResponse($this->client->request('/Wl/Tax/Tax.json', $request->params(), 'DELETE'));
    }
}
