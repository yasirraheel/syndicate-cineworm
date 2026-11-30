<section class="dashboard-progress mb-3 p-4">
    <div class="d-flex justify-content-between align-items-center">
        <h3 class="dashboard-progress-title mb-0">Suggested Services</h3>
        <a class="btn-syndicate bleu" style="width: auto;" href="{{ route('admin.brands.create') }}">Add brand</a>
    </div>
    <div class="d-flex mt-3" style="gap: 8px; flex-wrap: wrap;">
        <a class="{{ $status === 'all' ? 'btn-syndicate bleu' : 'btn btn-light btn-sm' }}" style="width: auto;" href="{{ route('admin.service-suggestions.index') }}">All ({{ $counts['all'] }})</a>
        <a class="{{ $status === 'pending' ? 'btn-syndicate bleu' : 'btn btn-light btn-sm' }}" style="width: auto;" href="{{ route('admin.service-suggestions.index', ['status' => 'pending']) }}">Pending ({{ $counts['pending'] }})</a>
        <a class="{{ $status === 'approved' ? 'btn-syndicate bleu' : 'btn btn-light btn-sm' }}" style="width: auto;" href="{{ route('admin.service-suggestions.index', ['status' => 'approved']) }}">Approved ({{ $counts['approved'] }})</a>
        <a class="{{ $status === 'rejected' ? 'btn-syndicate bleu' : 'btn btn-light btn-sm' }}" style="width: auto;" href="{{ route('admin.service-suggestions.index', ['status' => 'rejected']) }}">Rejected ({{ $counts['rejected'] }})</a>
    </div>
    <div class="progress mt-3" style="height: 10px;">
        <div class="progress-bar bg-green" role="progressbar" style="width: 100%;" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
    </div>
    @if (session('status'))
        <div class="alert alert-success mt-3" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger mt-3" role="alert">{{ $errors->first() }}</div>
    @endif
    <ul class="dashboard-profile-steps mt-3">
        @forelse ($suggestions as $suggestion)
            <li class="row align-items-start py-3">
                <div class="col-12 col-md-7">
                    <div class="d-flex align-items-center" style="gap: 8px; flex-wrap: wrap;">
                        <strong>{{ $suggestion->service_name }}</strong>
                        <span class="badge {{ $suggestion->status === 'approved' ? 'bg-success text-white' : ($suggestion->status === 'rejected' ? 'bg-danger text-white' : 'bg-warning text-dark') }}" style="font-size: 11px; padding: 3px 8px; border-radius: 999px;">
                            {{ $suggestion->statusLabel() }}
                        </span>
                        @if ($suggestion->category)
                            <span class="badge bg-light text-dark" style="font-size: 11px; padding: 3px 8px; border-radius: 999px;">{{ $suggestion->category }}</span>
                        @endif
                    </div>
                    <div class="text-muted text-sm mt-1">
                        Submitted by: {{ $suggestion->user?->email ?? 'Guest' }} · {{ $suggestion->created_at?->format('Y-m-d H:i') }}
                        @if ($suggestion->website_url)
                            · <a href="{{ Str::startsWith($suggestion->website_url, ['http://', 'https://']) ? $suggestion->website_url : 'https://' . $suggestion->website_url }}" target="_blank" rel="noopener noreferrer">{{ $suggestion->website_url }}</a>
                        @endif
                    </div>
                    @if ($suggestion->description)
                        <div class="mt-1 text-sm" style="color: #334155;">{{ $suggestion->description }}</div>
                    @endif
                    <form method="POST" action="{{ route('admin.service-suggestions.update', $suggestion) }}" class="mt-2 d-flex align-items-center" style="gap: 8px; flex-wrap: wrap;">
                        @csrf
                        @method('PUT')
                        <select name="status" class="form-control form-control-sm" style="width: auto; max-width: 130px;">
                            <option value="pending" {{ $suggestion->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ $suggestion->status === 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ $suggestion->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                        <input type="text" name="admin_notes" value="{{ $suggestion->admin_notes }}" placeholder="Admin notes..." class="form-control form-control-sm" style="max-width: 240px;">
                        <button type="submit" class="btn btn-light btn-sm">Save</button>
                    </form>
                </div>
                <div class="col-12 col-md-5 text-md-right mt-2 mt-md-0">
                    <div class="d-flex align-items-center justify-content-md-end" style="gap: 8px; flex-wrap: wrap;">
                        @if ($suggestion->status !== 'approved')
                            <form class="d-inline m-0" method="POST" action="{{ route('admin.service-suggestions.approve', $suggestion) }}">
                                @csrf
                                <button type="submit" class="btn btn-light btn-sm">Approve</button>
                            </form>
                        @endif
                        @if ($suggestion->status !== 'rejected')
                            <form class="d-inline m-0" method="POST" action="{{ route('admin.service-suggestions.reject', $suggestion) }}">
                                @csrf
                                <button type="submit" class="btn-syndicate red outline small">Reject</button>
                            </form>
                        @endif
                        <form class="d-inline m-0" method="POST" action="{{ route('admin.service-suggestions.destroy', $suggestion) }}" onsubmit="return confirm('Delete this suggestion permanently?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-syndicate red outline small">Delete</button>
                        </form>
                    </div>
                </div>
            </li>
        @empty
            <li class="text-muted py-3">No service suggestions yet.</li>
        @endforelse
    </ul>
    <div class="mt-3">{{ $suggestions->links() }}</div>
</section>
