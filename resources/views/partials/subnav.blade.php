@php
    $active = $active ?? 'form';
    $isCached = (bool) ($isCached ?? false);
@endphp

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 cfg-subnav-wrap">
    <nav class="la-subnav mb-0" aria-label="{{ trans('lavero-admin-config::config.config') }}">
        <a href="{{ route('config.index') }}" class="la-subnav__item {{ $active === 'form' ? 'is-active' : '' }}">
            <i class="icon-sliders-h"></i>{{ trans('lavero-admin-config::config.settings_form') }}
        </a>
        <a href="{{ route('config.builder') }}" class="la-subnav__item {{ $active === 'builder' ? 'is-active' : '' }}">
            <i class="icon-tools"></i>{{ trans('lavero-admin-config::config.form_builder') }}
        </a>
        <a href="{{ route('config.table') }}" class="la-subnav__item {{ $active === 'table' ? 'is-active' : '' }}">
            <i class="icon-table"></i>{{ trans('lavero-admin-config::config.all_keys') }}
        </a>
    </nav>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <span class="la-pill" id="cfg-cache-pill" title="{{ $isCached ? trans('lavero-admin-config::config.cache_active') : trans('lavero-admin-config::config.cache_empty') }}">
            <span class="la-dot {{ $isCached ? 'la-dot--success' : 'la-dot--compare' }}" id="cfg-cache-dot"></span>
            <span id="cfg-cache-label">{{ $isCached ? trans('lavero-admin-config::config.cache_active') : trans('lavero-admin-config::config.cache_empty') }}</span>
        </span>
        <button type="button" class="btn btn-sm btn-outline-secondary" id="cfg-btn-clear-cache">
            <i class="icon-sync me-1"></i>{{ trans('lavero-admin-config::config.clear_cache') }}
        </button>
        <button type="button" class="btn btn-sm btn-outline-secondary" id="cfg-btn-open-ie">
            <i class="icon-file-export me-1"></i>{{ trans('lavero-admin-config::config.import_export') }}
        </button>
    </div>
</div>

<script data-exec-on-popstate>
(function () {
    const clearBtn = document.getElementById('cfg-btn-clear-cache');
    if (clearBtn && !clearBtn.dataset.cfgBound) {
        clearBtn.dataset.cfgBound = '1';
        clearBtn.addEventListener('click', function () {
            const origHtml = clearBtn.innerHTML;
            clearBtn.disabled = true;
            fetch('{{ route("config.flush-cache") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.status) {
                        const dot = document.getElementById('cfg-cache-dot');
                        const lbl = document.getElementById('cfg-cache-label');
                        if (dot) {
                            dot.classList.remove('la-dot--compare');
                            dot.classList.add('la-dot--success');
                        }
                        if (lbl) {
                            lbl.textContent = '{{ trans("lavero-admin-config::config.cache_active") }}';
                        }
                        if (window.admin && admin.toastr) admin.toastr.success(res.message);
                    }
                })
                .catch(function () {
                    if (window.admin && admin.toastr) admin.toastr.error('{{ trans("lavero-admin-config::config.save_error") }}');
                })
                .finally(function () {
                    clearBtn.disabled = false;
                    clearBtn.innerHTML = origHtml;
                });
        });
    }
})();
</script>
