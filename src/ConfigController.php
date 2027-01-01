<?php

namespace LaveroAdmin\Admin\Config;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use LaveroAdmin\Admin\Controllers\HasResourceActions;
use LaveroAdmin\Admin\Facades\Admin;
use LaveroAdmin\Admin\Form;
use LaveroAdmin\Admin\Grid;
use LaveroAdmin\Admin\Layout\Content;
use LaveroAdmin\Admin\Show;

/**
 * Controller managing the Settings Form, Visual Form Builder Studio, Grid Table, and Import/Export.
 */
class ConfigController
{
    use HasResourceActions;

    /**
     * Render the main tabbed Settings Form view.
     *
     * @param Request $request Incoming HTTP request.
     * @param Content $content Admin content layout builder.
     *
     * @return Content
     */
    public function index(Request $request, Content $content): Content
    {
        $fields = ConfigModel::query()->ordered()->get();
        $defaultTab = (string) trans('lavero-admin-config::config.default_tab');

        $tabs = $fields->groupBy(function (ConfigModel $field) use ($defaultTab): string {
            $tab = trim((string) $field->tab);
            return $tab !== '' ? $tab : $defaultTab;
        });

        $tabKeys = $tabs->keys()->values()->all();
        $requestedTab = (string) ($request->session()->get('_active_tab') ?: $request->query('tab', ''));
        $activeTab = in_array($requestedTab, $tabKeys, true)
            ? $requestedTab
            : ($tabKeys[0] ?? $defaultTab);

        return $content
            ->header(trans('lavero-admin-config::config.config'))
            ->description(trans('lavero-admin-config::config.settings_form'))
            ->body(view('lavero-admin-config::form', [
                'tabs'       => $tabs,
                'fields'     => $fields,
                'defaultTab' => $defaultTab,
                'activeTab'  => $activeTab,
                'presets'    => ConfigModel::getPresets(),
                'fieldTypes' => ConfigModel::getFieldTypeLabels(),
                'isCached'   => $this->isCacheActive(),
            ])->render());
    }

    /**
     * Render the raw key/value Grid table view with shared subnavigation.
     *
     * @param Content $content Admin content layout builder.
     *
     * @return Content
     */
    public function table(Content $content): Content
    {
        return $content
            ->header(trans('lavero-admin-config::config.config'))
            ->description(trans('lavero-admin-config::config.table_desc'))
            ->body(view('lavero-admin-config::partials.subnav', [
                'active'   => 'table',
                'isCached' => $this->isCacheActive(),
            ])->render() . view('lavero-admin-config::partials.import-export-modal')->render() . $this->grid()->render());
    }

    /**
     * Validate and save all submitted values from the Settings Form.
     *
     * @param Request $request Incoming HTTP request.
     *
     * @return RedirectResponse
     */
    public function saveForm(Request $request): RedirectResponse
    {
        $fields = ConfigModel::query()->ordered()->get();
        $values = (array) $request->input('fields', []);
        $clearFiles = (array) $request->input('clear_fields', []);
        $disk = (string) config('admin.upload.disk', 'public');
        $defaultTab = (string) trans('lavero-admin-config::config.default_tab');
        $activeTab = trim((string) $request->input('_active_tab', ''));

        $errors = [];
        $firstErrorTab = null;

        foreach ($fields as $field) {
            if ($field->isStructural()) {
                continue;
            }

            $idKey = (string) $field->id;
            $type = $field->type ?: 'text';
            $opts = is_array($field->options) ? $field->options : [];
            $label = $field->label ?: $field->name;
            $errorKey = "fields.{$idKey}";
            $fieldTab = trim((string) $field->tab) !== '' ? trim((string) $field->tab) : $defaultTab;

            $rawVal = $values[$idKey] ?? null;
            $isClearing = !empty($clearFiles[$idKey]);
            $hasUploadedFile = $request->hasFile("files.{$idKey}");

            $addError = function (string $message) use (&$errors, &$firstErrorTab, $errorKey, $fieldTab): void {
                if (!isset($errors[$errorKey])) {
                    $errors[$errorKey] = $message;
                }
                if ($firstErrorTab === null) {
                    $firstErrorTab = $fieldTab;
                }
            };

            // Required validation
            if (!empty($opts['required'])) {
                if ($type === 'switch') {
                    // Switches always have a valid boolean value.
                } elseif ($type === 'password') {
                    $willHaveValue = (!$isClearing && (string) $field->value !== '') || ($rawVal !== null && (string) $rawVal !== '');
                    if (!$willHaveValue) {
                        $addError(trans('lavero-admin-config::config.validation_required', ['label' => $label]));
                    }
                } elseif (in_array($type, ['image', 'file'], true)) {
                    $willHaveFile = $hasUploadedFile || (!$isClearing && (string) $field->value !== '');
                    if (!$willHaveFile) {
                        $addError(trans('lavero-admin-config::config.validation_required', ['label' => $label]));
                    }
                } elseif ($type === 'checkbox') {
                    $selected = array_filter((array) $rawVal, static fn ($v) => $v !== null && $v !== '');
                    if (empty($selected)) {
                        $addError(trans('lavero-admin-config::config.validation_required', ['label' => $label]));
                    }
                } elseif ($type === 'tags') {
                    $tags = $this->parseTagsInput($rawVal);
                    if (empty($tags)) {
                        $addError(trans('lavero-admin-config::config.validation_required', ['label' => $label]));
                    }
                } elseif ($rawVal === null || trim((string) $rawVal) === '') {
                    $addError(trans('lavero-admin-config::config.validation_required', ['label' => $label]));
                }
            }

            // Type-specific validation when a value is supplied
            if (!in_array($type, ['switch', 'checkbox', 'tags', 'image', 'file', 'password'], true)) {
                $strVal = is_string($rawVal) ? trim($rawVal) : (is_numeric($rawVal) ? (string) $rawVal : '');

                if ($strVal !== '') {
                    if ($type === 'email' && !filter_var($strVal, FILTER_VALIDATE_EMAIL)) {
                        $addError(trans('lavero-admin-config::config.validation_email', ['label' => $label]));
                    } elseif ($type === 'url' && !filter_var($strVal, FILTER_VALIDATE_URL)) {
                        $addError(trans('lavero-admin-config::config.validation_url', ['label' => $label]));
                    } elseif ($type === 'number' || $type === 'range') {
                        if (!is_numeric($strVal)) {
                            $addError(trans('lavero-admin-config::config.validation_numeric', ['label' => $label]));
                        } else {
                            $numVal = (float) $strVal;
                            if (isset($opts['min']) && $opts['min'] !== '' && $opts['min'] !== null && $numVal < (float) $opts['min']) {
                                $addError(trans('lavero-admin-config::config.validation_min', ['label' => $label, 'min' => $opts['min']]));
                            }
                            if (isset($opts['max']) && $opts['max'] !== '' && $opts['max'] !== null && $numVal > (float) $opts['max']) {
                                $addError(trans('lavero-admin-config::config.validation_max', ['label' => $label, 'max' => $opts['max']]));
                            }
                        }
                    } elseif ($type === 'json') {
                        json_decode($strVal, true);
                        if (json_last_error() !== JSON_ERROR_NONE) {
                            $addError(trans('lavero-admin-config::config.validation_json', ['label' => $label]));
                        }
                    }

                    // Optional custom Laravel validation rules defined by admin
                    $customRules = trim((string) ($opts['rules'] ?? ''));
                    if ($customRules !== '' && !isset($errors[$errorKey])) {
                        try {
                            $validator = Validator::make(['v' => $strVal], ['v' => $customRules], [], ['v' => $label]);
                            if ($validator->fails()) {
                                $addError((string) $validator->errors()->first('v'));
                            }
                        } catch (\Throwable) {
                            // Ignore malformed custom rule so saving never crashes with 500
                        }
                    }
                }
            }
        }

        if (!empty($errors)) {
            return redirect()
                ->route('config.index')
                ->withErrors($errors)
                ->withInput()
                ->with('_active_tab', $firstErrorTab ?: $activeTab);
        }

        foreach ($fields as $field) {
            if ($field->isStructural()) {
                continue;
            }

            $idKey = (string) $field->id;
            $type = $field->type ?: 'text';

            if ($type === 'switch') {
                $field->value = !empty($values[$idKey]) ? '1' : '0';
                $field->save();
                continue;
            }

            if ($type === 'checkbox') {
                $selected = array_values(array_filter((array) ($values[$idKey] ?? []), static fn ($v) => $v !== null && $v !== ''));
                $field->value = json_encode($selected, JSON_UNESCAPED_UNICODE);
                $field->save();
                continue;
            }

            if ($type === 'tags') {
                $tags = $this->parseTagsInput($values[$idKey] ?? []);
                $field->value = json_encode($tags, JSON_UNESCAPED_UNICODE);
                $field->save();
                continue;
            }

            if ($type === 'password') {
                if (!empty($clearFiles[$idKey])) {
                    $field->value = '';
                    $field->save();
                } else {
                    $newVal = $values[$idKey] ?? null;
                    if ($newVal !== null && $newVal !== '') {
                        $field->value = (string) $newVal;
                        $field->save();
                    }
                }
                continue;
            }

            if (in_array($type, ['image', 'file'], true)) {
                $oldPath = (string) ($field->value ?? '');

                if (!empty($clearFiles[$idKey])) {
                    $this->deleteStoredFile($disk, $oldPath);
                    $field->value = '';
                    $field->save();
                    $oldPath = '';
                }

                if ($request->hasFile("files.{$idKey}")) {
                    $uploaded = $request->file("files.{$idKey}");
                    if ($uploaded && $uploaded->isValid()) {
                        $clientExt = strtolower((string) $uploaded->getClientOriginalExtension());
                        $guessedExt = strtolower((string) ($uploaded->guessExtension() ?: ''));

                        if ($type === 'image') {
                            $allowedImg = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                            if (!in_array($clientExt, $allowedImg, true) || ($guessedExt !== '' && !in_array($guessedExt, $allowedImg, true))) {
                                admin_toastr('Invalid image file type.', 'error');
                                continue;
                            }
                        } else {
                            $denied = class_exists(\LaveroAdmin\Admin\Form\Field\Traits\UploadField::class)
                                ? \LaveroAdmin\Admin\Form\Field\Traits\UploadField::getDeniedExtensions()
                                : ['php', 'php3', 'php4', 'php5', 'php7', 'php8', 'phtml', 'phar', 'htaccess', 'html', 'htm', 'svg', 'svgz', 'js', 'sh'];
                            if (($clientExt !== '' && in_array($clientExt, $denied, true))
                                || ($guessedExt !== '' && in_array($guessedExt, $denied, true))
                            ) {
                                admin_toastr('Disallowed file type.', 'error');
                                continue;
                            }
                        }

                        if ($oldPath !== '') {
                            $this->deleteStoredFile($disk, $oldPath);
                        }

                        $path = $uploaded->store('config', $disk);
                        $field->value = $path;
                        $field->save();
                    }
                }
                continue;
            }

            if (array_key_exists($idKey, $values)) {
                $field->value = $values[$idKey];
                $field->save();
            }
        }

        Config::flush();
        admin_toastr(trans('lavero-admin-config::config.saved_success'), 'success');

        return redirect()
            ->route('config.index')
            ->with('_active_tab', $activeTab);
    }

    /**
     * Render the Visual Form Builder Studio view.
     *
     * @param Content $content Admin content layout builder.
     *
     * @return Content
     */
    public function builder(Content $content): Content
    {
        $fields = ConfigModel::query()->ordered()->get();
        $defaultTab = (string) trans('lavero-admin-config::config.default_tab');

        $tabs = $fields->groupBy(function (ConfigModel $field) use ($defaultTab): string {
            $tab = trim((string) $field->tab);
            return $tab !== '' ? $tab : $defaultTab;
        });

        if ($tabs->isEmpty()) {
            $tabs = collect([$defaultTab => collect()]);
        }

        $tabsData = [];
        foreach ($tabs as $tabName => $tabFields) {
            $tabsData[] = [
                'name'   => (string) $tabName,
                'fields' => $tabFields->map(fn (ConfigModel $f) => $f->toBuilderPayload($defaultTab))->values()->all(),
            ];
        }

        return $content
            ->header(trans('lavero-admin-config::config.form_builder'))
            ->description(trans('lavero-admin-config::config.builder_desc'))
            ->body(view('lavero-admin-config::builder', [
                'tabs'          => $tabs,
                'tabsData'      => $tabsData,
                'fields'        => $fields,
                'fieldTypes'    => ConfigModel::getFieldTypeLabels(),
                'fieldGroups'   => ConfigModel::FIELD_GROUPS,
                'fieldTypeMeta' => ConfigModel::getFieldTypeMeta(),
                'presets'       => ConfigModel::getPresets(),
                'defaultTab'    => $defaultTab,
                'isCached'      => $this->isCacheActive(),
            ])->render());
    }

    /**
     * Create or update a setting field definition from the Visual Form Builder.
     *
     * @param Request $request Incoming HTTP request.
     *
     * @return JsonResponse|RedirectResponse
     */
    public function saveField(Request $request): JsonResponse|RedirectResponse
    {
        $defaultTab = (string) trans('lavero-admin-config::config.default_tab');
        $id = $request->input('id') ? (int) $request->input('id') : null;
        $type = (string) $request->input('type', 'text');

        if (!array_key_exists($type, ConfigModel::FIELD_TYPES)) {
            $type = 'text';
        }

        $name = trim((string) $request->input('name', ''));
        if ($type === 'section' && $name === '') {
            $name = '_section_' . time() . '_' . random_int(100, 999);
        }

        $model = new ConfigModel();
        $connection = $model->getConnectionName();
        $table = $model->getTable();
        $uniqueRule = Rule::unique($connection ? "{$connection}.{$table}" : $table, 'name');
        if ($id) {
            $uniqueRule->ignore($id);
        }

        $validator = Validator::make(
            ['name' => $name, 'type' => $type],
            [
                'name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z0-9._-]+$/', $uniqueRule],
                'type' => ['required', 'string', 'max:32'],
            ],
            [
                'name.regex'  => trans('lavero-admin-config::config.key_invalid'),
                'name.unique' => trans('lavero-admin-config::config.key_unique'),
            ]
        );

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status'  => false,
                    'message' => (string) $validator->errors()->first(),
                    'errors'  => $validator->errors()->toArray(),
                ], 422);
            }

            return redirect()->route('config.builder')->withErrors($validator)->withInput();
        }

        $field = $id ? ConfigModel::findOrFail($id) : new ConfigModel();
        $isNew = !$field->exists;

        $width = $type === 'section' ? 12 : (int) $request->input('width', 12);
        if (!in_array($width, [4, 6, 12], true)) {
            $width = 12;
        }

        $rows = max(2, min(30, (int) $request->input('rows', 4)));
        $minRaw = $request->input('min', '');
        $maxRaw = $request->input('max', '');
        $stepRaw = $request->input('step', '');

        $options = [
            'placeholder' => trim((string) $request->input('placeholder', '')),
            'choices'     => (string) $request->input('choices', ''),
            'rows'        => $rows,
            'min'         => ($minRaw !== '' && $minRaw !== null) ? $minRaw : null,
            'max'         => ($maxRaw !== '' && $maxRaw !== null) ? $maxRaw : null,
            'step'        => ($stepRaw !== '' && $stepRaw !== null) ? $stepRaw : null,
            'required'    => ($type === 'section' || $type === 'switch') ? false : $request->boolean('required'),
            'default'     => (string) $request->input('default', ''),
            'width'       => $width,
            'prefix'      => trim((string) $request->input('prefix', '')),
            'suffix'      => trim((string) $request->input('suffix', '')),
            'rules'       => $type === 'section' ? '' : trim((string) $request->input('rules', '')),
            'decode_json' => $type === 'json' ? $request->boolean('decode_json') : false,
            'on_label'    => trim((string) $request->input('on_label', '')),
            'off_label'   => trim((string) $request->input('off_label', '')),
            'accept'      => trim((string) $request->input('accept', '')),
        ];

        $tab = trim((string) $request->input('tab', ''));

        $field->name = $name;
        $field->label = trim((string) $request->input('label', '')) ?: null;
        $field->tab = $tab !== '' ? $tab : null;
        $field->type = $type;
        $field->description = trim((string) $request->input('description', '')) ?: null;
        $field->sort = (int) $request->input('sort', $isNew ? ((int) ConfigModel::max('sort') + 10) : $field->sort);
        $field->options = $options;

        if ($isNew && $field->value === null) {
            if ($type === 'section') {
                $field->value = '';
            } elseif ($type === 'switch') {
                $field->value = filter_var($options['default'], FILTER_VALIDATE_BOOLEAN) ? '1' : '0';
            } elseif ($type === 'checkbox' || $type === 'tags') {
                $field->value = json_encode($this->parseTagsInput($options['default']), JSON_UNESCAPED_UNICODE);
            } else {
                $field->value = $options['default'] !== '' ? $options['default'] : '';
            }
        }

        $field->save();
        Config::flush();

        if ($request->expectsJson()) {
            return response()->json([
                'status'  => true,
                'is_new'  => $isNew,
                'message' => trans('lavero-admin-config::config.field_saved'),
                'field'   => $field->toBuilderPayload($defaultTab),
            ]);
        }

        admin_toastr(trans('lavero-admin-config::config.field_saved'), 'success');

        return redirect()->route('config.builder');
    }

    /**
     * Duplicate an existing field with a unique key.
     *
     * @param Request $request Incoming HTTP request.
     *
     * @return JsonResponse
     */
    public function duplicateField(Request $request): JsonResponse
    {
        $id = (int) $request->input('id');
        $source = ConfigModel::findOrFail($id);
        $defaultTab = (string) trans('lavero-admin-config::config.default_tab');

        $base = $source->name . '_copy';
        $newKey = $base;
        $counter = 2;
        while (ConfigModel::where('name', $newKey)->exists()) {
            $newKey = $base . '_' . $counter;
            $counter++;
        }

        $clone = $source->replicate();
        $clone->name = $newKey;
        $clone->label = $source->label
            ? $source->label . ' ' . trans('lavero-admin-config::config.copy_suffix')
            : null;
        $clone->sort = (int) $source->sort + 1;

        if (in_array($source->type, ['password', 'image', 'file'], true)) {
            $clone->value = '';
        }

        $clone->save();
        Config::flush();

        return response()->json([
            'status'  => true,
            'message' => trans('lavero-admin-config::config.field_duplicated'),
            'field'   => $clone->toBuilderPayload($defaultTab),
        ]);
    }

    /**
     * Persist drag-and-drop sort order and tab assignments inside a transaction.
     *
     * @param Request $request Incoming HTTP request.
     *
     * @return JsonResponse
     */
    public function saveOrder(Request $request): JsonResponse
    {
        $items = (array) $request->input('items', []);
        $model = new ConfigModel();
        $connection = $model->getConnectionName() ?: config('database.default');

        DB::connection($connection)->transaction(function () use ($items): void {
            foreach ($items as $item) {
                if (empty($item['id'])) {
                    continue;
                }
                $tab = isset($item['tab']) ? trim((string) $item['tab']) : '';
                ConfigModel::where('id', (int) $item['id'])->update([
                    'sort' => (int) ($item['sort'] ?? 0),
                    'tab'  => $tab !== '' ? $tab : null,
                ]);
            }
        });

        Config::flush();

        return response()->json([
            'status'  => true,
            'message' => trans('lavero-admin-config::config.order_saved'),
        ]);
    }

    /**
     * Delete a setting field from the Visual Form Builder.
     *
     * @param Request $request Incoming HTTP request.
     *
     * @return JsonResponse|RedirectResponse
     */
    public function deleteField(Request $request): JsonResponse|RedirectResponse
    {
        $id = (int) $request->input('id');
        if ($id > 0) {
            $field = ConfigModel::find($id);
            if ($field) {
                if (in_array($field->type, ['image', 'file'], true) && !empty($field->value)) {
                    $disk = (string) config('admin.upload.disk', 'public');
                    $this->deleteStoredFile($disk, (string) $field->value);
                }
                $field->delete();
            }
        }

        Config::flush();

        if ($request->expectsJson()) {
            return response()->json([
                'status'  => true,
                'message' => trans('lavero-admin-config::config.field_deleted'),
            ]);
        }

        admin_toastr(trans('lavero-admin-config::config.field_deleted'), 'success');

        return redirect()->route('config.builder');
    }

    /**
     * Rename a tab across all assigned configuration fields.
     *
     * @param Request $request Incoming HTTP request.
     *
     * @return JsonResponse
     */
    public function renameTab(Request $request): JsonResponse
    {
        $defaultTab = (string) trans('lavero-admin-config::config.default_tab');
        $oldTab = trim((string) $request->input('old_tab', ''));
        $newTab = trim((string) $request->input('new_tab', ''));

        if ($oldTab === '' || $newTab === '' || mb_strlen($newTab) > 100) {
            return response()->json([
                'status'  => false,
                'message' => trans('lavero-admin-config::config.tab_name_required'),
            ], 422);
        }

        if (mb_strtolower($oldTab) !== mb_strtolower($newTab)) {
            $existingTabs = ConfigModel::query()
                ->select('tab')
                ->distinct()
                ->pluck('tab')
                ->map(fn ($t) => trim((string) $t) !== '' ? trim((string) $t) : $defaultTab)
                ->map(fn ($t) => mb_strtolower($t))
                ->all();

            if (in_array(mb_strtolower($newTab), $existingTabs, true)) {
                return response()->json([
                    'status'  => false,
                    'message' => trans('lavero-admin-config::config.tab_exists'),
                ], 422);
            }
        }

        $query = ConfigModel::query()->where(function ($q) use ($oldTab, $defaultTab): void {
            $q->where('tab', $oldTab);
            if ($oldTab === $defaultTab) {
                $q->orWhereNull('tab')->orWhere('tab', '');
            }
        });

        $query->update(['tab' => $newTab]);
        Config::flush();

        return response()->json([
            'status'  => true,
            'old_tab' => $oldTab,
            'new_tab' => $newTab,
            'message' => trans('lavero-admin-config::config.tab_renamed'),
        ]);
    }

    /**
     * Delete a tab by either moving its fields to another tab or deleting them.
     *
     * @param Request $request Incoming HTTP request.
     *
     * @return JsonResponse
     */
    public function deleteTab(Request $request): JsonResponse
    {
        $defaultTab = (string) trans('lavero-admin-config::config.default_tab');
        $tab = trim((string) $request->input('tab', ''));
        $mode = (string) $request->input('mode', 'move');
        $targetTab = trim((string) $request->input('target_tab', ''));

        if ($tab === '') {
            return response()->json([
                'status'  => false,
                'message' => trans('lavero-admin-config::config.tab_name_required'),
            ], 422);
        }

        $query = ConfigModel::query()->where(function ($q) use ($tab, $defaultTab): void {
            $q->where('tab', $tab);
            if ($tab === $defaultTab) {
                $q->orWhereNull('tab')->orWhere('tab', '');
            }
        });

        if ($mode === 'delete') {
            $disk = (string) config('admin.upload.disk', 'public');
            $files = (clone $query)->whereIn('type', ['image', 'file'])->pluck('value');
            foreach ($files as $path) {
                $this->deleteStoredFile($disk, (string) $path);
            }
            $affected = $query->delete();
        } else {
            if ($targetTab === '' || mb_strtolower($targetTab) === mb_strtolower($tab)) {
                $targetTab = $defaultTab;
            }
            $affected = $query->update(['tab' => $targetTab]);
        }

        Config::flush();

        return response()->json([
            'status'   => true,
            'affected' => $affected,
            'message'  => trans('lavero-admin-config::config.tab_deleted'),
        ]);
    }

    /**
     * Apply a predefined preset group of fields without overwriting existing keys.
     *
     * @param Request $request Incoming HTTP request.
     *
     * @return JsonResponse
     */
    public function applyPreset(Request $request): JsonResponse
    {
        $presetKey = trim((string) $request->input('preset', ''));
        $presets = ConfigModel::getPresets();

        if (!isset($presets[$presetKey])) {
            return response()->json([
                'status'  => false,
                'message' => 'Preset not found.',
            ], 404);
        }

        $preset = $presets[$presetKey];
        $defaultTab = (string) trans('lavero-admin-config::config.default_tab');
        $tabName = (string) ($preset['tab'] ?? $defaultTab);
        $existingNames = ConfigModel::query()->pluck('name')->all();
        $nextSort = ((int) ConfigModel::max('sort')) + 10;

        $created = [];
        $skipped = 0;

        foreach ($preset['fields'] as $def) {
            if (in_array($def['name'], $existingNames, true)) {
                $skipped++;
                continue;
            }

            $field = ConfigModel::create([
                'name'        => $def['name'],
                'label'       => $def['label'] ?? null,
                'tab'         => $tabName,
                'type'        => $def['type'] ?? 'text',
                'value'       => $def['value'] ?? '',
                'description' => $def['description'] ?? null,
                'options'     => $def['options'] ?? ['width' => $def['width'] ?? 12],
                'sort'        => $nextSort,
            ]);

            $nextSort += 10;
            $created[] = $field->toBuilderPayload($defaultTab);
        }

        Config::flush();

        $message = empty($created)
            ? trans('lavero-admin-config::config.preset_all_exist', ['title' => $preset['title']])
            : trans('lavero-admin-config::config.preset_applied', [
                'title'   => $preset['title'],
                'created' => count($created),
                'skipped' => $skipped,
            ]);

        return response()->json([
            'status'  => true,
            'tab'     => $tabName,
            'created' => $created,
            'skipped' => $skipped,
            'message' => $message,
        ]);
    }

    /**
     * Export all settings schema and values as a downloadable JSON file.
     *
     * @param Request $request Incoming HTTP request.
     *
     * @return Response
     */
    public function export(Request $request): Response
    {
        $includeSecrets = $request->boolean('include_secrets');
        $fields = ConfigModel::query()->ordered()->get();

        $payload = [
            'version'     => '1.3.0',
            'exported_at' => gmdate('c'),
            'fields'      => $fields->map(function (ConfigModel $field) use ($includeSecrets): array {
                $isSecret = $field->type === 'password';

                return [
                    'name'        => $field->name,
                    'label'       => $field->label,
                    'tab'         => $field->tab,
                    'type'        => $field->type ?: 'text',
                    'value'       => ($isSecret && !$includeSecrets) ? null : $field->value,
                    'options'     => is_array($field->options) ? $field->options : [],
                    'description' => $field->description,
                    'sort'        => (int) $field->sort,
                ];
            })->values()->all(),
        ];

        $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}';
        $filename = 'lavero-config-' . gmdate('Y-m-d') . '.json';

        return response($json, 200, [
            'Content-Type'        => 'application/json; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Import settings schema and/or values from an uploaded JSON file or pasted JSON payload.
     *
     * @param Request $request Incoming HTTP request.
     *
     * @return JsonResponse|RedirectResponse
     */
    public function import(Request $request): JsonResponse|RedirectResponse
    {
        $mode = (string) $request->input('mode', 'merge');
        if (!in_array($mode, ['merge', 'schema_only', 'values_only'], true)) {
            $mode = 'merge';
        }

        $raw = '';
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            if ($file && $file->isValid() && $file->getSize() <= 2 * 1024 * 1024) {
                $raw = (string) file_get_contents($file->getRealPath());
            }
        } else {
            $raw = (string) $request->input('json', '');
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded) || !isset($decoded['fields']) || !is_array($decoded['fields'])) {
            $msg = trans('lavero-admin-config::config.import_invalid');
            if ($request->expectsJson()) {
                return response()->json(['status' => false, 'message' => $msg], 422);
            }
            admin_toastr($msg, 'error');
            return redirect()->back();
        }

        $created = 0;
        $updated = 0;
        $skipped = 0;

        foreach ($decoded['fields'] as $item) {
            if (!is_array($item)) {
                $skipped++;
                continue;
            }

            $name = trim((string) ($item['name'] ?? ''));
            if ($name === '' || !preg_match('/^[a-zA-Z0-9._-]+$/', $name)) {
                $skipped++;
                continue;
            }

            $type = (string) ($item['type'] ?? 'text');
            if (!array_key_exists($type, ConfigModel::FIELD_TYPES)) {
                $type = 'text';
            }

            $existing = ConfigModel::where('name', $name)->first();

            if ($mode === 'values_only') {
                if (!$existing || $existing->isStructural() || !array_key_exists('value', $item)) {
                    $skipped++;
                    continue;
                }
                if ($existing->type === 'password' && ($item['value'] === null || $item['value'] === '')) {
                    $skipped++;
                    continue;
                }
                $existing->value = $item['value'];
                $existing->save();
                $updated++;
                continue;
            }

            $schemaAttrs = [
                'label'       => isset($item['label']) ? (trim((string) $item['label']) ?: null) : null,
                'tab'         => isset($item['tab']) ? (trim((string) $item['tab']) ?: null) : null,
                'type'        => $type,
                'options'     => is_array($item['options'] ?? null) ? $item['options'] : [],
                'description' => isset($item['description']) ? (trim((string) $item['description']) ?: null) : null,
                'sort'        => isset($item['sort']) ? (int) $item['sort'] : 0,
            ];

            if ($existing) {
                $existing->fill($schemaAttrs);
                if ($mode === 'merge' && array_key_exists('value', $item)) {
                    $keepSecret = ($type === 'password' && ($item['value'] === null || $item['value'] === '') && (string) $existing->value !== '');
                    if (!$keepSecret) {
                        $existing->value = $item['value'];
                    }
                }
                $existing->save();
                $updated++;
            } else {
                $schemaAttrs['name'] = $name;
                $schemaAttrs['value'] = ($mode === 'merge' && array_key_exists('value', $item) && $item['value'] !== null)
                    ? $item['value']
                    : ($type === 'switch' ? '0' : ($type === 'checkbox' || $type === 'tags' ? '[]' : ''));
                ConfigModel::create($schemaAttrs);
                $created++;
            }
        }

        Config::flush();

        $message = trans('lavero-admin-config::config.import_success', [
            'created' => $created,
            'updated' => $updated,
            'skipped' => $skipped,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'status'  => true,
                'created' => $created,
                'updated' => $updated,
                'skipped' => $skipped,
                'message' => $message,
            ]);
        }

        admin_toastr($message, 'success');

        return redirect()->back();
    }

    /**
     * Clear and warm the runtime configuration cache.
     *
     * @param Request $request Incoming HTTP request.
     *
     * @return JsonResponse|RedirectResponse
     */
    public function flushCache(Request $request): JsonResponse|RedirectResponse
    {
        Config::flush();
        Config::load();

        $message = trans('lavero-admin-config::config.cache_cleared');

        if ($request->expectsJson()) {
            return response()->json([
                'status'    => true,
                'message'   => $message,
                'is_cached' => $this->isCacheActive(),
            ]);
        }

        admin_toastr($message, 'success');

        return redirect()->back();
    }

    /**
     * Render the edit form for a single configuration record.
     *
     * @param int|string $id      Record identifier.
     * @param Content    $content Admin content layout builder.
     *
     * @return Content
     */
    public function edit($id, Content $content): Content
    {
        return $content
            ->header(trans('lavero-admin-config::config.config'))
            ->description(trans('admin.edit'))
            ->body($this->form()->edit($id));
    }

    /**
     * Render the create form for a single configuration record.
     *
     * @param Content $content Admin content layout builder.
     *
     * @return Content
     */
    public function create(Content $content): Content
    {
        return $content
            ->header(trans('lavero-admin-config::config.config'))
            ->description(trans('admin.create'))
            ->body($this->form());
    }

    /**
     * Render the detail view for a single configuration record.
     *
     * @param int|string $id      Record identifier.
     * @param Content    $content Admin content layout builder.
     *
     * @return Content
     */
    public function show($id, Content $content): Content
    {
        return $content
            ->header(trans('lavero-admin-config::config.config'))
            ->description(trans('admin.detail'))
            ->body(Admin::show(ConfigModel::findOrFail($id), function (Show $show): void {
                $show->id();
                $show->name();
                $show->label();
                $show->tab();
                $show->type();
                $show->field('value', trans('lavero-admin-config::config.value'))->as(function ($value) {
                    return $this->type === 'password' && !empty($value) ? '••••••••' : $value;
                });
                $show->description();
                $show->sort();
                $show->created_at();
                $show->updated_at();
            }));
    }

    /**
     * Build the Grid definition for the raw configuration records table.
     *
     * @return Grid
     */
    public function grid(): Grid
    {
        $grid = new Grid(new ConfigModel());
        $typeLabels = ConfigModel::getFieldTypeLabels();

        $grid->model()->ordered();
        $grid->id('ID')->sortable();
        $grid->column('name', trans('lavero-admin-config::config.name'))->display(function ($name): string {
            return '<code class="la-code">' . e((string) $name) . '</code>';
        })->sortable();
        $grid->column('label', trans('lavero-admin-config::config.label'))->sortable();
        $grid->column('tab', trans('lavero-admin-config::config.tab'))->sortable();
        $grid->column('type', trans('lavero-admin-config::config.type'))->display(function ($type) use ($typeLabels): string {
            $label = $typeLabels[$type] ?? (string) $type;
            return '<span class="la-badge la-badge--neutral">' . e($label) . '</span>';
        })->sortable();
        $grid->column('value', trans('lavero-admin-config::config.value'))->display(function ($value) {
            if ($this->type === 'section') {
                return '<span class="text-muted">—</span>';
            }
            if ($this->type === 'password' && !empty($value)) {
                return '••••••••';
            }
            return \Illuminate\Support\Str::limit((string) $value, 80);
        });
        $grid->column('sort', trans('lavero-admin-config::config.sort'))->sortable();

        $grid->filter(function (Grid\Filter $filter) use ($typeLabels): void {
            $filter->like('name', trans('lavero-admin-config::config.name'));
            $filter->like('label', trans('lavero-admin-config::config.label'));
            $filter->like('tab', trans('lavero-admin-config::config.tab'));
            $filter->equal('type', trans('lavero-admin-config::config.type'))->select($typeLabels);
        });

        return $grid;
    }

    /**
     * Build the Form definition for creating/editing a raw configuration record.
     *
     * @return Form
     */
    public function form(): Form
    {
        $form = new Form(new ConfigModel());

        $form->display('id', __('admin.id'));
        $form->text('name', trans('lavero-admin-config::config.name'))
            ->rules('required|regex:/^[a-zA-Z0-9._-]+$/')
            ->creationRules(['unique:' . (new ConfigModel())->getTable() . ',name'])
            ->updateRules(['unique:' . (new ConfigModel())->getTable() . ',name,{{id}}']);
        $form->text('label', trans('lavero-admin-config::config.label'));
        $form->text('tab', trans('lavero-admin-config::config.tab'));
        $form->select('type', trans('lavero-admin-config::config.type'))
            ->options(ConfigModel::getFieldTypeLabels())
            ->default('text');
        $form->textarea('value', trans('lavero-admin-config::config.value'));
        $form->textarea('description', trans('lavero-admin-config::config.description'));
        $form->number('sort', trans('lavero-admin-config::config.sort'))->default(0);

        $form->display('created_at');
        $form->display('updated_at');

        return $form;
    }

    /**
     * Parse tags input (JSON string, comma-separated string, or array) into a clean string list.
     *
     * @param mixed $raw Raw input value.
     *
     * @return array<int, string>
     */
    private function parseTagsInput(mixed $raw): array
    {
        if (is_array($raw)) {
            $items = $raw;
        } elseif (is_string($raw)) {
            $trimmed = trim($raw);
            if ($trimmed === '') {
                return [];
            }
            $decoded = json_decode($trimmed, true);
            $items = is_array($decoded) ? $decoded : explode(',', $trimmed);
        } else {
            return [];
        }

        $clean = [];
        foreach ($items as $item) {
            $str = trim((string) $item);
            if ($str !== '' && !in_array($str, $clean, true)) {
                $clean[] = $str;
            }
        }

        return $clean;
    }

    /**
     * Safely remove an uploaded file inside the `config/` directory of the configured disk.
     *
     * @param string      $disk Storage disk name.
     * @param string|null $path Stored relative file path.
     *
     * @return void
     */
    private function deleteStoredFile(string $disk, ?string $path): void
    {
        $clean = trim((string) $path);
        if ($clean === '' || !str_starts_with($clean, 'config/') || str_contains($clean, '..')) {
            return;
        }

        try {
            $storage = Storage::disk($disk);
            if ($storage->exists($clean)) {
                $storage->delete($clean);
            }
        } catch (\Throwable) {
            // Ignore storage deletion failures
        }
    }

    /**
     * Check whether the forever-cache key currently exists in the cache store.
     *
     * @return bool
     */
    private function isCacheActive(): bool
    {
        try {
            return Cache::has(ConfigModel::CACHE_KEY);
        } catch (\Throwable) {
            return false;
        }
    }
}
