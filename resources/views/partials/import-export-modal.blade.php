<div class="modal fade" id="modal-cfg-import-export" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title d-flex align-items-center gap-2">
                    <i class="icon-file-export"></i>{{ trans('lavero-admin-config::config.import_export') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ trans('admin.close') }}"></button>
            </div>
            <div class="modal-body">
                <ul class="nav nav-tabs mb-3" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="cfg-ie-export-tab" data-bs-toggle="tab" data-bs-target="#cfg-ie-export-pane" type="button" role="tab">
                            <i class="icon-file-export"></i>{{ trans('lavero-admin-config::config.export_title') }}
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="cfg-ie-import-tab" data-bs-toggle="tab" data-bs-target="#cfg-ie-import-pane" type="button" role="tab">
                            <i class="icon-file-import"></i>{{ trans('lavero-admin-config::config.import_title') }}
                        </button>
                    </li>
                </ul>

                <div class="tab-content">
                    <div class="tab-pane fade show active" id="cfg-ie-export-pane" role="tabpanel">
                        <p class="small mb-3" style="color: var(--la-text-muted);">{{ trans('lavero-admin-config::config.export_desc') }}</p>
                        <div class="p-3 rounded mb-3" style="background: var(--la-surface-subtle); border: 1px solid var(--la-border);">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="cfg-export-secrets">
                                <label class="form-check-label fw-semibold" for="cfg-export-secrets">{{ trans('lavero-admin-config::config.include_secrets') }}</label>
                            </div>
                            <div class="form-text mt-1">{{ trans('lavero-admin-config::config.include_secrets_warn') }}</div>
                        </div>
                        <a href="{{ route('config.export') }}" data-base-href="{{ route('config.export') }}" id="cfg-export-download-link" class="btn btn-primary btn-sm no-ajax" download>
                            <i class="icon-download me-1"></i>{{ trans('lavero-admin-config::config.download_json') }}
                        </a>
                    </div>

                    <div class="tab-pane fade" id="cfg-ie-import-pane" role="tabpanel">
                        <form id="cfg-import-form" enctype="multipart/form-data">
                            @csrf
                            <p class="small mb-3" style="color: var(--la-text-muted);">{{ trans('lavero-admin-config::config.import_desc') }}</p>
                            <div class="mb-3">
                                <label class="form-label fw-semibold" for="cfg-import-file">{{ trans('lavero-admin-config::config.import_file') }}</label>
                                <input type="file" name="file" id="cfg-import-file" class="form-control" accept=".json,application/json">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold" for="cfg-import-json">{{ trans('lavero-admin-config::config.import_paste') }}</label>
                                <textarea name="json" id="cfg-import-json" rows="5" class="form-control font-monospace small" placeholder='{ "fields": [ ... ] }'></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">{{ trans('lavero-admin-config::config.import_mode') }}</label>
                                <div class="d-flex flex-column gap-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="mode" id="cfg-mode-merge" value="merge" checked>
                                        <label class="form-check-label" for="cfg-mode-merge">{{ trans('lavero-admin-config::config.mode_merge') }}</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="mode" id="cfg-mode-schema" value="schema_only">
                                        <label class="form-check-label" for="cfg-mode-schema">{{ trans('lavero-admin-config::config.mode_schema') }}</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="mode" id="cfg-mode-values" value="values_only">
                                        <label class="form-check-label" for="cfg-mode-values">{{ trans('lavero-admin-config::config.mode_values') }}</label>
                                    </div>
                                </div>
                            </div>
                            <div class="alert alert-danger py-2 small d-none" id="cfg-import-error"></div>
                            <button type="submit" class="btn btn-primary btn-sm" id="cfg-import-submit">
                                <i class="icon-upload me-1"></i>{{ trans('lavero-admin-config::config.import_run') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script data-exec-on-popstate>
(function () {
    function cleanupModalBackdrops() {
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
        current.addEventListener('hidden.bs.modal', cleanupModalBackdrops);
        return current;
    }

    const modalEl = mountModal('modal-cfg-import-export');
    const openBtn = document.getElementById('cfg-btn-open-ie');
    if (openBtn && !openBtn.dataset.cfgIeBound) {
        openBtn.dataset.cfgIeBound = '1';
        openBtn.addEventListener('click', function () {
            if (modalEl && window.bootstrap && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        });
    }

    const secretCheck = document.getElementById('cfg-export-secrets');
    const downloadLink = document.getElementById('cfg-export-download-link');
    if (secretCheck && downloadLink && !secretCheck.dataset.cfgBound) {
        secretCheck.dataset.cfgBound = '1';
        secretCheck.addEventListener('change', function () {
            const base = downloadLink.dataset.baseHref || '';
            downloadLink.setAttribute('href', secretCheck.checked ? base + '?include_secrets=1' : base);
        });
    }

    const importForm = document.getElementById('cfg-import-form');
    if (importForm && !importForm.dataset.cfgBound) {
        importForm.dataset.cfgBound = '1';
        importForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const errBox = document.getElementById('cfg-import-error');
            const submitBtn = document.getElementById('cfg-import-submit');
            if (errBox) errBox.classList.add('d-none');
            if (submitBtn) submitBtn.disabled = true;

            const fd = new FormData(importForm);
            fetch('{{ route("config.import") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: fd
            })
                .then(function (r) { return r.json().then(function (data) { return { ok: r.ok, data: data }; }); })
                .then(function (res) {
                    if (!res.ok || !res.data.status) {
                        if (errBox) {
                            errBox.textContent = res.data.message || '{{ trans("lavero-admin-config::config.import_invalid") }}';
                            errBox.classList.remove('d-none');
                        }
                        return;
                    }
                    if (window.admin && admin.toastr) admin.toastr.success(res.data.message);
                    if (modalEl && window.bootstrap && bootstrap.Modal) {
                        bootstrap.Modal.getInstance(modalEl)?.hide();
                    }
                    setTimeout(function () { window.location.reload(); }, 350);
                })
                .catch(function () {
                    if (errBox) {
                        errBox.textContent = '{{ trans("lavero-admin-config::config.save_error") }}';
                        errBox.classList.remove('d-none');
                    }
                })
                .finally(function () {
                    if (submitBtn) submitBtn.disabled = false;
                });
        });
    }
})();
</script>
