<?php

namespace WlSdk\Thoth\ReportCore\Generator;

/**
 * Base class for all reports in the system.
 *
 * Values:
 * - 1854 (`Thoth\ProgressLog\Report\ProgressLogClientReport`): "Transformation Log" report outside of client's
 * profile, listing the latest Progress Log entry (within a date range)
 *   for each client. Each row represents a unique client.
 * - 1849 (`Thoth\ProgressLog\Report\ProgressLogListReport`): Progress log list report.
 * - 1358 (`Wl\Login\Account\LoginAccountReport`): "Balance Due Report".
 *   List of clients with their accounts state.
 * - 2352 (`Wl\Purchase\Membership\MembershipReport`): External membership report.
 *   Is developed as microservice. This class only provides access validation and URL generation.
 * - 1670 (`Wl\Purchase\Tip\PurchaseTipReport`): Report to show details of the earned tips by staff members who takes
 * tips.
 * - 1713 (`Wl\Purchase\Reconcile\ReconcileReport`): External reconciliation report for franchisee.
 *   Is developed as microservice. This class only provides access validation and URL generation.
 * - 1556 (`Wl\Visit\Report\VisitBuySummaryReport`): Controls list report for attendance.
 * - 1740 (`Wl\Visit\Report\VisitLifetimeReport`): Controls list for "Lifetime Value & Visit Milestones" report.
 * - 1050 (`Wl\Appointment\Report\BookingFlowReport`): Client Appointment Booking Flow report.
 * - 2495 (`Wl\Attendance\Franchisor\FranchisorAttendanceReport`): External attendance report of a franchisor.
 *   Is developed as microservice. This class only provides access validation and URL generation.
 * - 689 (`Wl\Member\Report\MemberAllReport`): "All clients" report generator.
 * - 1287 (`Wl\Member\Report\MemberReport`): "All clients" report generator (this report used for the "Clients" link
 * accessed from the top nav or WL menu).
 * - 2329 (`Wl\Member\Report\MemberProfileReport`): "Client Data" report generator.
 * - 1271 (`Wl\Collector\Report\DebtReport`): Report with list of debts that should be sent to third party service to
 * collect a debt by force.
 * - 1290 (`Wl\Collector\Report\TransactionReport`): Report with list of all debt payments.
 * - 1297 (`Wl\Collector\Report\TransactionCollectorReport`): Report with list of payments that were performed via
 * collections service.
 * - 1791 (`Wl\Lead\Report\LeadManagementReport`): "Lead Management Report".
 * - 1763 (`Thoth\MarketingCampaigns\Report\CampaignList\CampaignListReport`): "Marketing Campaigns" list report.
 * - 1777 (`Thoth\MarketingCampaigns\Report\CampaignDetail\CampaignDetailReport`): "Marketing Campaigns" detail report.
 * - 919 (`Thoth\ReportCore\Generator\Example\ExampleReport`): Example report used to demonstrate report creation in
 * step by step guide.
 *
 *   See `namespace.Wl/Report/Generator/doc/how-to-create-a-report.md`.
 * - 2226 (`Thoth\ReportCore\QueryEngine\Report\ReportQueryReport`): Executes a registry-stored SQL query and exposes
 * the result as a report.
 * - 799 (`Thoth\Report\SalesReport\Transaction\TransactionAllPaymentReport`): "All Transactions" report.
 *
 *   This is a placeholder for now.
 *
 *   The constants of this class are left untyped on purpose: typing them is a fatal error until the constants of all
 *   the descendant reports in all the projects (SAL and the monolith) are typed in the same deployment.
 * - 739 (`Thoth\Report\SalesReport\Transaction\TransactionAllItemReport`): "All Transactions" report / "All Sales"
 * report (item view).
 *
 *   The constants of this class are left untyped on purpose: typing them is a fatal error until the constants of all
 *   the descendant reports in all the projects (SAL and the monolith) are typed in the same deployment.
 *
 *   The documentation of All Sales: `Thoth/Report/SalesReport/Transaction/doc/README.md`; Total Net Sales of the sales
 *   made with "Prices include tax": `Thoth/Report/SalesReport/Transaction/doc/tax-include-net-sales-intro.md`.
 * - 1350 (`Thoth\Report\SalesReport\Transaction\TransactionFailReport`): "Failed Transactions" report.
 * - 900 (`Thoth\Report\SalesReport\Product\ProductCostItemReport`): "Cost of Goods Sold" report.
 * - 1324 (`Thoth\Report\SalesReport\Client\TransactionAllItemStaffClientReport`): Client's 'Purchases' report.
 * - 1255 (`Thoth\Report\SalesReport\Client\TransactionAllPaymentClientReport`): Report about user's transactions.
 * - 1321 (`Thoth\Report\SalesReport\Client\TransactionAllPaymentStaffClientReport`): Report about client's
 * transactions.
 * - 1619 (`Wl\Login\Rank\Report\LoginRankReport`): "Belts" report.
 * - 1504 (`Wl\Login\Franchise\Detail\DetailListReport`): Franchise client detail report generator.
 * - 1385 (`Wl\Login\Franchise\Coupon\LoginFranchiseCouponReport`): "All Transactions" report.
 * - 1450 (`Wl\Login\Franchise\Status\StatusListReport`): Franchise client status report.
 * - 2625 (`Wl\Purchase\Franchise\Membership\FranchiseDetailReport`): "Memberships by Location" report of a franchisor
 * on the Next-Gen Dashboard.
 *
 *   Is developed as microservice. This class only provides access validation and URL generation.
 *   The report replaces the new reports "Memberships Summary by Location" ({@link
 * \WlSdk\Thoth\ReportCore\Generator\ReportGeneratorReportAbstract}) and
 *   "Membership Details by Location" and is their merge. Its CIDs stay the same, because the privileges of the roles,
 *   the saved reports, the favorites and the widgets of the dashboard refer to them.
 *   The old report "Membership Details by Location" is {@link
 * \WlSdk\Thoth\ReportCore\Generator\ReportGeneratorReportAbstract}: it is not changed and stays in
 *   the list of reports beside this one, and the access to each of them is set by the role separately.
 * - 2622 (`Wl\Purchase\Franchise\Membership\FranchiseSummaryReport`): "Memberships Summary by Location" report of a
 * franchisor on the Next-Gen Dashboard.
 *
 *   Is developed as microservice. This class only provides access validation and URL generation.
 *   The report is merged into "Memberships by Location" ({@link
 * \WlSdk\Thoth\ReportCore\Generator\ReportGeneratorReportAbstract}) and is hidden from the list of
 *   reports, from the menu and from the privileges of a role (WL-98124). Its micro-frontend is closed for every
 *   business, so that no role and no direct link opens the report. The class stays, so that the code that refers to
 * its
 *   CID finds it.
 *   The old report with the same title is {@link \WlSdk\Thoth\ReportCore\Generator\ReportGeneratorReportAbstract}: it
 * is not changed and stays in the list of
 *   reports, and the role sets the access to it separately.
 * - 1666 (`Wl\Purchase\Tip\Sum\PurchaseTipSumReport`): Report to show sum of the earned tips by staff members.
 * - 1684 (`Wl\Purchase\Tip\FilterLimiter\FilterLimiterReport`): Supporting report which used for purchase tip filter
 * limiter.
 * - 1697 (`Wl\Mail\History\Report\MailHistoryReport`): "Email History" report.
 * - 2193 (`Wl\Sms\History\Report\SmsHistoryReport`): "SMS History" report.
 * - 2667 (`Wl\Business\Account\History\BillingHistoryReport`): Report of Billing History: the bills of WellnessLiving
 * that a business was charged (WL-97155).
 *
 *   It replaces the Payment History report. A row is one bill,  so
 *   the list and the invoice agree. A stored report is at most 10 minutes old when it is opened, see
 *   {@link \WlSdk\Thoth\ReportCore\Generator\ReportGeneratorReportAbstract}. The report works in the backend of the
 * business alone: the
 *   bills are the business's own (decision 9 of
 * `namespace.Wl/Business/Account/doc/billing-invoice-and-history-design.md`).
 * - 1628 (`Wl\Visit\Remain\Report\VisitRemainReport`): "Visits Remaining" report.
 * - 1603 (`Wl\Visit\Revenue\Report\VisitRevenueServiceReport`): "Service Revenue Summary" report.
 * - 1608 (`Wl\Visit\Revenue\Report\VisitRevenueDetailReport`): "Revenue by Service" report.
 * - 1602 (`Wl\Visit\Revenue\Report\VisitRevenueServiceTypeReport`): "Revenue by Service Type" report.
 * - 2645 (`Wl\Appointment\Repeat\Report\RepeatReport`): The report "Recurring Appointments": every recurring series of
 * the business with its next session and its end.
 *
 *   The rows are built by the class : the series that are not cancelled and have a session in the range of the
 *   report, or that ended in the 30 days before today. Which tile a series is in, and how the filters take the series,
 * is
 *   decision 7 of the design document of the report; the overview of the report is its intro document (both are in the
 *   `@see` below).
 *
 *   The page of the report is the class , and the SPA of the page is `RepeatReportSpa.js`, which a class can not link.
 * - 1522 (`Wl\Attendance\Report\Appointment\DetailReport`): Controls detailed appointment analysis report in list
 * format.
 * - 1523 (`Wl\Attendance\Report\Appointment\SummaryReport`): Controls appointment summary report in list format.
 * - 1744 (`Wl\Staff\Pay\Report\StaffPayDetailReport`): Report to show detailed list of instructor's classes and
 * payments for these classes.
 * - 1751 (`Wl\Staff\Pay\Report\StaffPaySummaryReport`): "Payroll Summary" report.
 * - 1971 (`Wl\Staff\Pay\Report\StaffPayDetailWithUpcomingReport`): Special version of the report to calculate upcoming
 * visits revenue.
 * - 1705 (`Wl\Franchise\Fee\Report\FeeLocationReport`): "Royalties And Fees By Location" corporate report.
 * - 2570 (`Wl\Lead\Franchise\Report\EnterpriseLeadReport`): "Leads by location" report of a franchisor on the Next-Gen
 * Dashboard.
 *
 *   Is developed as microservice. This class only provides access validation and URL generation.
 *   The old report with the same title is {@link \WlSdk\Thoth\ReportCore\Generator\ReportGeneratorReportAbstract}: it
 * is not changed and stays in the list of
 *   reports beside this one, and the access to each of them is set by the role separately.
 * - 1451 (`Wl\Lead\Franchise\Report\LeadByLocationReport`): "Leads by location" report.
 * - 1254 (`Thoth\WlPay\Transaction\StripeCom\PayoutReconciliation\PayoutReconciliationReport`): "Stripe Payout
 * Reconciliation" report.
 * - 1283 (`Thoth\Report\SalesReport\Transaction\Batch\BatchReport`): "Batch Report".
 *
 *   Report by transactions that are bathing.
 *   Batching is a process when all transactions are sent to processing by merchant in a certain time of next day.
 * - 1572 (`Thoth\Report\SalesReport\Transaction\Cash\SummaryReport`): "Cash Reconciliation Summary" report.
 *   This report is only accessible as a part of "Sales and Attendance Summary" report.
 * - 2325 (`Thoth\Report\SalesReport\Transaction\BulkChargesDetail\BulkChargesDetailReport`): "Bulk Charges" batch
 * detail report. Client-level drill-down for a single batch, reached from
 *   {@link \WlSdk\Thoth\ReportCore\Generator\ReportGeneratorReportAbstract}'s `Batch ID`/`Total Clients` columns.
 *
 *   `Subtotal`/`Discount Amount`/`Total Taxes`/`Purchase Total` are read off `\Wl\Purchase\Info\PurchaseInfo` once a
 *   client has been billed (`\Wl\Billing\Bulk\PurchaseBatchUserStatusSid::CHARGED`), or re-priced via
 *   {@link \WlSdk\Thoth\ReportCore\Generator\ReportGeneratorReportAbstract} for a `PENDING`/`FAIL` client not billed
 * yet - see
 *   SAL-1180. The per-tax-name `Custom tax` columns (e.g. `HST Tax`/`GST Tax`) are dynamic - one per
 *   business-configured `\RsTax::get()` entry - added in {@link
 * \WlSdk\Thoth\ReportCore\Generator\ReportGeneratorReportAbstract} and
 *   populated in {@link \WlSdk\Thoth\ReportCore\Generator\ReportGeneratorReportAbstract} from
 * `\Wl\Purchase\PurchaseItemInfo::$a_tax` for a
 *   billed client (same mechanism as
 *   {@link \WlSdk\Thoth\ReportCore\Generator\ReportGeneratorReportAbstract}'s own per-tax
 *   columns), or from {@link \WlSdk\Thoth\ReportCore\Generator\ReportGeneratorReportAbstract}'s own re-priced
 * `a_tax_by_name` for a `PENDING`/`FAIL` client - see
 *   SAL-1195.
 * - 2316 (`Thoth\Report\SalesReport\Transaction\BulkCharges\BulkChargesReport`): "Bulk Charges" report. Summary of
 * Bulk Billing batches created from the Clients tab.
 *
 *   There is no persisted "expected total" for a batch - `Wl\Billing\Bulk\PurchaseBatchManager::create()` does not
 *   compute or store one. It does, however, freeze each item's price into `wl_purchase_batch_item.m_price` at that
 *   same moment, and `Wl\Billing\Bulk\PurchaseBatchBill::billClient()` bills every client off that frozen price, not
 *   off the price list current at billing time. `Total Amount` therefore combines the already-charged clients'
 *   actual `RsPurchaseSql::$f_sum`, `m_surcharge` with a re-pricing (via `BulkBillingManager::purchaseItemTotal()`,
 *   passed the same frozen `m_price`) of the clients still pending/failed - see
 *   {@link \WlSdk\Thoth\ReportCore\Generator\ReportGeneratorReportAbstract}.
 *
 *   The `Wl\Billing\Bulk\*` references above are plain text, not `{@link}` tags, on purpose - this class docblock is
 *   surfaced as the `Bulk Charges` entry's description in the `$cid_report` enum of every report-facing API
 *   (`{@link \WlSdk\Thoth\ReportCore\Generator\Query}`, `{@link \WlSdk\Wl\Report\Access}`, and others), and the
 * OpenAPI
 *   generator rejects `{@link}` references to `Wl\Billing\Bulk\*` there as internal-class leaks into public docs.
 * - 1042 (`Thoth\Report\SalesReport\Location\Summary\PurchaseLocationSummaryPaymentReport`): Generator class for
 * "Sales Summary By Location" report (payment view).
 * - 1031 (`Thoth\Report\SalesReport\Location\Summary\PurchaseLocationSummaryReport`): Generator class for "Sales
 * Summary By Location" report (item view).
 * - 1264 (`Thoth\Report\SalesReport\PurchaseOption\Summary\SummaryReport`): "Sales Summary by Purchase Options"
 * report.
 * - 1908 (`Thoth\Report\SalesReport\Client\AccountReport\AccountHistoryReport`): "Account Balance History" report.
 * - 2223 (`Thoth\Report\SalesReport\Client\ClientStatementHistoryReport\ClientStatementHistoryReport`): "Statement
 * History" report.
 *
 *   Lists account statements generated for a client.
 * - 1295 (`Thoth\Report\SalesReport\Client\SummaryReport\SummaryReport`): "Sales Summary by Client" report.
 * - 1398 (`Thoth\Report\SalesReport\PayMethod\SummaryReport\SummaryReport`): "Sales Summary by Payment Method" report.
 * - 1262 (`Thoth\Report\SalesReport\Tag\Detail\ListRevenueReport`): "Sales Details by Revenue Category" report.
 * - 1268 (`Thoth\Report\SalesReport\Tag\Summary\ListReport`): "Sales Summary by Revenue Category" report.
 * - 1448 (`Thoth\Report\SalesReport\Franchise\Membership\MembershipDetailReport`): "Enterprise Reports -> Memberships
 * Details by Location" report. Detailed list of all memberships in the franchise.
 * - 1498 (`Thoth\Report\SalesReport\Franchise\Membership\MembershipSummaryReport`): Franchise "Memberships Summary by
 * Location" report.
 * - 1216 (`Thoth\Report\SalesReport\Integration\Autymate\AutymateTransactionAllItemReport`): Autymate extension of the
 * "All Transactions" report.
 *   The Autymate user is able to access the "All Transactions" report, but only for the businesses they have an
 * agreement with.
 * - 2218 (`Wl\Login\Promotion\GuestPass\Report\GuestPassHistoryReport`): "Guest Pass History" report shown on the
 * client profile under Account.
 *
 *   Each row represents a single guest pass invite: either sent by the profile owner (host)
 *   or received by the profile owner as a guest. The row reflects the current real-time state of
 *   that invite - sent, expired, or the underlying visit's status if the guest has used the pass.
 * - 930 (`Wl\Purchase\Item\Report\FilterLimiter\FilterLimiterReport`): Supporting report which used for filter
 * limiter.
 * - 1261 (`Wl\Purchase\Item\Report\FilterLimiterClient\FilterLimiterReport`): Supporting report which used for filter
 * limiter of client reports.
 * - 1668 (`Wl\Contact\Member\History\Report\ContactHistoryReport`): "Contact History" report.
 * - 1692 (`Wl\Contact\Member\History\Report\ContactHistoryClientReport`): "Contact History" report for the specified
 * client.
 * - 1161 (`Wl\Business\Account\Revenue\Processing\RevenueProcessingReport`): Report with total processing amounts by
 * customers.
 *
 *   Only payments through credit cards and bank accounts are counted in this report.
 * - 1455 (`Wl\Business\Franchise\Hours\ReportGeneration\BusinessHoursReport`):
 * Wl\Business\Franchise\Hours\ReportGeneration\BusinessHoursReport
 * - 2237 (`Wl\Business\Franchise\Location\Asset\LocationAssetReport`): "Location Assets" franchise report.
 *
 *   Lists off-site location resources across all franchise member businesses.
 * - 1456 (`Wl\Visit\Location\Cross\Detail\VisitLocationCrossDetailReport`): "Cross-Location Visit Details" report.
 * - 1480 (`Wl\Visit\Location\Cross\Summary\VisitLocationCrossDetailSummaryReport`): "Cross-Location Visit Summary"
 * report.
 * - 2657 (`Wl\Appointment\Repeat\Skip\Report\SkipDateReport`): Report of the page "Dates not booked": the dates that
 * were not booked.
 * - 2659 (`Wl\Appointment\Repeat\Skip\Report\SkipStopReport`): Report of the page "Dates not booked": the series that
 * stopped booking.
 * - 1727 (`Wl\Shop\Product\Inventory\Report\InventoryReport`): "Inventory On Hand" report.
 * - 1748 (`Wl\Staff\Pay\Report\StaffMemberLimiter\FilterLimiterReport`): Supporting report which used for payroll
 * details filter limiter.
 * - 1557 (`Thoth\Report\SalesReport\Transaction\Batch\Summary\ApprovedReport`): "Batch Reconciliation Summary"
 * (Approved) report.
 * - 1560 (`Thoth\Report\SalesReport\Transaction\Batch\Summary\SettledReport`): "Batch Reconciliation Summary"
 * (Settled) report.
 * - 1580 (`Thoth\Report\SalesReport\Closeout\Report\PurchaseOption\UsageReport`): "Purchase Option Usage Summary"
 * report.
 * - 1034 (`Thoth\Report\SalesReport\Franchise\Location\Detail\PurchaseFranchiseLocationPaymentReport`): Generates data
 * for "Sales Details By Location" corporate report.
 * - 961 (`Thoth\Report\SalesReport\Franchise\Location\Detail\PurchaseFranchiseLocationReport`): Generates data for
 * "Sales Details By Location" corporate report.
 * - 1041 (`Thoth\Report\SalesReport\Franchise\Location\Summary\PurchaseFranchiseLocationSummaryPaymentReport`):
 * Generates data for "Sales Summary By Location" corporate report.
 *
 *
 *   While intuitively summary should be same regardless of whether it was calculated from rows grouped by purchase
 * items
 *   or transactions, it may actually differ due to difference in how data for them is filtered. E.g. transaction is
 *   counted whole even if not all items within its purchase match selected filters in payment view, and in reverse
 *   purchase item's price is counted is full even though not all transactions it was paid with match the payment
 * methods
 *   filter.
 * - 1025 (`Thoth\Report\SalesReport\Franchise\Location\Summary\PurchaseFranchiseLocationSummaryReport`): Generates
 * data for "Sales Summary By Location" corporate report.
 * - 1274 (`Thoth\Report\SalesReport\Franchise\Sale\Compare\CompareListReport`): "YOY Sales Comparison" report.
 * - 1472 (`Wl\Visit\Franchise\Location\Cross\Detail\VisitFranchiseLocationCrossDetailReport`): Franchise
 * "Cross-Location Visit Details" report.
 * - 1470 (`Wl\Visit\Franchise\Location\Cross\Detail\VisitFranchiseeLocationCrossDetailReport`): Franchisee
 * "Cross-Location Visit Details" report.
 * - 1477 (`Wl\Visit\Franchise\Location\Cross\Summary\VisitFranchiseLocationCrossDetailSummaryReport`): Franchise
 * "Cross-Location Visit Summary" report.
 * - 1474 (`Wl\Visit\Franchise\Location\Cross\Summary\VisitFranchiseeLocationCrossDetailSummaryReport`): Franchisee
 * "Cross-Location Visit Summary" report.
 */
class ReportGeneratorReportAbstract
{
    /** "Transformation Log" report outside of client's profile, listing the latest Progress Log entry (within a date range) */
    public const ProgressLogClientReport = 1854;

    /** Progress log list report. */
    public const ProgressLogListReport = 1849;

    /** "Balance Due Report". */
    public const LoginAccountReport = 1358;

    /** External membership report. */
    public const MembershipReport = 2352;

    /** Report to show details of the earned tips by staff members who takes tips. */
    public const PurchaseTipReport = 1670;

    /** External reconciliation report for franchisee. */
    public const ReconcileReport = 1713;

    /** Controls list report for attendance. */
    public const VisitBuySummaryReport = 1556;

    /** Controls list for "Lifetime Value & Visit Milestones" report. */
    public const VisitLifetimeReport = 1740;

    /** Client Appointment Booking Flow report. */
    public const BookingFlowReport = 1050;

    /** External attendance report of a franchisor. */
    public const FranchisorAttendanceReport = 2495;

    /** "All clients" report generator. */
    public const MemberAllReport = 689;

    /** "All clients" report generator (this report used for the "Clients" link accessed from the top nav or WL menu). */
    public const MemberReport = 1287;

    /** "Client Data" report generator. */
    public const MemberProfileReport = 2329;

    /** Report with list of debts that should be sent to third party service to collect a debt by force. */
    public const DebtReport = 1271;

    /** Report with list of all debt payments. */
    public const TransactionReport = 1290;

    /** Report with list of payments that were performed via collections service. */
    public const TransactionCollectorReport = 1297;

    /** "Lead Management Report". */
    public const LeadManagementReport = 1791;

    /** "Marketing Campaigns" list report. */
    public const CampaignListReport = 1763;

    /** "Marketing Campaigns" detail report. */
    public const CampaignDetailReport = 1777;

    /** Example report used to demonstrate report creation in step by step guide. */
    public const ExampleReport = 919;

    /** Executes a registry-stored SQL query and exposes the result as a report. */
    public const ReportQueryReport = 2226;

    /** "All Transactions" report. */
    public const TransactionAllPaymentReport = 799;

    /** "All Transactions" report / "All Sales" report (item view). */
    public const TransactionAllItemReport = 739;

    /** "Failed Transactions" report. */
    public const TransactionFailReport = 1350;

    /** "Cost of Goods Sold" report. */
    public const ProductCostItemReport = 900;

    /** Client's 'Purchases' report. */
    public const TransactionAllItemStaffClientReport = 1324;

    /** Report about user's transactions. */
    public const TransactionAllPaymentClientReport = 1255;

    /** Report about client's transactions. */
    public const TransactionAllPaymentStaffClientReport = 1321;

    /** "Belts" report. */
    public const LoginRankReport = 1619;

    /** Franchise client detail report generator. */
    public const DetailListReport = 1504;

    /** "All Transactions" report. */
    public const LoginFranchiseCouponReport = 1385;

    /** Franchise client status report. */
    public const StatusListReport = 1450;

    /** "Memberships by Location" report of a franchisor on the Next-Gen Dashboard. */
    public const FranchiseDetailReport = 2625;

    /** "Memberships Summary by Location" report of a franchisor on the Next-Gen Dashboard. */
    public const FranchiseSummaryReport = 2622;

    /** Report to show sum of the earned tips by staff members. */
    public const PurchaseTipSumReport = 1666;

    /** Supporting report which used for purchase tip filter limiter. */
    public const Tip_FilterLimiter_FilterLimiterReport = 1684;

    /** "Email History" report. */
    public const MailHistoryReport = 1697;

    /** "SMS History" report. */
    public const SmsHistoryReport = 2193;

    /** Report of Billing History: the bills of WellnessLiving that a business was charged (WL-97155). */
    public const BillingHistoryReport = 2667;

    /** "Visits Remaining" report. */
    public const VisitRemainReport = 1628;

    /** "Service Revenue Summary" report. */
    public const VisitRevenueServiceReport = 1603;

    /** "Revenue by Service" report. */
    public const VisitRevenueDetailReport = 1608;

    /** "Revenue by Service Type" report. */
    public const VisitRevenueServiceTypeReport = 1602;

    /** The report "Recurring Appointments": every recurring series of the business with its next session and its end. */
    public const RepeatReport = 2645;

    /** Controls detailed appointment analysis report in list format. */
    public const DetailReport = 1522;

    /** Controls appointment summary report in list format. */
    public const Appointment_SummaryReport = 1523;

    /** Report to show detailed list of instructor's classes and payments for these classes. */
    public const StaffPayDetailReport = 1744;

    /** "Payroll Summary" report. */
    public const StaffPaySummaryReport = 1751;

    /** Special version of the report to calculate upcoming visits revenue. */
    public const StaffPayDetailWithUpcomingReport = 1971;

    /** "Royalties And Fees By Location" corporate report. */
    public const FeeLocationReport = 1705;

    /** "Leads by location" report of a franchisor on the Next-Gen Dashboard. */
    public const EnterpriseLeadReport = 2570;

    /** "Leads by location" report. */
    public const LeadByLocationReport = 1451;

    /** "Stripe Payout Reconciliation" report. */
    public const PayoutReconciliationReport = 1254;

    /** "Batch Report". */
    public const BatchReport = 1283;

    /** "Cash Reconciliation Summary" report. */
    public const Cash_SummaryReport = 1572;

    /** "Bulk Charges" batch detail report. Client-level drill-down for a single batch, reached from */
    public const BulkChargesDetailReport = 2325;

    /** "Bulk Charges" report. Summary of Bulk Billing batches created from the Clients tab. */
    public const BulkChargesReport = 2316;

    /** Generator class for "Sales Summary By Location" report (payment view). */
    public const PurchaseLocationSummaryPaymentReport = 1042;

    /** Generator class for "Sales Summary By Location" report (item view). */
    public const PurchaseLocationSummaryReport = 1031;

    /** "Sales Summary by Purchase Options" report. */
    public const Summary_SummaryReport = 1264;

    /** "Account Balance History" report. */
    public const AccountHistoryReport = 1908;

    /** "Statement History" report. */
    public const ClientStatementHistoryReport = 2223;

    /** "Sales Summary by Client" report. */
    public const Client_SummaryReport_SummaryReport = 1295;

    /** "Sales Summary by Payment Method" report. */
    public const PayMethod_SummaryReport_SummaryReport = 1398;

    /** "Sales Details by Revenue Category" report. */
    public const ListRevenueReport = 1262;

    /** "Sales Summary by Revenue Category" report. */
    public const ListReport = 1268;

    /** "Enterprise Reports -> Memberships Details by Location" report. Detailed list of all memberships in the franchise. */
    public const MembershipDetailReport = 1448;

    /** Franchise "Memberships Summary by Location" report. */
    public const MembershipSummaryReport = 1498;

    /** Autymate extension of the "All Transactions" report. */
    public const AutymateTransactionAllItemReport = 1216;

    /** "Guest Pass History" report shown on the client profile under Account. */
    public const GuestPassHistoryReport = 2218;

    /** Supporting report which used for filter limiter. */
    public const Report_FilterLimiter_FilterLimiterReport = 930;

    /** Supporting report which used for filter limiter of client reports. */
    public const FilterLimiterClient_FilterLimiterReport = 1261;

    /** "Contact History" report. */
    public const ContactHistoryReport = 1668;

    /** "Contact History" report for the specified client. */
    public const ContactHistoryClientReport = 1692;

    /** Report with total processing amounts by customers. */
    public const RevenueProcessingReport = 1161;

    /** Wl\Business\Franchise\Hours\ReportGeneration\BusinessHoursReport */
    public const BusinessHoursReport = 1455;

    /** "Location Assets" franchise report. */
    public const LocationAssetReport = 2237;

    /** "Cross-Location Visit Details" report. */
    public const VisitLocationCrossDetailReport = 1456;

    /** "Cross-Location Visit Summary" report. */
    public const VisitLocationCrossDetailSummaryReport = 1480;

    /** Report of the page "Dates not booked": the dates that were not booked. */
    public const SkipDateReport = 2657;

    /** Report of the page "Dates not booked": the series that stopped booking. */
    public const SkipStopReport = 2659;

    /** "Inventory On Hand" report. */
    public const InventoryReport = 1727;

    /** Supporting report which used for payroll details filter limiter. */
    public const StaffMemberLimiter_FilterLimiterReport = 1748;

    /** "Batch Reconciliation Summary" (Approved) report. */
    public const ApprovedReport = 1557;

    /** "Batch Reconciliation Summary" (Settled) report. */
    public const SettledReport = 1560;

    /** "Purchase Option Usage Summary" report. */
    public const UsageReport = 1580;

    /** Generates data for "Sales Details By Location" corporate report. */
    public const PurchaseFranchiseLocationPaymentReport = 1034;

    /** Generates data for "Sales Details By Location" corporate report. */
    public const PurchaseFranchiseLocationReport = 961;

    /** Generates data for "Sales Summary By Location" corporate report. */
    public const PurchaseFranchiseLocationSummaryPaymentReport = 1041;

    /** Generates data for "Sales Summary By Location" corporate report. */
    public const PurchaseFranchiseLocationSummaryReport = 1025;

    /** "YOY Sales Comparison" report. */
    public const CompareListReport = 1274;

    /** Franchise "Cross-Location Visit Details" report. */
    public const VisitFranchiseLocationCrossDetailReport = 1472;

    /** Franchisee "Cross-Location Visit Details" report. */
    public const VisitFranchiseeLocationCrossDetailReport = 1470;

    /** Franchise "Cross-Location Visit Summary" report. */
    public const VisitFranchiseLocationCrossDetailSummaryReport = 1477;

    /** Franchisee "Cross-Location Visit Summary" report. */
    public const VisitFranchiseeLocationCrossDetailSummaryReport = 1474;
}
