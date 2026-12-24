<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnquiryRequest;
use App\Mail\EnquiryReceived;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class EnquiryController extends Controller
{
    /**
     * Email a submission from any of the website forms to the team.
     */
    public function store(StoreEnquiryRequest $request): JsonResponse
    {
        if (! $request->isSpam()) {
            try {
                Mail::to(config('contact.to'))->send(
                    new EnquiryReceived($request->validated('form_name'), $request->details(), $request->file('cv'))
                );
            } catch (Throwable $e) {
                report($e);

                return response()->json([
                    'success' => false,
                    'message' => 'Sorry, something went wrong. Please try again later.',
                ], 500);
            }
        }

        return response()->json([
            'success' => true,
            ...$this->thanks($request->validated('form_name')),
        ]);
    }

    /**
     * @return array{title: string, message: string}
     */
    private function thanks(string $formName): array
    {
        [$title, $message] = match (true) {
            $formName === 'Newsletter' => ['You are subscribed', 'Thank you for joining our newsletter. Look out for our next email.'],
            $formName === 'Strategy Call Booking' => ['Call request received', 'Thank you. We will check the time you chose and email you to confirm your call.'],
            str_starts_with($formName, 'Job Application') => ['Application received', 'Thank you for applying. We will read your application and contact you by email.'],
            str_starts_with($formName, 'Product: ') => ['You are on the list', 'Thank you. We will email you when '.substr($formName, 9).' is ready. If you asked a question, we usually reply within 30 minutes.'],
            default => ['Message sent', 'Thank you for contacting SaveHours. We usually reply within 30 minutes.'],
        };

        return compact('title', 'message');
    }
}
