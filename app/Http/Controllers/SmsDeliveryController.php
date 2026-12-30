<?php

namespace App\Http\Controllers;

use App\Models\OtpVerification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SmsDeliveryController extends Controller
{
    /**
     * Receive an Arkesel delivery report.
     *
     * Arkesel sends sms_id and status as query parameters in batches. The
     * endpoint is intentionally public, so only update records whose sms_id
     * we stored when the message was sent.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $smsId = trim((string) $request->query('sms_id', ''));
        $status = strtoupper(trim((string) $request->query('status', '')));

        if ($smsId === '' || $status === '') {
            return response()->json(['received' => false], 422);
        }

        $otp = OtpVerification::where('sms_message_id', $smsId)->first();

        if ($otp) {
            $otp->update([
                'sms_status' => $status,
                'sms_delivered_at' => $status === 'DELIVERED' ? now() : null,
            ]);
        }

        Log::info('Arkesel delivery report', [
            'sms_id' => $smsId,
            'status' => $status,
            'matched' => (bool) $otp,
        ]);

        return response()->json(['received' => true]);
    }
}
