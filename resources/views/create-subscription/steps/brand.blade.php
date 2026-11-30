<div class="subscription-brand">
    <div class="row subscription-brand-header">
        <div class="col-12 col-xl-6">
            <p class="subscription-brand-title">Which subscription do you share?</p>
        </div>
        <div class="col-12 col-xl-12 order-xl-last">
            <p class="subscription-brand-subtitle mt-xl-2">Search from <b>over 300 brands</b>, or select one of the main brands.</p>
        </div>
        <div class="col-12 col-xl-6">
            <form method="GET" action="{{ route('user.create-subscription') }}" id="brand-search-form">
                <input type="hidden" name="step" value="brand">
                <div class="subscription-brand-search">
                    <img class="subscription-brand-search-icon" src="{{ asset('img/subscription/search.svg') }}" alt="search" loading="lazy">
                    <input type="search" name="search" value="{{ request('search') }}" class="subscription-brand-search-input" placeholder="Search for a subscription..." id="brand-search-input">
                </div>
            </form>
        </div>
    </div>

    @php($selectedBrandId = old('brand_id', $offer->brand_id))

    <form method="POST" action="{{ route('user.create-subscription.step') }}" id="brand-form">
        @csrf
        <input type="hidden" name="step" value="brand">
        <div class="row subscription-brand-items">
            @foreach ($brands as $brand)
                <div class="col-6 col-md-3">
                    <label class="subscription-brand-item{{ $selectedBrandId !== null && $selectedBrandId !== '' && (int) $selectedBrandId === (int) $brand->id ? ' selected' : '' }}">
                        <input type="radio" name="brand_id" value="{{ $brand->id }}" class="d-none"{{ $selectedBrandId !== null && $selectedBrandId !== '' && (int) $selectedBrandId === (int) $brand->id ? ' checked' : '' }}>
                        <div><div class="p2-bold">{{ $brand->name }}</div></div>
                    </label>
                </div>
            @endforeach
        </div>
        <div class="mt-4 row subscription-brand-items">
            <div class="col-12 col-md-6">
                <label class="subscription-brand-item custom{{ $selectedBrandId === null || $selectedBrandId === '' ? ' selected' : '' }}">
                    <input type="radio" name="brand_id" value="" class="d-none"{{ $selectedBrandId === null || $selectedBrandId === '' ? ' checked' : '' }}>
                    <div><div class="p2-bold">Custom</div><div class="p2-regular">Allows you to share any type of monthly fee privately: wifi, roommate fees...</div></div>
                </label>
            </div>
            <div class="col-12 col-md-6">
                <button type="button" id="open-suggest-service-btn" class="subscription-brand-item custom w-100 text-left" style="cursor: pointer;">
                    <div>
                        <div class="p2-bold">Suggest a service</div>
                        <div class="p2-regular">Can't find your subscription? Request a new service to be added.</div>
                    </div>
                </button>
            </div>
        </div>
    </form>
</div>

<div id="suggest-service-modal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); z-index: 1050; align-items: center; justify-content: center; padding: 16px;">
    <div style="background: #fff; border-radius: 14px; max-width: 480px; width: 100%; padding: 24px; box-shadow: 0 20px 50px rgba(0,0,0,0.25); position: relative;">
        <button type="button" id="close-suggest-service-btn" aria-label="Close" style="position: absolute; top: 14px; right: 14px; background: transparent; border: none; font-size: 22px; line-height: 1; cursor: pointer; color: #64748b;">&times;</button>
        <h3 style="margin: 0 0 6px; font-size: 20px; font-weight: 700; color: #0f172a;">Suggest a service</h3>
        <p style="margin: 0 0 16px; font-size: 13px; color: #64748b;">Tell us which subscription service you would like to share on Syndicate.</p>

        <div id="suggest-service-feedback" style="display: none; margin-bottom: 12px; padding: 10px 12px; border-radius: 8px; font-size: 13px;"></div>

        <form id="suggest-service-form">
            <div style="margin-bottom: 12px;">
                <label for="suggest-service-name" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px; color: #1e293b;">Service Name *</label>
                <input type="text" id="suggest-service-name" name="service_name" required maxlength="150" placeholder="e.g. ChatGPT Plus, Canva Pro, IPTV..." class="input-syndicate" style="width: 100%;">
            </div>
            <div style="margin-bottom: 12px;">
                <label for="suggest-service-url" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px; color: #1e293b;">Website URL (optional)</label>
                <input type="text" id="suggest-service-url" name="website_url" maxlength="255" placeholder="https://example.com" class="input-syndicate" style="width: 100%;">
            </div>
            <div style="margin-bottom: 12px;">
                <label for="suggest-service-category" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px; color: #1e293b;">Category (optional)</label>
                <select id="suggest-service-category" name="category" class="input-syndicate" style="width: 100%;">
                    <option value="">Select category...</option>
                    <option value="Streaming / Video">Streaming / Video</option>
                    <option value="Music">Music</option>
                    <option value="AI & Productivity">AI &amp; Productivity</option>
                    <option value="Software & Cloud">Software &amp; Cloud</option>
                    <option value="Gaming">Gaming</option>
                    <option value="VPN & Security">VPN &amp; Security</option>
                    <option value="News & Reading">News &amp; Reading</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div style="margin-bottom: 16px;">
                <label for="suggest-service-desc" style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px; color: #1e293b;">Details (optional)</label>
                <textarea id="suggest-service-desc" name="description" rows="3" maxlength="1000" placeholder="Any extra details (plan name, price, seats)..." class="input-syndicate" style="width: 100%; resize: vertical;"></textarea>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" id="cancel-suggest-service-btn" class="btn btn-light">Cancel</button>
                <button type="submit" id="submit-suggest-service-btn" class="btn-syndicate green" style="width: auto; padding: 10px 20px;">Submit Suggestion</button>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    var searchForm = document.getElementById('brand-search-form');
    var searchInput = document.getElementById('brand-search-input');
    var brandForm = document.getElementById('brand-form');

    if (searchForm && searchInput) {
        var searchTimer = null;
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function () {
                searchForm.submit();
            }, 300);
        });
    }

    if (brandForm) {
        brandForm.addEventListener('change', function (event) {
            if (event.target && event.target.name === 'brand_id') {
                brandForm.submit();
            }
        });
        // Clicking the already-selected tile fires no change event (the
        // Custom tile starts checked on a fresh draft), so advance here.
        // The guard skips the synthetic click on the radio itself, which
        // would otherwise double-submit with the change handler.
        brandForm.addEventListener('click', function (event) {
            var label = event.target.closest ? event.target.closest('label') : null;
            if (!label) return;
            var radio = label.querySelector('input[name="brand_id"]');
            if (radio && event.target !== radio && radio.checked) {
                brandForm.submit();
            }
        });
    }

    var modal = document.getElementById('suggest-service-modal');
    var openBtn = document.getElementById('open-suggest-service-btn');
    var closeBtn = document.getElementById('close-suggest-service-btn');
    var cancelBtn = document.getElementById('cancel-suggest-service-btn');
    var suggestForm = document.getElementById('suggest-service-form');
    var feedback = document.getElementById('suggest-service-feedback');
    var submitBtn = document.getElementById('submit-suggest-service-btn');

    function openModal() {
        if (!modal) return;
        modal.style.display = 'flex';
        if (feedback) feedback.style.display = 'none';
        var nameInput = document.getElementById('suggest-service-name');
        if (nameInput) nameInput.focus();
    }

    function closeModal() {
        if (!modal) return;
        modal.style.display = 'none';
    }

    if (openBtn) openBtn.addEventListener('click', openModal);
    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });
    }

    if (window.location.search.indexOf('suggest=1') !== -1) {
        openModal();
    }

    if (suggestForm) {
        suggestForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var csrfMeta = document.querySelector('meta[name="csrf-token"]');
            var csrf = csrfMeta ? csrfMeta.getAttribute('content') : '';
            var payload = {
                service_name: document.getElementById('suggest-service-name').value.trim(),
                website_url: document.getElementById('suggest-service-url').value.trim(),
                category: document.getElementById('suggest-service-category').value,
                description: document.getElementById('suggest-service-desc').value.trim()
            };
            if (!payload.service_name) return;

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Submitting...';
            }

            fetch('/en/suggest-service', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify(payload)
            })
            .then(function (res) { return res.json().then(function (d) { return { ok: res.ok, data: d }; }); })
            .then(function (result) {
                if (feedback) {
                    feedback.style.display = 'block';
                    if (result.ok && result.data.ok) {
                        feedback.style.background = '#dcfce7';
                        feedback.style.color = '#166534';
                        feedback.textContent = result.data.message || 'Suggestion submitted!';
                        suggestForm.reset();
                        setTimeout(closeModal, 1400);
                    } else {
                        feedback.style.background = '#fee2e2';
                        feedback.style.color = '#991b1b';
                        feedback.textContent = (result.data && result.data.message) ? result.data.message : 'Could not submit suggestion. Please try again.';
                    }
                }
            })
            .catch(function () {
                if (feedback) {
                    feedback.style.display = 'block';
                    feedback.style.background = '#fee2e2';
                    feedback.style.color = '#991b1b';
                    feedback.textContent = 'Network error. Please try again.';
                }
            })
            .finally(function () {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Submit Suggestion';
                }
            });
        });
    }
})();
</script>
