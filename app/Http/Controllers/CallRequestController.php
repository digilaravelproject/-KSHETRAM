<?php

namespace App\Http\Controllers;

use App\Models\CallRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CallRequestController extends Controller
{
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $fields = (array) $request->input('form_fields', []);
        $name = $fields['name'] ?? $fields['enq_name'] ?? $fields['pay_name'] ?? null;
        $mobile = $fields['mobile'] ?? $fields['enq_mobile'] ?? $fields['pay_mobile'] ?? null;

        validator(['name' => $name, 'mobile' => $mobile, 'email' => $fields['email'] ?? $fields['enq_email'] ?? $fields['pay_email'] ?? null], [
            'name' => ['required', 'string', 'max:255'],
            'mobile' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'],
        ])->validate();

        CallRequest::create([
            'name' => $name,
            'mobile' => $mobile,
            'email' => $fields['email'] ?? $fields['enq_email'] ?? $fields['pay_email'] ?? null,
            'interest' => $fields['interest'] ?? $fields['enq_package'] ?? $fields['pay_package'] ?? null,
            'preferred_time' => $fields['time'] ?? null,
            'message' => $fields['message'] ?? $fields['enq_message'] ?? null,
            'source' => $request->input('referer_title', 'Website'),
            'payload' => $fields,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Thank you. Your request has been received.']);
        }

        return back()->with('request_sent', true)->withFragment('request-a-call');
    }
}
