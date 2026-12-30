@if(($isAgencyAccount ?? false) === true)
@php
    $usedSlots = (int) ($agencySlots['used'] ?? 0);
    $totalSlots = (int) ($agencySlots['total'] ?? 0);
    $activeHubName = trim((string) (($agencySidebar['active_user']->name ?? '') ?: ($agencySidebar['active_user']->littlelink_name ?? '')));
@endphp
<li class="wv-rail-heading">{{ __('Your hubs') }}</li>
<li class="wv-rail-hub">
    <span class="wv-rail-hub-line">{{ __('Active:') }} <strong>{{ $activeHubName !== '' ? $activeHubName : '–' }}</strong></span>
    <span class="wv-rail-hub-line">{{ __('Slots (incl. owner):') }} {{ $usedSlots }}/{{ $totalSlots }}</span>
    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#agency-hub-switch-modal">{{ __('Switch hub') }}</button>
</li>

@push('sidebar-scripts')
<div
    class="modal fade"
    id="agency-hub-switch-modal"
    tabindex="-1"
    aria-labelledby="agency-hub-switch-modal-title"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="agency-hub-switch-modal-title">{{ __('Switch hub') }}</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
            </div>
            <div class="modal-body">
                <input
                    type="search"
                    class="form-control mb-3"
                    id="agency-hub-modal-search"
                    placeholder="{{ __('Search hub …') }}"
                    autocomplete="off"
                    aria-label="{{ __('Search hub …') }}"
                >
                <div class="wv-hub-list" id="agency-hub-modal-results" role="listbox">
                    <p class="mb-0 py-3">{{ __('Loading hubs …') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('agency.hubs.switch') }}" class="d-none" id="agency-hub-modal-switch-form">
    @csrf
    <input type="hidden" name="managed_user_id" id="agency-hub-modal-switch-id">
    <input type="hidden" name="redirect_to" value="{{ url()->full() }}">
</form>

<script>
(function () {
    const modal = document.getElementById('agency-hub-switch-modal');
    const input = document.getElementById('agency-hub-modal-search');
    const results = document.getElementById('agency-hub-modal-results');
    const switchForm = document.getElementById('agency-hub-modal-switch-form');
    const switchInput = document.getElementById('agency-hub-modal-switch-id');
    if (!modal || !input || !results || !switchForm || !switchInput) return;

    const endpoint = @json(route('agency.hubs.search'));
    const labels = {
        loading: @json(__('Loading hubs …')),
        empty: @json(__('No matches')),
        error: @json(__('The hubs could not be loaded.')),
        active: @json(__('Active')),
        owner: @json(__('Owner'))
    };
    let abortController = null;
    let debounceTimer = null;

    const escapeHtml = function (value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[char];
        });
    };

    const renderMessage = function (message) {
        results.innerHTML = '<p class="mb-0 py-3">' + escapeHtml(message) + '</p>';
    };

    const renderResults = function (items) {
        if (!Array.isArray(items) || items.length === 0) {
            renderMessage(labels.empty);
            return;
        }

        results.innerHTML = items.map(function (item) {
            const badges = [
                item.is_owner ? '<span class="badge bg-secondary">' + escapeHtml(labels.owner) + '</span>' : '',
                item.is_active ? '<span class="badge bg-success">' + escapeHtml(labels.active) + '</span>' : ''
            ].filter(Boolean).join('');

            return '<button type="button" class="wv-hub-option" data-hub-id="' + escapeHtml(item.id) + '" role="option" aria-selected="' + (item.is_active ? 'true' : 'false') + '">' +
                '<span>' +
                    '<strong>' + escapeHtml(item.name || 'Hub') + '</strong>' +
                    '<small>' + escapeHtml(item.slug || '') + '</small>' +
                '</span>' +
                '<span class="d-flex gap-1">' + badges + '</span>' +
            '</button>';
        }).join('');
    };

    const loadResults = function () {
        const query = input.value.trim();
        if (abortController) {
            abortController.abort();
        }
        abortController = new AbortController();
        renderMessage(labels.loading);

        const url = new URL(endpoint, window.location.origin);
        if (query !== '') {
            url.searchParams.set('q', query);
        }

        fetch(url.toString(), {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            signal: abortController.signal
        })
            .then(function (response) {
                if (!response.ok) throw new Error('hub-search-failed');
                return response.json();
            })
            .then(function (payload) {
                renderResults(payload.results || []);
            })
            .catch(function (error) {
                if (error.name === 'AbortError') return;
                renderMessage(labels.error);
            });
    };

    input.addEventListener('input', function () {
        window.clearTimeout(debounceTimer);
        debounceTimer = window.setTimeout(loadResults, 220);
    });

    results.addEventListener('click', function (event) {
        const option = event.target.closest('[data-hub-id]');
        if (!option) return;
        switchInput.value = option.dataset.hubId || '';
        if (switchInput.value !== '') {
            switchForm.submit();
        }
    });

    modal.addEventListener('shown.bs.modal', function () {
        input.focus();
        input.select();
        loadResults();
    });
})();
</script>
@endpush
@endif
