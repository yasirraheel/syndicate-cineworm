<section class="dashboard-progress mb-3 p-4">
    <div class="d-flex justify-content-between align-items-center">
        <h3 class="dashboard-progress-title mb-0">Suggested Services</h3>
        <a class="btn-syndicate bleu" style="width: auto;" href="{{ route('admin.brands.create') }}">Add brand</a>
    </div>
    <div class="d-flex align-items-center mt-3" style="gap: 8px; flex-wrap: wrap;">
        <a class="{{ $status === 'all' ? 'btn-syndicate bleu small' : 'btn-syndicate bleu outline small' }}" style="width: auto;" href="{{ route('admin.service-suggestions.index') }}">All ({{ $counts['all'] }})</a>
        <a class="{{ $status === 'pending' ? 'btn-syndicate bleu small' : 'btn-syndicate bleu outline small' }}" style="width: auto;" href="{{ route('admin.service-suggestions.index', ['status' => 'pending']) }}">Pending ({{ $counts['pending'] }})</a>
        <a class="{{ $status === 'approved' ? 'btn-syndicate bleu small' : 'btn-syndicate bleu outline small' }}" style="width: auto;" href="{{ route('admin.service-suggestions.index', ['status' => 'approved']) }}">Approved ({{ $counts['approved'] }})</a>
        <a class="{{ $status === 'rejected' ? 'btn-syndicate bleu small' : 'btn-syndicate bleu outline small' }}" style="width: auto;" href="{{ route('admin.service-suggestions.index', ['status' => 'rejected']) }}">Rejected ({{ $counts['rejected'] }})</a>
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
            <li class="row align-items-center">
                <div class="col-1 text-right">💡</div>
                <div class="col">
                    <strong>{{ $suggestion->service_name }}</strong>
                    <div class="text-muted text-sm">
                        {{ $suggestion->statusLabel() }}
                        @if ($suggestion->category) · {{ $suggestion->category }} @endif
                        · {{ $suggestion->user?->email ?? 'Guest' }}
                        · {{ $suggestion->created_at?->format('Y-m-d H:i') }}
                        @if ($suggestion->website_url)
                            · <a href="{{ Str::startsWith($suggestion->website_url, ['http://', 'https://']) ? $suggestion->website_url : 'https://' . $suggestion->website_url }}" target="_blank" rel="noopener noreferrer">{{ $suggestion->website_url }}</a>
                        @endif
                    </div>
                    @if ($suggestion->description)
                        <div class="text-muted text-sm">{{ $suggestion->description }}</div>
                    @endif
                    @if ($suggestion->admin_notes)
                        <div class="text-muted text-sm">Note: {{ $suggestion->admin_notes }}</div>
                    @endif
                </div>
                <div class="col-12 col-md-5 offset-1 offset-md-0 text-md-right">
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
                        @include('admin.partials.row-actions', [
                            'editUrl' => route('admin.service-suggestions.edit', $suggestion),
                            'deleteUrl' => route('admin.service-suggestions.destroy', $suggestion),
                            'deleteConfirm' => 'Delete this suggestion permanently?',
                        ])
                    </div>
                </div>
            </li>
        @empty
            <li class="text-muted">No service suggestions yet.</li>
        @endforelse
    </ul>
    <div class="mt-3">{{ $suggestions->links() }}</div>
</section>
