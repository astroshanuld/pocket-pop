@extends('layout')
@section('title',__('Guides'))
@section('content')
@if(app()->getLocale() !== 'en')
@include('guides-local')
@else
<div class="manual"  id="guides">
<div class="guide-intro">
<div><small>Finance Planner</small><h1>Guides</h1><p>Learn the basics, check a calculation or find a specific task.</p></div>
<div class="guide-search" hidden>
<label for="guide-query">Search the guides</label>
<div><input id="guide-query" type="search" placeholder="Try “receipt”, “CSV” or “password”" autocomplete="off"><button class="plain" type="button" id="guide-reset">Clear</button></div>
</div></div>
<div class="guide-grid">
<aside class="card guide-toc" aria-label="Guide contents">
<b>Contents</b>
<a href="#start"><span>01</span>Your first month</a>
<a href="#plan"><span>02</span>Budget and currency</a>
<a href="#types"><span>03</span>Choose an entry type</a>
<a href="#journal"><span>04</span>Receipts and Journal</a>
<a href="#claims"><span>05</span>Reimbursements</a>
<a href="#bills"><span>06</span>Recurring bills</a>
<a href="#csv"><span>07</span>Import a CSV</a>
<a href="#overview"><span>08</span>Understand your totals</a>
<a href="#reports"><span>09</span>Reports and PDF exports</a>
<a href="#account"><span>10</span>Profile and password</a>
<a href="#settings"><span>11</span>Appearance and defaults</a>
<a href="#help"><span>12</span>Troubleshooting</a>
</aside>
<div class="guide-body">
<label class="guide-picker" hidden>Jump to a chapter<select id="guide-jump"><option value="">Choose a chapter</option>
<option value="start">1. Your first month</option>
<option value="plan">2. Budget and currency</option>
<option value="types">3. Choose an entry type</option>
<option value="journal">4. Receipts and Journal</option>
<option value="claims">5. Reimbursements</option>
<option value="bills">6. Recurring bills</option>
<option value="csv">7. Import a CSV</option>
<option value="overview">8. Understand your totals</option>
<option value="reports">9. Reports and PDF exports</option>
<option value="account">10. Profile and password</option>
<option value="settings">11. Appearance and defaults</option>
<option value="help">12. Troubleshooting</option>
</select></label>
<div id="guide-result" data-match="{{ __('Matching topics') }}" data-empty="{{ __('No matching topics. Try a shorter search or clear the search box.') }}" role="status" aria-live="polite"></div>
<section class="card chapter" tabindex="-1" id="start">
<small>Chapter 01</small>
<h2>Your first month</h2>
<article><h3>Set up your first month</h3>
<p>Start with one real receipt. This walkthrough uses a café purchase to show how an entry changes your budget. The guide itself never saves transactions.</p>
<ol><li>Open the bunny menu and choose <a href="{{ route('settings') }}">Settings</a>. Pick your preferred currency for new entries and select <b>Save settings</b>.</li>
<li>Go to <a href="{{ route('plan') }}">Plan</a>. Check the month at the top, enter a receipt budget and save. For this example, imagine a budget of RM 2,000.</li>
<li>On <a href="{{ route('dashboard') }}">Overview</a>, select <b>Add entry</b>. Set the purchase date, enter the café name and choose <b>Expense</b> and <b>MYR</b>.</li>
<li>Enter Coffee, Food and 8.50. Select <b>Add item</b> and enter Toast, Food and 6.00. Verify that the total reads MYR 14.50. Choose <b>Save entry</b>.</li>
<li>Find the café in the <a href="{{ route('journal') }}">Journal</a>. Open Overview for the same month. If this is your only receipt, the budget shows <b>RM 1,985.50 left</b>.</li></ol>
<aside>Already have a spreadsheet? Read <a href="#csv">Import a CSV</a> before entering receipts by hand. If you saved a practice entry, <a href="#journal">delete it</a> before importing.</aside></article>
<article><h3>Find your way around</h3>
<p>The header stays in view as you scroll. On desktop, use the tabs across the top. On a phone, tap the bunny to open the drawer. Tap × or outside the drawer to close it. The bunny also opens your profile, password, settings, guides and sign-out options.</p>
<p>Use the arrows beside the month to move one month at a time, or choose a month directly. Always check the month again after using a shortcut. The links in this guide open the app’s default period.</p>
<ul><li><b>Overview</b> gives you a quick check of spending and the five latest entries.</li><li><b>Journal</b> lists the selected month’s entries for searching and editing.</li><li><b>Bills</b> tracks regular obligations and their payment status.</li><li><b>Reports</b> explains totals and exports monthly or yearly PDFs.</li><li><b>Plan</b> sets the monthly receipt budget, expected income and conversion rate.</li></ul></article>
<div class="bar guide-bottom"><a class="btn light" href="{{ route('dashboard') }}">Open Overview →</a><a href="#guides">Back to top ↑</a></div>
</section>
<section class="card chapter" tabindex="-1" id="plan">
<small>Chapter 02</small>
<h2>Budget and currency</h2>
<article><h3>Set a monthly target</h3>
<ol><li>Choose <b>Plan</b> and select the month you want to change.</li><li>Enter <b>Monthly receipt budget (MYR)</b>. Include purchases you will enter as expenses. Leave scheduled bills out. A blank or zero budget leaves the target unset.</li><li>Enter <b>Expected income (MYR)</b> if you want to compare planned income with projected spending. Record actual pay separately as an <a href="#types">Income entry</a>.</li><li>Check <b>Rupiah per RM 1</b> and select <b>Save plan</b>. Check the Budget card on Overview. Repeat for each month you want to plan.</li></ol>
<aside>With RM 2,000 budgeted, RM 500 in receipts and a paid RM 500 bill, you have <b>RM 1,500 left for receipts</b>. Net spending is RM 1,000 before refunds and reimbursements. If you spend RM 2,100 on receipts, the card shows RM 100 over budget.</aside></article>
<article><h3>Convert IDR to MYR</h3>
<p>Enter the number of rupiah equal to one ringgit. The default is 4,000. This is a saved monthly rate that you can change manually. To use a rate of Rp4,100 per ringgit, enter <b>4100</b>.</p>
<p>At 4,000, an Rp176,590 item becomes RM 44.15. Finance Planner divides by the monthly rate and rounds each item to the nearest sen before adding it. Converting an entire receipt at once can give a slightly different total.</p>
<p>Changing the rate recalculates the month’s MYR reports and the corresponding yearly totals. The original IDR prices stay in the Journal. To change which currency appears first on new forms, use <a href="{{ route('settings') }}">Settings</a>.</p></article>
<div class="bar guide-bottom"><a class="btn light" href="{{ route('plan') }}">Open Plan →</a><a href="#guides">Back to top ↑</a></div>
</section>
<section class="card chapter" tabindex="-1" id="types">
<small>Chapter 03</small>
<h2>Choose an entry type</h2>
<article><h3>Decide where a payment belongs</h3>
<p>Ask what happened to the money. Enter a positive amount for each type. The type determines how the app counts it.</p>
<dl><dt>Expense</dt><dd>You bought something, such as lunch, groceries or a Grab ride. The item uses the receipt budget and increases net spending.</dd>
<dt>Income</dt><dd>You received pay or other earnings. Enter the payer as the source, choose a category such as Salary and use the date paid. Income increases your reported balance.</dd>
<dt>Refund</dt><dd>A merchant returned money. Keep the original purchase and add a separate Refund for the amount returned on the refund date. Mention the original purchase in Notes. This lowers net spending in the refund month. The original receipt still uses its budget.</dd>
<dt>Transfer</dt><dd>You moved your own funds, for example from a bank to TNG eWallet. Transfers appear in the breakdown and stay outside income, net spending and receipt budgets.</dd></dl>
<aside>Top up RM 100 and then buy lunch for RM 12. Record the top-up as Transfer and lunch as Expense. Only RM 12 counts as spending.</aside></article>
<article><h3>When to use Bills or a claim</h3>
<p>For rent, utilities or a monthly subscription, use <a href="#bills">Bills</a> and mark the scheduled payment paid. A second expense in the Journal counts it twice. If someone owes you money for a purchase, track a <a href="#claims">reimbursement</a> on the original item.</p></article>
<div class="bar guide-bottom"><a class="btn light" href="{{ route('entry.form') }}">Add entry →</a><a href="#guides">Back to top ↑</a></div>
</section>
<section class="card chapter" tabindex="-1" id="journal">
<small>Chapter 04</small>
<h2>Receipts and Journal</h2>
<article><h3>Enter a receipt with several items</h3>
<ol><li>Select <b>Add entry</b> on Overview or Journal. Verify <b>Date</b>. Opening an older month can prefill its first day.</li><li>Enter <b>Place or source</b>, such as FamilyMart. Pick a previous suggestion or type a new merchant. Choose the type and currency. Each entry has one merchant, date, type and currency.</li><li>For each line, enter a description, category and full price. For two drinks at RM 3 each, enter “2 drinks” and <b>6.00</b>. The app does not multiply quantities.</li><li>Use <b>Add item</b> for each additional purchase, service charge or tax that is separate on the receipt. Use <b>Remove</b> for a mistaken line. Keep at least one item and no more than 100.</li><li>Check the running total against the receipt. If the merchant applied a discount, reduce the affected price and explain it in Notes. A free item can be mentioned in the description of a paid line.</li><li>Choose <b>Save entry</b>. Check the date, item list, currency and total in Journal.</li></ol></article>
<article><h3>Choose categories you can compare</h3>
<p>Use the suggestions or type a custom category. A single supermarket receipt could include rice under Groceries and detergent under Home. Reports split the receipt by item category. Reuse the same spelling so “Food” and “Dining” do not split purchases you want to track together.</p></article>
<article><h3>Search, edit or delete an entry</h3>
<ol><li>Choose the correct month in <b>Journal</b>. In <b>Find a place or item</b>, type a merchant, item or category. Clear the search to see all entries again. Filtering leaves the daily totals unchanged.</li><li>Open the receipt. Correct the fields and select <b>Save entry</b>, or choose <b>Cancel</b> to leave without saving. Changing the date can move the entry to another month.</li><li>To remove one item, use <b>Remove</b> on its line and save. To remove the entire receipt, choose <b>Delete entry</b> and confirm. This also removes its items and associated claims. There is no undo button.</li></ol></article>
<div class="bar guide-bottom"><a class="btn light" href="{{ route('journal') }}">Open Journal →</a><a href="#guides">Back to top ↑</a></div>
</section>
<section class="card chapter" tabindex="-1" id="claims">
<small>Chapter 05</small>
<h2>Reimbursements</h2>
<article><h3>Track a claim from purchase to payment</h3>
<ol><li>Create or open an <b>Expense</b>. Find the item that someone will repay. Each item has its own <b>Reimbursement</b> selector.</li><li>Select <b>Pending</b> and save. The full price still counts as spending. Check <b>Reports → Monthly breakdown → Pending claims</b>.</li><li>Once paid, reopen the original item, choose <b>Received</b>, enter <b>Received on</b> and save. Leaving the date blank uses today.</li><li>If the claim was denied, select <b>Rejected</b>. It leaves the pending total and the cost remains yours. Choose <b>None</b> to remove an accidental claim.</li></ol>
<aside>A February taxi ride costs RM 60. Your employer repays it in March. Mark it Received on the February receipt and record the March date. February net spending falls by RM 60. Do not also enter the payment as income or a refund.</aside></article>
<article><h3>Record a partial reimbursement</h3>
<p>A claim covers the whole item. For an RM 80 meal with RM 30 reimbursable, split the original line into RM 50 personal and RM 30 claimable. Set only the RM 30 line to Pending. After payment, net spending is RM 50 while the receipt budget still counts RM 80.</p></article>
<div class="bar guide-bottom"><a class="btn light" href="{{ route('journal') }}">Find an expense →</a><a href="#guides">Back to top ↑</a></div>
</section>
<section class="card chapter" tabindex="-1" id="bills">
<small>Chapter 06</small>
<h2>Recurring bills</h2>
<article><h3>Start a monthly bill</h3>
<ol><li>Choose <b>Bills</b> and select the first month the bill belongs to.</li><li>In <b>New monthly bill</b>, enter the bill name, currency, usual amount and due day from 1 to 31.</li><li>Check the month on <b>Start in…</b> before selecting it. Open the scheduled bill to verify the amount and date. It starts unpaid.</li></ol>
<p>A due day of 31 becomes February 28 or 29 in February. Each following month uses the original due day when possible. Scheduling a bill only tracks it in Finance Planner. It does not send money to a provider.</p></article>
<article><h3>Pay, adjust or skip one month</h3>
<ol><li>Expand the bill under <b>Scheduled bills</b>. Replace <b>This month’s amount</b> with the actual invoice amount if it differs.</li><li>Choose <b>Paid</b> and enter the payment date, or leave it blank for today. Select <b>Update bill</b>. The amount moves from Bills still due to net spending for the scheduled month.</li><li>Choose <b>Unpaid</b> to undo a mistaken payment. Choose <b>Skipped</b> if nothing is due this month. Skipped amounts are excluded from spending and projections.</li></ol>
<p>For example, a June electricity bill paid on July 2 still contributes to June. Changing June’s amount leaves the usual amount for later months intact.</p></article>
<article><h3>End a subscription or change the usual price</h3>
<p>Open the last month you want to keep. Expand the bill and choose <b>Stop after this month</b>. Confirm only after checking the month. Future unpaid occurrences are removed. Previously paid occurrences remain.</p>
<p>For a new permanent amount, currency or due day, stop the old series in its last month and start a new one the following month. Check for any already paid future bills before creating a replacement.</p></article>
<div class="bar guide-bottom"><a class="btn light" href="{{ route('bills') }}">Open Bills →</a><a href="#guides">Back to top ↑</a></div>
</section>
<section class="card chapter" tabindex="-1" id="csv">
<small>Chapter 07</small>
<h2>Import a CSV</h2>
<article><h3>Prepare the file in Excel or Google Sheets</h3>
<ol><li>Choose <b>Import CSV</b> on Overview or Journal. <a href="{{ asset('receipt-template.csv') }}" download>Download the CSV template</a>. Replace every sample row and keep the header.</li><li>Use one row per item. Repeat the receipt ID, date, merchant and currency for items purchased together. Keep different purchases separate, even on the same day.</li><li>Remove subtotals, daily totals and monthly totals. Each priced row contributes to spending. For a discount, use the final price paid.</li><li>Export the current sheet as a comma-separated UTF-8 <b>.csv</b> file. Each file may contain up to 500 item rows and 1 MB. Keep each receipt together when splitting files.</li></ol>
<aside><b>Every import creates expenses.</b> A row categorized as Monthly Bills counts toward the receipt budget and does not create a recurring bill. To track bills separately, remove those rows before import and enter them in Bills. Enter transfers, income, refunds and wallet top-ups manually using their correct types.</aside></article>
<article><h3>Fill all seven columns</h3>
<dl><dt>receipt_id</dt><dd>Optional, up to 80 characters. Repeat an ID to group up to 100 items. A blank ID makes that row a separate receipt. IDs group rows inside the file and are not stored as journal IDs.</dd>
<dt>date</dt><dd>Use YYYY-MM-DD, such as 2026-02-03. Check that your spreadsheet did not change the format when saving.</dd>
<dt>merchant</dt><dd>Place of purchase, up to 160 characters. Enclose a name containing a comma in double quotes when editing raw CSV.</dd>
<dt>description</dt><dd>Item name, up to 200 characters.</dd>
<dt>category</dt><dd>Spending group, up to 60 characters. Use a consistent label such as Food.</dd>
<dt>amount</dt><dd>Positive line total from 0.01 to 9999999999, with up to two decimal places. Use 25000 or 8.50. Omit currency symbols and thousands separators.</dd>
<dt>currency</dt><dd>Use MYR or IDR. The file can contain both, but each receipt must use one currency.</dd></dl>
<div class="guide-code" tabindex="0" aria-label="CSV example"><pre>receipt_id,date,merchant,description,category,amount,currency
R001,2026-02-03,"Cafe, Central",Coffee,Food,8.50,MYR
R001,2026-02-03,"Cafe, Central",Toast,Food,6.00,MYR
R002,2026-02-04,Warung,Nasi goreng,Food,25000,IDR</pre></div>
<p>The three rows create two receipts. The café total is MYR 14.50 and the Warung total is IDR 25,000.</p></article>
<article><h3>Preview, check duplicates and confirm</h3>
<ol><li>Choose your file and select <b>Preview receipts</b>. If you see a row error, fix the source file and preview again. The header is row 1.</li><li>Expand each receipt you want to check. Compare the new totals separately for MYR and IDR. Rows marked <b>Skip</b> match existing expenses and are excluded from the new totals.</li><li>Check unexpected matches. The importer compares date, merchant, currency, item descriptions, categories and amounts. Changing only the receipt ID does not make a purchase unique. Two identical purchases in the same new file can both import.</li><li>Select <b>Import</b> with the displayed receipt count within 15 minutes. To cancel, leave the page without confirming. If your preview expires or your journal changes, preview the file again.</li><li>Check the confirmation and Journal. It opens at the latest imported month. Use the month picker for earlier entries and add any claim statuses manually.</li></ol>
<aside>If a genuine second purchase matches an existing receipt, check the original carefully and enter the second one manually. If a previous import was edited, an unchanged source file could import it again.</aside></article>
<div class="bar guide-bottom"><a class="btn light" href="{{ route('receipts.import') }}">Open CSV import →</a><a href="#guides">Back to top ↑</a></div>
</section>
<section class="card chapter" tabindex="-1" id="overview">
<small>Chapter 08</small>
<h2>Understand your totals</h2>
<article><h3>Read the dashboard and reveal hidden amounts</h3>
<p>Choose a month and tap the eye beside <b>Net spending</b>, <b>Income</b> or <b>Bills still due</b>. Each eye controls one amount. Tap it again to hide the figure. A new page load masks these amounts again.</p>
<p>The daily chart shows gross receipt expenses on each date. On desktop, hover over a bar to read the amount. Open Journal for the daily totals and full entries. The budget bar compares receipt expenses with the monthly target.</p>
<aside>The eye buttons hide selected figures on screen. Journal rows, breakdowns, budget amounts and PDF downloads can still show financial details.</aside></article>
<article><h3>Reconcile a month step by step</h3>
<p>Suppose you earned RM 3,000, spent RM 500 on receipts, paid RM 500 in bills and have another RM 100 due. A merchant refunded RM 20 and you received a separate RM 30 reimbursement.</p>
<ol><li><b>Net spending</b> adds paid bills to receipts and subtracts refunds and received claims. RM 500 + RM 500 − RM 20 − RM 30 = <b>RM 950</b>.</li><li><b>Projected spending</b> adds the unpaid bills. RM 950 + RM 100 = <b>RM 1,050</b>.</li><li><b>Income less net spending</b> uses recorded earnings. RM 3,000 − RM 950 = <b>RM 2,050</b>. This figure does not include an opening bank balance.</li><li><b>Budget remaining</b> uses only gross receipts. With a target of RM 2,000, the result is <b>RM 1,500</b>.</li></ol>
<p>When the last RM 100 bill is paid, net spending rises to RM 1,050 and unpaid bills fall to zero. Projected spending and the receipt budget stay the same.</p></article>
<div class="bar guide-bottom"><a class="btn light" href="{{ route('dashboard') }}">Open Overview →</a><a href="#guides">Back to top ↑</a></div>
</section>
<section class="card chapter" tabindex="-1" id="reports">
<small>Chapter 09</small>
<h2>Reports and PDF exports</h2>
<article><h3>Review and download a monthly report</h3>
<ol><li>Select <b>Reports</b> and choose the month. Check the year as well as the month before downloading historical data.</li><li>Compare the receipt category breakdown with the Journal. Review paid bills, refunds, received reimbursements, pending claims and transfers in <b>Monthly breakdown</b>.</li><li>Select <b>Download PDF</b>. Look in your browser’s downloads for a filename such as <b>Finance-Planner-2026-02.pdf</b>.</li><li>Check the name and period in the upper right. Read the summary, monthly plan, category shares, bill statuses and itemized journal. An entry total summarizes its items. Do not add it again when checking the lines.</li></ol>
<p>The PDF shows your profile name, original currencies and MYR equivalents. Each page has a generation timestamp in the app’s time zone. If you correct an entry or update your name, download a new copy.</p></article>
<article><h3>Compare a full year</h3>
<ol><li>In Reports select <b>Yearly report</b>. Use the arrows, or enter a year and choose <b>Go</b>.</li><li>Compare January through December in <b>Month by month</b>. Swipe across wide tables on a phone. Select a month to open its detailed report.</li><li>Read <b>Receipt budget by month</b> for the target, spending, remaining amount and exchange rate. A negative remainder means the target was exceeded. An unset month has no target.</li><li>Choose <b>Download yearly PDF</b> for the annual summary, monthly comparisons, plan and category breakdown. Use the monthly PDF for individual purchases.</li></ol>
<aside>Yearly unpaid bills include future scheduled bills through December. Each month uses its own saved conversion rate. Both PDF types show full amounts even if you hid the dashboard figures.</aside></article>
<div class="bar guide-bottom"><a class="btn light" href="{{ route('reports') }}">Open Reports →</a><a href="#guides">Back to top ↑</a></div>
</section>
<section class="card chapter" tabindex="-1" id="account">
<small>Chapter 10</small>
<h2>Profile and password</h2>
<article><h3>Register and sign in</h3>
<p>When registration is enabled, select <b>New here? Create an account</b> on the sign-in page. Provide a name, optional username, unique email and matching passwords. Choose <b>Create account</b>, preview an appearance and select <b>Continue to overview</b>.</p>
<p>For later visits, use your email or username and password. On a shared device, open the bunny menu and choose <b>Sign out</b> when finished. Close downloaded reports separately.</p></article>
<article><h3>Change your name, username or email</h3>
<ol><li>Choose <b>My profile</b>. The name appears in your account menu and newly generated PDF headers.</li><li>Enter a unique username of 3–32 characters. Start with a letter or number. You can also use dots, underscores and hyphens. Usernames are saved in lowercase. Clear it to use email-only sign-in.</li><li>Check your email carefully. Enter your current password if the email or username is changing. Choose <b>Save profile</b> and verify the saved details before signing out.</li></ol></article>
<article><h3>Change your password</h3>
<ol><li>Select <a href="{{ route('password') }}">Change password</a> in the bunny menu or from My profile.</li><li>Enter your current password. Choose a different new password with at least 8 characters, including an uppercase letter, a digit and a special character such as ! or #. A space does not count as the special character. The limit is 72 bytes, and some characters use more than one byte.</li><li>Repeat the new password exactly and select <b>Change password</b>. You stay signed in on this device. Use the new password next time.</li></ol>
<p>If you cannot remember the current password, this form cannot reset it. Contact the person who manages your installation. Never send them your password.</p></article>
<div class="bar guide-bottom"><a class="btn light" href="{{ route('profile') }}">Open My profile →</a><a href="#guides">Back to top ↑</a></div>
</section>
<section class="card chapter" tabindex="-1" id="settings">
<small>Chapter 11</small>
<h2>Appearance and defaults</h2>
<article><h3>Choose separate languages</h3><p>Open the avatar menu and select Settings. Choose Interface language for menus, guides and on-screen reports. Choose PDF report language for monthly and yearly downloads. Both start in English. Select Save settings, then download a new PDF to see the change. Existing files, transaction text and CSV headers stay as written.</p></article>
<article><h3>Choose Light, Dark or System</h3>
<p>Open the bunny menu and select <b>Settings</b>. Under Appearance, select a card to preview it. Light uses a bright background. Dark uses deep purple surfaces. System follows the color preference reported by your browser or operating system, including changes while the page is open.</p>
<p>Choose <b>Save settings</b> to keep your choice for this account. If the display looks different after signing out, the sign-in page follows the system. PDFs keep a light layout for printing.</p></article>
<article><h3>Change the default input currency</h3>
<p>Under <b>Default currency</b>, choose Malaysian ringgit (MYR) or Indonesian rupiah (IDR). Select <b>Save settings</b>. Open Add entry to verify the selection. You can override it on each new entry or bill.</p>
<p>Changing this preference leaves existing entries, imported currencies and MYR budgets unchanged. To change how IDR amounts are valued in a report, use the <a href="#plan">monthly conversion rate</a>.</p></article>
<div class="bar guide-bottom"><a class="btn light" href="{{ route('settings') }}">Open Settings →</a><a href="#guides">Back to top ↑</a></div>
</section>
<section class="card chapter" tabindex="-1" id="help">
<small>Chapter 12</small>
<h2>Troubleshooting</h2>
<article><h3>I can’t find an entry</h3>
<p>Clear the Journal search, check the date and switch to the correct month. Overview shows only the five latest entries. After an import, check the skipped count and look in earlier months. A scheduled bill appears in Bills, even after you mark it paid.</p></article>
<article><h3>My budget or spending looks too high</h3>
<p>Check for an eWallet top-up recorded as Expense, a paid bill duplicated in Journal, or a CSV row categorized as Monthly Bills. Verify the currency before editing anything. If an IDR price was entered as MYR, correct the original entry and check the monthly rate. Compare your result with the <a href="#overview">worked calculation</a>.</p></article>
<article><h3>A CSV upload failed or skipped a receipt</h3>
<p>Start with the <a href="{{ asset('receipt-template.csv') }}" download>template</a>. Check the row number, column count, date format and positive prices. Save as UTF-8 CSV and use commas between fields. Review <a href="#csv">duplicate matching</a> if the file passes validation but a receipt is skipped.</p></article>
<article><h3>A bill or claim appears in a different month</h3>
<p>Check the scheduled month for bills and the original expense date for reimbursements. Payment and received dates document when money moved. A separate Refund uses its own entry date. A pending or rejected claim does not reduce spending.</p></article>
<article><h3>My PDF is missing or out of date</h3>
<p>Check the selected month or year, then look in your browser’s download history. Verify the name, period and generation time on the file. If several copies exist, open the latest download. Save changes before exporting again.</p></article>
<article><h3>A form won’t save</h3>
<p>Read the message above the form and correct the named field. Check that every item has a price, description and category. If your session expired, sign in again and check the Journal before resubmitting. For persistent errors, tell your administrator the page, time and steps that failed. Remove private amounts and credentials from screenshots.</p></article>
<div class="bar guide-bottom"><a class="btn light" href="{{ route('journal') }}">Check Journal →</a><a href="#guides">Back to top ↑</a></div>
</section>
</div></div></div>
@endif
@endsection