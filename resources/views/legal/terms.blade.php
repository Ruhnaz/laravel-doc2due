@extends('legal.layout')

@section('title', 'Terms & Conditions | Doc2Due')
@section('heading', 'Terms & Conditions')

@section('toc')
    <a href="#acceptance" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">1. Acceptance</a>
    <a href="#what-doc2due-does" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">2. What Doc2Due does</a>
    <a href="#accounts" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">3. Accounts</a>
    <a href="#plans-and-payments" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">4. Plans and payments</a>
    <a href="#your-content" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">5. Your content</a>
    <a href="#reminders" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">6. Reminders</a>
    <a href="#acceptable-use" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">7. Acceptable use</a>
    <a href="#availability" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">8. Availability</a>
    <a href="#ending-use" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">9. Ending use</a>
    <a href="#liability" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">10. Liability</a>
    <a href="#terms-changes" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">11. Changes</a>
    <a href="#governing-law" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">12. Governing law</a>
    <a href="#terms-contact" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">13. Contact</a>
@endsection

@section('content')
    <section id="acceptance" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">1</span>Acceptance</h2>
        <div class="flex flex-col gap-3 pl-11">
            <p class="leading-relaxed">By creating an account or using Doc2Due ("the Service") you agree to these Terms, our <a href="{{ route('privacy') }}" class="font-medium text-brand">Privacy Policy</a> and our <a href="{{ route('refund-policy') }}" class="font-medium text-brand">Refund &amp; Cancellation Policy</a>. If you do not agree, do not use the Service. The Service is operated by {{ config('legal.company') }}, {{ config('legal.address') }}.</p>
            <p class="leading-relaxed">These Terms apply to the company that registers, to the admin who creates the account, and to every employee that admin adds. If you use Doc2Due for a business, you confirm that you are allowed to bind that business.</p>
            <p class="leading-relaxed">The date at the top of this page is the version in force. Please read it with the Privacy Policy and the Refund &amp; Cancellation Policy before you pay for a plan.</p>
        </div>
    </section>

    <section id="what-doc2due-does" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">2</span>What Doc2Due does</h2>
        <div class="flex flex-col gap-3 pl-11">
            <p class="leading-relaxed">Doc2Due lets a business keep one list of documents that expire. Typical records are insurance certificates, licences, permits and contracts. For each document you can store a title, a category, an expiry date, notes, and a file.</p>
            <p class="leading-relaxed">You can also keep contractor or vendor details, such as a name, email, phone number and notes, and link them to a document. Signed-in members of your company can see and update that company's list.</p>
            <p class="leading-relaxed">The Service sends reminder emails to the company admin before a date lapses, and again on the day it expires. It also emails the admin before a paid plan ends.</p>
            <p class="leading-relaxed">Doc2Due does not renew a policy, licence or contract for you, and it does not give legal, insurance or compliance advice. You still decide what to upload and when to renew it.</p>
        </div>
    </section>

    <section id="accounts" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">3</span>Accounts</h2>
        <div class="flex flex-col gap-3 pl-11">
            <p class="leading-relaxed">Give accurate information when you register and when you add people. The person who registers a company becomes its admin.</p>
            <ul class="flex flex-col gap-3">
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>The admin is responsible for the employees they add, for the roles they give them, and for all activity in the company account.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Employees can work with the company's documents. Only an admin can view billing and pay for a plan.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Keep passwords private. Do not share a login. Tell us at once at {{ config('legal.email') }} if you think the account was used without permission.</span></li>
            </ul>
            <p class="leading-relaxed">We may refuse a registration, or ask you to correct details, if the information looks incomplete or misleading.</p>
        </div>
    </section>

    <section id="plans-and-payments" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">4</span>Plans and payments</h2>
        <div class="flex flex-col gap-3 pl-11">
            <p class="leading-relaxed">Doc2Due has a free Starter plan and yearly paid plans (Basic, Business and Professional). Prices and document limits are shown on the Pricing page and may change for future purchases.</p>
            <ul class="flex flex-col gap-3">
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Paid plans are charged once, in Indian rupees (INR), through Razorpay. They last one year from the day the payment is confirmed and do not renew automatically.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Paying again before that year ends starts a new year from the new payment. Unused days are not added on top.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>When a paid plan ends, the account returns to the Starter plan. Documents stay. New uploads stop once the Starter limit is reached.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>We email the company admin 30, 15 and 7 days before a paid plan ends.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>We do not store your card, UPI or bank details. Razorpay collects those and processes the payment under its own terms.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>A plan changes only after Razorpay confirms the payment. A failed or unfinished payment does not change your plan.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Your Billing page shows recent payments, including the amount, status and Razorpay Payment ID. Refunds are covered in the Refund &amp; Cancellation Policy.</span></li>
            </ul>
            <p class="leading-relaxed">The document limit is the total number of documents the company can keep at one time. When the limit is reached, new uploads are blocked until you delete a document or move to a plan with a higher limit. Existing documents are not removed when a limit is reached or when a paid plan ends.</p>
        </div>
    </section>

    <section id="your-content" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">5</span>Your content</h2>
        <div class="flex flex-col gap-3 pl-11">
            <p class="leading-relaxed">You own the documents and information you upload and enter. You allow us to store and process them only to provide the Service.</p>
            <ul class="flex flex-col gap-3">
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>You must have the right to upload them, including any contractor or vendor details you enter.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Do not upload anything unlawful, harmful or that infringes someone else's rights.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Files must be PDF, JPG or JPEG, up to 2 MB. Other file types are rejected.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>You can replace a file or delete a document. Deleting a document removes its file from our private storage.</span></li>
            </ul>
            <p class="leading-relaxed">You are responsible for the accuracy of titles, categories, expiry dates and notes. A wrong date can mean a reminder goes out on the wrong day, or not at all.</p>
        </div>
    </section>

    <section id="reminders" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">6</span>Reminders</h2>
        <div class="flex flex-col gap-3 pl-11">
            <p class="leading-relaxed">Reminder emails go to the company admin. They are a convenience. We aim to send them:</p>
            <ul class="flex flex-col gap-3">
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>30, 15 and 7 days before a document expires</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>on the day it expires</span></li>
            </ul>
            <p class="leading-relaxed">A document that expired on an earlier day is not emailed. Each reminder is sent once for that document, that number of days, and that expiry date. If you change the expiry date, later reminders follow the new date.</p>
            <p class="leading-relaxed">We do not guarantee delivery or timing. Mail can be delayed, blocked or filtered by your provider. Check that the admin email address is valid, and renew the document yourself even if a reminder does not arrive.</p>
        </div>
    </section>

    <section id="acceptable-use" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">7</span>Acceptable use</h2>
        <ul class="flex flex-col gap-3 pl-11">
            <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Do not misuse the Service.</span></li>
            <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Do not try to access other companies' data.</span></li>
            <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Do not disrupt the Service, probe it for weaknesses, or resell it without our written permission.</span></li>
            <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Do not upload malware, or use the Service to send unwanted email.</span></li>
            <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Do not let anyone outside your company use your login.</span></li>
        </ul>
    </section>

    <section id="availability" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">8</span>Availability</h2>
        <div class="flex flex-col gap-3 pl-11">
            <p class="leading-relaxed">We aim to keep the Service available, but we cannot promise that it will always be uninterrupted, error-free or free of maintenance. Features may be added, improved or removed.</p>
            <p class="leading-relaxed">Reminder emails depend on the scheduler running and on your email provider accepting the message. A short outage does not extend a paid plan and does not, by itself, create a right to a refund. Refunds follow the Refund &amp; Cancellation Policy.</p>
        </div>
    </section>

    <section id="ending-use" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">9</span>Ending use</h2>
        <div class="flex flex-col gap-3 pl-11">
            <p class="leading-relaxed">You can stop using the Service at any time. Because a paid plan does not renew, you do not need to cancel a subscription. The plan stays until the end of the year you paid for, unless we agree a refund under the Refund &amp; Cancellation Policy.</p>
            <p class="leading-relaxed">We may suspend or close an account that breaks these Terms, or that we reasonably believe is being misused. Where we can, we will tell the admin by email before we close an account for misuse.</p>
            <p class="leading-relaxed">Closing your own login removes that user. It does not delete the company's documents. To close the whole company, email us. The Privacy Policy explains what we delete and what we keep.</p>
        </div>
    </section>

    <section id="liability" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">10</span>Liability</h2>
        <div class="flex flex-col gap-3 pl-11">
            <p class="leading-relaxed">To the extent the law allows, the Service is provided "as is". {{ config('legal.company') }} is not liable for indirect or consequential loss. That includes a missed renewal, a lapsed insurance policy or licence, a lost contract, lost profit, or an email that did not arrive.</p>
            <p class="leading-relaxed">Our total liability for any claim is limited to the amount you paid for the Service in the 12 months before the claim. If you are on the free Starter plan, that amount is zero.</p>
            <p class="leading-relaxed">Nothing in these Terms limits liability that the law of India does not allow us to limit, including liability for fraud.</p>
        </div>
    </section>

    <section id="terms-changes" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">11</span>Changes</h2>
        <div class="flex flex-col gap-3 pl-11">
            <p class="leading-relaxed">We may update these Terms, the Privacy Policy or the Refund &amp; Cancellation Policy. The date at the top of each page shows the latest version.</p>
            <p class="leading-relaxed">If a change is important, we will aim to tell admins by email or by a notice in the Service before it applies. Continuing to use the Service after the new date means you accept the update. If you do not agree, stop using the Service.</p>
        </div>
    </section>

    <section id="governing-law" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">12</span>Governing law</h2>
        <div class="flex flex-col gap-3 pl-11">
            <p class="leading-relaxed">These Terms are governed by the laws of India, and the courts in {{ config('legal.jurisdiction') }} have jurisdiction.</p>
            <p class="leading-relaxed">Payments made through Razorpay are also subject to Razorpay's terms and to the rules that apply to payment aggregators in India. Those rules decide how a successful, failed or refunded payment is handled by the bank or UPI app. Our Refund &amp; Cancellation Policy explains what you can ask us to do.</p>
        </div>
    </section>

    <section id="terms-contact" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">13</span>Contact</h2>
        <ul class="flex flex-col gap-3 pl-11">
            <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>{{ config('legal.email') }}</span></li>
            <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>{{ config('legal.phone') }}</span></li>
            <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>{{ config('legal.address') }}</span></li>
        </ul>
    </section>
@endsection
