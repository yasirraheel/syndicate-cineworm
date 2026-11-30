<?php

namespace App\Http\Controllers;

use App\Models\ServiceSuggestion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ServiceSuggestionController extends Controller
{
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'service_name' => ['required', 'string', 'max:150'],
            'website_url' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $suggestion = ServiceSuggestion::create([
            'user_id' => $request->user()?->id,
            'service_name' => trim($validated['service_name']),
            'website_url' => isset($validated['website_url']) ? trim($validated['website_url']) ?: null : null,
            'category' => isset($validated['category']) ? trim($validated['category']) ?: null : null,
            'description' => isset($validated['description']) ? trim($validated['description']) ?: null : null,
            'status' => ServiceSuggestion::STATUS_PENDING,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'message' => 'Thank you! Your service suggestion has been submitted for admin review.',
                'suggestion' => $suggestion,
            ]);
        }

        return back()->with('status', 'Thank you! Your service suggestion has been submitted for admin review.');
    }
}
