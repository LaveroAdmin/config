<style>
    .cfg-form-card > .card-body {
        padding: 1.25rem 1.5rem;
    }
    .cfg-form-card > .card-footer {
        padding: 0.9rem 1.5rem;
        margin-bottom: 0;
        background: var(--la-surface);
        border-top: 1px solid var(--la-border);
    }
    .cfg-search-wrap {
        position: relative;
        min-width: 260px;
        max-width: 420px;
        flex: 1 1 260px;
    }
    .cfg-search-wrap > .cfg-search-icon {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--la-text-muted);
        pointer-events: none;
        font-size: 0.85rem;
    }
    .cfg-search-wrap > input {
        padding-left: 32px;
        padding-right: 30px;
    }
    .cfg-search-clear {
        position: absolute;
        right: 6px;
        top: 50%;
        transform: translateY(-50%);
        border: 0;
        background: transparent;
        color: var(--la-text-muted);
        width: 22px;
        height: 22px;
        border-radius: var(--la-radius-sm);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .cfg-search-clear:hover {
        color: var(--la-text-strong);
        background: var(--la-surface-subtle);
    }
    .cfg-section-divider {
        padding-top: 0.65rem;
        padding-bottom: 0.4rem;
        border-bottom: 1px solid var(--la-border);
        margin-top: 0.35rem;
    }
    .cfg-section-divider:first-child {
        padding-top: 0;
        margin-top: 0;
    }
    .cfg-section-title {
        font-size: 0.92rem;
        font-weight: 700;
        color: var(--la-text-strong);
        margin: 0;
        letter-spacing: -0.01em;
    }
    .cfg-field-col {
        display: flex;
        flex-direction: column;
    }
    .cfg-field-box {
        padding: 0.85rem 0.95rem;
        border: 1px solid var(--la-border);
        border-radius: var(--la-radius-md);
        background: var(--la-surface);
        transition: border-color 0.14s ease, box-shadow 0.14s ease;
        height: 100%;
    }
    .cfg-field-box:focus-within {
        border-color: var(--la-primary-active);
        box-shadow: 0 0 0 3px var(--la-focus-ring);
    }
    .cfg-field-box.is-invalid {
        border-color: var(--la-danger);
    }
    .cfg-copy-key {
        cursor: pointer;
        font-size: 0.72rem;
        transition: border-color 0.14s ease, background-color 0.14s ease;
        max-width: 190px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        display: inline-block;
        vertical-align: middle;
    }
    .cfg-copy-key:hover {
        border-color: var(--la-border-strong);
        background: var(--la-surface-subtle);
    }
    .cfg-reset-default {
        border: 0;
        background: transparent;
        color: var(--la-text-muted);
        padding: 2px 5px;
        border-radius: var(--la-radius-sm);
        font-size: 0.76rem;
        line-height: 1;
        cursor: pointer;
    }
    .cfg-reset-default:hover {
        color: var(--la-text-strong);
        background: var(--la-surface-subtle);
    }
    .cfg-switch-box {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 0.45rem 0.75rem;
        border-radius: var(--la-radius-sm);
        background: var(--la-surface-subtle);
        border: 1px solid var(--la-border);
    }
    .cfg-tags-widget {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        min-height: 38px;
        padding: 5px 8px;
        border: 1px solid var(--la-border-strong);
        border-radius: var(--la-radius-sm);
        background: var(--la-surface);
        cursor: text;
    }
    .cfg-tags-widget:focus-within {
        border-color: var(--la-primary-active);
        box-shadow: 0 0 0 3px var(--la-focus-ring);
    }
    .cfg-tag-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 2px 8px;
        border-radius: var(--la-radius-sm);
        background: var(--la-surface-subtle);
        border: 1px solid var(--la-border);
        color: var(--la-text-strong);
        font-size: 0.78rem;
        font-weight: 500;
    }
    .cfg-tag-chip button {
        border: 0;
        background: transparent;
        color: var(--la-text-muted);
        padding: 0;
        line-height: 1;
        font-size: 0.9rem;
        cursor: pointer;
    }
    .cfg-tag-chip button:hover {
        color: var(--la-danger);
    }
    .cfg-tags-input-el {
        border: 0;
        outline: 0;
        background: transparent;
        color: var(--la-text);
        font-size: 0.875rem;
        min-width: 140px;
        flex: 1 1 140px;
        padding: 2px 0;
    }
    .cfg-image-preview-box {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        border-radius: var(--la-radius-sm);
        background: var(--la-surface-subtle);
        border: 1px solid var(--la-border);
        margin-bottom: 8px;
    }
    .cfg-image-preview-box img {
        max-height: 64px;
        max-width: 140px;
        object-fit: contain;
        border-radius: var(--la-radius-sm);
        border: 1px solid var(--la-border);
        background: var(--la-surface);
        padding: 2px;
    }
    .cfg-tabs-header {
        padding: 0.65rem 1rem 0;
        border-bottom: 1px solid var(--la-border);
        background: transparent;
    }
    .cfg-tabs-bar {
        display: flex;
        align-items: flex-end;
        gap: 6px;
        position: relative;
        min-width: 0;
    }
    .cfg-tabs-viewport {
        position: relative;
        flex: 1 1 auto;
        min-width: 0;
        display: flex;
        align-items: flex-end;
    }
    .cfg-tabs-viewport::before,
    .cfg-tabs-viewport::after {
        content: "";
        position: absolute;
        top: 0;
        bottom: 0;
        width: 28px;
        pointer-events: none;
        z-index: 2;
        opacity: 0;
        transition: opacity 0.15s ease;
    }
    .cfg-tabs-viewport::before {
        left: 0;
        background: linear-gradient(to right, var(--la-surface), transparent);
    }
    .cfg-tabs-viewport::after {
        right: 0;
        background: linear-gradient(to left, var(--la-surface), transparent);
    }
    .cfg-tabs-viewport.has-left-fade::before,
    .cfg-tabs-viewport.has-right-fade::after {
        opacity: 1;
    }
    .cfg-tabs-scroll {
        overflow-x: auto;
        overflow-y: hidden;
        scrollbar-width: none;
        -ms-overflow-style: none;
        flex: 1 1 auto;
        min-width: 0;
        margin-bottom: -1px;
        scroll-behavior: smooth;
    }
    .cfg-tabs-scroll::-webkit-scrollbar {
        display: none;
    }
    .cfg-tabs-scroll > .nav-tabs {
        border-bottom: 0;
        margin: 0;
        padding-bottom: 0;
        flex-wrap: nowrap;
    }
    .cfg-tabs-scroll > .nav-tabs .nav-link {
        margin-bottom: 0;
    }
    .cfg-tab-scroll-btn {
        width: 28px;
        height: 28px;
        padding: 0;
        margin-bottom: 6px;
        flex-shrink: 0;
        border-radius: var(--la-radius-sm);
        border: 1px solid var(--la-border);
        background: var(--la-surface-elevated);
        color: var(--la-text-secondary);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        cursor: pointer;
        transition: background-color 0.14s ease, border-color 0.14s ease, color 0.14s ease;
    }
    .cfg-tab-scroll-btn:hover {
        background: var(--la-surface-subtle);
        border-color: var(--la-border-strong);
        color: var(--la-text-strong);
    }
    .cfg-tabs-jump {
        margin-bottom: 6px;
        flex-shrink: 0;
    }
    .cfg-tabs-jump-menu {
        max-height: 320px;
        overflow-y: auto;
        min-width: 230px;
    }
    .cfg-tab-err-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--la-danger);
        display: inline-block;
    }
    .cfg-search-tab-badge {
        display: none;
    }
    .cfg-is-searching .cfg-search-tab-badge {
        display: inline-flex;
    }
    .cfg-is-searching .tab-content > .tab-pane {
        display: block !important;
        opacity: 1 !important;
    }
    .cfg-is-searching .tab-content > .tab-pane + .tab-pane {
        margin-top: 1rem;
    }
    .cfg-is-searching .cfg-section-divider {
        display: none;
    }
    @media (max-width: 767.98px) {
        .cfg-form-card > .card-body,
        .cfg-form-card > .card-footer {
            padding: 1rem;
        }
        .cfg-search-wrap {
            min-width: 100%;
            max-width: 100%;
        }
        .cfg-copy-key {
            max-width: 140px;
        }
    }
</style>

@include('lavero-admin-config::partials.subnav', ['active' => 'form', 'isCached' => $isCached ?? false])
@include('lavero-admin-config::partials.import-export-modal')

@php
    $totalValueFields = $fields->reject(fn ($f) => $f->isStructural())->count();
    $errorKeys = $errors->keys();
    $tabsWithErrors = [];
    foreach ($tabs as $tName => $tFields) {
        foreach ($tFields as $tf) {
            if (in_array("fields.{$tf->id}", $errorKeys, true)) {
                $tabsWithErrors[$tName] = true;
                break;
            }
        }
    }
@endphp

@if($fields->isEmpty())
    <div class="card">
        <div class="card-body">
            <div class="la-empty">
                <div class="la-empty__icon"><i class="icon-sliders-h"></i></div>
                <div class="la-empty__title">{{ trans('lavero-admin-config::config.empty_title') }}</div>
                <div class="la-empty__desc">{{ trans('lavero-admin-config::config.empty_desc') }}</div>
                <div class="d-flex flex-wrap justify-content-center gap-2 mt-2">
                    <a href="{{ route('config.builder') }}" class="btn btn-primary btn-sm px-3">
                        <i class="icon-tools me-1"></i>{{ trans('lavero-admin-config::config.open_builder') }}
                    </a>
                </div>
                @if(!empty($presets))
                    <div class="mt-4 pt-3 border-top w-100" style="max-width: 680px; border-color: var(--la-border) !important;">
                        <div class="small fw-semibold mb-2" style="color: var(--la-text-muted);">{{ trans('lavero-admin-config::config.quick_start_presets') }}</div>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            @foreach(array_slice($presets, 0, 3, true) as $presetKey => $preset)
                                <button type="button" class="btn btn-sm btn-outline-secondary cfg-empty-preset-btn" data-preset="{{ $presetKey }}">
                                    <i class="{{ $preset['icon'] }} me-1"></i>{{ $preset['title'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script data-exec-on-popstate>
    (function () {
        document.querySelectorAll('.cfg-empty-preset-btn').forEach(function (btn) {
            if (btn.dataset.cfgBound) return;
            btn.dataset.cfgBound = '1';
            btn.addEventListener('click', function () {
                btn.disabled = true;
                fetch('{{ route("config.builder.apply-preset") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ preset: btn.dataset.preset })
                })
                    .then(function (r) { return r.json(); })
                    .then(function (res) {
                        if (res.status) {
                            if (window.admin && admin.toastr) admin.toastr.success(res.message);
                            setTimeout(function () { window.location.reload(); }, 250);
                        } else {
                            btn.disabled = false;
                        }
                    })
                    .catch(function () { btn.disabled = false; });
            });
        });
    })();
    </script>
@else
    <div id="cfg-settings-root">
        <div class="la-toolbar">
            <div class="la-toolbar-group flex-grow-1">
                <div class="cfg-search-wrap">
                    <i class="icon-search cfg-search-icon"></i>
                    <input type="search" id="cfg-search-input" class="form-control form-control-sm" placeholder="{{ trans('lavero-admin-config::config.search_placeholder') }}" autocomplete="off">
                    <button type="button" id="cfg-search-clear" class="cfg-search-clear d-none" aria-label="{{ trans('lavero-admin-config::config.clear_search') }}">
                        <i class="icon-times"></i>
                    </button>
                </div>
                <span class="la-badge la-badge--neutral la-tabular d-none" id="cfg-search-count"></span>
            </div>
            <div class="la-toolbar-group">
                <span class="la-pill d-none" id="cfg-dirty-pill">
                    <span class="la-dot la-dot--warning"></span>{{ trans('lavero-admin-config::config.unsaved_changes') }}
                </span>
                <a href="{{ route('config.builder') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="icon-tools me-1"></i>{{ trans('lavero-admin-config::config.form_builder') }}
                </a>
            </div>
        </div>

        @if($errors->any())
            <div class="alert alert-danger mb-3" role="alert">
                <div class="fw-semibold mb-1"><i class="icon-exclamation-triangle me-1"></i>{{ trans('lavero-admin-config::config.validation_errors') }}</div>
                <ul class="mb-0 ps-3 small">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('config.save-form') }}" method="POST" enctype="multipart/form-data" id="cfg-settings-form">
            @csrf
            <input type="hidden" name="_active_tab" id="cfg-active-tab-input" value="{{ $activeTab }}">

            <div class="card cfg-form-card">
                @if($tabs->count() > 1)
                    <div class="cfg-tabs-header" id="cfg-tabs-header">
                        <div class="cfg-tabs-bar">
                            <button type="button" class="cfg-tab-scroll-btn d-none" id="cfg-tabs-scroll-left" aria-label="{{ trans('lavero-admin-config::config.scroll_left') }}" title="{{ trans('lavero-admin-config::config.scroll_left') }}">
                                <i class="icon-chevron-left"></i>
                            </button>
                            <div class="cfg-tabs-viewport" id="cfg-tabs-viewport">
                                <div class="cfg-tabs-scroll" id="cfg-tabs-scroll">
                                    <ul class="nav nav-tabs flex-nowrap" id="configSettingsTabs" role="tablist">
                                        @foreach($tabs as $tabName => $tabFields)
                                            @php
                                                $tabSlug = 'cfg-tab-' . $loop->index;
                                                $isActiveTab = ((string) $tabName === (string) $activeTab);
                                                $fieldCount = $tabFields->reject(fn ($f) => $f->isStructural())->count();
                                            @endphp
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link {{ $isActiveTab ? 'active' : '' }}" id="{{ $tabSlug }}-btn" data-bs-toggle="tab" data-bs-target="#{{ $tabSlug }}" data-tab-name="{{ $tabName }}" type="button" role="tab" aria-selected="{{ $isActiveTab ? 'true' : 'false' }}">
                                                    <span>{{ $tabName }}</span>
                                                    <span class="la-badge la-badge--neutral la-tabular">{{ $fieldCount }}</span>
                                                    @if(!empty($tabsWithErrors[$tabName]))
                                                        <span class="cfg-tab-err-dot" aria-hidden="true"></span>
                                                    @endif
                                                </button>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <button type="button" class="cfg-tab-scroll-btn d-none" id="cfg-tabs-scroll-right" aria-label="{{ trans('lavero-admin-config::config.scroll_right') }}" title="{{ trans('lavero-admin-config::config.scroll_right') }}">
                                <i class="icon-chevron-right"></i>
                            </button>
                            @if($tabs->count() > 5)
                                <div class="dropdown cfg-tabs-jump">
                                    <button class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 28px; padding: 0;" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="{{ trans('lavero-admin-config::config.all_tabs') }}" title="{{ trans('lavero-admin-config::config.all_tabs') }}">
                                        <i class="icon-list-ul"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end cfg-tabs-jump-menu">
                                        @foreach($tabs as $tabName => $tabFields)
                                            @php
                                                $tabSlug = 'cfg-tab-' . $loop->index;
                                                $isActiveTab = ((string) $tabName === (string) $activeTab);
                                                $fieldCount = $tabFields->reject(fn ($f) => $f->isStructural())->count();
                                            @endphp
                                            <li>
                                                <button type="button" class="dropdown-item d-flex align-items-center justify-content-between gap-3 cfg-tab-jump-item {{ $isActiveTab ? 'active' : '' }}" data-target-btn="{{ $tabSlug }}-btn">
                                                    <span class="d-inline-flex align-items-center gap-2 text-truncate">
                                                        @if(!empty($tabsWithErrors[$tabName]))
                                                            <span class="cfg-tab-err-dot" aria-hidden="true"></span>
                                                        @endif
                                                        <span>{{ $tabName }}</span>
                                                    </span>
                                                    <span class="la-badge la-badge--neutral la-tabular">{{ $fieldCount }}</span>
                                                </button>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="card-body">
                    <div class="la-empty d-none" id="cfg-search-empty">
                        <div class="la-empty__icon"><i class="icon-search"></i></div>
                        <div class="la-empty__title">{{ trans('lavero-admin-config::config.search_empty') }}</div>
                        <button type="button" class="btn btn-sm btn-outline-secondary mt-1" id="cfg-search-empty-clear">
                            {{ trans('lavero-admin-config::config.clear_search') }}
                        </button>
                    </div>

                    <div class="tab-content" id="cfg-tab-content">
                        @foreach($tabs as $tabName => $tabFields)
                            @php
                                $tabSlug = 'cfg-tab-' . $loop->index;
                                $isActiveTab = ($tabs->count() === 1) || ((string) $tabName === (string) $activeTab);
                            @endphp
                            <div class="tab-pane fade {{ $isActiveTab ? 'show active' : '' }}" id="{{ $tabSlug }}" role="tabpanel" data-tab-name="{{ $tabName }}">
                                <div class="row g-3 cfg-form-grid">
                                    @foreach($tabFields as $field)
                                        @php
                                            $opts = is_array($field->options) ? $field->options : [];
                                            $type = $field->type ?: 'text';
                                            $label = $field->label ?: $field->name;
                                            $placeholder = (string) ($opts['placeholder'] ?? '');
                                            $required = !empty($opts['required']);
                                            $defaultVal = (string) ($opts['default'] ?? '');
                                            $prefix = (string) ($opts['prefix'] ?? '');
                                            $suffix = (string) ($opts['suffix'] ?? '');
                                            $width = $field->getWidth();
                                            $colClass = $width === 4 ? 'col-12 col-md-4' : ($width === 6 ? 'col-12 col-md-6' : 'col-12');
                                            $fieldName = "fields[{$field->id}]";
                                            $inputId = "cfg_field_{$field->id}";
                                            $hasErr = $errors->has("fields.{$field->id}");
                                            $oldKey = "fields.{$field->id}";
                                            $currentVal = old($oldKey, $field->value);
                                            $searchHaystack = mb_strtolower(implode(' ', [$label, $field->name, (string) $field->description, (string) $tabName]));
                                        @endphp

                                        @if($type === 'section')
                                            <div class="col-12 cfg-section-divider">
                                                <h6 class="cfg-section-title">{{ $label }}</h6>
                                                @if(!empty($field->description))
                                                    <div class="small mt-1" style="color: var(--la-text-muted);">{{ $field->description }}</div>
                                                @endif
                                            </div>
                                            @continue
                                        @endif

                                        <div class="{{ $colClass }} cfg-field-col" data-search="{{ $searchHaystack }}" data-tab="{{ $tabName }}">
                                            <div class="cfg-field-box {{ $hasErr ? 'is-invalid' : '' }}">
                                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                                    <div class="d-flex flex-wrap align-items-center gap-2 min-w-0">
                                                        <label for="{{ $inputId }}" class="form-label fw-semibold mb-0 {{ $required ? 'asterisk' : '' }}" style="color: var(--la-text-strong);">
                                                            {{ $label }}
                                                        </label>
                                                        <span class="la-badge la-badge--neutral cfg-search-tab-badge">{{ $tabName }}</span>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                                        @if($defaultVal !== '' && !in_array($type, ['password', 'image', 'file'], true))
                                                            <button type="button" class="cfg-reset-default" data-target-id="{{ $inputId }}" data-type="{{ $type }}" data-default="{{ $defaultVal }}" title="{{ trans('lavero-admin-config::config.reset_default') }}">
                                                                <i class="icon-undo"></i>
                                                            </button>
                                                        @endif
                                                        <code class="la-code cfg-copy-key" role="button" title="config('{{ $field->name }}')" data-key="config('{{ $field->name }}')">{{ $field->name }}</code>
                                                    </div>
                                                </div>

                                                @if($type === 'switch')
                                                    @php
                                                        $isOn = filter_var($currentVal, FILTER_VALIDATE_BOOLEAN);
                                                        $onLabel = (string) ($opts['on_label'] ?? '') !== '' ? $opts['on_label'] : trans('lavero-admin-config::config.on_default');
                                                        $offLabel = (string) ($opts['off_label'] ?? '') !== '' ? $opts['off_label'] : trans('lavero-admin-config::config.off_default');
                                                    @endphp
                                                    <div class="cfg-switch-box">
                                                        <div class="form-check form-switch mb-0">
                                                            <input class="form-check-input cfg-switch-input" type="checkbox" name="{{ $fieldName }}" value="1" id="{{ $inputId }}"
                                                                data-on-label="{{ $onLabel }}" data-off-label="{{ $offLabel }}" {{ $isOn ? 'checked' : '' }}>
                                                        </div>
                                                        <span class="small fw-medium cfg-switch-state" data-for="{{ $inputId }}" style="color: var(--la-text-secondary);">{{ $isOn ? $onLabel : $offLabel }}</span>
                                                    </div>
                                                @elseif($type === 'range')
                                                    @php
                                                        $rMin = ($opts['min'] ?? '') !== '' && ($opts['min'] ?? null) !== null ? $opts['min'] : 0;
                                                        $rMax = ($opts['max'] ?? '') !== '' && ($opts['max'] ?? null) !== null ? $opts['max'] : 100;
                                                        $rStep = ($opts['step'] ?? '') !== '' && ($opts['step'] ?? null) !== null ? $opts['step'] : 1;
                                                        $rVal = ($currentVal !== null && $currentVal !== '') ? $currentVal : $rMin;
                                                    @endphp
                                                    <div class="d-flex align-items-center gap-3">
                                                        <input type="range" class="form-range flex-grow-1 cfg-range-input" name="{{ $fieldName }}" id="{{ $inputId }}"
                                                            min="{{ $rMin }}" max="{{ $rMax }}" step="{{ $rStep }}" value="{{ $rVal }}" data-suffix="{{ $suffix }}">
                                                        <span class="la-badge la-badge--neutral la-tabular cfg-range-output" data-for="{{ $inputId }}">{{ $rVal }}{{ $suffix ? ' ' . $suffix : '' }}</span>
                                                    </div>
                                                @elseif($type === 'textarea')
                                                    <textarea name="{{ $fieldName }}" id="{{ $inputId }}" rows="{{ (int) ($opts['rows'] ?? 4) }}" class="form-control {{ $hasErr ? 'is-invalid' : '' }}" placeholder="{{ $placeholder }}" {{ $required ? 'required' : '' }}>{{ is_array($currentVal) ? '' : $currentVal }}</textarea>
                                                @elseif($type === 'json')
                                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                                        <span class="la-pill cfg-json-status" data-for="{{ $inputId }}">
                                                            <span class="la-dot la-dot--compare"></span>
                                                            <span class="cfg-json-status-text">JSON</span>
                                                        </span>
                                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 cfg-format-json" data-for="{{ $inputId }}" style="font-size: 0.75rem;">
                                                            <i class="icon-code me-1"></i>{{ trans('lavero-admin-config::config.format_json') }}
                                                        </button>
                                                    </div>
                                                    <textarea name="{{ $fieldName }}" id="{{ $inputId }}" rows="{{ (int) ($opts['rows'] ?? 5) }}" class="form-control font-monospace small cfg-json-input {{ $hasErr ? 'is-invalid' : '' }}" placeholder="{{ $placeholder ?: '{}' }}" spellcheck="false" {{ $required ? 'required' : '' }}>{{ is_array($currentVal) ? json_encode($currentVal, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : $currentVal }}</textarea>
                                                @elseif($type === 'code')
                                                    @php
                                                        $codeStr = is_array($currentVal) ? '' : (string) $currentVal;
                                                        $lineCount = max(1, substr_count($codeStr, "\n") + 1);
                                                    @endphp
                                                    <textarea name="{{ $fieldName }}" id="{{ $inputId }}" rows="{{ (int) ($opts['rows'] ?? 6) }}" class="form-control font-monospace small cfg-code-input {{ $hasErr ? 'is-invalid' : '' }}" placeholder="{{ $placeholder }}" spellcheck="false" {{ $required ? 'required' : '' }}>{{ $codeStr }}</textarea>
                                                    <div class="text-end mt-1 small la-tabular cfg-code-lines" data-for="{{ $inputId }}" style="color: var(--la-text-muted);">{{ trans('lavero-admin-config::config.lines_count', ['count' => $lineCount]) }}</div>
                                                @elseif($type === 'select')
                                                    @php $choices = $field->getParsedChoices(); @endphp
                                                    <select name="{{ $fieldName }}" id="{{ $inputId }}" class="form-select {{ $hasErr ? 'is-invalid' : '' }}" {{ $required ? 'required' : '' }}>
                                                        @if(!$required && $placeholder !== '')
                                                            <option value="">{{ $placeholder }}</option>
                                                        @elseif(!$required && !array_key_exists('', $choices))
                                                            <option value="">{{ trans('lavero-admin-config::config.select_placeholder') }}</option>
                                                        @endif
                                                        @foreach($choices as $optVal => $optLabel)
                                                            <option value="{{ $optVal }}" {{ (string) $currentVal === (string) $optVal ? 'selected' : '' }}>{{ $optLabel }}</option>
                                                        @endforeach
                                                    </select>
                                                @elseif($type === 'radio')
                                                    @php $choices = $field->getParsedChoices(); @endphp
                                                    <div class="d-flex flex-wrap gap-3 pt-1">
                                                        @foreach($choices as $optVal => $optLabel)
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio" name="{{ $fieldName }}" id="{{ $inputId }}_{{ $loop->index }}" value="{{ $optVal }}" {{ (string) $currentVal === (string) $optVal ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="{{ $inputId }}_{{ $loop->index }}">{{ $optLabel }}</label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @elseif($type === 'checkbox')
                                                    @php
                                                        $choices = $field->getParsedChoices();
                                                        $selected = old($oldKey);
                                                        if ($selected === null) {
                                                            $selected = $field->getTypedValue();
                                                        }
                                                        if (!is_array($selected)) { $selected = []; }
                                                    @endphp
                                                    <div class="d-flex flex-wrap gap-3 pt-1">
                                                        @foreach($choices as $optVal => $optLabel)
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" name="{{ $fieldName }}[]" id="{{ $inputId }}_{{ $loop->index }}" value="{{ $optVal }}" {{ in_array((string) $optVal, array_map('strval', $selected), true) ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="{{ $inputId }}_{{ $loop->index }}">{{ $optLabel }}</label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @elseif($type === 'tags')
                                                    @php
                                                        $tagList = old($oldKey);
                                                        if (is_string($tagList)) {
                                                            $dec = json_decode($tagList, true);
                                                            $tagList = is_array($dec) ? $dec : array_filter(array_map('trim', explode(',', $tagList)));
                                                        } elseif (!is_array($tagList)) {
                                                            $tagList = $field->getTypedValue();
                                                        }
                                                        if (!is_array($tagList)) { $tagList = []; }
                                                        $tagsJson = json_encode(array_values($tagList), JSON_UNESCAPED_UNICODE);
                                                    @endphp
                                                    <div class="cfg-tags-widget" data-input-id="{{ $inputId }}">
                                                        <div class="cfg-tags-chips d-inline-flex flex-wrap gap-1"></div>
                                                        <input type="text" class="cfg-tags-input-el" placeholder="{{ $placeholder ?: trans('lavero-admin-config::config.tags_placeholder') }}">
                                                        <input type="hidden" name="{{ $fieldName }}" id="{{ $inputId }}" value="{{ $tagsJson }}" class="cfg-tags-hidden">
                                                    </div>
                                                    <div class="form-text">{{ trans('lavero-admin-config::config.tags_hint') }}</div>
                                                @elseif($type === 'color')
                                                    @php $colorVal = (is_string($currentVal) && $currentVal !== '') ? $currentVal : '#bef264'; @endphp
                                                    <div class="d-flex align-items-center gap-2">
                                                        <input type="color" class="form-control form-control-color cfg-color-picker" data-for="{{ $inputId }}" value="{{ preg_match('/^#[0-9a-fA-F]{6}$/', $colorVal) ? $colorVal : '#bef264' }}">
                                                        <input type="text" name="{{ $fieldName }}" id="{{ $inputId }}" class="form-control font-monospace cfg-color-text" value="{{ $colorVal }}" style="max-width: 150px;" placeholder="#bef264">
                                                    </div>
                                                @elseif($type === 'password')
                                                    @php $hasSecret = (string) ($field->value ?? '') !== ''; @endphp
                                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                                        <span class="la-pill">
                                                            <span class="la-dot {{ $hasSecret ? 'la-dot--success' : 'la-dot--compare' }}"></span>
                                                            {{ $hasSecret ? trans('lavero-admin-config::config.password_set') : trans('lavero-admin-config::config.password_not_set') }}
                                                        </span>
                                                        @if($hasSecret)
                                                            <div class="form-check mb-0 ms-1">
                                                                <input class="form-check-input" type="checkbox" name="clear_fields[{{ $field->id }}]" value="1" id="clear_pw_{{ $field->id }}">
                                                                <label class="form-check-label small" for="clear_pw_{{ $field->id }}" style="color: var(--la-danger-soft-text);">{{ trans('lavero-admin-config::config.clear_password') }}</label>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="input-group">
                                                        <input type="password" name="{{ $fieldName }}" id="{{ $inputId }}" class="form-control {{ $hasErr ? 'is-invalid' : '' }}" value="" autocomplete="new-password" placeholder="{{ $placeholder ?: trans('lavero-admin-config::config.keep_password') }}">
                                                        <button type="button" class="btn btn-outline-secondary cfg-toggle-password" data-for="{{ $inputId }}" aria-label="Toggle visibility">
                                                            <i class="icon-eye"></i>
                                                        </button>
                                                    </div>
                                                @elseif($type === 'date')
                                                    <input type="date" name="{{ $fieldName }}" id="{{ $inputId }}" class="form-control {{ $hasErr ? 'is-invalid' : '' }}" value="{{ is_array($currentVal) ? '' : $currentVal }}" {{ $required ? 'required' : '' }}>
                                                @elseif($type === 'datetime')
                                                    <input type="datetime-local" name="{{ $fieldName }}" id="{{ $inputId }}" class="form-control {{ $hasErr ? 'is-invalid' : '' }}" value="{{ is_array($currentVal) ? '' : $currentVal }}" {{ $required ? 'required' : '' }}>
                                                @elseif($type === 'image' || $type === 'file')
                                                    @php
                                                        $acceptAttr = (string) ($opts['accept'] ?? ($type === 'image' ? 'image/*' : ''));
                                                        $disk = (string) config('admin.upload.disk', 'public');
                                                        $fileUrl = !empty($field->value) ? \Illuminate\Support\Facades\Storage::disk($disk)->url($field->value) : '';
                                                    @endphp
                                                    @if(!empty($field->value))
                                                        <div class="cfg-image-preview-box">
                                                            @if($type === 'image')
                                                                <a href="{{ $fileUrl }}" target="_blank" rel="noopener noreferrer" title="{{ trans('lavero-admin-config::config.open_image') }}">
                                                                    <img src="{{ $fileUrl }}" alt="">
                                                                </a>
                                                            @else
                                                                <a href="{{ $fileUrl }}" target="_blank" rel="noopener noreferrer" class="la-badge la-badge--neutral font-monospace text-decoration-none">
                                                                    <i class="icon-file me-1"></i>{{ basename((string) $field->value) }}
                                                                </a>
                                                            @endif
                                                            <div class="form-check mb-0">
                                                                <input class="form-check-input" type="checkbox" name="clear_fields[{{ $field->id }}]" value="1" id="clear_{{ $field->id }}">
                                                                <label class="form-check-label small" for="clear_{{ $field->id }}" style="color: var(--la-danger-soft-text);">{{ trans('lavero-admin-config::config.clear_file') }}</label>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    <img src="" alt="" class="rounded border mb-2 d-none cfg-live-img-preview" data-for="{{ $inputId }}" style="max-height: 64px; border-color: var(--la-border) !important;">
                                                    <input type="file" name="files[{{ $field->id }}]" id="{{ $inputId }}" class="form-control cfg-file-input" data-type="{{ $type }}" @if($acceptAttr !== '') accept="{{ $acceptAttr }}" @endif>
                                                @else
                                                    @php
                                                        $inputType = in_array($type, ['email', 'url', 'tel', 'number'], true) ? $type : 'text';
                                                        $hasAddon = ($prefix !== '' || $suffix !== '');
                                                    @endphp
                                                    @if($hasAddon)
                                                        <div class="input-group">
                                                            @if($prefix !== '')
                                                                <span class="input-group-text">{{ $prefix }}</span>
                                                            @endif
                                                            <input type="{{ $inputType }}" name="{{ $fieldName }}" id="{{ $inputId }}" class="form-control {{ $hasErr ? 'is-invalid' : '' }}" value="{{ is_array($currentVal) ? '' : $currentVal }}" placeholder="{{ $placeholder }}"
                                                                @if($type === 'number' && isset($opts['min']) && $opts['min'] !== '' && $opts['min'] !== null) min="{{ $opts['min'] }}" @endif
                                                                @if($type === 'number' && isset($opts['max']) && $opts['max'] !== '' && $opts['max'] !== null) max="{{ $opts['max'] }}" @endif
                                                                @if($type === 'number' && isset($opts['step']) && $opts['step'] !== '' && $opts['step'] !== null) step="{{ $opts['step'] }}" @endif
                                                                {{ $required ? 'required' : '' }}>
                                                            @if($suffix !== '')
                                                                <span class="input-group-text">{{ $suffix }}</span>
                                                            @endif
                                                        </div>
                                                    @else
                                                        <input type="{{ $inputType }}" name="{{ $fieldName }}" id="{{ $inputId }}" class="form-control {{ $hasErr ? 'is-invalid' : '' }}" value="{{ is_array($currentVal) ? '' : $currentVal }}" placeholder="{{ $placeholder }}"
                                                            @if($type === 'number' && isset($opts['min']) && $opts['min'] !== '' && $opts['min'] !== null) min="{{ $opts['min'] }}" @endif
                                                            @if($type === 'number' && isset($opts['max']) && $opts['max'] !== '' && $opts['max'] !== null) max="{{ $opts['max'] }}" @endif
                                                            @if($type === 'number' && isset($opts['step']) && $opts['step'] !== '' && $opts['step'] !== null) step="{{ $opts['step'] }}" @endif
                                                            {{ $required ? 'required' : '' }}>
                                                    @endif
                                                @endif

                                                @if($hasErr)
                                                    <div class="invalid-feedback d-block">{{ $errors->first("fields.{$field->id}") }}</div>
                                                @endif

                                                @if(!empty($field->description))
                                                    <div class="form-text">{{ $field->description }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="card-footer d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="small d-flex align-items-center gap-3" style="color: var(--la-text-muted);">
                        <span class="la-tabular">{{ trans('lavero-admin-config::config.settings_count', ['count' => $totalValueFields]) }}</span>
                        <span class="d-none d-sm-inline">{{ trans('lavero-admin-config::config.shortcut_save') }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-secondary btn-sm" id="cfg-btn-reset-form">
                            {{ trans('lavero-admin-config::config.reset_changes') }}
                        </button>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="icon-save me-1"></i>{{ trans('lavero-admin-config::config.save_settings') }}
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script data-exec-on-popstate>
    (function () {
        const root = document.getElementById('cfg-settings-root');
        if (!root || root.dataset.cfgInitialized === '1') return;
        root.dataset.cfgInitialized = '1';

        const form = document.getElementById('cfg-settings-form');
        const activeTabInput = document.getElementById('cfg-active-tab-input');
        const dirtyPill = document.getElementById('cfg-dirty-pill');
        const searchInput = document.getElementById('cfg-search-input');
        const searchClear = document.getElementById('cfg-search-clear');
        const searchCount = document.getElementById('cfg-search-count');
        const searchEmpty = document.getElementById('cfg-search-empty');
        const searchEmptyClear = document.getElementById('cfg-search-empty-clear');
        const tabsHeader = document.getElementById('cfg-tabs-header');

        const markDirty = function () {
            if (dirtyPill) dirtyPill.classList.remove('d-none');
        };
        const clearDirty = function () {
            if (dirtyPill) dirtyPill.classList.add('d-none');
        };

        // Track active tab selection & sleek scrollbar-free horizontal scroll
        const tabsScrollEl = document.getElementById('cfg-tabs-scroll');
        const tabsViewportEl = document.getElementById('cfg-tabs-viewport');
        const tabsLeftBtn = document.getElementById('cfg-tabs-scroll-left');
        const tabsRightBtn = document.getElementById('cfg-tabs-scroll-right');
        const jumpItems = Array.from(root.querySelectorAll('.cfg-tab-jump-item'));

        function updateTabScrollUI() {
            if (!tabsScrollEl) return;
            const maxScroll = Math.max(0, tabsScrollEl.scrollWidth - tabsScrollEl.clientWidth);
            const hasOverflow = maxScroll > 2;
            const atStart = tabsScrollEl.scrollLeft <= 2;
            const atEnd = tabsScrollEl.scrollLeft >= maxScroll - 2;

            tabsLeftBtn?.classList.toggle('d-none', !hasOverflow || atStart);
            tabsRightBtn?.classList.toggle('d-none', !hasOverflow || atEnd);
            tabsViewportEl?.classList.toggle('has-left-fade', hasOverflow && !atStart);
            tabsViewportEl?.classList.toggle('has-right-fade', hasOverflow && !atEnd);
        }

        function scrollTabIntoView(btn) {
            if (!btn || !tabsScrollEl) return;
            btn.scrollIntoView({ behavior: 'smooth', inline: 'nearest', block: 'nearest' });
            setTimeout(updateTabScrollUI, 260);
        }

        tabsLeftBtn?.addEventListener('click', function () {
            tabsScrollEl?.scrollBy({ left: -260, behavior: 'smooth' });
        });
        tabsRightBtn?.addEventListener('click', function () {
            tabsScrollEl?.scrollBy({ left: 260, behavior: 'smooth' });
        });
        tabsScrollEl?.addEventListener('scroll', updateTabScrollUI, { passive: true });
        tabsScrollEl?.addEventListener('wheel', function (e) {
            if (tabsScrollEl.scrollWidth > tabsScrollEl.clientWidth && Math.abs(e.deltaY) > Math.abs(e.deltaX)) {
                e.preventDefault();
                tabsScrollEl.scrollLeft += e.deltaY;
            }
        }, { passive: false });

        if (tabsScrollEl) {
            updateTabScrollUI();
            if (typeof ResizeObserver !== 'undefined') {
                const ro = new ResizeObserver(updateTabScrollUI);
                ro.observe(tabsScrollEl);
            } else {
                window.addEventListener('resize', updateTabScrollUI);
            }
            const activeBtn = root.querySelector('#configSettingsTabs .nav-link.active');
            if (activeBtn) {
                setTimeout(function () { scrollTabIntoView(activeBtn); }, 50);
            }
        }

        root.querySelectorAll('#configSettingsTabs button[data-bs-toggle="tab"]').forEach(function (btn) {
            btn.addEventListener('shown.bs.tab', function () {
                const name = btn.dataset.tabName || '';
                if (activeTabInput) activeTabInput.value = name;
                scrollTabIntoView(btn);
                jumpItems.forEach(function (ji) {
                    ji.classList.toggle('active', ji.dataset.targetBtn === btn.id);
                });
            });
        });

        jumpItems.forEach(function (item) {
            item.addEventListener('click', function () {
                const targetBtn = document.getElementById(item.dataset.targetBtn || '');
                if (targetBtn && window.bootstrap && bootstrap.Tab) {
                    bootstrap.Tab.getOrCreateInstance(targetBtn).show();
                } else if (targetBtn) {
                    targetBtn.click();
                }
            });
        });

        // Dirty tracking
        if (form) {
            form.addEventListener('input', markDirty);
            form.addEventListener('change', markDirty);
            form.addEventListener('submit', clearDirty);
        }

        // Reset button
        document.getElementById('cfg-btn-reset-form')?.addEventListener('click', function () {
            if (!form) return;
            form.reset();
            root.querySelectorAll('.cfg-tags-widget').forEach(initTagsWidgetRender);
            root.querySelectorAll('.cfg-json-input').forEach(validateJsonField);
            root.querySelectorAll('.cfg-range-input').forEach(updateRangeOutput);
            root.querySelectorAll('.cfg-switch-input').forEach(updateSwitchLabel);
            clearDirty();
        });

        // Ctrl+S / Cmd+S shortcut (single document listener replaced safely across PJAX)
        if (window.__cfgFormKeydown) {
            document.removeEventListener('keydown', window.__cfgFormKeydown);
        }
        window.__cfgFormKeydown = function (e) {
            if ((e.ctrlKey || e.metaKey) && (e.key === 's' || e.key === 'S')) {
                const currentForm = document.getElementById('cfg-settings-form');
                if (currentForm) {
                    e.preventDefault();
                    currentForm.requestSubmit ? currentForm.requestSubmit() : currentForm.submit();
                }
            }
        };
        document.addEventListener('keydown', window.__cfgFormKeydown);

        // Live cross-tab search
        const fieldCols = Array.from(root.querySelectorAll('.cfg-field-col'));
        const tabPanes = Array.from(root.querySelectorAll('#cfg-tab-content > .tab-pane'));
        const matchesTpl = @json(trans('lavero-admin-config::config.search_matches'));

        function applySearch() {
            const q = (searchInput?.value || '').trim().toLowerCase();
            if (searchClear) searchClear.classList.toggle('d-none', q === '');

            if (!q) {
                root.classList.remove('cfg-is-searching');
                if (tabsHeader) tabsHeader.classList.remove('d-none');
                if (searchCount) searchCount.classList.add('d-none');
                if (searchEmpty) searchEmpty.classList.add('d-none');
                fieldCols.forEach(function (col) { col.classList.remove('d-none'); });
                tabPanes.forEach(function (pane) { pane.classList.remove('d-none'); });
                return;
            }

            root.classList.add('cfg-is-searching');
            if (tabsHeader) tabsHeader.classList.add('d-none');

            let matches = 0;
            tabPanes.forEach(function (pane) {
                let paneMatches = 0;
                pane.querySelectorAll('.cfg-field-col').forEach(function (col) {
                    const hit = (col.dataset.search || '').includes(q);
                    col.classList.toggle('d-none', !hit);
                    if (hit) {
                        paneMatches++;
                        matches++;
                    }
                });
                pane.classList.toggle('d-none', paneMatches === 0);
            });

            if (searchCount) {
                searchCount.textContent = matchesTpl.replace(':count', String(matches));
                searchCount.classList.remove('d-none');
            }
            if (searchEmpty) {
                searchEmpty.classList.toggle('d-none', matches > 0);
            }
        }

        searchInput?.addEventListener('input', applySearch);
        const resetSearch = function () {
            if (searchInput) {
                searchInput.value = '';
                applySearch();
                searchInput.focus();
            }
        };
        searchClear?.addEventListener('click', resetSearch);
        searchEmptyClear?.addEventListener('click', resetSearch);

        // Copy config('key')
        root.querySelectorAll('.cfg-copy-key').forEach(function (el) {
            el.addEventListener('click', function () {
                const text = el.dataset.key || '';
                const done = function () {
                    if (window.admin && admin.toastr) admin.toastr.success(@json(trans('lavero-admin-config::config.copied')));
                };
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(text).then(done);
                } else {
                    const ta = document.createElement('textarea');
                    ta.value = text;
                    ta.style.position = 'fixed';
                    ta.style.opacity = '0';
                    document.body.appendChild(ta);
                    ta.select();
                    try { document.execCommand('copy'); done(); } catch (e) {}
                    ta.remove();
                }
            });
        });

        // Switch state label
        function updateSwitchLabel(input) {
            const lbl = root.querySelector('.cfg-switch-state[data-for="' + input.id + '"]');
            if (lbl) lbl.textContent = input.checked ? input.dataset.onLabel : input.dataset.offLabel;
        }
        root.querySelectorAll('.cfg-switch-input').forEach(function (input) {
            input.addEventListener('change', function () { updateSwitchLabel(input); });
        });

        // Range live readout
        function updateRangeOutput(input) {
            const out = root.querySelector('.cfg-range-output[data-for="' + input.id + '"]');
            if (out) {
                const suf = input.dataset.suffix || '';
                out.textContent = input.value + (suf ? ' ' + suf : '');
            }
        }
        root.querySelectorAll('.cfg-range-input').forEach(function (input) {
            input.addEventListener('input', function () { updateRangeOutput(input); });
        });

        // Color picker <-> hex sync
        root.querySelectorAll('.cfg-color-picker').forEach(function (picker) {
            const text = document.getElementById(picker.dataset.for);
            if (!text) return;
            picker.addEventListener('input', function () { text.value = picker.value; markDirty(); });
            text.addEventListener('input', function () {
                if (/^#[0-9a-fA-F]{6}$/.test(text.value.trim())) {
                    picker.value = text.value.trim();
                }
            });
        });

        // Password toggle
        root.querySelectorAll('.cfg-toggle-password').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const inp = document.getElementById(btn.dataset.for);
                if (!inp) return;
                const isPw = inp.type === 'password';
                inp.type = isPw ? 'text' : 'password';
                const icon = btn.querySelector('i');
                if (icon) {
                    icon.classList.toggle('icon-eye', !isPw);
                    icon.classList.toggle('icon-eye-slash', isPw);
                }
            });
        });

        // JSON live validation & formatter
        const jsonValidLbl = @json(trans('lavero-admin-config::config.json_valid'));
        const jsonInvalidLbl = @json(trans('lavero-admin-config::config.json_invalid'));
        function validateJsonField(ta) {
            const status = root.querySelector('.cfg-json-status[data-for="' + ta.id + '"]');
            if (!status) return;
            const dot = status.querySelector('.la-dot');
            const text = status.querySelector('.cfg-json-status-text');
            const raw = ta.value.trim();
            if (!raw) {
                dot.className = 'la-dot la-dot--compare';
                text.textContent = 'JSON';
                ta.classList.remove('is-invalid');
                return;
            }
            try {
                JSON.parse(raw);
                dot.className = 'la-dot la-dot--success';
                text.textContent = jsonValidLbl;
                ta.classList.remove('is-invalid');
            } catch (e) {
                dot.className = 'la-dot la-dot--danger';
                text.textContent = jsonInvalidLbl;
                ta.classList.add('is-invalid');
            }
        }
        root.querySelectorAll('.cfg-json-input').forEach(function (ta) {
            validateJsonField(ta);
            ta.addEventListener('input', function () { validateJsonField(ta); });
        });
        root.querySelectorAll('.cfg-format-json').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const ta = document.getElementById(btn.dataset.for);
                if (!ta) return;
                try {
                    ta.value = JSON.stringify(JSON.parse(ta.value), null, 2);
                    validateJsonField(ta);
                    markDirty();
                } catch (e) {
                    validateJsonField(ta);
                    if (window.admin && admin.toastr) admin.toastr.error(jsonInvalidLbl);
                }
            });
        });

        // Code Tab-key support + line count
        const linesTpl = @json(trans('lavero-admin-config::config.lines_count'));
        root.querySelectorAll('.cfg-code-input').forEach(function (ta) {
            const updateLines = function () {
                const counter = root.querySelector('.cfg-code-lines[data-for="' + ta.id + '"]');
                if (counter) {
                    const count = Math.max(1, ta.value.split('\n').length);
                    counter.textContent = linesTpl.replace(':count', String(count));
                }
            };
            ta.addEventListener('input', updateLines);
            ta.addEventListener('keydown', function (e) {
                if (e.key === 'Tab') {
                    e.preventDefault();
                    const start = ta.selectionStart;
                    const end = ta.selectionEnd;
                    ta.value = ta.value.substring(0, start) + '    ' + ta.value.substring(end);
                    ta.selectionStart = ta.selectionEnd = start + 4;
                    markDirty();
                }
            });
        });

        // Tags chip editor
        function initTagsWidgetRender(widget) {
            const hidden = widget.querySelector('.cfg-tags-hidden');
            const chipsBox = widget.querySelector('.cfg-tags-chips');
            if (!hidden || !chipsBox) return;
            let tags = [];
            try { tags = JSON.parse(hidden.value || '[]'); } catch (e) { tags = []; }
            if (!Array.isArray(tags)) tags = [];
            chipsBox.innerHTML = '';
            tags.forEach(function (tag, idx) {
                const chip = document.createElement('span');
                chip.className = 'cfg-tag-chip';
                const txt = document.createElement('span');
                txt.textContent = tag;
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.setAttribute('aria-label', 'Remove');
                btn.textContent = '×';
                btn.addEventListener('click', function () {
                    tags.splice(idx, 1);
                    hidden.value = JSON.stringify(tags);
                    initTagsWidgetRender(widget);
                    markDirty();
                });
                chip.appendChild(txt);
                chip.appendChild(btn);
                chipsBox.appendChild(chip);
            });
        }
        root.querySelectorAll('.cfg-tags-widget').forEach(function (widget) {
            const input = widget.querySelector('.cfg-tags-input-el');
            const hidden = widget.querySelector('.cfg-tags-hidden');
            initTagsWidgetRender(widget);

            widget.addEventListener('click', function (e) {
                if (e.target === widget) input?.focus();
            });

            function commitTag(val) {
                const clean = val.trim();
                if (!clean || !hidden) return;
                let tags = [];
                try { tags = JSON.parse(hidden.value || '[]'); } catch (e) { tags = []; }
                if (!Array.isArray(tags)) tags = [];
                if (!tags.includes(clean)) {
                    tags.push(clean);
                    hidden.value = JSON.stringify(tags);
                    initTagsWidgetRender(widget);
                    markDirty();
                }
            }

            input?.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ',') {
                    e.preventDefault();
                    commitTag(input.value.replace(/,+$/, ''));
                    input.value = '';
                } else if (e.key === 'Backspace' && input.value === '') {
                    let tags = [];
                    try { tags = JSON.parse(hidden.value || '[]'); } catch (err) { tags = []; }
                    if (tags.length > 0) {
                        tags.pop();
                        hidden.value = JSON.stringify(tags);
                        initTagsWidgetRender(widget);
                        markDirty();
                    }
                }
            });
            input?.addEventListener('blur', function () {
                if (input.value.trim() !== '') {
                    commitTag(input.value);
                    input.value = '';
                }
            });
        });

        // Client-side live image preview
        root.querySelectorAll('.cfg-file-input[data-type="image"]').forEach(function (inp) {
            inp.addEventListener('change', function () {
                const preview = root.querySelector('.cfg-live-img-preview[data-for="' + inp.id + '"]');
                if (!preview) return;
                const file = inp.files && inp.files[0];
                if (!file || !file.type.startsWith('image/')) {
                    preview.classList.add('d-none');
                    return;
                }
                const reader = new FileReader();
                reader.onload = function (ev) {
                    preview.src = ev.target.result;
                    preview.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            });
        });

        // Reset field to default value
        root.querySelectorAll('.cfg-reset-default').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const id = btn.dataset.targetId;
                const type = btn.dataset.type;
                const def = btn.dataset.default || '';
                const el = document.getElementById(id);
                if (!el) return;

                if (type === 'switch') {
                    el.checked = ['1', 'true', 'yes', 'on'].includes(def.toLowerCase());
                    updateSwitchLabel(el);
                } else if (type === 'tags') {
                    const arr = def.split(',').map(function (s) { return s.trim(); }).filter(Boolean);
                    el.value = JSON.stringify(arr);
                    const widget = el.closest('.cfg-tags-widget');
                    if (widget) initTagsWidgetRender(widget);
                } else if (type === 'color') {
                    el.value = def;
                    const picker = root.querySelector('.cfg-color-picker[data-for="' + id + '"]');
                    if (picker && /^#[0-9a-fA-F]{6}$/.test(def)) picker.value = def;
                } else if (type === 'range') {
                    el.value = def;
                    updateRangeOutput(el);
                } else if (type === 'json') {
                    el.value = def;
                    validateJsonField(el);
                } else {
                    el.value = def;
                }
                markDirty();
            });
        });
    })();
    </script>
@endif
