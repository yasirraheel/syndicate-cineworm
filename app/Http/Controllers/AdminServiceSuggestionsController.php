<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RendersAdminShell;
use App\Models\ServiceSuggestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminServiceSuggestionsController extends Controller
{
    use RendersAdminShell;

    public function index(Request $request)
    {
        $status = $request->query('status', 'all');
        $statuses = [
            ServiceSuggestion::STATUS_PENDING,
            ServiceSuggestion::STATUS_APPROVED,
            ServiceSuggestion::STATUS_REJECTED,
        ];

        $query = ServiceSuggestion::with('user');

        if (in_array($status, $statuses, true)) {
            $query->where('status', $status);
        } else {
            $status = 'all';
        }

        $suggestions = $query->latest()->paginate(20)->withQueryString();

        $counts = ['all' => ServiceSuggestion::count()];
        foreach ($statuses as $value) {
            $counts[$value] = ServiceSuggestion::where('status', $value)->count();
        }

        return $this->adminShell(
            view('admin.service-suggestions.index', compact('suggestions', 'status', 'counts'))->render(),
            'Suggested Services',
            '/en/admin/service-suggestions',
        );
    }

    public function approve(Request $request, ServiceSuggestion $suggestion): RedirectResponse
    {
        $suggestion->update([
            'status' => ServiceSuggestion::STATUS_APPROVED,
            'admin_notes' => $request->input('admin_notes', $suggestion->admin_notes),
        ]);

        return back()->with('status', 'Suggestion "' . $suggestion->service_name . '" marked as approved.');
    }

    public function reject(Request $request, ServiceSuggestion $suggestion): RedirectResponse
    {
        $suggestion->update([
            'status' => ServiceSuggestion::STATUS_REJECTED,
            'admin_notes' => $request->input('admin_notes', $suggestion->admin_notes),
        ]);

        return back()->with('status', 'Suggestion "' . $suggestion->service_name . '" marked as rejected.');
    }

    public function edit(ServiceSuggestion $suggestion)
    {
        $suggestion->load('user');

        return $this->adminShell(
            view('admin.service-suggestions.edit', compact('suggestion'))->render(),
            'Edit suggested service',
            '/en/admin/service-suggestions',
        );
    }

    public function update(Request $request, ServiceSuggestion $suggestion): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $suggestion->update([
            'status' => $validated['status'],
            'admin_notes' => isset($validated['admin_notes']) ? trim($validated['admin_notes']) ?: null : null,
        ]);

        return redirect()
            ->route('admin.service-suggestions.index')
            ->with('status', 'Suggestion "' . $suggestion->service_name . '" updated.');
    }

    public function destroy(ServiceSuggestion $suggestion): RedirectResponse
    {
        $name = $suggestion->service_name;
        $suggestion->delete();

        return back()->with('status', 'Suggestion "' . $name . '" deleted.');
    }
}
