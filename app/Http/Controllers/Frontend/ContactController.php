<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\PricingPlan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    /**
     * Save a message sent from the contact form.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $success = 'Thanks! Your message has been sent. I will reply within one business day.';

        // Bots fill the hidden "website" field; pretend it worked.
        if (filled($request->input('website'))) {
            return $request->expectsJson()
                ? response()->json(['message' => $success])
                : back()->with('contact_status', $success);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'subject' => ['nullable', 'string', 'max:190'],
            'budget' => ['nullable', 'string', Rule::in(PricingPlan::budgetOptions())],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ], [
            'name.required' => 'Please enter your name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'message.required' => 'Please write a message.',
            'message.min' => 'Your message should be at least 10 characters.',
            'budget.in' => 'Please choose one of the budget options.',
        ]);

        Message::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'subject' => filled($data['subject'] ?? null) ? $data['subject'] : 'Project inquiry',
            'budget' => $data['budget'] ?? null,
            'message' => $data['message'],
            'is_read' => false,
            'ip_address' => $request->ip(),
        ]);

        return $request->expectsJson()
            ? response()->json(['message' => $success])
            : back()->with('contact_status', $success);
    }
}
