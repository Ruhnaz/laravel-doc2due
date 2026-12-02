<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class ContactController extends Controller
{
    /**
     * @var list<string>
     */
    private array $inquiries = [
        'General support',
        'Plans and pricing',
        'Billing and payments',
        'Something else',
    ];

    public function create(): View
    {
        return view('contact', [
            'inquiries' => $this->inquiries,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'company' => ['nullable', 'string', 'max:160'],
            'inquiry' => ['required', 'string', Rule::in($this->inquiries)],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        try {
            Mail::to((string) config('legal.email'))->send(new ContactMessageMail(
                senderName: $data['name'],
                senderEmail: $data['email'],
                company: $data['company'] ?? null,
                inquiry: $data['inquiry'],
                body: $data['message'],
            ));
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('contact_error', 'We could not send that just now. Email '.config('legal.email').' directly.');
        }

        return redirect()
            ->route('contact')
            ->with('contact_sent', true);
    }
}
