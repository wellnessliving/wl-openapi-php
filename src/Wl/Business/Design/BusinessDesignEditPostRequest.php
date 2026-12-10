<?php

namespace WlSdk\Wl\Business\Design;

class BusinessDesignEditPostRequest
{
    /**
     * Key of the business.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Website domains of the business, for example `example.com`.
     *
     * Each domain becomes an allowed origin over `http` and over `https` of the React applications, for example
     * `https://example.com`. A domain that is removed from the list stays an allowed origin. A leading `*.` is
     * kept
     * (`*.example.com` covers all the subdomains), and a domain that comes twice is saved once. An empty list
     * removes
     * all the domains.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string[]|null
     */
    public ?array $a_website_domains = null;

    /**
     * Whether the clients see only the sessions of today and of the days to come.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $hide_past_days = null;

    /**
     * How the background image is repeated. One of {@link \WlSdk\AImageRepeatSid} constants.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     * @see \WlSdk\AImageRepeatSid
     */
    public ?int $id_background_repeat = null;

    /**
     * Layout of the header. One of {@link \WlSdk\RsPageFrontendHeaderLayoutSid} constants.
     *
     * The logo may be in the center only in the layouts {@link \WlSdk\RsPageFrontendHeaderLayoutSid} and
     * {@link \WlSdk\RsPageFrontendHeaderLayoutSid}, see {@link
     * \WlSdk\Wl\Business\Design\BusinessDesignEditPostResponse::$id_logo_position}.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     * @see \WlSdk\RsPageFrontendHeaderLayoutSid
     */
    public ?int $id_layout = null;

    /**
     * Position of the logo in the header. One of {@link \WlSdk\RsBusinessDesignLogoPositionSid} constants.
     *
     * {@link \WlSdk\RsBusinessDesignLogoPositionSid} is refused with the layouts
     * {@link \WlSdk\RsPageFrontendHeaderLayoutSid} and {@link \WlSdk\RsPageFrontendHeaderLayoutSid} of
     * {@link \WlSdk\Wl\Business\Design\BusinessDesignEditPostResponse::$id_layout}.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     * @see \WlSdk\RsBusinessDesignLogoPositionSid
     */
    public ?int $id_logo_position = null;

    /**
     * Style of the logo in the header. One of {@link \WlSdk\RsBusinessDesignLogoStyleSid} constants.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     * @see \WlSdk\RsBusinessDesignLogoStyleSid
     */
    public ?int $id_logo_style = null;

    /**
     * How the duration of a service is shown on the schedule. One of {@link
     * \WlSdk\Wl\Schedule\ScheduleList\ShowDurationSid} constants.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     * @see \WlSdk\Wl\Schedule\ScheduleList\ShowDurationSid
     */
    public ?int $id_show_duration = null;

    /**
     * How the name of a staff member is shown on the schedule. One of {@link
     * \WlSdk\Wl\Schedule\Design\StaffNameSid} constants.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     * @see \WlSdk\Wl\Schedule\Design\StaffNameSid
     */
    public ?int $id_show_staff_name = null;

    /**
     * The first day of the week of the schedule. One of {@link \WlSdk\Wl\Schedule\Design\WeekDaySid} constants.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     * @see \WlSdk\Wl\Schedule\Design\WeekDaySid
     */
    public ?int $id_start_day = null;

    /**
     * Whether the capacity of an appointment and the number of the clients booked for it are shown.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_appointment_capacity = null;

    /**
     * Whether the background image is shown.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_background_image = null;

    /**
     * Whether the capacity of a class and the number of the clients booked for it are shown.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_class_capacity = null;

    /**
     * Whether the quick filter of the classes is shown.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_class_quick = null;

    /**
     * Whether only the available spots of a class are shown.
     *
     * `true` to show only the available spots, for example "3 spots left"; `false` to show the available spots and
     * the
     * capacity, for example "3 spots left of 10".
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_class_spot_only = null;

    /**
     * Whether all the locations are selected on the schedule by default.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_location_all = null;

    /**
     * Whether the clients may share a service on Facebook.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_share_facebook = null;

    /**
     * Whether the clients may share a service on Twitter.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_share_twitter = null;

    /**
     * Whether the lifetime totals of the visits of a client are shown.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_show_lifetime_visit_totals = null;

    /**
     * Whether the name of the business is shown in the header.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_show_name = null;

    /**
     * Background color of the page. Six hexadecimal digits without `#`, for example `302b63`.
     *
     * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_color_background = null;

    /**
     * Color of the header. Six hexadecimal digits without `#`, for example `053742`.
     *
     * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_color_header = null;

    /**
     * Color of the border of the menu. Six hexadecimal digits without `#`, for example `02272f`.
     *
     * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_color_menu_border = null;

    /**
     * Color of an item of the menu. Six hexadecimal digits without `#`, for example `a2dbfa`.
     *
     * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_color_menu_element = null;

    /**
     * Color of an item of the menu under the mouse pointer. Six hexadecimal digits without `#`, for example
     * `053742`.
     *
     * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_color_menu_hover = null;

    /**
     * Background color of an item of the menu under the mouse pointer. Six hexadecimal digits without `#`, for
     * example
     * `a2dbfa`.
     *
     * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_color_menu_hover_background = null;

    /**
     * Color of an item of the menu that is pressed. Six hexadecimal digits without `#`, for example `053742`.
     *
     * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_color_menu_press = null;

    /**
     * Color of the name of the business in the header. Six hexadecimal digits without `#`, for example `ffffff`.
     *
     * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_color_name = null;

    /**
     * Color of the submenu. Six hexadecimal digits without `#`, for example `39a2db`.
     *
     * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_color_submenu = null;

    /**
     * Color of an item of the submenu. Six hexadecimal digits without `#`, for example `ffffff`.
     *
     * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_color_submenu_element = null;

    /**
     * Color of an item of the submenu under the mouse pointer. Six hexadecimal digits without `#`, for example
     * `ffffff`.
     *
     * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_color_submenu_hover = null;

    /**
     * Color of an item of the submenu that is pressed. Six hexadecimal digits without `#`, for example `ffffff`.
     *
     * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_color_submenu_press = null;

    /**
     * Command for the background image.
     *
     * `delete` removes the image. `upload` with the parameters of the crop saves the image that was uploaded
     * before by
     * {@link \WlSdk\Core\Drive\ImageUpload\ImageUploadTemporary}, with `s_class`=`RsBusinessDesignBackgroundLogo`
     * and `k_id` equal to the key of
     * the business, in the same session. The parameters are the left offset, the top offset, the width, the height
     * and the angle of the rotation, separated by spaces, for example `upload 0 0 1200 400 0`.
     *
     * `null` keeps the image that the business has.
     *
     * @var string|null
     */
    public ?string $s_command_background = null;

    /**
     * Command for the logo shown in the header.
     *
     * `delete` removes the logo. `upload` with the parameters of the crop saves the image that was uploaded before
     * by
     * {@link \WlSdk\Core\Drive\ImageUpload\ImageUploadTemporary}, with `s_class`=`RsBusinessDesignFrontendLogo`
     * and `k_id` equal to the key of
     * the business, in the same session. The parameters are the left offset, the top offset, the width, the height
     * and the angle of the rotation, separated by spaces, for example `upload 0 0 300 300 0`.
     *
     * `null` keeps the logo that the business has.
     *
     * @var string|null
     */
    public ?string $s_command_logo = null;

    /**
     * Access token of the Meta Conversions API, 255 characters at most.
     *
     * The token is never returned: the result tells only whether the business has one, by
     * {@link \WlSdk\Wl\Business\Design\BusinessDesignEditPostResponse::$is_fb_capi_access_token}. An empty string
     * removes the token.
     *
     * `null` keeps the token that the business has.
     *
     * @var string|null
     */
    public ?string $s_fb_capi_access_token = null;

    /**
     * Test event code of the Meta Conversions API, 255 characters at most. It is used to check the events in the
     * Events Manager of Meta. An empty string if it is not used.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_fb_capi_test_event_code = null;

    /**
     * ID of Meta Pixel: 15 to 20 digits, for example `123456789012345`. An empty string turns the tracking off.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_fb_pixel_id = null;

    /**
     * ID of Google Analytics: a measurement ID, for example `G-AB12CD34EF`, or an old tracking ID, for example
     * `UA-1234567-1`. An empty string turns the tracking off.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_ga_tracking_id = null;

    /**
     * ID of the container of Google Tag Manager, for example `GTM-AB12CD3`. An empty string turns the tracking
     * off.
     *
     * The container must be published: Google Tag Manager is asked for it at every save while the ID is not empty.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_gtm_container_id = null;

    /**
     * Whether the days without services are shown on the schedule.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $show_days_no_services = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'a_website_domains' => $this->a_website_domains,
            'hide_past_days' => $this->hide_past_days,
            'id_background_repeat' => $this->id_background_repeat,
            'id_layout' => $this->id_layout,
            'id_logo_position' => $this->id_logo_position,
            'id_logo_style' => $this->id_logo_style,
            'id_show_duration' => $this->id_show_duration,
            'id_show_staff_name' => $this->id_show_staff_name,
            'id_start_day' => $this->id_start_day,
            'is_appointment_capacity' => $this->is_appointment_capacity,
            'is_background_image' => $this->is_background_image,
            'is_class_capacity' => $this->is_class_capacity,
            'is_class_quick' => $this->is_class_quick,
            'is_class_spot_only' => $this->is_class_spot_only,
            'is_location_all' => $this->is_location_all,
            'is_share_facebook' => $this->is_share_facebook,
            'is_share_twitter' => $this->is_share_twitter,
            'is_show_lifetime_visit_totals' => $this->is_show_lifetime_visit_totals,
            'is_show_name' => $this->is_show_name,
            's_color_background' => $this->s_color_background,
            's_color_header' => $this->s_color_header,
            's_color_menu_border' => $this->s_color_menu_border,
            's_color_menu_element' => $this->s_color_menu_element,
            's_color_menu_hover' => $this->s_color_menu_hover,
            's_color_menu_hover_background' => $this->s_color_menu_hover_background,
            's_color_menu_press' => $this->s_color_menu_press,
            's_color_name' => $this->s_color_name,
            's_color_submenu' => $this->s_color_submenu,
            's_color_submenu_element' => $this->s_color_submenu_element,
            's_color_submenu_hover' => $this->s_color_submenu_hover,
            's_color_submenu_press' => $this->s_color_submenu_press,
            's_command_background' => $this->s_command_background,
            's_command_logo' => $this->s_command_logo,
            's_fb_capi_access_token' => $this->s_fb_capi_access_token,
            's_fb_capi_test_event_code' => $this->s_fb_capi_test_event_code,
            's_fb_pixel_id' => $this->s_fb_pixel_id,
            's_ga_tracking_id' => $this->s_ga_tracking_id,
            's_gtm_container_id' => $this->s_gtm_container_id,
            'show_days_no_services' => $this->show_days_no_services,
            ],
            static fn ($v) => $v !== null
        );
    }
}
