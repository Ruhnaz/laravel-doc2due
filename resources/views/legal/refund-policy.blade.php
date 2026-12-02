@extends('legal.layout')

@section('title', 'Refund & Cancellation Policy | Doc2Due')
@section('heading', 'Refund & Cancellation Policy')

@section('toc')
    <a href="#cancellation-policy" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">1. Cancellation Policy</a>
    <a href="#refund-eligibility" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">2. Refund Eligibility &amp; Non-Refundable Items</a>
    <a href="#refund-process" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">3. Refund Process &amp; Timelines</a>
    <a href="#failed-or-duplicate" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">4. Failed or Duplicate Transactions</a>
    <a href="#refund-contact" class="rounded-lg px-3 py-2 text-sm leading-snug text-body hover:bg-brand-soft hover:text-brand">5. Contact &amp; Escalation</a>
@endsection

@section('content')
    <section id="cancellation-policy" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">1</span>Cancellation Policy</h2>
        <div class="flex flex-col gap-3 pl-11">
            <p class="leading-relaxed">{{ config('legal.company') }} is a yearly software service. The free Starter plan is not charged. Paid plans (Basic, Business and Professional) are charged once, in INR, through Razorpay. A paid plan lasts one year from the day the payment is confirmed. It does not renew, so there is no next billing cycle and no subscription to switch off.</p>
            <p class="leading-relaxed">You can stop using Doc2Due at any time. To stop a paid plan:</p>
            <ul class="flex flex-col gap-3">
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Keep using it until the year you paid for ends, or email {{ config('legal.email') }} from your registered email address if you want to stop sooner.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>The plan stays active until the end of that paid year, then the account moves to the free Starter plan.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Your documents are not deleted. You cannot upload new ones beyond the Starter limit.</span></li>
            </ul>
            <p class="leading-relaxed">There is no cancel button and no automatic renewal to turn off. If you simply stop signing in, the paid year still runs to its end date and then the account returns to Starter. Emailing us is how you ask to stop sooner, or how you ask for a refund.</p>
            <p class="leading-relaxed">Only a company admin should write to us about a plan. Use the email address on the account, and include the company name, so we can match the request to the right account. Stopping use is not the same as a refund. A refund is available only in the cases in the next section.</p>
        </div>
    </section>

    <section id="refund-eligibility" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">2</span>Refund Eligibility &amp; Non-Refundable Items</h2>
        <div class="flex flex-col gap-3 pl-11">
            <p class="leading-relaxed">Full refund:</p>
            <ul class="flex flex-col gap-3">
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Within {{ config('legal.refund_days') }} days of your first payment for a plan, you can ask for a full refund.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>If you were charged twice, we refund the extra amount in full.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>If you were charged but the paid plan was not activated, we refund that amount in full.</span></li>
            </ul>
            <p class="leading-relaxed">A full refund means the whole amount captured for that payment, in INR, with no deduction by us. After we approve it, the account moves back to the free Starter plan. Documents already uploaded stay. New uploads stop once the Starter limit is reached.</p>
            <p class="leading-relaxed">Partial refunds are not offered. We do not refund unused months, part of a year, or give credit when you change from one paid plan to another. If you pay for a higher plan before the year ends, that payment starts a new year from the new payment date. It does not add leftover days, and the earlier payment is not refunded unless it is still inside the {{ config('legal.refund_days') }}-day window.</p>
            <p class="leading-relaxed">Not refundable:</p>
            <ul class="flex flex-col gap-3">
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>The free Starter plan, because nothing was paid.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>A paid year after {{ config('legal.refund_days') }} days, because the digital service for that year has been made available.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>A payment that was never captured. There is no amount for Razorpay to return.</span></li>
            </ul>
            <p class="leading-relaxed">After a refund we move the account back to the free Starter plan. Documents stay on the account.</p>
        </div>
    </section>

    <section id="refund-process" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">3</span>Refund Process &amp; Timelines</h2>
        <div class="flex flex-col gap-3 pl-11">
            <p class="leading-relaxed">Email {{ config('legal.email') }} from your registered email address. Include your company name, the payment date, the Razorpay Payment ID and the Razorpay Order ID.</p>
            <ul class="flex flex-col gap-3">
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>We reply within 24–48 business hours.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Once approved, the refund is processed via Razorpay back to the original payment method only.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>It takes 5–7 working days to reflect in your bank or UPI account. Your bank completes that credit, and we cannot speed it up.</span></li>
            </ul>
            <p class="leading-relaxed">How to ask, step by step:</p>
            <ul class="flex flex-col gap-3">
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Sign in as the company admin and open Billing. Note the plan, the amount and the Razorpay Payment ID.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Email {{ config('legal.email') }} from the registered email address. Include the company name, payment date, Razorpay Payment ID and Razorpay Order ID.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>We check that the payment belongs to your company and that it is still inside the refund rules.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>If we approve it, we raise a normal refund in Razorpay. We do not offer instant refunds.</span></li>
            </ul>
            <p class="leading-relaxed">We do not send refunds to a different card, UPI ID or bank account. Razorpay returns the money only to the original payment method. That is also what Indian payment-aggregator practice requires, so a refund cannot be paid out in cash or to a new account. Your bank or UPI app then shows the credit. Weekends and bank holidays are not working days.</p>
        </div>
    </section>

    <section id="failed-or-duplicate" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">4</span>Failed or Duplicate Transactions</h2>
        <div class="flex flex-col gap-3 pl-11">
            <p class="leading-relaxed">If a payment fails and the amount is still debited, Razorpay or your bank reverses it to the original payment method within 5–7 working days. If you are charged twice, the extra debit is refunded the same way, within 5–7 working days.</p>
            <p class="leading-relaxed">A failed attempt that never becomes a captured payment does not start a paid plan. You can try again from the Billing page. Do not pay a second time for the same plan while a payment is still showing as pending.</p>
            <ul class="flex flex-col gap-3">
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>If the plan did not activate, wait a few minutes and refresh Billing before you pay again.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>If two captured payments appear, the extra one is refunded in full. The plan still follows a single paid year.</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>Keep the Razorpay Payment ID and Order ID from the payment screen or from Razorpay's confirmation. We need both if we have to trace a debit.</span></li>
            </ul>
            <p class="leading-relaxed">If the money is still missing after 5–7 working days, email {{ config('legal.email') }} with those two IDs. We will trace the payment and, where a captured charge should be returned, raise the refund with Razorpay.</p>
        </div>
    </section>

    <section id="refund-contact" class="flex scroll-mt-24 flex-col gap-4">
        <h2 class="flex items-center gap-3 text-xl font-semibold text-ink"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-semibold text-white">5</span>Contact &amp; Escalation</h2>
        <div class="flex flex-col gap-3 pl-11">
            <p class="leading-relaxed">{{ config('legal.company') }}, {{ config('legal.address') }}. Write to us first. We reply within 24–48 business hours. If a refund was approved and has not reached you after 7 working days, reply to the same email with your Razorpay Payment ID and Order ID and we will follow it up with Razorpay.</p>
            <ul class="flex flex-col gap-3">
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>{{ config('legal.email') }}</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>{{ config('legal.phone') }}</span></li>
                <li class="flex gap-3 leading-relaxed"><span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span><span>{{ config('legal.address') }}</span></li>
            </ul>
            <p class="leading-relaxed">Please write to us before raising a dispute with your bank. A chargeback can slow the refund and may cause us to pause the paid plan while the dispute is open. Most missing credits are still with the bank after Razorpay has already sent them.</p>
            <p class="leading-relaxed">This policy applies only to payments made to {{ config('legal.company') }} through Razorpay for a Doc2Due plan. It does not cover fees your bank charges you, or payments you make to anyone else.</p>
            <p class="leading-relaxed">Last updated: {{ config('legal.updated') }}.</p>
        </div>
    </section>
@endsection
