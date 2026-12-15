<?php

namespace WlSdk\Wl\Visit\Receipt;

/**
 * Response from GET
 */
class ReceiptUrlGetResponse
{
    /**
     * Link that opens the receipt of the visit as a PDF file, without a login.
     *
     * Example of the end of the link:
     * `.../Wl/Visit/Receipt/Receipt.html?is_pdf=1&k_business=7&k_visit=11&s_secret=1767225600-0f3a...&uid_secret=13`.
     *
     * @var string|null
     */
    public ?string $url_pdf = null;

    /**
     * Link that opens the receipt of the visit as a page to print, without a login.
     *
     * Example of the end of the link:
     * `.../Wl/Visit/Receipt/Receipt.html?k_business=7&k_visit=11&s_secret=1767225600-0f3a...&uid_secret=13`.
     *
     * @var string|null
     */
    public ?string $url_print = null;

    public function __construct(array $data)
    {
        $this->url_pdf = isset($data['url_pdf']) ? (string)$data['url_pdf'] : null;
        $this->url_print = isset($data['url_print']) ? (string)$data['url_print'] : null;
    }
}
