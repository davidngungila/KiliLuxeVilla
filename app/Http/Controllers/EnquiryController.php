<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function storeBooking(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'adults' => ['required', 'integer', 'min:1', 'max:6'],
            'children' => ['nullable', 'integer', 'min:0', 'max:4'],
            'guest_type' => ['required', 'string', 'max:40'],
            'message' => ['nullable', 'string', 'max:2000'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'max:40'],
            'country' => ['nullable', 'string', 'max:120'],
            'newsletter' => ['nullable', 'boolean'],
        ]);

        Enquiry::create([
            'type' => 'booking',
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'country' => $data['country'] ?? null,
            'guest_type' => $data['guest_type'],
            'check_in' => $data['check_in'],
            'check_out' => $data['check_out'],
            'adults' => $data['adults'],
            'children' => $data['children'] ?? 0,
            'message' => $data['message'] ?? null,
            'newsletter' => $request->boolean('newsletter'),
        ]);

        return redirect()
            ->route('booking')
            ->with('success', 'Thank you, ' . $data['name'] . '! Your booking request has reached us — we will confirm availability shortly.');
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'max:40'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        Enquiry::create([
            'type' => 'contact',
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'message' => $data['message'],
        ]);

        return redirect()
            ->route('contact')
            ->with('success', 'Thank you for your message — we will get back to you within 24 hours.');
    }

    public function storeNewsletter(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:160'],
        ]);

        Enquiry::create([
            'type' => 'newsletter',
            'email' => $data['email'],
            'newsletter' => true,
        ]);

        return redirect()
            ->back()
            ->with('success', 'You are subscribed — thank you for joining our newsletter.');
    }
}
