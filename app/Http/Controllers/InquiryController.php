<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Services\CaptchaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class InquiryController extends Controller
{
    public function store(Request $request)
    {
        // 1. Spam honeypot check (hidden input field)
        if ($request->filled('website_url_check')) {
            // Silently discard spam bots
            return back()->with('success', 'Thank you! Your consultation request has been received.');
        }

        // 2. Rate limiting (max 5 submissions per 10 minutes per IP)
        $ip = $request->ip();
        $rateLimitKey = 'inquiry-submission:' . $ip;
        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);
            throw ValidationException::withMessages([
                'rate_limit' => "Too many inquiry submissions. Please wait {$seconds} seconds before trying again.",
            ]);
        }
        RateLimiter::hit($rateLimitKey, 600);

        // 3. Request validation
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'required|string|min:7|max:20',
            'city' => 'nullable|string|max:100',
            'preferred_country' => 'nullable|string|max:100',
            'latest_education' => 'nullable|string|max:100',
            'preferred_intake' => 'nullable|string|max:100',
            'message' => 'nullable|string|max:2000',
            'source_page' => 'nullable|string|max:255',
            'captcha' => 'required|string',
        ], [
            'captcha.required' => 'Please enter the verification code.',
        ]);

        // 4. Captcha verification
        if (!CaptchaService::verify($validated['captcha'])) {
            throw ValidationException::withMessages([
                'captcha' => 'The verification code you entered is invalid or expired. Please try again.',
            ]);
        }

        // 5. Store inquiry
        $inquiry = Inquiry::create([
            'name' => strip_tags(trim($validated['name'])),
            'email' => strtolower(trim($validated['email'])),
            'phone' => strip_tags(trim($validated['phone'])),
            'city' => !empty($validated['city']) ? strip_tags(trim($validated['city'])) : null,
            'preferred_country' => !empty($validated['preferred_country']) ? strip_tags(trim($validated['preferred_country'])) : null,
            'latest_education' => !empty($validated['latest_education']) ? strip_tags(trim($validated['latest_education'])) : null,
            'preferred_intake' => !empty($validated['preferred_intake']) ? strip_tags(trim($validated['preferred_intake'])) : null,
            'message' => !empty($validated['message']) ? strip_tags(trim($validated['message'])) : null,
            'source_page' => $validated['source_page'] ?? $request->header('referer'),
            'status' => 'new',
            'ip_address' => $ip,
            'user_agent' => $request->userAgent(),
        ]);

        // 6. Send email notification
        $recipient = config('mail.notification_address') ?: config('mail.from.address');
        if (!empty($recipient)) {
            try {
                $body = implode("\n", [
                    "New Inquiry Received:",
                    "Name: {$inquiry->name}",
                    "Email: {$inquiry->email}",
                    "Phone: {$inquiry->phone}",
                    "City: " . ($inquiry->city ?? 'N/A'),
                    "Preferred Country: " . ($inquiry->preferred_country ?? 'N/A'),
                    "Latest Education: " . ($inquiry->latest_education ?? 'N/A'),
                    "Preferred Intake: " . ($inquiry->preferred_intake ?? 'N/A'),
                    "Message: " . ($inquiry->message ?? 'N/A'),
                    "Source Page: " . ($inquiry->source_page ?? 'N/A'),
                ]);

                Mail::raw($body, function ($mail) use ($recipient, $inquiry) {
                    $mail->to($recipient)
                        ->replyTo($inquiry->email, $inquiry->name)
                        ->subject('New Consultation Inquiry from ' . $inquiry->name);
                });
            } catch (\Throwable $e) {
                Log::error('Failed to send inquiry notification email: ' . $e->getMessage());
            }
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you, ' . $inquiry->name . '! Your consultation request has been received. Our counselor will contact you shortly.',
                'redirect' => url('/thank-you'),
            ]);
        }

        return redirect('/thank-you')
            ->with('success', 'Thank you! Your consultation request has been received. Our counselor will reach out to you shortly.')
            ->with('inquiry_submitted', true);
    }
}
