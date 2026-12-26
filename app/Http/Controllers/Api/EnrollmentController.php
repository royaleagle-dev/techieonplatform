<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CoursePrice;
use App\Models\Enrollment;
use App\Models\User;
use App\Services\PaystackService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EnrollmentController extends Controller
{
    /**
     * Resolve the amount (NGN) for a course + mode from the admin-set prices.
     */
    protected function resolveAmount(string $courseName, string $mode): ?float
    {
        $price = CoursePrice::where('course_name', $courseName)->first();

        if (!$price) {
            return null;
        }

        $value = $mode === 'physical' ? $price->physical_price : $price->online_price;

        return $value === null ? null : (float) $value;
    }

    /**
     * Create a pending enrollment and start a Paystack transaction.
     */
    public function initialize(Request $request, PaystackService $paystack)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'gender' => 'nullable|string|max:50',
            'country' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'preferred_start_date' => 'nullable|date',
            'educational_level' => 'nullable|string|max:100',
            'current_status' => 'nullable|string|max:100',
            'course_name' => 'required|string|max:255',
            'mode' => 'required|in:physical,online',
        ]);

        $amountNgn = $this->resolveAmount($validated['course_name'], $validated['mode']);

        if ($amountNgn === null) {
            return response()->json([
                'success' => false,
                'message' => 'The price for this course is not available yet. Please contact us to enroll.',
            ], 422);
        }

        if ($amountNgn < 100) {
            return response()->json([
                'success' => false,
                'message' => 'The course price is invalid. Please contact us to enroll.',
            ], 422);
        }

        $reference = 'ENR-' . strtoupper(Str::random(16));

        $enrollment = Enrollment::create([
            'reference' => $reference,
            'user_id' => User::where('email', $validated['email'])->value('id'),
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'gender' => $validated['gender'] ?? null,
            'country' => $validated['country'] ?? null,
            'city' => $validated['city'] ?? null,
            'preferred_start_date' => $validated['preferred_start_date'] ?? null,
            'educational_level' => $validated['educational_level'] ?? null,
            'current_status' => $validated['current_status'] ?? null,
            'course_name' => $validated['course_name'],
            'mode' => $validated['mode'],
            'currency' => 'NGN',
            'amount' => $amountNgn,
            'payment_status' => 'pending',
        ]);

        try {
            $init = $paystack->initialize([
                'email' => $validated['email'],
                'amount' => (int) round($amountNgn * 100), // Paystack expects the lowest unit (kobo)
                'currency' => 'NGN',
                'reference' => $reference,
                'metadata' => [
                    'custom_fields' => [
                        [
                            'display_name' => 'Course',
                            'variable_name' => 'course_name',
                            'value' => $validated['course_name'],
                        ],
                        [
                            'display_name' => 'Mode',
                            'variable_name' => 'mode',
                            'value' => ucfirst($validated['mode']),
                        ],
                    ],
                ],
            ]);
        } catch (\Throwable $e) {
            $enrollment->update(['payment_status' => 'failed']);

            return response()->json([
                'success' => false,
                'message' => 'We could not reach the payment service. Please try again.',
            ], 502);
        }

        if (!($init['status'] ?? false) || empty($init['data']['access_code'])) {
            $enrollment->update(['payment_status' => 'failed', 'paystack_data' => $init]);

            return response()->json([
                'success' => false,
                'message' => $init['message'] ?? 'Unable to start the payment. Please try again.',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Payment initialized.',
            'data' => [
                'access_code' => $init['data']['access_code'],
                'reference' => $reference,
                'currency' => 'NGN',
                'amount' => $amountNgn,
                'course_name' => $validated['course_name'],
                'mode' => $validated['mode'],
            ],
        ]);
    }

    /**
     * Verify an enrollment payment with Paystack and mark it as paid.
     */
    public function verify(Request $request, PaystackService $paystack)
    {
        $validated = $request->validate([
            'reference' => 'required|string',
        ]);

        $enrollment = Enrollment::where('reference', $validated['reference'])->first();

        if (!$enrollment) {
            return response()->json([
                'success' => false,
                'message' => 'Enrollment record not found.',
            ], 404);
        }

        if ($enrollment->payment_status === 'paid') {
            return response()->json([
                'success' => true,
                'message' => 'Your enrollment has already been confirmed.',
                'data' => $enrollment,
            ]);
        }

        try {
            $result = $paystack->verify($validated['reference']);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'We could not reach the payment service. Please try again.',
            ], 502);
        }

        $data = $result['data'] ?? null;
        $expectedKobo = (int) round($enrollment->amount * 100);

        if (($result['status'] ?? false) && $data && ($data['status'] ?? null) === 'success' && (int) $data['amount'] >= $expectedKobo) {
            $enrollment->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
                'paystack_reference' => $data['reference'] ?? $validated['reference'],
                'paystack_data' => $data,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Your enrollment is confirmed. Welcome aboard!',
                'data' => $enrollment,
            ]);
        }

        $enrollment->update([
            'payment_status' => 'failed',
            'paystack_data' => $data,
        ]);

        return response()->json([
            'success' => false,
            'message' => 'We could not confirm this payment. Please try again.',
            'data' => $enrollment,
        ], 422);
    }
}
