<section class="dashboard-progress mb-3 p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="dashboard-progress-title mb-0">Edit suggested service</h3>
        <a class="btn btn-light btn-sm" href="{{ route('admin.service-suggestions.index') }}">Back to suggestions</a>
    </div>
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ route('admin.service-suggestions.update', $suggestion) }}">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-12 col-md-6 form-group">
                <label>Service name</label>
                <input class="input-syndicate" value="{{ $suggestion->service_name }}" disabled>
            </div>
            <div class="col-12 col-md-6 form-group">
                <label>Submitted by</label>
                <input class="input-syndicate" value="{{ $suggestion->user?->email ?? 'Guest' }}" disabled>
            </div>
            @if ($suggestion->website_url)
                <div class="col-12 col-md-6 form-group">
                    <label>Website URL</label>
                    <input class="input-syndicate" value="{{ $suggestion->website_url }}" disabled>
                </div>
            @endif
            @if ($suggestion->category)
                <div class="col-12 col-md-6 form-group">
                    <label>Category</label>
                    <input class="input-syndicate" value="{{ $suggestion->category }}" disabled>
                </div>
            @endif
            @if ($suggestion->description)
                <div class="col-12 form-group">
                    <label>User details</label>
                    <textarea class="input-syndicate" rows="2" disabled>{{ $suggestion->description }}</textarea>
                </div>
            @endif
            <div class="col-12 col-md-6 form-group">
                <label for="status">Status</label>
                <select class="input-syndicate" id="status" name="status">
                    <option value="pending" @selected(old('status', $suggestion->status) === 'pending')>Pending</option>
                    <option value="approved" @selected(old('status', $suggestion->status) === 'approved')>Approved</option>
                    <option value="rejected" @selected(old('status', $suggestion->status) === 'rejected')>Rejected</option>
                </select>
            </div>
            <div class="col-12 form-group">
                <label for="admin_notes">Admin notes</label>
                <textarea class="input-syndicate" id="admin_notes" name="admin_notes" rows="3" placeholder="Internal notes...">{{ old('admin_notes', $suggestion->admin_notes) }}</textarea>
            </div>
        </div>
        <button type="submit" class="btn-syndicate bleu mx-auto my-2 d-block">Save suggestion</button>
    </form>
</section>
