<?php

namespace WlSdk\Wl\Tuition\Enrollment;

class TuitionEnrollmentListGetResponseEnrollment
{
    /**
     * Events for this enrollment.
     *
     * @var TuitionEnrollmentListGetResponseEnrollmentEvents[]|null
     */
    public ?array $a_events = null;

    /**
     * Next payment date in local business timezone and MySQL format.
     * It will be the closest date to the current date for membership tuition.
     *
     * `null` if we cannot define next payment date.
     *
     * @var string|null
     */
    public ?string $dl_next = null;

    /**
     * Date and time of the enrollment in local business timezone.
     *
     * @var string|null
     */
    public ?string $dtl_enrollment = null;

    /**
     * Number of payments done.
     *
     * @var int|null
     */
    public ?int $i_payments_done = null;

    /**
     * Number of payments left.
     *
     * `null` for membership-based tuition.
     *
     * @var int|null
     */
    public ?int $i_payments_left = null;

    /**
     * Number of payments total at the moment of enrollment.
     *
     * @var int|null
     */
    public ?int $i_payments_total = null;

    /**
     * Installment plan status.
     *
     * `null` if tuition paid in full without installment.
     *
     * @var int|null
     */
    public ?int $id_installment_status = null;

    /**
     * Relationship between the payer and the user who purchased the tuition.
     *
     * The role of `uid_payer` relative to
     * `uid_purchase`, one of {@link \WlSdk\RsFamilyRelationSid} constants: for example
     * {@link \WlSdk\RsFamilyRelationSid} if the payer is the parent of the purchaser.
     *
     * `null` if the purchaser pays himself, or if the payer is not a relative of the purchaser.
     *
     * @var int|null
     */
    public ?int $id_payer_relation = null;

    /**
     * Whether the payer is the default payer of the user who purchased the tuition.
     *
     * `true` if `uid_payer` is the user who pays for the account of
     * `uid_purchase` by default: the purchaser himself, or the relative who pays for the
     * purchaser by default. `false` if the payer is another user: for example, the installment plan or the
     * purchase option
     * has its own payer.
     *
     * @var bool|null
     */
    public ?bool $is_payer_default = null;

    /**
     * Key of the tuition purchase item. This is enrollment key, which can be used to modify and cancel the
     * enrollment.
     *
     * @var string|null
     */
    public ?string $k_purchase_item_tuition = null;

    /**
     * Rest amount has been already paid.
     *
     * @var string|null
     */
    public ?string $m_paid = null;

    /**
     * One payment amount.
     *
     * @var string|null
     */
    public ?string $m_payment = null;

    /**
     * Rest amount to be paid.
     *
     * `null` for membership-based tuition.
     *
     * @var string|null
     */
    public ?string $m_rest = null;

    /**
     * Total initial amount to be paid.
     *
     * `null` for membership-based tuition.
     *
     * @var string|null
     */
    public ?string $m_total = null;

    /**
     * Payer for this enrollment.
     *
     * This user can be enrolled or not, but he pays for the entire enrollment.
     *
     * @var string|null
     */
    public ?string $uid_payer = null;

    /**
     * User who purchased the tuition.
     *
     * The payer of the enrollment may be another user, see `uid_payer`.
     *
     * @var string|null
     */
    public ?string $uid_purchase = null;

    public function __construct(array $data)
    {
        $this->a_events = isset($data['a_events']) ? array_map(static fn ($item) => new TuitionEnrollmentListGetResponseEnrollmentEvents((array)$item), (array)$data['a_events']) : null;
        $this->dl_next = isset($data['dl_next']) ? (string)$data['dl_next'] : null;
        $this->dtl_enrollment = isset($data['dtl_enrollment']) ? (string)$data['dtl_enrollment'] : null;
        $this->i_payments_done = isset($data['i_payments_done']) ? (int)$data['i_payments_done'] : null;
        $this->i_payments_left = isset($data['i_payments_left']) ? (int)$data['i_payments_left'] : null;
        $this->i_payments_total = isset($data['i_payments_total']) ? (int)$data['i_payments_total'] : null;
        $this->id_installment_status = isset($data['id_installment_status']) ? (int)$data['id_installment_status'] : null;
        $this->id_payer_relation = isset($data['id_payer_relation']) ? (int)$data['id_payer_relation'] : null;
        $this->is_payer_default = isset($data['is_payer_default']) ? (bool)$data['is_payer_default'] : null;
        $this->k_purchase_item_tuition = isset($data['k_purchase_item_tuition']) ? (string)$data['k_purchase_item_tuition'] : null;
        $this->m_paid = isset($data['m_paid']) ? (string)$data['m_paid'] : null;
        $this->m_payment = isset($data['m_payment']) ? (string)$data['m_payment'] : null;
        $this->m_rest = isset($data['m_rest']) ? (string)$data['m_rest'] : null;
        $this->m_total = isset($data['m_total']) ? (string)$data['m_total'] : null;
        $this->uid_payer = isset($data['uid_payer']) ? (string)$data['uid_payer'] : null;
        $this->uid_purchase = isset($data['uid_purchase']) ? (string)$data['uid_purchase'] : null;
    }
}
