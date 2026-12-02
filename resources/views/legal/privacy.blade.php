@extends('legal.layout')

@section('title', 'Privacy Policy | Doc2Due')
@section('heading', 'Privacy Policy')

@section('toc')
    <a href="#who-we-are" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">1. Who we are</a>
    <a href="#what-we-collect" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">2. What we collect</a>
    <a href="#how-we-use-it" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">3. How we use it</a>
    <a href="#sharing" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">4. Sharing</a>
    <a href="#cookies" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">5. Cookies</a>
    <a href="#storage-and-security" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">6. Storage and security</a>
    <a href="#how-long-we-keep-data" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">7. How long we keep data</a>
    <a href="#your-rights" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">8. Your rights</a>
    <a href="#children" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">9. Children</a>
    <a href="#privacy-changes" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">10. Changes</a>
    <a href="#privacy-contact" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">11. Contact</a>
@endsection

@section('content')
    <section id="who-we-are" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">1</span>Who we are</h2>
        <div class="flex flex-col gap-3 pl-11">
            <p class="leading-relaxed">{{ config('legal.company') }}, {{ config('legal.address') }}, operates this service for businesses that need to track document expiry dates. Contact: {{ config('legal.email') }}.</p>
            <p class="leading-relaxed">This policy explains what we collect, why we collect it, who we share it with, and how you can ask us to see, correct or delete it. It applies to the public website, to accounts, and to the documents and people you add.</p>
            <p class="leading-relaxed">If you upload information about someone else, such as a contractor or an employee, you are responsible for telling them that their details will be stored in Doc2Due so your company can track documents and send reminders.</p>
        </div>
    </section>

    <section id="what-we-collect" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">2</span>What we collect</h2>
        <ul class="flex flex-col gap-3 pl-11">
            <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Account details (your name, email, company name and role; your password is stored in hashed form and cannot be read).</span></li>
            <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Documents you upload and their details (title, category, expiry date, notes).</span></li>
            <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Contractor or vendor details you enter (names, emails, phone numbers, notes).</span></li>
            <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Payment records (plan, amount in INR, date, status, Razorpay order ID and Razorpay payment ID). Card, UPI and bank details are handled by Razorpay, not stored by us.</span></li>
            <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Support messages you send us, including the company name and payment references you include.</span></li>
            <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Technical data (IP address, browser information, error logs and cookies). On the live site we may also receive visit statistics from Google Analytics.</span></li>
        </ul>
        <p class="pl-11 leading-relaxed">We do not ask for government identity numbers, card numbers or bank account numbers inside Doc2Due. Do not put those in a document title, in notes, or in a file name if you do not need them for the record.</p>
    </section>

    <section id="how-we-use-it" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">3</span>How we use it</h2>
        <ul class="flex flex-col gap-3 pl-11">
            <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>To provide the Service.</span></li>
            <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>To send reminder and account emails.</span></li>
            <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>To show your company only its own documents, categories, contractors and payments.</span></li>
            <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>To process payments, keep the Service secure, understand how the site is used, answer support requests and meet legal obligations.</span></li>
        </ul>
        <p class="pl-11 leading-relaxed">Reminder emails include the document title and expiry information the admin needs to act. They go to company admins, not to every employee and not to the contractor, unless an admin's own email address is also the address you entered for that contractor.</p>
    </section>

    <section id="sharing" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">4</span>Sharing</h2>
        <div class="flex flex-col gap-3 pl-11">
            <p class="leading-relaxed">We do not sell your data. We share it only with providers we need to run Doc2Due, or when the law requires it:</p>
            <ul class="flex flex-col gap-3">
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Razorpay (payments)</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>our hosting provider</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>our email provider</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Google, for visit statistics on the live site</span></li>
            </ul>
            <p class="leading-relaxed">Razorpay receives the payment amount, currency and order details needed to take the payment, and returns a payment reference to us. Your bank or UPI app sees the payment because that is how you pay. We do not sell lists of customers, documents or email addresses.</p>
            <p class="leading-relaxed">We may also share information if we are required to by law, or if it is needed to investigate misuse of an account. We do not share one company's documents with another company.</p>
        </div>
    </section>

    <section id="cookies" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">5</span>Cookies</h2>
        <div class="flex flex-col gap-3 pl-11">
            <p class="leading-relaxed">We use essential cookies so you can stay signed in and so the site can protect forms against misuse. These cookies are required for the account to work. If you block them, login and billing may fail.</p>
            <p class="leading-relaxed">On the live site we may also use Google Analytics cookies to count visits, such as which pages are opened. We use that to understand the public site. We do not use advertising cookies, and we do not use cookies to follow you across other companies' websites for ads.</p>
            <p class="leading-relaxed">You can control cookies in your browser. Blocking analytics cookies does not remove your documents or close your account.</p>
        </div>
    </section>

    <section id="storage-and-security" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">6</span>Storage and security</h2>
        <div class="flex flex-col gap-3 pl-11">
            <p class="leading-relaxed">Uploaded files are stored on a private disk. They are not published on the open web. A file can be downloaded only by a signed-in member of the same company. Passwords are stored in hashed form, so we cannot read them back.</p>
            <p class="leading-relaxed">Access to the database and file storage is limited to the systems that run Doc2Due. Payment card data stays with Razorpay.</p>
            <p class="leading-relaxed">No system is completely secure. We cannot guarantee that unauthorised access will never happen. Please use a strong password and tell us quickly if you see activity you do not recognise.</p>
        </div>
    </section>

    <section id="how-long-we-keep-data" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">7</span>How long we keep data</h2>
        <div class="flex flex-col gap-3 pl-11">
            <p class="leading-relaxed">We keep company data while the account is active, including after a paid plan returns to the free Starter plan. Documents are not deleted just because a plan ends or a refund is given.</p>
            <p class="leading-relaxed">Deleting your login in the app removes that user and signs you out. It does not delete the company's documents, categories, contractors or payment history. Another admin, if there is one, can still use the company.</p>
            <p class="leading-relaxed">If you email us to close the company, we delete the company's documents, files and account data. We keep records we must retain for legal or accounting reasons, such as payment records, for as long as those rules require.</p>
        </div>
    </section>

    <section id="your-rights" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">8</span>Your rights</h2>
        <div class="flex flex-col gap-3 pl-11">
            <p class="leading-relaxed">You can ask to see, correct or delete your data by emailing {{ config('legal.email') }} from the address on the account. We reply within a reasonable time, usually 30 days.</p>
            <ul class="flex flex-col gap-3">
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>You can correct your own name and email in the account settings.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Signed-in members of the company can correct or delete that company's documents. Admins manage employees and billing.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>A request to delete the whole company is handled by email, because the in-app delete removes only the signed-in user.</span></li>
            </ul>
            <p class="leading-relaxed">We may ask you to confirm that you are the admin before we delete a company. We may refuse a request where the law requires us to keep a record, such as a payment record.</p>
        </div>
    </section>

    <section id="children" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">9</span>Children</h2>
        <div class="flex flex-col gap-3 pl-11">
            <p class="leading-relaxed">Doc2Due is for businesses and is not meant for anyone under 18. We do not knowingly create accounts for children. If you believe a child has given us personal information, email {{ config('legal.email') }} and we will delete that account.</p>
        </div>
    </section>

    <section id="privacy-changes" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">10</span>Changes</h2>
        <div class="flex flex-col gap-3 pl-11">
            <p class="leading-relaxed">We may update this policy when the Service changes, when we add a provider, or when the law changes. The date at the top shows the latest version.</p>
            <p class="leading-relaxed">Continuing to use Doc2Due after that date means you accept the updated policy. If a change affects how we use documents or payment records, we will aim to tell admins by email or by a notice in the Service.</p>
        </div>
    </section>

    <section id="privacy-contact" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">11</span>Contact</h2>
        <ul class="flex flex-col gap-3 pl-11">
            <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>{{ config('legal.email') }}</span></li>
            <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>{{ config('legal.phone') }}</span></li>
            <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>{{ config('legal.address') }}</span></li>
        </ul>
    </section>
@endsection
