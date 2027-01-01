<style>
    .cfg-studio {
        display: grid;
        grid-template-columns: 236px minmax(0, 1fr) 336px;
        gap: var(--la-space-4);
        align-items: start;
    }
    .cfg-panel {
        background: var(--la-surface);
        border: 1px solid var(--la-border);
        border-radius: var(--la-radius-lg);
        box-shadow: var(--la-shadow-sm);
    }
    .cfg-palette,
    .cfg-inspector {
        position: sticky;
        top: 16px;
        max-height: calc(100vh - 110px);
        display: flex;
        flex-direction: column;
    }
    .cfg-panel-head {
        padding: 12px 14px;
        border-bottom: 1px solid var(--la-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex-shrink: 0;
    }
    .cfg-panel-title {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--la-text-strong);
        margin: 0;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }
    .cfg-panel-body {
        padding: 12px 14px;
        overflow-y: auto;
        flex: 1 1 auto;
    }
    .cfg-panel-foot {
        padding: 10px 14px;
        border-top: 1px solid var(--la-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex-shrink: 0;
        background: var(--la-surface);
        border-radius: 0 0 var(--la-radius-lg) var(--la-radius-lg);
    }
    /* Palette */
    .cfg-palette-group + .cfg-palette-group {
        margin-top: 14px;
    }
    .cfg-palette-group-label {
        font-size: 0.69rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--la-text-muted);
        margin-bottom: 6px;
    }
    .cfg-palette-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 6px;
    }
    .cfg-palette-tile {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
        padding: 8px 9px;
        border-radius: var(--la-radius-md);
        border: 1px solid var(--la-border);
        background: var(--la-surface-subtle);
        color: var(--la-text);
        font-size: 0.74rem;
        font-weight: 600;
        line-height: 1.2;
        cursor: grab;
        user-select: none;
        transition: border-color 0.14s ease, background-color 0.14s ease, color 0.14s ease, transform 0.12s ease;
    }
    .cfg-palette-tile:hover {
        border-color: var(--la-primary-active);
        background: var(--la-primary-soft-bg);
        color: var(--la-text-strong);
        transform: translateY(-1px);
    }
    .cfg-palette-tile:active {
        cursor: grabbing;
    }
    .cfg-palette-tile > i {
        font-size: 0.88rem;
        color: var(--la-text-secondary);
    }
    .cfg-palette-tile:hover > i {
        color: var(--la-primary-soft-text);
    }
    .cfg-palette-tile > span {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        max-width: 100%;
    }
    /* Canvas */
    .cfg-canvas {
        min-width: 0;
    }
    .cfg-tab-strip-bar {
        display: flex;
        flex-wrap: nowrap;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        padding: 10px 14px;
        border-bottom: 1px solid var(--la-border);
    }
    .cfg-tab-strip-viewport {
        position: relative;
        flex: 1 1 auto;
        min-width: 0;
        display: flex;
        align-items: center;
    }
    .cfg-tab-strip-viewport::before,
    .cfg-tab-strip-viewport::after {
        content: "";
        position: absolute;
        top: 0;
        bottom: 0;
        width: 24px;
        pointer-events: none;
        z-index: 2;
        opacity: 0;
        transition: opacity 0.15s ease;
    }
    .cfg-tab-strip-viewport::before {
        left: 0;
        background: linear-gradient(to right, var(--la-surface), transparent);
    }
    .cfg-tab-strip-viewport::after {
        right: 0;
        background: linear-gradient(to left, var(--la-surface), transparent);
    }
    .cfg-tab-strip-viewport.has-left-fade::before,
    .cfg-tab-strip-viewport.has-right-fade::after {
        opacity: 1;
    }
    .cfg-tab-strip {
        display: flex;
        flex-wrap: nowrap;
        align-items: center;
        gap: 6px;
        overflow-x: auto;
        overflow-y: hidden;
        scrollbar-width: none;
        -ms-overflow-style: none;
        scroll-behavior: smooth;
        min-width: 0;
        flex: 1 1 auto;
    }
    .cfg-tab-strip::-webkit-scrollbar {
        display: none;
    }
    .cfg-tab-scroll-btn {
        width: 28px;
        height: 28px;
        padding: 0;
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
    .cfg-tab-pill {
        appearance: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: 32px;
        padding: 0 11px;
        border-radius: var(--la-radius-md);
        border: 1px solid var(--la-border);
        background: var(--la-surface-subtle);
        color: var(--la-text-secondary);
        font-size: 0.82rem;
        font-weight: 500;
        white-space: nowrap;
        cursor: pointer;
        transition: background-color 0.14s ease, border-color 0.14s ease, color 0.14s ease;
    }
    .cfg-tab-pill:hover {
        color: var(--la-text-strong);
        border-color: var(--la-border-strong);
    }
    .cfg-tab-pill.is-active {
        background: var(--la-track-active-bg);
        border-color: var(--la-primary-active);
        color: var(--la-text-strong);
        font-weight: 600;
        box-shadow: var(--la-shadow-xs);
    }
    .cfg-tab-pill.is-drop-target {
        border-style: dashed;
        border-color: var(--la-primary-active);
        background: var(--la-primary-soft-bg);
        color: var(--la-text-strong);
    }
    .cfg-tab-pill-handle {
        color: var(--la-text-muted);
        cursor: grab;
        display: inline-flex;
        align-items: center;
        opacity: 0.65;
    }
    .cfg-tab-pill-handle:hover {
        opacity: 1;
    }
    /* 12-col canvas grid */
    .cfg-canvas-grid {
        display: grid;
        grid-template-columns: repeat(12, minmax(0, 1fr));
        gap: 12px;
        min-height: 120px;
        align-content: start;
    }
    .cfg-canvas-grid.is-empty {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 220px;
        border: 1.5px dashed var(--la-border-strong);
        border-radius: var(--la-radius-md);
        background: var(--la-bg);
        padding: 24px;
        text-align: center;
    }
    .cfg-field-card {
        grid-column: span 12;
        background: var(--la-surface);
        border: 1px solid var(--la-border);
        border-radius: var(--la-radius-md);
        padding: 10px 12px;
        cursor: pointer;
        transition: border-color 0.14s ease, box-shadow 0.14s ease, background-color 0.14s ease;
        min-width: 0;
    }
    .cfg-field-card[data-width="6"] {
        grid-column: span 6;
    }
    .cfg-field-card[data-width="4"] {
        grid-column: span 4;
    }
    .cfg-field-card:hover {
        border-color: var(--la-border-strong);
        box-shadow: var(--la-shadow-sm);
    }
    .cfg-field-card.is-selected {
        border-color: var(--la-primary-active);
        box-shadow: 0 0 0 3px var(--la-focus-ring);
    }
    .cfg-field-card.is-section {
        background: var(--la-surface-subtle);
        border-style: dashed;
    }
    .cfg-field-card.is-draft {
        border-style: dashed;
        border-color: var(--la-primary-active);
    }
    .cfg-field-card.sortable-ghost {
        opacity: 0.4;
        border-style: dashed;
        border-color: var(--la-primary-active);
    }
    .cfg-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        margin-bottom: 8px;
    }
    .cfg-card-left {
        display: flex;
        align-items: center;
        gap: 6px;
        min-width: 0;
    }
    .cfg-drag-handle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--la-text-muted);
        cursor: grab;
        flex-shrink: 0;
        padding: 2px 0;
    }
    .cfg-drag-handle:hover {
        color: var(--la-text-strong);
    }
    .cfg-drag-handle:active {
        cursor: grabbing;
    }
    .cfg-type-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.7rem;
        font-weight: 600;
        color: var(--la-text-muted);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .cfg-width-pills {
        display: inline-flex;
        align-items: center;
        gap: 2px;
        background: var(--la-track-bg);
        border: 1px solid var(--la-border);
        border-radius: var(--la-radius-sm);
        padding: 1px;
    }
    .cfg-width-btn {
        border: 0;
        background: transparent;
        color: var(--la-text-muted);
        font-size: 0.66rem;
        font-weight: 600;
        padding: 2px 5px;
        border-radius: 4px;
        line-height: 1.2;
        cursor: pointer;
    }
    .cfg-width-btn:hover {
        color: var(--la-text-strong);
    }
    .cfg-width-btn.is-active {
        background: var(--la-track-active-bg);
        color: var(--la-text-strong);
        box-shadow: var(--la-shadow-xs);
    }
    .cfg-card-label {
        font-size: 0.87rem;
        font-weight: 600;
        color: var(--la-text-strong);
        margin-bottom: 3px;
        word-break: break-word;
    }
    .cfg-mini-preview {
        margin-top: 7px;
        pointer-events: none;
    }
    .cfg-mini-input {
        height: 30px;
        border-radius: var(--la-radius-sm);
        border: 1px solid var(--la-border-strong);
        background: var(--la-bg);
        padding: 0 9px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        font-size: 0.76rem;
        color: var(--la-text-muted);
    }
    .cfg-mini-textarea {
        height: 44px;
        border-radius: var(--la-radius-sm);
        border: 1px solid var(--la-border-strong);
        background: var(--la-bg);
        padding: 6px 9px;
        font-size: 0.75rem;
        color: var(--la-text-muted);
    }
    .cfg-mini-dropzone {
        border: 1px dashed var(--la-border-strong);
        border-radius: var(--la-radius-sm);
        background: var(--la-bg);
        padding: 8px 10px;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.76rem;
        color: var(--la-text-muted);
    }
    .cfg-all-tab-card + .cfg-all-tab-card {
        margin-top: 14px;
    }
    /* Visual choices editor */
    .cfg-choice-row {
        display: grid;
        grid-template-columns: 1fr 1.2fr auto auto auto;
        gap: 5px;
        align-items: center;
        margin-bottom: 6px;
    }
    .cfg-choice-row .btn-icon {
        width: 26px;
        height: 28px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    /* Search input in toolbar */
    .cfg-builder-search {
        position: relative;
        width: 190px;
    }
    .cfg-builder-search i {
        position: absolute;
        left: 9px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 0.78rem;
        color: var(--la-text-muted);
        pointer-events: none;
    }
    .cfg-builder-search input {
        padding-left: 28px;
    }
    /* Inspector backdrop for smaller viewports */
    .cfg-inspector-backdrop {
        display: none;
    }
    /* Preview grid */
    .cfg-preview-grid {
        display: grid;
        grid-template-columns: repeat(12, minmax(0, 1fr));
        gap: 12px;
    }
    .cfg-preview-col {
        grid-column: span 12;
    }
    .cfg-preview-col[data-width="6"] {
        grid-column: span 6;
    }
    .cfg-preview-col[data-width="4"] {
        grid-column: span 4;
    }
    .cfg-preview-section {
        grid-column: span 12;
        padding-bottom: 6px;
        border-bottom: 1px solid var(--la-border);
        margin-top: 4px;
    }
    .cfg-preset-card {
        border: 1px solid var(--la-border);
        border-radius: var(--la-radius-md);
        padding: 14px;
        background: var(--la-surface);
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 10px;
    }
    .cfg-preset-card:hover {
        border-color: var(--la-primary-active);
    }
    @media (max-width: 1199.98px) {
        .cfg-studio {
            grid-template-columns: 204px minmax(0, 1fr);
        }
        .cfg-inspector {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            width: min(360px, 92vw);
            max-height: 100vh;
            border-radius: 0;
            z-index: 1055;
            transform: translateX(105%);
            transition: transform 0.2s ease;
        }
        .cfg-inspector.is-drawer-open {
            transform: translateX(0);
        }
        .cfg-inspector-backdrop.is-open {
            display: block;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 1050;
        }
    }
    @media (max-width: 767.98px) {
        .cfg-studio {
            grid-template-columns: 1fr;
        }
        .cfg-palette {
            position: static;
            max-height: none;
        }
        .cfg-palette-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        .cfg-field-card[data-width="6"],
        .cfg-field-card[data-width="4"],
        .cfg-preview-col[data-width="6"],
        .cfg-preview-col[data-width="4"] {
            grid-column: span 12;
        }
        .cfg-builder-search {
            width: 100%;
        }
    }
</style>

@include('lavero-admin-config::partials.subnav', ['active' => 'builder', 'isCached' => $isCached ?? false])
@include('lavero-admin-config::partials.import-export-modal')

@php
    $builderState = [
        'tabs'          => $tabsData,
        'defaultTab'    => $defaultTab,
        'fieldTypes'    => $fieldTypes,
        'fieldGroups'   => $fieldGroups,
        'fieldTypeMeta' => $fieldTypeMeta,
        'presets'       => array_values($presets),
        'csrf'          => csrf_token(),
        'routes'        => [
            'saveField'      => route('config.builder.save-field'),
            'duplicateField' => route('config.builder.duplicate-field'),
            'saveOrder'      => route('config.builder.save-order'),
            'deleteField'    => route('config.builder.delete-field'),
            'renameTab'      => route('config.builder.rename-tab'),
            'deleteTab'      => route('config.builder.delete-tab'),
            'applyPreset'    => route('config.builder.apply-preset'),
        ],
        'i18n'          => [
            'autoSaved'          => trans('lavero-admin-config::config.auto_saved'),
            'saving'             => trans('lavero-admin-config::config.saving'),
            'saveError'          => trans('lavero-admin-config::config.save_error'),
            'newField'           => trans('lavero-admin-config::config.new_field'),
            'editField'          => trans('lavero-admin-config::config.edit_field'),
            'addField'           => trans('lavero-admin-config::config.add_field'),
            'addTab'             => trans('lavero-admin-config::config.add_tab'),
            'renameTab'          => trans('lavero-admin-config::config.rename_tab'),
            'deleteTab'          => trans('lavero-admin-config::config.delete_tab'),
            'createTab'          => trans('lavero-admin-config::config.create_tab'),
            'save'               => trans('admin.save'),
            'cancel'             => trans('admin.cancel'),
            'delete'             => trans('admin.delete'),
            'duplicate'          => trans('lavero-admin-config::config.duplicate'),
            'confirmDelete'      => trans('lavero-admin-config::config.confirm_delete'),
            'dropHere'           => trans('lavero-admin-config::config.drop_here'),
            'emptyTabHint'       => trans('lavero-admin-config::config.empty_tab_hint'),
            'previewNotice'      => trans('lavero-admin-config::config.preview_notice'),
            'tabNameRequired'    => trans('lavero-admin-config::config.tab_name_required'),
            'tabExists'          => trans('lavero-admin-config::config.tab_exists'),
            'deleteTabDesc'      => trans('lavero-admin-config::config.delete_tab_desc'),
            'deleteTabEmptyDesc' => trans('lavero-admin-config::config.delete_tab_empty_desc'),
            'uploadDropHint'     => trans('lavero-admin-config::config.upload_drop_hint'),
            'noChoicesYet'       => trans('lavero-admin-config::config.no_choices_yet'),
            'choiceKey'          => trans('lavero-admin-config::config.choice_key'),
            'choiceLabel'        => trans('lavero-admin-config::config.choice_label'),
            'sectionBadge'       => trans('lavero-admin-config::config.section_badge'),
            'onDefault'          => trans('lavero-admin-config::config.on_default'),
            'offDefault'         => trans('lavero-admin-config::config.off_default'),
            'selectPlaceholder'  => trans('lavero-admin-config::config.select_placeholder'),
            'presetFieldsCount'  => trans('lavero-admin-config::config.preset_fields_count'),
            'applyPreset'        => trans('lavero-admin-config::config.apply_preset'),
        ],
    ];
@endphp

<script type="application/json" id="cfg-builder-state">{!! json_encode($builderState, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>

<div id="cfg-builder-root">
    {{-- Studio Toolbar --}}
    <div class="la-toolbar">
        <div class="la-toolbar-group">
            <div class="la-segmented" role="group" id="cfg-view-mode-switch">
                <button type="button" class="la-segmented__item is-active" data-mode="active">
                    <i class="icon-columns"></i>{{ trans('lavero-admin-config::config.view_active_tab') }}
                </button>
                <button type="button" class="la-segmented__item" data-mode="all">
                    <i class="icon-layer-group"></i>{{ trans('lavero-admin-config::config.view_all_tabs') }}
                </button>
                <button type="button" class="la-segmented__item" data-mode="preview">
                    <i class="icon-eye"></i>{{ trans('lavero-admin-config::config.view_preview') }}
                </button>
            </div>
            <span class="la-pill" id="cfg-autosave-pill">
                <span class="la-dot la-dot--success" id="cfg-autosave-dot"></span>
                <span id="cfg-autosave-text">{{ trans('lavero-admin-config::config.auto_saved') }}</span>
            </span>
        </div>

        <div class="la-toolbar-group">
            <div class="cfg-builder-search">
                <i class="icon-search"></i>
                <input type="search" id="cfg-builder-search-input" class="form-control form-control-sm" placeholder="{{ trans('admin.search') }}..." autocomplete="off">
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="cfg-btn-presets">
                <i class="icon-magic me-1"></i>{{ trans('lavero-admin-config::config.presets') }}
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="cfg-btn-add-tab">
                <i class="icon-folder-plus me-1"></i>{{ trans('lavero-admin-config::config.add_tab') }}
            </button>
            <button type="button" class="btn btn-sm btn-primary" id="cfg-btn-add-field">
                <i class="icon-plus me-1"></i>{{ trans('lavero-admin-config::config.add_field') }}
            </button>
        </div>
    </div>

    {{-- 3-Column Studio --}}
    <div class="cfg-studio">
        {{-- Left: Field Palette --}}
        <aside class="cfg-panel cfg-palette">
            <div class="cfg-panel-head">
                <h6 class="cfg-panel-title"><i class="icon-th-large"></i>{{ trans('lavero-admin-config::config.palette_title') }}</h6>
            </div>
            <div class="cfg-panel-body">
                <div class="small mb-2" style="color: var(--la-text-muted);">{{ trans('lavero-admin-config::config.palette_hint') }}</div>
                @foreach($fieldGroups as $groupKey => $types)
                    <div class="cfg-palette-group">
                        <div class="cfg-palette-group-label">{{ trans('lavero-admin-config::config.groups.' . $groupKey) }}</div>
                        <div class="cfg-palette-grid" data-palette-group="{{ $groupKey }}">
                            @foreach($types as $typeKey)
                                @php $meta = $fieldTypeMeta[$typeKey] ?? ['icon' => 'icon-font', 'label' => $typeKey]; @endphp
                                <div class="cfg-palette-tile" data-type="{{ $typeKey }}" title="{{ $meta['label'] }}">
                                    <i class="{{ $meta['icon'] }}"></i>
                                    <span>{{ $meta['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </aside>

        {{-- Center: Visual Canvas --}}
        <section class="cfg-panel cfg-canvas">
            <div class="cfg-tab-strip-bar" id="cfg-tab-strip-bar">
                <button type="button" class="cfg-tab-scroll-btn d-none" id="cfg-strip-scroll-left" aria-label="{{ trans('lavero-admin-config::config.scroll_left') }}" title="{{ trans('lavero-admin-config::config.scroll_left') }}">
                    <i class="icon-chevron-left"></i>
                </button>
                <div class="cfg-tab-strip-viewport" id="cfg-tab-strip-viewport">
                    <div class="cfg-tab-strip" id="cfg-tab-strip"></div>
                </div>
                <button type="button" class="cfg-tab-scroll-btn d-none" id="cfg-strip-scroll-right" aria-label="{{ trans('lavero-admin-config::config.scroll_right') }}" title="{{ trans('lavero-admin-config::config.scroll_right') }}">
                    <i class="icon-chevron-right"></i>
                </button>
                <div class="d-flex align-items-center gap-1 flex-shrink-0 ms-1" id="cfg-active-tab-actions">
                    <button type="button" class="la-row-btn" id="cfg-btn-rename-tab" title="{{ trans('lavero-admin-config::config.rename_tab') }}">
                        <i class="icon-pen"></i>
                    </button>
                    <button type="button" class="la-row-btn la-row-btn--delete" id="cfg-btn-delete-tab" title="{{ trans('lavero-admin-config::config.delete_tab') }}">
                        <i class="icon-trash"></i>
                    </button>
                    <button type="button" class="la-row-btn" id="cfg-btn-quick-tab" title="{{ trans('lavero-admin-config::config.add_tab') }}">
                        <i class="icon-plus"></i>
                    </button>
                </div>
            </div>
            <div class="cfg-panel-body" id="cfg-canvas-body"></div>
        </section>

        {{-- Right: Field Inspector --}}
        <div class="cfg-inspector-backdrop" id="cfg-inspector-backdrop"></div>
        <aside class="cfg-panel cfg-inspector" id="cfg-inspector">
            <div class="cfg-panel-head">
                <h6 class="cfg-panel-title" id="cfg-inspector-title">
                    <i class="icon-sliders-h"></i><span>{{ trans('lavero-admin-config::config.inspector_title') }}</span>
                </h6>
                <button type="button" class="btn-close d-none" id="cfg-inspector-close" aria-label="{{ trans('admin.close') }}"></button>
            </div>

            <div class="cfg-panel-body" id="cfg-inspector-empty">
                <div class="la-empty px-2 py-4">
                    <div class="la-empty__icon"><i class="icon-sliders-h"></i></div>
                    <div class="la-empty__title">{{ trans('lavero-admin-config::config.inspector_empty_title') }}</div>
                    <div class="la-empty__desc">{{ trans('lavero-admin-config::config.inspector_empty_desc') }}</div>
                    <div class="small mt-2" style="color: var(--la-text-muted);">{{ trans('lavero-admin-config::config.inspector_shortcuts') }}</div>
                </div>
            </div>

            <form id="cfg-inspector-form" class="d-none d-flex flex-column flex-grow-1 overflow-hidden" novalidate>
                <div class="cfg-panel-body">
                    <div class="alert alert-danger py-2 small d-none" id="cfg-insp-error"></div>

                    <div class="mb-2">
                        <label class="form-label fw-semibold small mb-1" for="ci-label">{{ trans('lavero-admin-config::config.label') }}</label>
                        <input type="text" id="ci-label" class="form-control form-control-sm" placeholder="{{ trans('lavero-admin-config::config.label') }}">
                    </div>

                    <div class="mb-2" id="ci-name-group">
                        <label class="form-label fw-semibold small mb-1 asterisk" for="ci-name">{{ trans('lavero-admin-config::config.name') }}</label>
                        <input type="text" id="ci-name" class="form-control form-control-sm font-monospace" placeholder="site.title">
                        <div class="form-text small" id="ci-name-hint"></div>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label fw-semibold small mb-1" for="ci-tab">{{ trans('lavero-admin-config::config.tab') }}</label>
                            <select id="ci-tab" class="form-select form-select-sm"></select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold small mb-1" for="ci-type">{{ trans('lavero-admin-config::config.type') }}</label>
                            <select id="ci-type" class="form-select form-select-sm">
                                @foreach($fieldGroups as $groupKey => $types)
                                    <optgroup label="{{ trans('lavero-admin-config::config.groups.' . $groupKey) }}">
                                        @foreach($types as $tKey)
                                            <option value="{{ $tKey }}">{{ $fieldTypes[$tKey] ?? $tKey }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3" id="ci-width-group">
                        <label class="form-label fw-semibold small mb-1 d-block">{{ trans('lavero-admin-config::config.width') }}</label>
                        <div class="la-segmented w-100" id="ci-width-switch">
                            <button type="button" class="la-segmented__item flex-fill" data-width="12">{{ trans('lavero-admin-config::config.width_full') }}</button>
                            <button type="button" class="la-segmented__item flex-fill" data-width="6">{{ trans('lavero-admin-config::config.width_half') }}</button>
                            <button type="button" class="la-segmented__item flex-fill" data-width="4">{{ trans('lavero-admin-config::config.width_third') }}</button>
                        </div>
                    </div>

                    <div class="mb-2" id="ci-placeholder-group">
                        <label class="form-label fw-semibold small mb-1" for="ci-placeholder">{{ trans('lavero-admin-config::config.placeholder') }}</label>
                        <input type="text" id="ci-placeholder" class="form-control form-control-sm">
                    </div>

                    <div class="mb-2" id="ci-default-group">
                        <label class="form-label fw-semibold small mb-1" for="ci-default">{{ trans('lavero-admin-config::config.default_value') }}</label>
                        <input type="text" id="ci-default" class="form-control form-control-sm">
                    </div>

                    <div class="mb-2 d-none" id="ci-color-default-group">
                        <label class="form-label fw-semibold small mb-1" for="ci-color-default">{{ trans('lavero-admin-config::config.default_value') }}</label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="color" id="ci-color-picker" class="form-control form-control-color" value="#bef264">
                            <input type="text" id="ci-color-default" class="form-control form-control-sm font-monospace" placeholder="#bef264">
                        </div>
                    </div>

                    <div class="mb-2 d-none" id="ci-switch-group">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="ci-switch-default">
                            <label class="form-check-label small" for="ci-switch-default">{{ trans('lavero-admin-config::config.default_value') }} ({{ trans('lavero-admin-config::config.on_default') }})</label>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label fw-semibold small mb-1" for="ci-on-label">{{ trans('lavero-admin-config::config.on_label') }}</label>
                                <input type="text" id="ci-on-label" class="form-control form-control-sm" placeholder="{{ trans('lavero-admin-config::config.on_default') }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold small mb-1" for="ci-off-label">{{ trans('lavero-admin-config::config.off_label') }}</label>
                                <input type="text" id="ci-off-label" class="form-control form-control-sm" placeholder="{{ trans('lavero-admin-config::config.off_default') }}">
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 mb-2 d-none" id="ci-addon-group">
                        <div class="col-6">
                            <label class="form-label fw-semibold small mb-1" for="ci-prefix">{{ trans('lavero-admin-config::config.prefix') }}</label>
                            <input type="text" id="ci-prefix" class="form-control form-control-sm" placeholder="https://">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold small mb-1" for="ci-suffix">{{ trans('lavero-admin-config::config.suffix') }}</label>
                            <input type="text" id="ci-suffix" class="form-control form-control-sm" placeholder="px / % / sec">
                        </div>
                    </div>

                    <div class="row g-2 mb-2 d-none" id="ci-number-group">
                        <div class="col-4">
                            <label class="form-label fw-semibold small mb-1" for="ci-min">{{ trans('lavero-admin-config::config.min') }}</label>
                            <input type="number" id="ci-min" class="form-control form-control-sm" step="any">
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold small mb-1" for="ci-max">{{ trans('lavero-admin-config::config.max') }}</label>
                            <input type="number" id="ci-max" class="form-control form-control-sm" step="any">
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold small mb-1" for="ci-step">{{ trans('lavero-admin-config::config.step') }}</label>
                            <input type="number" id="ci-step" class="form-control form-control-sm" step="any">
                        </div>
                    </div>

                    <div class="mb-2 d-none" id="ci-rows-group">
                        <label class="form-label fw-semibold small mb-1" for="ci-rows">{{ trans('lavero-admin-config::config.rows') }}</label>
                        <input type="number" id="ci-rows" class="form-control form-control-sm" min="2" max="30" value="4">
                    </div>

                    <div class="mb-2 d-none" id="ci-json-group">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="ci-decode-json">
                            <label class="form-check-label small" for="ci-decode-json">{{ trans('lavero-admin-config::config.decode_json') }}</label>
                        </div>
                    </div>

                    <div class="mb-2 d-none" id="ci-accept-group">
                        <label class="form-label fw-semibold small mb-1" for="ci-accept">{{ trans('lavero-admin-config::config.accept_files') }}</label>
                        <input type="text" id="ci-accept" class="form-control form-control-sm font-monospace" placeholder=".png,.jpg,.webp">
                        <div class="form-text small">{{ trans('lavero-admin-config::config.accept_files_help') }}</div>
                    </div>

                    <div class="mb-2 d-none" id="ci-choices-group">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <label class="form-label fw-semibold small mb-0">{{ trans('lavero-admin-config::config.choices') }}</label>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" id="ci-choices-mode-btn" style="font-size: 0.72rem;">
                                {{ trans('lavero-admin-config::config.choices_bulk_mode') }}
                            </button>
                        </div>
                        <div id="ci-choices-visual">
                            <div id="ci-choices-list"></div>
                            <button type="button" class="btn btn-sm btn-outline-primary w-100 mt-1" id="ci-choices-add">
                                <i class="icon-plus me-1"></i>{{ trans('lavero-admin-config::config.choices_add') }}
                            </button>
                        </div>
                        <div id="ci-choices-bulk" class="d-none">
                            <textarea id="ci-choices-textarea" rows="5" class="form-control form-control-sm font-monospace" placeholder="light:Light&#10;dark:Dark"></textarea>
                            <div class="form-text small">{{ trans('lavero-admin-config::config.choices_help') }}</div>
                        </div>
                    </div>

                    <div class="mb-2" id="ci-description-group">
                        <label class="form-label fw-semibold small mb-1" for="ci-description">{{ trans('lavero-admin-config::config.description') }}</label>
                        <textarea id="ci-description" rows="2" class="form-control form-control-sm"></textarea>
                    </div>

                    <div class="mb-2" id="ci-validation-group">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="ci-required">
                            <label class="form-check-label small fw-semibold" for="ci-required">{{ trans('lavero-admin-config::config.required') }}</label>
                        </div>
                        <label class="form-label fw-semibold small mb-1" for="ci-rules">{{ trans('lavero-admin-config::config.validation_rules') }}</label>
                        <input type="text" id="ci-rules" class="form-control form-control-sm font-monospace" placeholder="max:120">
                        <div class="form-text small">{{ trans('lavero-admin-config::config.validation_rules_help') }}</div>
                    </div>
                </div>

                <div class="cfg-panel-foot">
                    <div class="d-flex align-items-center gap-1" id="ci-saved-actions">
                        <button type="button" class="la-row-btn" id="ci-btn-duplicate" title="{{ trans('lavero-admin-config::config.duplicate') }}">
                            <i class="icon-clone"></i>
                        </button>
                        <button type="button" class="la-row-btn la-row-btn--delete" id="ci-btn-delete" title="{{ trans('admin.delete') }}">
                            <i class="icon-trash"></i>
                        </button>
                    </div>
                    <div class="d-flex align-items-center gap-2 ms-auto">
                        <button type="button" class="btn btn-sm btn-secondary d-none" id="ci-btn-cancel">{{ trans('admin.cancel') }}</button>
                        <button type="submit" class="btn btn-sm btn-primary" id="ci-btn-save">
                            <i class="icon-save me-1"></i>{{ trans('admin.save') }}
                        </button>
                    </div>
                </div>
            </form>
        </aside>
    </div>
</div>

{{-- Modal: Add / Rename Tab --}}
<div class="modal fade" id="modal-cfg-tab" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="cfg-tab-modal-form" novalidate>
                <div class="modal-header">
                    <h5 class="modal-title" id="cfg-tab-modal-title">{{ trans('lavero-admin-config::config.add_tab') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ trans('admin.close') }}"></button>
                </div>
                <div class="modal-body">
                    <label for="cfg-tab-modal-input" class="form-label fw-semibold asterisk">{{ trans('lavero-admin-config::config.tab_name') }}</label>
                    <input type="text" id="cfg-tab-modal-input" class="form-control" placeholder="{{ trans('lavero-admin-config::config.tab_name_placeholder') }}" maxlength="100" required>
                    <div class="invalid-feedback" id="cfg-tab-modal-error">{{ trans('lavero-admin-config::config.tab_name_required') }}</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">{{ trans('admin.close') }}</button>
                    <button type="submit" class="btn btn-primary btn-sm" id="cfg-tab-modal-submit">{{ trans('lavero-admin-config::config.create_tab') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal: Delete Tab --}}
<div class="modal fade" id="modal-cfg-delete-tab" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ trans('lavero-admin-config::config.delete_tab') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ trans('admin.close') }}"></button>
            </div>
            <div class="modal-body">
                <p class="small mb-3" id="cfg-del-tab-desc"></p>
                <div id="cfg-del-tab-options" class="d-none">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="del_tab_mode" id="cfg-del-mode-move" value="move" checked>
                        <label class="form-check-label fw-semibold" for="cfg-del-mode-move">{{ trans('lavero-admin-config::config.delete_tab_move') }}</label>
                    </div>
                    <div class="ms-4 mb-3">
                        <label class="form-label small mb-1" for="cfg-del-target-tab">{{ trans('lavero-admin-config::config.target_tab') }}</label>
                        <select id="cfg-del-target-tab" class="form-select form-select-sm"></select>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="del_tab_mode" id="cfg-del-mode-delete" value="delete">
                        <label class="form-check-label fw-semibold" for="cfg-del-mode-delete" style="color: var(--la-danger-soft-text);">{{ trans('lavero-admin-config::config.delete_tab_remove') }}</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">{{ trans('admin.cancel') }}</button>
                <button type="button" class="btn btn-danger btn-sm" id="cfg-del-tab-confirm">{{ trans('admin.delete') }}</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal: Quick Presets --}}
<div class="modal fade" id="modal-cfg-presets" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title d-flex align-items-center gap-2">
                    <i class="icon-magic"></i>{{ trans('lavero-admin-config::config.presets') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ trans('admin.close') }}"></button>
            </div>
            <div class="modal-body">
                <p class="small mb-3" style="color: var(--la-text-muted);">{{ trans('lavero-admin-config::config.presets_desc') }}</p>
                <div class="row g-3" id="cfg-presets-grid"></div>
            </div>
        </div>
    </div>
</div>

<script data-exec-on-popstate>
(function () {
    const root = document.getElementById('cfg-builder-root');
    const stateEl = document.getElementById('cfg-builder-state');
    if (!root || !stateEl || root.dataset.cfgInitialized === '1') return;
    root.dataset.cfgInitialized = '1';

    const STATE = JSON.parse(stateEl.textContent || '{}');
    const I18N = STATE.i18n || {};
    const META = STATE.fieldTypeMeta || {};
    const ROUTES = STATE.routes || {};
    const CSRF = STATE.csrf || '';
    const GRIP_SVG = '<svg width="12" height="16" viewBox="0 0 12 16" fill="currentColor" aria-hidden="true">'
        + '<circle cx="3.5" cy="3" r="1.25"/><circle cx="8.5" cy="3" r="1.25"/>'
        + '<circle cx="3.5" cy="8" r="1.25"/><circle cx="8.5" cy="8" r="1.25"/>'
        + '<circle cx="3.5" cy="13" r="1.25"/><circle cx="8.5" cy="13" r="1.25"/></svg>';

    let tabs = Array.isArray(STATE.tabs) ? STATE.tabs : [{ name: STATE.defaultTab || 'General', fields: [] }];
    if (!tabs.length) tabs = [{ name: STATE.defaultTab || 'General', fields: [] }];

    let viewMode = 'active';
    let activeTabName = tabs[0].name;
    let selectedFieldId = null; // numeric id or 'draft'
    let draftField = null;
    let keyManuallyEdited = false;
    let choicesBulkMode = false;
    let choicesBuffer = [];
    let searchQuery = '';
    let sortableInstances = [];

    function cleanupBackdrops() {
        if (document.querySelector('.modal.show')) return;
        document.querySelectorAll('.modal-backdrop').forEach(function (el) { el.remove(); });
        document.body.classList.remove('modal-open');
        document.body.style.removeProperty('overflow');
        document.body.style.removeProperty('padding-right');
    }

    function mountModal(id) {
        const all = document.querySelectorAll('#' + id);
        if (!all.length) return null;
        const current = all[all.length - 1];
        all.forEach(function (el) {
            if (el !== current) {
                try { bootstrap.Modal.getInstance(el)?.dispose(); } catch (e) {}
                el.remove();
            }
        });
        if (current.parentElement !== document.body) {
            document.body.appendChild(current);
        }
        current.addEventListener('hidden.bs.modal', cleanupBackdrops);
        return current;
    }

    const tabModalEl = mountModal('modal-cfg-tab');
    const delTabModalEl = mountModal('modal-cfg-delete-tab');
    const presetsModalEl = mountModal('modal-cfg-presets');

    const tabStripEl = document.getElementById('cfg-tab-strip');
    const tabStripBar = document.getElementById('cfg-tab-strip-bar');
    const stripViewportEl = document.getElementById('cfg-tab-strip-viewport');
    const stripLeftBtn = document.getElementById('cfg-strip-scroll-left');
    const stripRightBtn = document.getElementById('cfg-strip-scroll-right');

    function updateStripScrollUI() {
        if (!tabStripEl) return;
        const maxScroll = Math.max(0, tabStripEl.scrollWidth - tabStripEl.clientWidth);
        const hasOverflow = maxScroll > 2;
        const atStart = tabStripEl.scrollLeft <= 2;
        const atEnd = tabStripEl.scrollLeft >= maxScroll - 2;

        stripLeftBtn?.classList.toggle('d-none', !hasOverflow || atStart);
        stripRightBtn?.classList.toggle('d-none', !hasOverflow || atEnd);
        stripViewportEl?.classList.toggle('has-left-fade', hasOverflow && !atStart);
        stripViewportEl?.classList.toggle('has-right-fade', hasOverflow && !atEnd);
    }

    stripLeftBtn?.addEventListener('click', function () {
        tabStripEl?.scrollBy({ left: -240, behavior: 'smooth' });
    });
    stripRightBtn?.addEventListener('click', function () {
        tabStripEl?.scrollBy({ left: 240, behavior: 'smooth' });
    });
    tabStripEl?.addEventListener('scroll', updateStripScrollUI, { passive: true });
    tabStripEl?.addEventListener('wheel', function (e) {
        if (tabStripEl.scrollWidth > tabStripEl.clientWidth && Math.abs(e.deltaY) > Math.abs(e.deltaX)) {
            e.preventDefault();
            tabStripEl.scrollLeft += e.deltaY;
        }
    }, { passive: false });
    if (tabStripEl && typeof ResizeObserver !== 'undefined') {
        new ResizeObserver(updateStripScrollUI).observe(tabStripEl);
    } else if (tabStripEl) {
        window.addEventListener('resize', updateStripScrollUI);
    }
    const canvasBody = document.getElementById('cfg-canvas-body');
    const inspectorEl = document.getElementById('cfg-inspector');
    const inspectorBackdrop = document.getElementById('cfg-inspector-backdrop');
    const inspectorEmpty = document.getElementById('cfg-inspector-empty');
    const inspectorForm = document.getElementById('cfg-inspector-form');
    const inspectorClose = document.getElementById('cfg-inspector-close');
    const inspectorTitleSpan = document.querySelector('#cfg-inspector-title span');
    const autosaveDot = document.getElementById('cfg-autosave-dot');
    const autosaveText = document.getElementById('cfg-autosave-text');

    function setSaveStatus(status) {
        if (!autosaveDot || !autosaveText) return;
        autosaveDot.className = 'la-dot ' + (status === 'saving' ? 'la-dot--warning' : (status === 'error' ? 'la-dot--danger' : 'la-dot--success'));
        autosaveText.textContent = status === 'saving' ? I18N.saving : (status === 'error' ? I18N.saveError : I18N.autoSaved);
    }

    function escapeHtml(str) {
        return String(str === null || str === undefined ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function slugifyTranslit(input) {
        const map = {
            а:'a',б:'b',в:'v',г:'g',д:'d',е:'e',ё:'yo',ж:'zh',з:'z',и:'i',й:'y',к:'k',л:'l',м:'m',н:'n',о:'o',п:'p',р:'r',с:'s',т:'t',у:'u',ф:'f',х:'h',ц:'ts',ч:'ch',ш:'sh',щ:'sch',ъ:'',ы:'y',ь:'',э:'e',ю:'yu',я:'ya'
        };
        return String(input || '')
            .toLowerCase()
            .split('')
            .map(function (c) { return map[c] !== undefined ? map[c] : c; })
            .join('')
            .replace(/[^a-z0-9]+/g, '_')
            .replace(/^_+|_+$/g, '')
            .slice(0, 48);
    }

    function findTabObj(name) {
        return tabs.find(function (t) { return t.name === name; }) || null;
    }

    function findFieldLocation(id) {
        if (id === 'draft' && draftField) {
            return { tab: findTabObj(draftField.tab) || tabs[0], field: draftField, index: -1 };
        }
        for (let i = 0; i < tabs.length; i++) {
            const idx = tabs[i].fields.findIndex(function (f) { return String(f.id) === String(id); });
            if (idx !== -1) return { tab: tabs[i], field: tabs[i].fields[idx], index: idx };
        }
        return null;
    }

    function inferTabNamespace(tabName) {
        const t = findTabObj(tabName);
        if (t) {
            for (let i = 0; i < t.fields.length; i++) {
                const nm = t.fields[i].name || '';
                if (nm.includes('.') && !nm.startsWith('_')) {
                    return nm.split('.')[0];
                }
            }
        }
        const s = slugifyTranslit(tabName);
        return s || 'site';
    }

    function parseChoicesText(raw) {
        const lines = String(raw || '').split(/[\r\n]+/);
        const out = [];
        lines.forEach(function (line) {
            const clean = line.trim();
            if (!clean) return;
            const pos = clean.indexOf(':');
            if (pos !== -1) {
                out.push({ value: clean.slice(0, pos).trim(), label: clean.slice(pos + 1).trim() });
            } else {
                out.push({ value: clean, label: clean });
            }
        });
        return out;
    }

    function serializeChoicesList(list) {
        return (list || [])
            .filter(function (c) { return (c.value || '').trim() !== '' || (c.label || '').trim() !== ''; })
            .map(function (c) {
                const v = (c.value || '').trim();
                const l = (c.label || '').trim();
                return l !== '' && l !== v ? v + ':' + l : v;
            })
            .join('\n');
    }

    function apiPost(url, payload) {
        setSaveStatus('saving');
        return fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF,
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload || {})
        }).then(function (r) {
            return r.json().then(function (data) {
                if (!r.ok) {
                    setSaveStatus('error');
                    const err = new Error(data.message || I18N.saveError);
                    err.data = data;
                    throw err;
                }
                setSaveStatus('saved');
                return data;
            });
        }).catch(function (err) {
            setSaveStatus('error');
            throw err;
        });
    }

    function destroySortables() {
        sortableInstances.forEach(function (inst) {
            try { inst.destroy(); } catch (e) {}
        });
        sortableInstances = [];
    }

    function persistOrderFromState() {
        const items = [];
        let sort = 10;
        tabs.forEach(function (tab) {
            tab.fields.forEach(function (f) {
                if (!f.id || f.id === 'draft') return;
                f.tab = tab.name;
                f.sort = sort;
                items.push({ id: f.id, sort: sort, tab: tab.name });
                sort += 10;
            });
        });
        if (!items.length) return;
        apiPost(ROUTES.saveOrder, { items: items })
            .then(function () { setSaveStatus('saved'); })
            .catch(function (err) {
                if (window.admin && admin.toastr) admin.toastr.error(err.message);
            });
    }

    function renderMiniPreview(f) {
        const type = f.type || 'text';
        const ph = f.placeholder || '';
        const pref = f.prefix || '';
        const suf = f.suffix || '';
        const choices = parseChoicesText(f.choices || '');

        if (type === 'section') {
            return '';
        }
        if (type === 'switch') {
            const onLbl = f.on_label || I18N.onDefault;
            const offLbl = f.off_label || I18N.offDefault;
            const checked = ['1', 'true', 'yes', 'on'].includes(String(f.default || '').toLowerCase());
            return '<div class="d-inline-flex align-items-center gap-2 px-2 py-1 rounded border" style="background: var(--la-bg); border-color: var(--la-border) !important;">'
                + '<div class="form-check form-switch mb-0"><input class="form-check-input" type="checkbox" ' + (checked ? 'checked' : '') + ' disabled></div>'
                + '<span class="small" style="color: var(--la-text-secondary);">' + escapeHtml(checked ? onLbl : offLbl) + '</span></div>';
        }
        if (type === 'textarea' || type === 'json' || type === 'code') {
            const mono = (type === 'json' || type === 'code') ? 'font-monospace' : '';
            const hint = type === 'json' ? '{ ... }' : (type === 'code' ? '<!-- snippet -->' : (ph || ''));
            return '<div class="cfg-mini-textarea ' + mono + '">' + escapeHtml(hint) + '</div>';
        }
        if (type === 'select') {
            const first = choices.length ? choices[0].label : (ph || I18N.selectPlaceholder);
            return '<div class="cfg-mini-input"><span>' + escapeHtml(first) + '</span><i class="icon-chevron-down" style="font-size:0.7rem;"></i></div>';
        }
        if (type === 'radio' || type === 'checkbox') {
            const items = choices.slice(0, 3);
            if (!items.length) return '<div class="small" style="color: var(--la-text-muted);">' + escapeHtml(I18N.noChoicesYet) + '</div>';
            const inpType = type === 'radio' ? 'radio' : 'checkbox';
            return '<div class="d-flex flex-wrap gap-2">' + items.map(function (c, i) {
                return '<span class="d-inline-flex align-items-center gap-1 small" style="color: var(--la-text-secondary);">'
                    + '<input class="form-check-input mt-0" type="' + inpType + '" ' + (i === 0 ? 'checked' : '') + ' disabled>'
                    + escapeHtml(c.label || c.value) + '</span>';
            }).join('') + '</div>';
        }
        if (type === 'tags') {
            const sample = String(f.default || '').split(',').map(function (s) { return s.trim(); }).filter(Boolean);
            const chips = (sample.length ? sample : ['tag-1', 'tag-2']).slice(0, 3);
            return '<div class="cfg-mini-input" style="justify-content:flex-start;">' + chips.map(function (t) {
                return '<span class="la-badge la-badge--neutral" style="padding:1px 6px;font-size:0.68rem;">' + escapeHtml(t) + '</span>';
            }).join('') + '</div>';
        }
        if (type === 'color') {
            const col = /^#[0-9a-fA-F]{6}$/.test(f.default || '') ? f.default : '#bef264';
            return '<div class="d-inline-flex align-items-center gap-2">'
                + '<span style="width:26px;height:26px;border-radius:6px;border:1px solid var(--la-border-strong);background:' + escapeHtml(col) + ';display:inline-block;"></span>'
                + '<code class="la-code">' + escapeHtml(col) + '</code></div>';
        }
        if (type === 'range') {
            const min = f.min !== '' && f.min !== null ? f.min : 0;
            const max = f.max !== '' && f.max !== null ? f.max : 100;
            const val = f.default !== '' ? f.default : Math.round((Number(min) + Number(max)) / 2);
            return '<div class="d-flex align-items-center gap-2">'
                + '<input type="range" class="form-range flex-grow-1" min="' + escapeHtml(min) + '" max="' + escapeHtml(max) + '" value="' + escapeHtml(val) + '" disabled>'
                + '<span class="la-badge la-badge--neutral la-tabular">' + escapeHtml(val) + (suf ? ' ' + escapeHtml(suf) : '') + '</span></div>';
        }
        if (type === 'image' || type === 'file') {
            const icon = type === 'image' ? 'icon-image' : 'icon-file';
            return '<div class="cfg-mini-dropzone"><i class="' + icon + '"></i><span>' + escapeHtml(I18N.uploadDropHint) + (f.accept ? ' (' + escapeHtml(f.accept) + ')' : '') + '</span></div>';
        }
        if (type === 'password') {
            return '<div class="cfg-mini-input"><span>••••••••</span><i class="icon-eye"></i></div>';
        }
        const disp = ph || f.default || '';
        return '<div class="cfg-mini-input">'
            + (pref ? '<span class="la-badge la-badge--neutral" style="padding:1px 5px;font-size:0.68rem;">' + escapeHtml(pref) + '</span>' : '')
            + '<span class="flex-grow-1 text-truncate">' + escapeHtml(disp) + '</span>'
            + (suf ? '<span class="la-badge la-badge--neutral" style="padding:1px 5px;font-size:0.68rem;">' + escapeHtml(suf) + '</span>' : '')
            + '</div>';
    }

    function buildFieldCardEl(f) {
        const meta = META[f.type] || { icon: 'icon-font', label: f.type, structural: false };
        const isSection = f.type === 'section';
        const isSelected = String(selectedFieldId) === String(f.id);
        const w = isSection ? 12 : ([4, 6, 12].includes(Number(f.width)) ? Number(f.width) : 12);

        const card = document.createElement('div');
        card.className = 'cfg-field-card'
            + (isSection ? ' is-section' : '')
            + (isSelected ? ' is-selected' : '')
            + (f.id === 'draft' ? ' is-draft' : '');
        card.dataset.id = String(f.id);
        card.dataset.width = String(w);

        const widthBtns = isSection ? '' : '<div class="cfg-width-pills">'
            + [12, 6, 4].map(function (cw) {
                const lbl = cw === 12 ? '1/1' : (cw === 6 ? '1/2' : '1/3');
                return '<button type="button" class="cfg-width-btn ' + (w === cw ? 'is-active' : '') + '" data-width-set="' + cw + '">' + lbl + '</button>';
            }).join('') + '</div>';

        const actionBtns = f.id === 'draft' ? '' : '<div class="la-row-actions">'
            + '<button type="button" class="la-row-btn" data-action="duplicate" style="width:26px;height:26px;" title="' + escapeHtml(I18N.duplicate) + '"><i class="icon-clone" style="font-size:0.75rem;"></i></button>'
            + '<button type="button" class="la-row-btn la-row-btn--delete" data-action="delete" style="width:26px;height:26px;" title="' + escapeHtml(I18N.delete) + '"><i class="icon-trash" style="font-size:0.75rem;"></i></button>'
            + '</div>';

        card.innerHTML = '<div class="cfg-card-top">'
            + '<div class="cfg-card-left">'
            + '<span class="cfg-drag-handle">' + GRIP_SVG + '</span>'
            + '<span class="cfg-type-chip"><i class="' + escapeHtml(meta.icon) + '"></i><span>' + escapeHtml(meta.label) + '</span></span>'
            + (isSection ? '<span class="la-badge la-badge--neutral" style="padding:1px 6px;font-size:0.65rem;">' + escapeHtml(I18N.sectionBadge) + '</span>' : '')
            + '</div>'
            + '<div class="d-flex align-items-center gap-1 flex-shrink-0">' + widthBtns + actionBtns + '</div>'
            + '</div>'
            + '<div class="cfg-card-label">'
            + escapeHtml(f.label || f.name || I18N.newField)
            + (f.required && !isSection ? ' <span class="text-danger">*</span>' : '')
            + '</div>'
            + (isSection ? '' : '<div class="small"><code class="la-code" style="font-size:0.7rem;">' + escapeHtml(f.name || '…') + '</code></div>')
            + (f.description ? '<div class="small mt-1" style="color: var(--la-text-muted);">' + escapeHtml(f.description) + '</div>' : '')
            + '<div class="cfg-mini-preview">' + renderMiniPreview(f) + '</div>';

        card.addEventListener('click', function (e) {
            const wBtn = e.target.closest('.cfg-width-btn');
            if (wBtn) {
                e.stopPropagation();
                quickSetWidth(f, Number(wBtn.dataset.widthSet));
                return;
            }
            const actBtn = e.target.closest('[data-action]');
            if (actBtn) {
                e.stopPropagation();
                if (actBtn.dataset.action === 'duplicate') duplicateField(f.id);
                if (actBtn.dataset.action === 'delete') deleteField(f);
                return;
            }
            selectField(f.id);
        });

        // Allow dragging field card onto inactive tab pills
        card.setAttribute('draggable', f.id === 'draft' ? 'false' : 'true');
        card.addEventListener('dragstart', function (e) {
            if (e.dataTransfer && f.id !== 'draft') {
                e.dataTransfer.setData('text/cfg-field-id', String(f.id));
            }
        });

        return card;
    }

    function quickSetWidth(f, newWidth) {
        if (!f || f.type === 'section') return;
        f.width = newWidth;
        if (String(selectedFieldId) === String(f.id)) {
            syncWidthSwitch(newWidth);
        }
        renderCanvas();
        if (f.id === 'draft') return;
        apiPost(ROUTES.saveField, f).catch(function (err) {
            if (window.admin && admin.toastr) admin.toastr.error(err.message);
        });
    }

    function renderTabStrip() {
        if (!tabStripEl) return;
        tabStripEl.innerHTML = '';

        tabs.forEach(function (tab) {
            const count = tab.fields.filter(function (f) { return f.type !== 'section'; }).length;
            const pill = document.createElement('button');
            pill.type = 'button';
            pill.className = 'cfg-tab-pill' + (tab.name === activeTabName ? ' is-active' : '');
            pill.dataset.tabName = tab.name;
            pill.innerHTML = '<span class="cfg-tab-pill-handle">' + GRIP_SVG + '</span>'
                + '<span>' + escapeHtml(tab.name) + '</span>'
                + '<span class="la-badge la-badge--neutral la-tabular" style="padding:1px 6px;font-size:0.69rem;">' + count + '</span>';

            pill.addEventListener('click', function () {
                activeTabName = tab.name;
                renderTabStrip();
                renderCanvas();
            });

            // Drop target for moving a field card directly onto a tab pill
            pill.addEventListener('dragover', function (e) {
                if (tab.name !== activeTabName) {
                    e.preventDefault();
                    pill.classList.add('is-drop-target');
                }
            });
            pill.addEventListener('dragleave', function () {
                pill.classList.remove('is-drop-target');
            });
            pill.addEventListener('drop', function (e) {
                pill.classList.remove('is-drop-target');
                const fieldId = e.dataTransfer ? e.dataTransfer.getData('text/cfg-field-id') : '';
                if (!fieldId || tab.name === activeTabName) return;
                e.preventDefault();
                moveFieldToTab(fieldId, tab.name);
            });

            tabStripEl.appendChild(pill);
        });

        if (typeof Sortable !== 'undefined') {
            const inst = new Sortable(tabStripEl, {
                animation: 140,
                handle: '.cfg-tab-pill-handle',
                onEnd: function () {
                    const orderNames = Array.from(tabStripEl.querySelectorAll('.cfg-tab-pill')).map(function (el) {
                        return el.dataset.tabName;
                    });
                    tabs.sort(function (a, b) {
                        return orderNames.indexOf(a.name) - orderNames.indexOf(b.name);
                    });
                    persistOrderFromState();
                }
            });
            sortableInstances.push(inst);
        }

        const activePill = tabStripEl.querySelector('.cfg-tab-pill.is-active');
        if (activePill) {
            activePill.scrollIntoView({ behavior: 'smooth', inline: 'nearest', block: 'nearest' });
        }
        requestAnimationFrame(updateStripScrollUI);
        setTimeout(updateStripScrollUI, 260);
    }

    function moveFieldToTab(fieldId, targetTabName) {
        const loc = findFieldLocation(fieldId);
        const dest = findTabObj(targetTabName);
        if (!loc || !dest || loc.tab.name === dest.name || loc.index === -1) return;
        const moved = loc.tab.fields.splice(loc.index, 1)[0];
        moved.tab = dest.name;
        dest.fields.push(moved);
        renderTabStrip();
        renderCanvas();
        persistOrderFromState();
    }

    function matchesSearch(f) {
        if (!searchQuery) return true;
        const hay = [f.label, f.name, f.description, f.type].join(' ').toLowerCase();
        return hay.includes(searchQuery);
    }

    function attachGridSortable(gridEl, tabName) {
        if (typeof Sortable === 'undefined') return;
        const inst = new Sortable(gridEl, {
            group: { name: 'cfg-fields', pull: true, put: ['cfg-fields', 'cfg-palette'] },
            animation: 150,
            handle: '.cfg-drag-handle',
            ghostClass: 'sortable-ghost',
            onAdd: function (evt) {
                if (evt.from && evt.from.dataset.paletteGroup) {
                    const type = evt.item.dataset.type || 'text';
                    const insertIdx = evt.newIndex;
                    evt.item.remove();
                    openNewDraft(type, tabName, insertIdx);
                    return;
                }
                syncTabsOrderFromDom();
            },
            onEnd: function () {
                syncTabsOrderFromDom();
            }
        });
        sortableInstances.push(inst);
    }

    function syncTabsOrderFromDom() {
        const fieldMap = {};
        tabs.forEach(function (t) {
            t.fields.forEach(function (f) { fieldMap[String(f.id)] = f; });
        });

        const grids = canvasBody.querySelectorAll('.cfg-canvas-grid[data-tab-name]');
        grids.forEach(function (grid) {
            const tName = grid.dataset.tabName;
            const tabObj = findTabObj(tName);
            if (!tabObj) return;
            const newFields = [];
            grid.querySelectorAll('.cfg-field-card').forEach(function (el) {
                const f = fieldMap[el.dataset.id];
                if (f) {
                    f.tab = tName;
                    newFields.push(f);
                }
            });
            if (draftField && draftField.tab === tName) {
                // Keep draft out of persisted array
            }
            tabObj.fields = newFields;
        });

        renderTabStrip();
        persistOrderFromState();
    }

    function renderCanvas() {
        destroySortables();
        canvasBody.innerHTML = '';

        const showStrip = viewMode !== 'all';
        tabStripBar.classList.toggle('d-none', !showStrip);
        if (showStrip) renderTabStrip();

        if (viewMode === 'preview') {
            renderPreviewCanvas();
            return;
        }

        if (viewMode === 'all') {
            tabs.forEach(function (tab) {
                const wrap = document.createElement('div');
                wrap.className = 'card border cfg-all-tab-card mb-0';
                const count = tab.fields.filter(function (f) { return f.type !== 'section'; }).length;
                wrap.innerHTML = '<div class="card-header py-2 px-3 d-flex flex-wrap align-items-center justify-content-between gap-2" style="background: var(--la-surface-subtle);">'
                    + '<div class="d-flex align-items-center gap-2">'
                    + '<i class="icon-folder"></i><strong>' + escapeHtml(tab.name) + '</strong>'
                    + '<span class="la-badge la-badge--neutral la-tabular">' + count + '</span>'
                    + '</div>'
                    + '<div class="d-flex align-items-center gap-1">'
                    + '<button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" data-tab-add="' + escapeHtml(tab.name) + '"><i class="icon-plus me-1"></i>' + escapeHtml(I18N.addField) + '</button>'
                    + '<button type="button" class="la-row-btn" style="width:28px;height:28px;" data-tab-rename="' + escapeHtml(tab.name) + '" title="' + escapeHtml(I18N.renameTab) + '"><i class="icon-pen"></i></button>'
                    + '<button type="button" class="la-row-btn la-row-btn--delete" style="width:28px;height:28px;" data-tab-delete="' + escapeHtml(tab.name) + '" title="' + escapeHtml(I18N.deleteTab) + '"><i class="icon-trash"></i></button>'
                    + '</div></div>'
                    + '<div class="card-body p-3"></div>';

                const body = wrap.querySelector('.card-body');
                const grid = document.createElement('div');
                grid.className = 'cfg-canvas-grid';
                grid.dataset.tabName = tab.name;

                const visibleFields = tab.fields.filter(matchesSearch);
                if (!visibleFields.length && !(draftField && draftField.tab === tab.name)) {
                    grid.classList.add('is-empty');
                    grid.innerHTML = '<div class="small" style="color: var(--la-text-muted);">' + escapeHtml(I18N.dropHere) + '</div>';
                } else {
                    visibleFields.forEach(function (f) { grid.appendChild(buildFieldCardEl(f)); });
                    if (draftField && draftField.tab === tab.name) {
                        grid.appendChild(buildFieldCardEl(draftField));
                    }
                }

                body.appendChild(grid);
                canvasBody.appendChild(wrap);
                attachGridSortable(grid, tab.name);

                wrap.querySelector('[data-tab-add]')?.addEventListener('click', function () {
                    activeTabName = tab.name;
                    openNewDraft('text', tab.name);
                });
                wrap.querySelector('[data-tab-rename]')?.addEventListener('click', function () {
                    openRenameTabModal(tab.name);
                });
                wrap.querySelector('[data-tab-delete]')?.addEventListener('click', function () {
                    openDeleteTabModal(tab.name);
                });
            });
            initPaletteSortables();
            return;
        }

        // Active Tab Mode
        const tab = findTabObj(activeTabName) || tabs[0];
        activeTabName = tab.name;
        const grid = document.createElement('div');
        grid.className = 'cfg-canvas-grid';
        grid.dataset.tabName = tab.name;

        const visibleFields = tab.fields.filter(matchesSearch);
        if (!visibleFields.length && !(draftField && draftField.tab === tab.name)) {
            grid.classList.add('is-empty');
            grid.innerHTML = '<div class="d-flex flex-column align-items-center gap-2">'
                + '<i class="icon-plus-circle" style="font-size:1.75rem;color:var(--la-text-muted);"></i>'
                + '<div class="fw-semibold" style="color:var(--la-text-strong);">' + escapeHtml(I18N.emptyTabHint) + '</div>'
                + '<div class="small" style="color:var(--la-text-muted);">' + escapeHtml(I18N.dropHere) + '</div>'
                + '</div>';
        } else {
            visibleFields.forEach(function (f) { grid.appendChild(buildFieldCardEl(f)); });
            if (draftField && draftField.tab === tab.name) {
                grid.appendChild(buildFieldCardEl(draftField));
            }
        }

        canvasBody.appendChild(grid);
        attachGridSortable(grid, tab.name);
        initPaletteSortables();
    }

    function renderPreviewCanvas() {
        const notice = document.createElement('div');
        notice.className = 'small mb-3 px-3 py-2 rounded';
        notice.style.background = 'var(--la-surface-subtle)';
        notice.style.border = '1px solid var(--la-border)';
        notice.style.color = 'var(--la-text-muted)';
        notice.innerHTML = '<i class="icon-eye me-1"></i>' + escapeHtml(I18N.previewNotice);
        canvasBody.appendChild(notice);

        const tab = findTabObj(activeTabName) || tabs[0];
        const grid = document.createElement('div');
        grid.className = 'cfg-preview-grid';

        if (!tab.fields.length) {
            const empty = document.createElement('div');
            empty.className = 'small py-4 text-center';
            empty.style.gridColumn = 'span 12';
            empty.style.color = 'var(--la-text-muted)';
            empty.textContent = I18N.emptyTabHint;
            grid.appendChild(empty);
        } else {
            tab.fields.forEach(function (f) {
                if (f.type === 'section') {
                    const sec = document.createElement('div');
                    sec.className = 'cfg-preview-section';
                    sec.innerHTML = '<h6 class="fw-bold mb-0" style="color:var(--la-text-strong);">' + escapeHtml(f.label || f.name) + '</h6>'
                        + (f.description ? '<div class="small mt-1" style="color:var(--la-text-muted);">' + escapeHtml(f.description) + '</div>' : '');
                    grid.appendChild(sec);
                    return;
                }
                const col = document.createElement('div');
                col.className = 'cfg-preview-col';
                col.dataset.width = String([4, 6, 12].includes(Number(f.width)) ? Number(f.width) : 12);
                col.innerHTML = '<div class="p-3 rounded border h-100" style="border-color:var(--la-border) !important;background:var(--la-surface);">'
                    + '<div class="d-flex align-items-center justify-content-between gap-2 mb-2">'
                    + '<span class="fw-semibold small" style="color:var(--la-text-strong);">' + escapeHtml(f.label || f.name) + (f.required ? ' <span class="text-danger">*</span>' : '') + '</span>'
                    + '<code class="la-code" style="font-size:0.68rem;">' + escapeHtml(f.name) + '</code>'
                    + '</div>'
                    + renderMiniPreview(f)
                    + (f.description ? '<div class="form-text mt-1">' + escapeHtml(f.description) + '</div>' : '')
                    + '</div>';
                grid.appendChild(col);
            });
        }

        canvasBody.appendChild(grid);
    }

    function initPaletteSortables() {
        if (typeof Sortable === 'undefined') return;
        root.querySelectorAll('.cfg-palette-grid').forEach(function (pal) {
            const inst = new Sortable(pal, {
                group: { name: 'cfg-palette', pull: 'clone', put: false },
                sort: false,
                animation: 120
            });
            sortableInstances.push(inst);
        });
    }

    // Inspector helpers
    const ciLabel = document.getElementById('ci-label');
    const ciName = document.getElementById('ci-name');
    const ciNameGroup = document.getElementById('ci-name-group');
    const ciNameHint = document.getElementById('ci-name-hint');
    const ciTab = document.getElementById('ci-tab');
    const ciType = document.getElementById('ci-type');
    const ciWidthGroup = document.getElementById('ci-width-group');
    const ciPlaceholder = document.getElementById('ci-placeholder');
    const ciPlaceholderGroup = document.getElementById('ci-placeholder-group');
    const ciDefault = document.getElementById('ci-default');
    const ciDefaultGroup = document.getElementById('ci-default-group');
    const ciColorDefaultGroup = document.getElementById('ci-color-default-group');
    const ciColorPicker = document.getElementById('ci-color-picker');
    const ciColorDefault = document.getElementById('ci-color-default');
    const ciSwitchGroup = document.getElementById('ci-switch-group');
    const ciSwitchDefault = document.getElementById('ci-switch-default');
    const ciOnLabel = document.getElementById('ci-on-label');
    const ciOffLabel = document.getElementById('ci-off-label');
    const ciAddonGroup = document.getElementById('ci-addon-group');
    const ciPrefix = document.getElementById('ci-prefix');
    const ciSuffix = document.getElementById('ci-suffix');
    const ciNumberGroup = document.getElementById('ci-number-group');
    const ciMin = document.getElementById('ci-min');
    const ciMax = document.getElementById('ci-max');
    const ciStep = document.getElementById('ci-step');
    const ciRowsGroup = document.getElementById('ci-rows-group');
    const ciRows = document.getElementById('ci-rows');
    const ciJsonGroup = document.getElementById('ci-json-group');
    const ciDecodeJson = document.getElementById('ci-decode-json');
    const ciAcceptGroup = document.getElementById('ci-accept-group');
    const ciAccept = document.getElementById('ci-accept');
    const ciChoicesGroup = document.getElementById('ci-choices-group');
    const ciChoicesList = document.getElementById('ci-choices-list');
    const ciChoicesVisual = document.getElementById('ci-choices-visual');
    const ciChoicesBulk = document.getElementById('ci-choices-bulk');
    const ciChoicesTextarea = document.getElementById('ci-choices-textarea');
    const ciChoicesModeBtn = document.getElementById('ci-choices-mode-btn');
    const ciDescription = document.getElementById('ci-description');
    const ciValidationGroup = document.getElementById('ci-validation-group');
    const ciRequired = document.getElementById('ci-required');
    const ciRules = document.getElementById('ci-rules');
    const ciError = document.getElementById('cfg-insp-error');
    const ciSavedActions = document.getElementById('ci-saved-actions');
    const ciBtnCancel = document.getElementById('ci-btn-cancel');

    function syncTabSelect(selected) {
        ciTab.innerHTML = tabs.map(function (t) {
            return '<option value="' + escapeHtml(t.name) + '"' + (t.name === selected ? ' selected' : '') + '>' + escapeHtml(t.name) + '</option>';
        }).join('');
    }

    function syncWidthSwitch(width) {
        root.querySelectorAll('#ci-width-switch [data-width]').forEach(function (btn) {
            btn.classList.toggle('is-active', Number(btn.dataset.width) === Number(width));
        });
    }

    function getActiveWidthValue() {
        const active = root.querySelector('#ci-width-switch .is-active');
        return active ? Number(active.dataset.width) : 12;
    }

    function toggleInspectorPanels(type) {
        const isSection = type === 'section';
        const isChoice = ['select', 'radio', 'checkbox'].includes(type);
        const isTextual = ['text', 'email', 'url', 'tel', 'number', 'range'].includes(type);
        const isNum = ['number', 'range'].includes(type);
        const isArea = ['textarea', 'json', 'code'].includes(type);
        const isFile = ['image', 'file'].includes(type);

        ciWidthGroup.classList.toggle('d-none', isSection);
        ciPlaceholderGroup.classList.toggle('d-none', isSection || ['switch', 'radio', 'checkbox', 'color', 'range', 'image', 'file', 'date', 'datetime'].includes(type));
        ciDefaultGroup.classList.toggle('d-none', isSection || ['switch', 'color', 'image', 'file', 'password'].includes(type));
        ciColorDefaultGroup.classList.toggle('d-none', type !== 'color');
        ciSwitchGroup.classList.toggle('d-none', type !== 'switch');
        ciAddonGroup.classList.toggle('d-none', !isTextual);
        ciNumberGroup.classList.toggle('d-none', !isNum);
        ciRowsGroup.classList.toggle('d-none', !isArea);
        ciJsonGroup.classList.toggle('d-none', type !== 'json');
        ciAcceptGroup.classList.toggle('d-none', !isFile);
        ciChoicesGroup.classList.toggle('d-none', !isChoice);
        ciValidationGroup.classList.toggle('d-none', isSection || type === 'switch');

        if (isSection) {
            ciNameGroup.classList.remove('d-none');
            ciName.classList.remove('is-invalid');
            ciNameHint.textContent = @json(trans('lavero-admin-config::config.section_auto_key'));
        } else {
            const key = ciName.value.trim();
            ciNameHint.innerHTML = key ? '<code class="la-code">config(\'' + escapeHtml(key) + '\')</code>' : '';
        }
    }

    function renderChoicesVisual() {
        ciChoicesList.innerHTML = '';
        if (!choicesBuffer.length) {
            ciChoicesList.innerHTML = '<div class="small mb-1" style="color:var(--la-text-muted);">' + escapeHtml(I18N.noChoicesYet) + '</div>';
            return;
        }
        choicesBuffer.forEach(function (item, idx) {
            const row = document.createElement('div');
            row.className = 'cfg-choice-row';
            row.innerHTML = '<input type="text" class="form-control form-control-sm font-monospace" data-part="value" placeholder="' + escapeHtml(I18N.choiceKey) + '" value="' + escapeHtml(item.value) + '">'
                + '<input type="text" class="form-control form-control-sm" data-part="label" placeholder="' + escapeHtml(I18N.choiceLabel) + '" value="' + escapeHtml(item.label) + '">'
                + '<button type="button" class="btn btn-outline-secondary btn-icon" data-move="-1" ' + (idx === 0 ? 'disabled' : '') + '><i class="icon-arrow-up" style="font-size:0.65rem;"></i></button>'
                + '<button type="button" class="btn btn-outline-secondary btn-icon" data-move="1" ' + (idx === choicesBuffer.length - 1 ? 'disabled' : '') + '><i class="icon-arrow-down" style="font-size:0.65rem;"></i></button>'
                + '<button type="button" class="btn btn-outline-danger btn-icon" data-remove="1"><i class="icon-times" style="font-size:0.7rem;"></i></button>';

            row.querySelector('[data-part="value"]').addEventListener('input', function (e) {
                choicesBuffer[idx].value = e.target.value;
                pushInspectorLivePreview();
            });
            row.querySelector('[data-part="label"]').addEventListener('input', function (e) {
                choicesBuffer[idx].label = e.target.value;
                pushInspectorLivePreview();
            });
            row.querySelector('[data-move="-1"]').addEventListener('click', function () {
                if (idx === 0) return;
                const tmp = choicesBuffer[idx - 1];
                choicesBuffer[idx - 1] = choicesBuffer[idx];
                choicesBuffer[idx] = tmp;
                renderChoicesVisual();
                pushInspectorLivePreview();
            });
            row.querySelector('[data-move="1"]').addEventListener('click', function () {
                if (idx >= choicesBuffer.length - 1) return;
                const tmp = choicesBuffer[idx + 1];
                choicesBuffer[idx + 1] = choicesBuffer[idx];
                choicesBuffer[idx] = tmp;
                renderChoicesVisual();
                pushInspectorLivePreview();
            });
            row.querySelector('[data-remove="1"]').addEventListener('click', function () {
                choicesBuffer.splice(idx, 1);
                renderChoicesVisual();
                pushInspectorLivePreview();
            });
            ciChoicesList.appendChild(row);
        });
    }

    function openInspectorDrawer() {
        inspectorEl.classList.add('is-drawer-open');
        inspectorBackdrop.classList.add('is-open');
    }

    function closeInspector() {
        selectedFieldId = null;
        draftField = null;
        inspectorEmpty.classList.remove('d-none');
        inspectorForm.classList.add('d-none');
        inspectorClose.classList.add('d-none');
        inspectorEl.classList.remove('is-drawer-open');
        inspectorBackdrop.classList.remove('is-open');
        inspectorTitleSpan.textContent = @json(trans('lavero-admin-config::config.inspector_title'));
        renderCanvas();
    }

    function selectField(id) {
        const loc = findFieldLocation(id);
        if (!loc) return;
        const f = loc.field;
        selectedFieldId = f.id;
        if (f.id !== 'draft') {
            draftField = null;
            keyManuallyEdited = true;
        }
        ciError.classList.add('d-none');
        inspectorEmpty.classList.add('d-none');
        inspectorForm.classList.remove('d-none');
        inspectorClose.classList.remove('d-none');
        inspectorTitleSpan.textContent = f.id === 'draft' ? I18N.newField : I18N.editField;
        ciSavedActions.classList.toggle('d-none', f.id === 'draft');
        ciBtnCancel.classList.toggle('d-none', f.id !== 'draft');

        ciLabel.value = f.label || '';
        ciName.value = f.name || '';
        syncTabSelect(f.tab || activeTabName);
        ciType.value = f.type || 'text';
        syncWidthSwitch(f.width || 12);
        ciPlaceholder.value = f.placeholder || '';
        ciDefault.value = f.default || '';
        ciColorDefault.value = f.default || '#bef264';
        ciColorPicker.value = /^#[0-9a-fA-F]{6}$/.test(f.default || '') ? f.default : '#bef264';
        ciSwitchDefault.checked = ['1', 'true', 'yes', 'on'].includes(String(f.default || '').toLowerCase());
        ciOnLabel.value = f.on_label || '';
        ciOffLabel.value = f.off_label || '';
        ciPrefix.value = f.prefix || '';
        ciSuffix.value = f.suffix || '';
        ciMin.value = f.min !== null && f.min !== undefined ? f.min : '';
        ciMax.value = f.max !== null && f.max !== undefined ? f.max : '';
        ciStep.value = f.step !== null && f.step !== undefined ? f.step : '';
        ciRows.value = f.rows || 4;
        ciDecodeJson.checked = !!f.decode_json;
        ciAccept.value = f.accept || '';
        ciDescription.value = f.description || '';
        ciRequired.checked = !!f.required;
        ciRules.value = f.rules || '';

        choicesBuffer = parseChoicesText(f.choices || '');
        ciChoicesTextarea.value = f.choices || '';
        choicesBulkMode = false;
        ciChoicesVisual.classList.remove('d-none');
        ciChoicesBulk.classList.add('d-none');
        ciChoicesModeBtn.textContent = @json(trans('lavero-admin-config::config.choices_bulk_mode'));
        renderChoicesVisual();

        toggleInspectorPanels(ciType.value);
        openInspectorDrawer();
        renderCanvas();
    }

    function openNewDraft(type, tabName) {
        const targetTab = tabName || activeTabName || tabs[0].name;
        const meta = META[type] || { default_width: 12 };
        keyManuallyEdited = false;
        draftField = {
            id: 'draft',
            name: '',
            label: '',
            tab: targetTab,
            type: type || 'text',
            description: '',
            width: meta.default_width || 12,
            placeholder: '',
            choices: ['select', 'radio', 'checkbox'].includes(type) ? 'option_1:Option 1\noption_2:Option 2' : '',
            rows: 4,
            min: '',
            max: '',
            step: '',
            required: false,
            default: type === 'color' ? '#bef264' : '',
            prefix: '',
            suffix: '',
            rules: '',
            decode_json: false,
            on_label: '',
            off_label: '',
            accept: ''
        };
        activeTabName = targetTab;
        selectField('draft');
        setTimeout(function () { ciLabel.focus(); }, 60);
    }

    function readInspectorPayload() {
        const type = ciType.value || 'text';
        const choicesVal = choicesBulkMode
            ? ciChoicesTextarea.value
            : serializeChoicesList(choicesBuffer);

        let defVal = ciDefault.value;
        if (type === 'switch') defVal = ciSwitchDefault.checked ? '1' : '0';
        if (type === 'color') defVal = ciColorDefault.value.trim();

        return {
            id: selectedFieldId === 'draft' ? '' : selectedFieldId,
            label: ciLabel.value.trim(),
            name: ciName.value.trim(),
            tab: ciTab.value || activeTabName,
            type: type,
            width: type === 'section' ? 12 : getActiveWidthValue(),
            placeholder: ciPlaceholder.value.trim(),
            default: defVal,
            on_label: ciOnLabel.value.trim(),
            off_label: ciOffLabel.value.trim(),
            prefix: ciPrefix.value.trim(),
            suffix: ciSuffix.value.trim(),
            min: ciMin.value,
            max: ciMax.value,
            step: ciStep.value,
            rows: Number(ciRows.value || 4),
            decode_json: ciDecodeJson.checked,
            accept: ciAccept.value.trim(),
            choices: choicesVal,
            description: ciDescription.value.trim(),
            required: ciRequired.checked,
            rules: ciRules.value.trim()
        };
    }

    function pushInspectorLivePreview() {
        if (!selectedFieldId) return;
        const loc = findFieldLocation(selectedFieldId);
        if (!loc) return;
        const payload = readInspectorPayload();
        Object.assign(loc.field, payload, { id: loc.field.id });
        const cardEl = canvasBody.querySelector('.cfg-field-card[data-id="' + CSS.escape(String(selectedFieldId)) + '"]');
        if (cardEl) {
            const replacement = buildFieldCardEl(loc.field);
            cardEl.replaceWith(replacement);
        }
    }

    // Bind live inspector inputs
    ciLabel.addEventListener('input', function () {
        if (selectedFieldId === 'draft' && !keyManuallyEdited) {
            const slug = slugifyTranslit(ciLabel.value);
            if (ciType.value === 'section') {
                ciName.value = slug ? inferTabNamespace(ciTab.value) + '._section_' + slug : '';
            } else {
                ciName.value = slug ? inferTabNamespace(ciTab.value) + '.' + slug : '';
            }
            toggleInspectorPanels(ciType.value);
        }
        pushInspectorLivePreview();
    });
    ciName.addEventListener('input', function () {
        keyManuallyEdited = true;
        toggleInspectorPanels(ciType.value);
        pushInspectorLivePreview();
    });
    ciType.addEventListener('change', function () {
        toggleInspectorPanels(ciType.value);
        pushInspectorLivePreview();
    });
    ciTab.addEventListener('change', function () {
        pushInspectorLivePreview();
    });
    [ciPlaceholder, ciDefault, ciOnLabel, ciOffLabel, ciPrefix, ciSuffix, ciMin, ciMax, ciStep, ciRows, ciAccept, ciDescription, ciRules].forEach(function (el) {
        el.addEventListener('input', pushInspectorLivePreview);
    });
    [ciSwitchDefault, ciDecodeJson, ciRequired].forEach(function (el) {
        el.addEventListener('change', pushInspectorLivePreview);
    });
    ciColorPicker.addEventListener('input', function () {
        ciColorDefault.value = ciColorPicker.value;
        pushInspectorLivePreview();
    });
    ciColorDefault.addEventListener('input', function () {
        if (/^#[0-9a-fA-F]{6}$/.test(ciColorDefault.value.trim())) {
            ciColorPicker.value = ciColorDefault.value.trim();
        }
        pushInspectorLivePreview();
    });
    ciChoicesTextarea.addEventListener('input', function () {
        choicesBuffer = parseChoicesText(ciChoicesTextarea.value);
        pushInspectorLivePreview();
    });
    root.querySelectorAll('#ci-width-switch [data-width]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            syncWidthSwitch(Number(btn.dataset.width));
            pushInspectorLivePreview();
        });
    });
    document.getElementById('ci-choices-add')?.addEventListener('click', function () {
        choicesBuffer.push({ value: '', label: '' });
        renderChoicesVisual();
        const inputs = ciChoicesList.querySelectorAll('input[data-part="value"]');
        if (inputs.length) inputs[inputs.length - 1].focus();
    });
    ciChoicesModeBtn?.addEventListener('click', function () {
        if (!choicesBulkMode) {
            ciChoicesTextarea.value = serializeChoicesList(choicesBuffer);
            choicesBulkMode = true;
            ciChoicesVisual.classList.add('d-none');
            ciChoicesBulk.classList.remove('d-none');
            ciChoicesModeBtn.textContent = @json(trans('lavero-admin-config::config.choices_visual_mode'));
        } else {
            choicesBuffer = parseChoicesText(ciChoicesTextarea.value);
            choicesBulkMode = false;
            ciChoicesBulk.classList.add('d-none');
            ciChoicesVisual.classList.remove('d-none');
            ciChoicesModeBtn.textContent = @json(trans('lavero-admin-config::config.choices_bulk_mode'));
            renderChoicesVisual();
        }
    });

    // Save field via AJAX
    inspectorForm.addEventListener('submit', function (e) {
        e.preventDefault();
        ciError.classList.add('d-none');
        const btn = document.getElementById('ci-btn-save');
        const payload = readInspectorPayload();
        btn.disabled = true;

        apiPost(ROUTES.saveField, payload)
            .then(function (res) {
                const saved = res.field;
                let destTab = findTabObj(saved.tab);
                if (!destTab) {
                    destTab = { name: saved.tab, fields: [] };
                    tabs.push(destTab);
                }

                if (res.is_new) {
                    destTab.fields.push(saved);
                    draftField = null;
                } else {
                    const oldLoc = findFieldLocation(saved.id);
                    if (oldLoc) {
                        if (oldLoc.tab.name === destTab.name) {
                            oldLoc.tab.fields[oldLoc.index] = saved;
                        } else {
                            oldLoc.tab.fields.splice(oldLoc.index, 1);
                            destTab.fields.push(saved);
                        }
                    } else {
                        destTab.fields.push(saved);
                    }
                }

                activeTabName = destTab.name;
                selectedFieldId = saved.id;
                selectField(saved.id);
                if (window.admin && admin.toastr) admin.toastr.success(res.message);
            })
            .catch(function (err) {
                ciError.textContent = err.message || I18N.saveError;
                ciError.classList.remove('d-none');
            })
            .finally(function () { btn.disabled = false; });
    });

    function duplicateField(id) {
        if (!id || id === 'draft') return;
        apiPost(ROUTES.duplicateField, { id: id })
            .then(function (res) {
                const f = res.field;
                const tab = findTabObj(f.tab) || tabs[0];
                const srcIdx = tab.fields.findIndex(function (x) { return String(x.id) === String(id); });
                if (srcIdx !== -1) tab.fields.splice(srcIdx + 1, 0, f);
                else tab.fields.push(f);
                selectField(f.id);
                if (window.admin && admin.toastr) admin.toastr.success(res.message);
            })
            .catch(function (err) {
                if (window.admin && admin.toastr) admin.toastr.error(err.message);
            });
    }

    function deleteField(fieldObj) {
        if (!fieldObj || fieldObj.id === 'draft') {
            closeInspector();
            return;
        }
        const msg = (I18N.confirmDelete || 'Delete ":name"?').replace(':name', fieldObj.label || fieldObj.name);
        const exec = function () {
            apiPost(ROUTES.deleteField, { id: fieldObj.id })
                .then(function (res) {
                    const loc = findFieldLocation(fieldObj.id);
                    if (loc && loc.index !== -1) loc.tab.fields.splice(loc.index, 1);
                    if (String(selectedFieldId) === String(fieldObj.id)) closeInspector();
                    else renderCanvas();
                    if (window.admin && admin.toastr) admin.toastr.success(res.message);
                })
                .catch(function (err) {
                    if (window.admin && admin.toastr) admin.toastr.error(err.message);
                });
        };
        if (window.Swal) {
            Swal.fire({
                title: msg,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: I18N.delete,
                cancelButtonText: I18N.cancel
            }).then(function (r) { if (r.isConfirmed) exec(); });
        } else if (confirm(msg)) {
            exec();
        }
    }

    document.getElementById('ci-btn-duplicate')?.addEventListener('click', function () {
        if (selectedFieldId && selectedFieldId !== 'draft') duplicateField(selectedFieldId);
    });
    document.getElementById('ci-btn-delete')?.addEventListener('click', function () {
        const loc = findFieldLocation(selectedFieldId);
        if (loc) deleteField(loc.field);
    });
    ciBtnCancel?.addEventListener('click', closeInspector);
    inspectorClose?.addEventListener('click', closeInspector);
    inspectorBackdrop?.addEventListener('click', closeInspector);

    // Palette tile click -> insert new draft
    root.querySelectorAll('.cfg-palette-tile').forEach(function (tile) {
        tile.addEventListener('click', function () {
            openNewDraft(tile.dataset.type || 'text', activeTabName);
        });
    });

    // Toolbar controls
    root.querySelectorAll('#cfg-view-mode-switch [data-mode]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            viewMode = btn.dataset.mode;
            root.querySelectorAll('#cfg-view-mode-switch [data-mode]').forEach(function (b) {
                b.classList.toggle('is-active', b === btn);
            });
            renderCanvas();
        });
    });
    document.getElementById('cfg-builder-search-input')?.addEventListener('input', function (e) {
        searchQuery = (e.target.value || '').trim().toLowerCase();
        renderCanvas();
    });
    document.getElementById('cfg-btn-add-field')?.addEventListener('click', function () {
        openNewDraft('text', activeTabName);
    });

    // Keyboard shortcuts (cleaned up safely across PJAX)
    if (window.__cfgBuilderKeydown) {
        document.removeEventListener('keydown', window.__cfgBuilderKeydown);
    }
    window.__cfgBuilderKeydown = function (e) {
        if (!document.getElementById('cfg-builder-root')) return;
        if (e.key === 'Escape' && selectedFieldId !== null && !document.querySelector('.modal.show')) {
            closeInspector();
        }
        if ((e.ctrlKey || e.metaKey) && (e.key === 's' || e.key === 'S') && selectedFieldId !== null) {
            e.preventDefault();
            inspectorForm.requestSubmit ? inspectorForm.requestSubmit() : inspectorForm.dispatchEvent(new Event('submit'));
        }
    };
    document.addEventListener('keydown', window.__cfgBuilderKeydown);

    // Add / Rename Tab Modal
    let tabModalMode = 'add';
    let tabModalOldName = '';
    const tabModalTitle = document.getElementById('cfg-tab-modal-title');
    const tabModalInput = document.getElementById('cfg-tab-modal-input');
    const tabModalErr = document.getElementById('cfg-tab-modal-error');
    const tabModalSubmit = document.getElementById('cfg-tab-modal-submit');
    const tabModalForm = document.getElementById('cfg-tab-modal-form');

    function openAddTabModal() {
        tabModalMode = 'add';
        tabModalOldName = '';
        tabModalTitle.textContent = I18N.addTab;
        tabModalSubmit.textContent = I18N.createTab;
        tabModalInput.value = '';
        tabModalInput.classList.remove('is-invalid');
        bootstrap.Modal.getOrCreateInstance(tabModalEl).show();
        setTimeout(function () { tabModalInput.focus(); }, 180);
    }

    function openRenameTabModal(oldName) {
        tabModalMode = 'rename';
        tabModalOldName = oldName;
        tabModalTitle.textContent = I18N.renameTab;
        tabModalSubmit.textContent = I18N.save;
        tabModalInput.value = oldName;
        tabModalInput.classList.remove('is-invalid');
        bootstrap.Modal.getOrCreateInstance(tabModalEl).show();
        setTimeout(function () { tabModalInput.focus(); tabModalInput.select(); }, 180);
    }

    document.getElementById('cfg-btn-add-tab')?.addEventListener('click', openAddTabModal);
    document.getElementById('cfg-btn-quick-tab')?.addEventListener('click', openAddTabModal);
    document.getElementById('cfg-btn-rename-tab')?.addEventListener('click', function () {
        openRenameTabModal(activeTabName);
    });

    tabModalForm?.addEventListener('submit', function (e) {
        e.preventDefault();
        const clean = (tabModalInput.value || '').trim();
        if (!clean) {
            tabModalErr.textContent = I18N.tabNameRequired;
            tabModalInput.classList.add('is-invalid');
            return;
        }
        const exists = tabs.some(function (t) {
            return t.name.toLowerCase() === clean.toLowerCase() && (tabModalMode === 'add' || t.name !== tabModalOldName);
        });
        if (exists) {
            tabModalErr.textContent = I18N.tabExists;
            tabModalInput.classList.add('is-invalid');
            return;
        }

        if (tabModalMode === 'add') {
            tabs.push({ name: clean, fields: [] });
            activeTabName = clean;
            renderCanvas();
            if (selectedFieldId) syncTabSelect(ciTab.value);
            bootstrap.Modal.getInstance(tabModalEl)?.hide();
            return;
        }

        apiPost(ROUTES.renameTab, { old_tab: tabModalOldName, new_tab: clean })
            .then(function (res) {
                const t = findTabObj(tabModalOldName);
                if (t) {
                    t.name = clean;
                    t.fields.forEach(function (f) { f.tab = clean; });
                }
                if (activeTabName === tabModalOldName) activeTabName = clean;
                renderCanvas();
                if (selectedFieldId) syncTabSelect(clean);
                bootstrap.Modal.getInstance(tabModalEl)?.hide();
                if (window.admin && admin.toastr) admin.toastr.success(res.message);
            })
            .catch(function (err) {
                tabModalErr.textContent = err.message;
                tabModalInput.classList.add('is-invalid');
            });
    });

    // Delete Tab Modal
    let deletingTabName = '';
    const delTabDesc = document.getElementById('cfg-del-tab-desc');
    const delTabOptions = document.getElementById('cfg-del-tab-options');
    const delTargetSelect = document.getElementById('cfg-del-target-tab');

    function openDeleteTabModal(name) {
        const tab = findTabObj(name);
        if (!tab) return;
        deletingTabName = name;
        const others = tabs.filter(function (t) { return t.name !== name; });

        if (!tab.fields.length) {
            delTabDesc.textContent = (I18N.deleteTabEmptyDesc || 'Delete ":tab"?').replace(':tab', name);
            delTabOptions.classList.add('d-none');
        } else {
            delTabDesc.textContent = (I18N.deleteTabDesc || '').replace(':tab', name).replace(':count', String(tab.fields.length));
            delTabOptions.classList.remove('d-none');
            document.getElementById('cfg-del-mode-move').checked = others.length > 0;
            document.getElementById('cfg-del-mode-move').disabled = others.length === 0;
            document.getElementById('cfg-del-mode-delete').checked = others.length === 0;
            delTargetSelect.innerHTML = others.map(function (o) {
                return '<option value="' + escapeHtml(o.name) + '">' + escapeHtml(o.name) + '</option>';
            }).join('');
        }
        bootstrap.Modal.getOrCreateInstance(delTabModalEl).show();
    }

    document.getElementById('cfg-btn-delete-tab')?.addEventListener('click', function () {
        openDeleteTabModal(activeTabName);
    });

    document.getElementById('cfg-del-tab-confirm')?.addEventListener('click', function () {
        const tab = findTabObj(deletingTabName);
        if (!tab) return;

        if (!tab.fields.length) {
            tabs = tabs.filter(function (t) { return t.name !== deletingTabName; });
            if (!tabs.length) tabs.push({ name: STATE.defaultTab || 'General', fields: [] });
            activeTabName = tabs[0].name;
            renderCanvas();
            bootstrap.Modal.getInstance(delTabModalEl)?.hide();
            return;
        }

        const mode = document.getElementById('cfg-del-mode-delete').checked ? 'delete' : 'move';
        const target = delTargetSelect.value || (STATE.defaultTab || 'General');

        apiPost(ROUTES.deleteTab, { tab: deletingTabName, mode: mode, target_tab: target })
            .then(function (res) {
                if (mode === 'move') {
                    let dest = findTabObj(target);
                    if (!dest) {
                        dest = { name: target, fields: [] };
                        tabs.push(dest);
                    }
                    tab.fields.forEach(function (f) { f.tab = dest.name; dest.fields.push(f); });
                }
                tabs = tabs.filter(function (t) { return t.name !== deletingTabName; });
                if (!tabs.length) tabs.push({ name: STATE.defaultTab || 'General', fields: [] });
                activeTabName = mode === 'move' ? target : tabs[0].name;
                closeInspector();
                bootstrap.Modal.getInstance(delTabModalEl)?.hide();
                if (window.admin && admin.toastr) admin.toastr.success(res.message);
            })
            .catch(function (err) {
                if (window.admin && admin.toastr) admin.toastr.error(err.message);
            });
    });

    // Quick Presets Modal
    const presetsGrid = document.getElementById('cfg-presets-grid');
    function renderPresetsModal() {
        if (!presetsGrid) return;
        presetsGrid.innerHTML = (STATE.presets || []).map(function (p) {
            const fieldCount = (p.fields || []).filter(function (f) { return f.type !== 'section'; }).length;
            const chips = (p.fields || []).filter(function (f) { return f.type !== 'section'; }).slice(0, 6).map(function (f) {
                return '<span class="la-badge la-badge--neutral" style="font-size:0.68rem;">' + escapeHtml(f.label) + '</span>';
            }).join('');
            return '<div class="col-md-6">'
                + '<div class="cfg-preset-card">'
                + '<div>'
                + '<div class="d-flex align-items-center justify-content-between gap-2 mb-1">'
                + '<div class="fw-bold d-flex align-items-center gap-2" style="color:var(--la-text-strong);"><i class="' + escapeHtml(p.icon) + '"></i>' + escapeHtml(p.title) + '</div>'
                + '<span class="la-badge la-badge--neutral la-tabular">' + escapeHtml((I18N.presetFieldsCount || ':count').replace(':count', String(fieldCount))) + '</span>'
                + '</div>'
                + '<p class="small mb-2" style="color:var(--la-text-muted);">' + escapeHtml(p.description) + '</p>'
                + '<div class="d-flex flex-wrap gap-1">' + chips + '</div>'
                + '</div>'
                + '<div><button type="button" class="btn btn-sm btn-primary w-100 cfg-apply-preset-btn" data-preset="' + escapeHtml(p.key) + '">'
                + '<i class="icon-plus me-1"></i>' + escapeHtml(I18N.applyPreset) + '</button></div>'
                + '</div></div>';
        }).join('');

        presetsGrid.querySelectorAll('.cfg-apply-preset-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                btn.disabled = true;
                apiPost(ROUTES.applyPreset, { preset: btn.dataset.preset })
                    .then(function (res) {
                        const created = res.created || [];
                        if (created.length) {
                            let dest = findTabObj(res.tab);
                            if (!dest) {
                                dest = { name: res.tab, fields: [] };
                                tabs.push(dest);
                            }
                            created.forEach(function (f) { dest.fields.push(f); });
                            activeTabName = dest.name;
                            renderCanvas();
                        }
                        bootstrap.Modal.getInstance(presetsModalEl)?.hide();
                        if (window.admin && admin.toastr) admin.toastr.success(res.message);
                    })
                    .catch(function (err) {
                        if (window.admin && admin.toastr) admin.toastr.error(err.message);
                    })
                    .finally(function () { btn.disabled = false; });
            });
        });
    }

    document.getElementById('cfg-btn-presets')?.addEventListener('click', function () {
        renderPresetsModal();
        bootstrap.Modal.getOrCreateInstance(presetsModalEl).show();
    });

    // Initial render
    renderCanvas();
})();
</script>
