<?php

namespace WlSdk\Wl\Tuition;

/**
 * Response from GET
 */
class TuitionPlanGetResponse
{
    /**
     * Events of the plan.
     *
     * One element per event of the plan, in the order the tuition service gives them:
     *
     * @var TuitionPlanGetResponseEvent[]|null
     */
    public ?array $a_event = null;

    /**
     * Dates when the installments of the plan are due, in the form the tuition service gives them.
     *
     * Empty if the plan has no schedule of installments.
     *
     * @var string[]|null
     */
    public ?array $a_installment_due_date = null;

    /**
     * Purchase options that give access to the events of the plan.
     *
     * One element per pair of an event and a purchase option:
     *
     * @var TuitionPlanGetResponseMembership[]|null
     */
    public ?array $a_membership = null;

    /**
     * Taxes of the registration fee of the plan, as the tuition service gives them.
     *
     * Each element is the key of a tax.
     *
     * @var string[]|null
     */
    public ?array $a_registration_fee_tax_key = null;

    /**
     * Number of the clients enrolled to the plan.
     *
     * @var int|null
     */
    public ?int $i_client_count = null;

    /**
     * Number of the units between two installments of the plan.
     *
     * `null` if the plan has no schedule of installments.
     *
     * @var int|null
     */
    public ?int $i_installment_repeat_interval = null;

    /**
     * Status of the plan.
     *
     * One of {@link \WlSdk\Wl\Tuition\TuitionPlanStatusEnum} values. `UNDEFINED` if the tuition service gives a
     * status unknown here.
     *
     * @var int|null
     * @see \WlSdk\Wl\Tuition\TuitionPlanStatusEnum
     */
    public ?int $id_status = null;

    /**
     * Value of the discount of the plan.
     *
     * `null` if the plan has no discount.
     *
     * @var string|null
     */
    public ?string $m_discount_value = null;

    /**
     * Largest registration fee of one family.
     *
     * `null` if the registration fee of a family is not limited.
     *
     * @var string|null
     */
    public ?string $m_registration_fee_family_cap_amount = null;

    /**
     * Registration fee of one participant.
     *
     * `null` if the plan has no registration fee.
     *
     * @var string|null
     */
    public ?string $m_registration_fee_per_participant = null;

    /**
     * Value of the reduction of the registration fee.
     *
     * `null` if the registration fee is not reduced.
     *
     * @var string|null
     */
    public ?string $m_registration_fee_reduction_value = null;

    /**
     * Billing model of the plan, as the tuition service gives it. For example, `membership` or `installment`.
     *
     * @var string|null
     */
    public ?string $s_billing_model = null;

    /**
     * What the discount of the plan is based on, as the tuition service gives it.
     *
     * `null` if the plan has no discount.
     *
     * @var string|null
     */
    public ?string $s_discount_basis = null;

    /**
     * Structure of the discount of the plan, as the tuition service gives it.
     *
     * `null` if the plan has no discount.
     *
     * @var string|null
     */
    public ?string $s_discount_structure = null;

    /**
     * Type of the discount of the plan, as the tuition service gives it.
     *
     * `null` if the plan has no discount.
     *
     * @var string|null
     */
    public ?string $s_discount_type = null;

    /**
     * Unit of the interval between two installments of the plan, as the tuition service gives it.
     *
     * `null` if the plan has no schedule of installments.
     *
     * @var string|null
     */
    public ?string $s_installment_repeat_unit = null;

    /**
     * When the purchase options of the plan end, as the tuition service gives it.
     *
     * `null` if the tuition service gives no value.
     *
     * @var string|null
     */
    public ?string $s_membership_end_by = null;

    /**
     * Method of the proration of the plan, as the tuition service gives it.
     *
     * `null` if the tuition service gives no value.
     *
     * @var string|null
     */
    public ?string $s_proration_method = null;

    /**
     * When the registration fee is collected, as the tuition service gives it.
     *
     * `null` if the tuition service gives no value.
     *
     * @var string|null
     */
    public ?string $s_registration_fee_collection_trigger = null;

    /**
     * Type of the reduction of the registration fee, as the tuition service gives it.
     *
     * `null` if the registration fee is not reduced.
     *
     * @var string|null
     */
    public ?string $s_registration_fee_reduction_type = null;

    /**
     * Date of the first installment of the plan, in the form the tuition service gives it.
     *
     * `null` if the plan has no schedule of installments.
     *
     * @var string|null
     */
    public ?string $text_installment_first_payment_date = null;

    /**
     * Date when the plan ends, in the form the tuition service gives it.
     *
     * `null` if the tuition service gives no date.
     *
     * @var string|null
     */
    public ?string $text_plan_end_date = null;

    /**
     * Date when the plan starts, in the form the tuition service gives it.
     *
     * `null` if the tuition service gives no date.
     *
     * @var string|null
     */
    public ?string $text_plan_start_date = null;

    /**
     * Title of the plan.
     *
     * Empty if the plan has no title.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->a_event = isset($data['a_event']) ? array_map(static fn ($item) => new TuitionPlanGetResponseEvent((array)$item), (array)$data['a_event']) : null;
        $this->a_installment_due_date = isset($data['a_installment_due_date']) ? (array)$data['a_installment_due_date'] : null;
        $this->a_membership = isset($data['a_membership']) ? array_map(static fn ($item) => new TuitionPlanGetResponseMembership((array)$item), (array)$data['a_membership']) : null;
        $this->a_registration_fee_tax_key = isset($data['a_registration_fee_tax_key']) ? (array)$data['a_registration_fee_tax_key'] : null;
        $this->i_client_count = isset($data['i_client_count']) ? (int)$data['i_client_count'] : null;
        $this->i_installment_repeat_interval = isset($data['i_installment_repeat_interval']) ? (int)$data['i_installment_repeat_interval'] : null;
        $this->id_status = isset($data['id_status']) ? (int)$data['id_status'] : null;
        $this->m_discount_value = isset($data['m_discount_value']) ? (string)$data['m_discount_value'] : null;
        $this->m_registration_fee_family_cap_amount = isset($data['m_registration_fee_family_cap_amount']) ? (string)$data['m_registration_fee_family_cap_amount'] : null;
        $this->m_registration_fee_per_participant = isset($data['m_registration_fee_per_participant']) ? (string)$data['m_registration_fee_per_participant'] : null;
        $this->m_registration_fee_reduction_value = isset($data['m_registration_fee_reduction_value']) ? (string)$data['m_registration_fee_reduction_value'] : null;
        $this->s_billing_model = isset($data['s_billing_model']) ? (string)$data['s_billing_model'] : null;
        $this->s_discount_basis = isset($data['s_discount_basis']) ? (string)$data['s_discount_basis'] : null;
        $this->s_discount_structure = isset($data['s_discount_structure']) ? (string)$data['s_discount_structure'] : null;
        $this->s_discount_type = isset($data['s_discount_type']) ? (string)$data['s_discount_type'] : null;
        $this->s_installment_repeat_unit = isset($data['s_installment_repeat_unit']) ? (string)$data['s_installment_repeat_unit'] : null;
        $this->s_membership_end_by = isset($data['s_membership_end_by']) ? (string)$data['s_membership_end_by'] : null;
        $this->s_proration_method = isset($data['s_proration_method']) ? (string)$data['s_proration_method'] : null;
        $this->s_registration_fee_collection_trigger = isset($data['s_registration_fee_collection_trigger']) ? (string)$data['s_registration_fee_collection_trigger'] : null;
        $this->s_registration_fee_reduction_type = isset($data['s_registration_fee_reduction_type']) ? (string)$data['s_registration_fee_reduction_type'] : null;
        $this->text_installment_first_payment_date = isset($data['text_installment_first_payment_date']) ? (string)$data['text_installment_first_payment_date'] : null;
        $this->text_plan_end_date = isset($data['text_plan_end_date']) ? (string)$data['text_plan_end_date'] : null;
        $this->text_plan_start_date = isset($data['text_plan_start_date']) ? (string)$data['text_plan_start_date'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
