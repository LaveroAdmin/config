<?php

namespace LaveroAdmin\Admin\Config;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Eloquent model representing a dynamic configuration field stored in database.
 */
class ConfigModel extends Model
{
    /**
     * Forever-cache key used to store resolved runtime config values.
     *
     * @var string
     */
    public const CACHE_KEY = 'lavero_admin_config_all';

    /**
     * Supported field types with fallback English labels.
     *
     * @var array<string, string>
     */
    public const FIELD_TYPES = [
        'text'     => 'Text',
        'textarea' => 'Textarea',
        'number'   => 'Number',
        'range'    => 'Range Slider',
        'switch'   => 'Switch (Boolean)',
        'select'   => 'Select Dropdown',
        'radio'    => 'Radio Buttons',
        'checkbox' => 'Checkboxes (Multi)',
        'tags'     => 'Tags (List)',
        'email'    => 'Email',
        'url'      => 'URL',
        'tel'      => 'Phone',
        'password' => 'Password / Secret',
        'color'    => 'Color Picker',
        'date'     => 'Date',
        'datetime' => 'Date & Time',
        'image'    => 'Image Upload',
        'file'     => 'File Upload',
        'json'     => 'JSON',
        'code'     => 'Code / Snippet',
        'section'  => 'Section Header',
    ];

    /**
     * Palette group definitions mapping group keys to field type identifiers.
     *
     * @var array<string, array<int, string>>
     */
    public const FIELD_GROUPS = [
        'basic'  => ['text', 'textarea', 'number', 'range', 'switch'],
        'choice' => ['select', 'radio', 'checkbox', 'tags'],
        'data'   => ['email', 'url', 'tel', 'password', 'color', 'date', 'datetime'],
        'media'  => ['image', 'file', 'json', 'code'],
        'layout' => ['section'],
    ];

    /**
     * FontAwesome icon class mapping for each field type.
     *
     * @var array<string, string>
     */
    public const FIELD_ICONS = [
        'text'     => 'icon-font',
        'textarea' => 'icon-align-left',
        'number'   => 'icon-hashtag',
        'range'    => 'icon-sliders-h',
        'switch'   => 'icon-toggle-on',
        'select'   => 'icon-list',
        'radio'    => 'icon-dot-circle',
        'checkbox' => 'icon-check-square',
        'tags'     => 'icon-tags',
        'email'    => 'icon-envelope',
        'url'      => 'icon-link',
        'tel'      => 'icon-phone',
        'password' => 'icon-lock',
        'color'    => 'icon-palette',
        'date'     => 'icon-calendar-alt',
        'datetime' => 'icon-clock',
        'image'    => 'icon-image',
        'file'     => 'icon-file',
        'json'     => 'icon-code',
        'code'     => 'icon-file-code',
        'section'  => 'icon-heading',
    ];

    /**
     * Mass-assignable attributes.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'label',
        'tab',
        'type',
        'value',
        'options',
        'description',
        'sort',
    ];

    /**
     * Attribute type casts.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'options' => 'array',
        'sort'    => 'integer',
    ];

    /**
     * Create a new model instance bound to the configured connection and table.
     *
     * @param array<string, mixed> $attributes Initial model attributes.
     */
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $this->setConnection(config('admin.database.connection') ?: config('database.default'));
        $this->setTable(config('admin.extensions.config.table', 'admin_config'));
    }

    /**
     * Normalize attribute value before storing in the database.
     *
     * @param mixed $value Raw value assigned to the model.
     *
     * @return void
     */
    public function setValueAttribute(mixed $value = null): void
    {
        if (is_array($value)) {
            $this->attributes['value'] = json_encode($value, JSON_UNESCAPED_UNICODE);
            return;
        }

        if (config('admin.extensions.config.valueEmptyStringAllowed', false)) {
            $this->attributes['value'] = is_null($value) ? '' : $value;
        } else {
            $this->attributes['value'] = $value;
        }
    }

    /**
     * Determine whether this record is a structural layout element rather than a config key.
     *
     * @return bool
     */
    public function isStructural(): bool
    {
        return ($this->type ?: 'text') === 'section';
    }

    /**
     * Return the normalized Bootstrap 12-column width for this field.
     *
     * @return int
     */
    public function getWidth(): int
    {
        if ($this->isStructural()) {
            return 12;
        }

        $opts = is_array($this->options) ? $this->options : [];
        $width = (int) ($opts['width'] ?? 12);

        return in_array($width, [4, 6, 12], true) ? $width : 12;
    }

    /**
     * Scope query to default builder display ordering.
     *
     * @param Builder $query Eloquent query builder instance.
     *
     * @return Builder
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort')->orderBy('id');
    }

    /**
     * Return the runtime-typed value suitable for Laravel's config repository.
     *
     * @return mixed
     */
    public function getTypedValue(): mixed
    {
        $val = $this->value;
        $type = $this->type ?: 'text';

        if ($type === 'section') {
            return null;
        }

        if ($type === 'switch') {
            return filter_var($val, FILTER_VALIDATE_BOOLEAN);
        }

        if ($type === 'checkbox' || $type === 'tags') {
            if (is_array($val)) {
                return array_values($val);
            }
            $decoded = json_decode((string) $val, true);
            return is_array($decoded) ? array_values($decoded) : [];
        }

        if (($type === 'number' || $type === 'range') && is_numeric($val)) {
            return str_contains((string) $val, '.') ? (float) $val : (int) $val;
        }

        if ($type === 'json') {
            $opts = is_array($this->options) ? $this->options : [];
            if (!empty($opts['decode_json']) && $val !== null && $val !== '') {
                $decoded = json_decode((string) $val, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    return $decoded;
                }
            }
        }

        return $val;
    }

    /**
     * Parse choices string/array into a [value => label] associative array.
     *
     * @return array<string, string>
     */
    public function getParsedChoices(): array
    {
        $opts = is_array($this->options) ? $this->options : [];
        $raw = $opts['choices'] ?? [];
        if (is_array($raw)) {
            $result = [];
            foreach ($raw as $k => $v) {
                $result[(string) $k] = (string) $v;
            }
            return $result;
        }

        $choices = [];
        $lines = preg_split('/[\r\n]+/', (string) $raw) ?: [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            if (str_contains($line, ':')) {
                [$k, $v] = array_map('trim', explode(':', $line, 2));
                $choices[$k] = $v;
            } else {
                $choices[$line] = $line;
            }
        }

        return $choices;
    }

    /**
     * Return parsed choices as an ordered list of value/label pairs for the visual editor.
     *
     * @return array<int, array{value: string, label: string}>
     */
    public function getStructuredChoices(): array
    {
        $list = [];
        foreach ($this->getParsedChoices() as $k => $v) {
            $list[] = [
                'value' => (string) $k,
                'label' => (string) $v,
            ];
        }

        return $list;
    }

    /**
     * Return localized labels for every registered field type.
     *
     * @return array<string, string>
     */
    public static function getFieldTypeLabels(): array
    {
        $labels = [];
        foreach (self::FIELD_TYPES as $type => $fallback) {
            $key = "lavero-admin-config::config.types.{$type}";
            $translated = trans($key);
            $labels[$type] = ($translated !== $key) ? (string) $translated : $fallback;
        }

        return $labels;
    }

    /**
     * Return structured metadata for every field type for use in the Form Builder UI.
     *
     * @return array<string, array{type: string, label: string, group: string, icon: string, structural: bool, default_width: int}>
     */
    public static function getFieldTypeMeta(): array
    {
        $labels = self::getFieldTypeLabels();
        $groupLookup = [];
        foreach (self::FIELD_GROUPS as $group => $types) {
            foreach ($types as $t) {
                $groupLookup[$t] = $group;
            }
        }

        $meta = [];
        foreach (self::FIELD_TYPES as $type => $fallback) {
            $meta[$type] = [
                'type'          => $type,
                'label'         => $labels[$type] ?? $fallback,
                'group'         => $groupLookup[$type] ?? 'basic',
                'icon'          => self::FIELD_ICONS[$type] ?? 'icon-font',
                'structural'    => $type === 'section',
                'default_width' => in_array($type, ['number', 'color', 'date', 'datetime', 'email', 'url', 'tel', 'switch', 'select'], true) ? 6 : 12,
            ];
        }

        return $meta;
    }

    /**
     * Serialize this model into a normalized array payload for the Visual Form Builder.
     *
     * @param string $defaultTab Fallback tab name when `tab` is empty.
     *
     * @return array<string, mixed>
     */
    public function toBuilderPayload(string $defaultTab): array
    {
        $opts = is_array($this->options) ? $this->options : [];
        $tab = trim((string) $this->tab);

        return [
            'id'          => $this->id,
            'name'        => (string) $this->name,
            'label'       => (string) ($this->label ?? ''),
            'tab'         => $tab !== '' ? $tab : $defaultTab,
            'type'        => array_key_exists((string) $this->type, self::FIELD_TYPES) ? (string) $this->type : 'text',
            'description' => (string) ($this->description ?? ''),
            'sort'        => (int) $this->sort,
            'width'       => $this->getWidth(),
            'placeholder' => (string) ($opts['placeholder'] ?? ''),
            'choices'     => (string) (is_array($opts['choices'] ?? null)
                ? self::stringifyChoices($opts['choices'])
                : ($opts['choices'] ?? '')),
            'rows'        => (int) ($opts['rows'] ?? 4),
            'min'         => $opts['min'] ?? '',
            'max'         => $opts['max'] ?? '',
            'step'        => $opts['step'] ?? '',
            'required'    => !empty($opts['required']),
            'default'     => (string) ($opts['default'] ?? ''),
            'prefix'      => (string) ($opts['prefix'] ?? ''),
            'suffix'      => (string) ($opts['suffix'] ?? ''),
            'rules'       => (string) ($opts['rules'] ?? ''),
            'decode_json' => !empty($opts['decode_json']),
            'on_label'    => (string) ($opts['on_label'] ?? ''),
            'off_label'   => (string) ($opts['off_label'] ?? ''),
            'accept'      => (string) ($opts['accept'] ?? ''),
        ];
    }

    /**
     * Convert an associative choices array into newline-delimited `key:Label` syntax.
     *
     * @param array<int|string, mixed> $choices Choices map.
     *
     * @return string
     */
    public static function stringifyChoices(array $choices): string
    {
        $lines = [];
        foreach ($choices as $k => $v) {
            $lines[] = trim((string) $k) . ':' . trim((string) $v);
        }

        return implode("\n", $lines);
    }

    /**
     * Return localized one-click preset definitions for common settings groups.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function getPresets(): array
    {
        $t = static function (string $key, string $fallback = ''): string {
            $full = "lavero-admin-config::config.preset_data.{$key}";
            $val = trans($full);
            return ($val !== $full) ? (string) $val : $fallback;
        };

        return [
            'site' => [
                'key'         => 'site',
                'title'       => $t('site.title', 'Site Identity'),
                'description' => $t('site.description', 'Site title, tagline, logo, favicon, and pagination.'),
                'icon'        => 'icon-globe',
                'tab'         => $t('site.tab', 'General'),
                'fields'      => [
                    [
                        'name'        => 'site._section_brand',
                        'label'       => $t('site.fields.section_brand', 'Brand & Appearance'),
                        'type'        => 'section',
                        'width'       => 12,
                        'description' => null,
                        'options'     => ['width' => 12],
                        'value'       => '',
                    ],
                    [
                        'name'        => 'site.name',
                        'label'       => $t('site.fields.name', 'Site Name'),
                        'type'        => 'text',
                        'width'       => 6,
                        'description' => $t('site.fields.name_desc', ''),
                        'options'     => ['width' => 6, 'required' => true, 'default' => 'LaveroAdmin'],
                        'value'       => 'LaveroAdmin',
                    ],
                    [
                        'name'        => 'site.tagline',
                        'label'       => $t('site.fields.tagline', 'Tagline'),
                        'type'        => 'text',
                        'width'       => 6,
                        'description' => null,
                        'options'     => ['width' => 6, 'placeholder' => $t('site.fields.tagline_ph', '')],
                        'value'       => '',
                    ],
                    [
                        'name'        => 'site.logo',
                        'label'       => $t('site.fields.logo', 'Site Logo'),
                        'type'        => 'image',
                        'width'       => 6,
                        'description' => null,
                        'options'     => ['width' => 6, 'accept' => '.png,.jpg,.jpeg,.webp'],
                        'value'       => '',
                    ],
                    [
                        'name'        => 'site.favicon',
                        'label'       => $t('site.fields.favicon', 'Favicon'),
                        'type'        => 'image',
                        'width'       => 6,
                        'description' => null,
                        'options'     => ['width' => 6, 'accept' => '.png,.webp'],
                        'value'       => '',
                    ],
                    [
                        'name'        => 'site.brand_color',
                        'label'       => $t('site.fields.brand_color', 'Brand Color'),
                        'type'        => 'color',
                        'width'       => 6,
                        'description' => null,
                        'options'     => ['width' => 6, 'default' => '#bef264'],
                        'value'       => '#bef264',
                    ],
                    [
                        'name'        => 'site.per_page',
                        'label'       => $t('site.fields.per_page', 'Items Per Page'),
                        'type'        => 'number',
                        'width'       => 6,
                        'description' => null,
                        'options'     => ['width' => 6, 'min' => 5, 'max' => 100, 'step' => 5, 'default' => '20', 'suffix' => $t('site.fields.per_page_suffix', 'items')],
                        'value'       => '20',
                    ],
                ],
            ],
            'contacts' => [
                'key'         => 'contacts',
                'title'       => $t('contacts.title', 'Contacts & Social'),
                'description' => $t('contacts.description', 'Email, phone, address, and social links.'),
                'icon'        => 'icon-phone',
                'tab'         => $t('contacts.tab', 'Contacts'),
                'fields'      => [
                    [
                        'name'        => 'contacts._section_main',
                        'label'       => $t('contacts.fields.section_contact', 'Direct Contacts'),
                        'type'        => 'section',
                        'width'       => 12,
                        'description' => null,
                        'options'     => ['width' => 12],
                        'value'       => '',
                    ],
                    [
                        'name'        => 'contacts.email',
                        'label'       => $t('contacts.fields.email', 'Contact Email'),
                        'type'        => 'email',
                        'width'       => 6,
                        'description' => null,
                        'options'     => ['width' => 6, 'placeholder' => 'hello@example.com'],
                        'value'       => '',
                    ],
                    [
                        'name'        => 'contacts.phone',
                        'label'       => $t('contacts.fields.phone', 'Phone Number'),
                        'type'        => 'tel',
                        'width'       => 6,
                        'description' => null,
                        'options'     => ['width' => 6, 'placeholder' => '+1 (555) 000-0000'],
                        'value'       => '',
                    ],
                    [
                        'name'        => 'contacts.address',
                        'label'       => $t('contacts.fields.address', 'Office Address'),
                        'type'        => 'text',
                        'width'       => 6,
                        'description' => null,
                        'options'     => ['width' => 6],
                        'value'       => '',
                    ],
                    [
                        'name'        => 'contacts.work_hours',
                        'label'       => $t('contacts.fields.work_hours', 'Working Hours'),
                        'type'        => 'text',
                        'width'       => 6,
                        'description' => null,
                        'options'     => ['width' => 6, 'placeholder' => $t('contacts.fields.work_hours_ph', 'Mon-Fri, 09:00-18:00')],
                        'value'       => '',
                    ],
                    [
                        'name'        => 'contacts._section_social',
                        'label'       => $t('contacts.fields.section_social', 'Social Links'),
                        'type'        => 'section',
                        'width'       => 12,
                        'description' => null,
                        'options'     => ['width' => 12],
                        'value'       => '',
                    ],
                    [
                        'name'        => 'contacts.telegram',
                        'label'       => $t('contacts.fields.telegram', 'Telegram URL'),
                        'type'        => 'url',
                        'width'       => 6,
                        'description' => null,
                        'options'     => ['width' => 6, 'placeholder' => 'https://t.me/channel'],
                        'value'       => '',
                    ],
                    [
                        'name'        => 'contacts.social_links',
                        'label'       => $t('contacts.fields.social_links', 'Other Social Links'),
                        'type'        => 'tags',
                        'width'       => 6,
                        'description' => $t('contacts.fields.social_desc', ''),
                        'options'     => ['width' => 6],
                        'value'       => '[]',
                    ],
                ],
            ],
            'mail' => [
                'key'         => 'mail',
                'title'       => $t('mail.title', 'Mail / SMTP'),
                'description' => $t('mail.description', 'Outgoing mail host, port, encryption, and credentials.'),
                'icon'        => 'icon-envelope',
                'tab'         => $t('mail.tab', 'Mail'),
                'fields'      => [
                    [
                        'name'        => 'mail._section_smtp',
                        'label'       => $t('mail.fields.section_smtp', 'SMTP Server'),
                        'type'        => 'section',
                        'width'       => 12,
                        'description' => null,
                        'options'     => ['width' => 12],
                        'value'       => '',
                    ],
                    [
                        'name'        => 'mail.default',
                        'label'       => $t('mail.fields.mailer', 'Mail Driver'),
                        'type'        => 'select',
                        'width'       => 6,
                        'description' => null,
                        'options'     => ['width' => 6, 'choices' => "smtp:SMTP\nlog:Log\nsendmail:Sendmail", 'default' => 'smtp'],
                        'value'       => 'smtp',
                    ],
                    [
                        'name'        => 'mail.mailers.smtp.encryption',
                        'label'       => $t('mail.fields.encryption', 'Encryption'),
                        'type'        => 'select',
                        'width'       => 6,
                        'description' => null,
                        'options'     => ['width' => 6, 'choices' => "tls:TLS\nssl:SSL\n:None", 'default' => 'tls'],
                        'value'       => 'tls',
                    ],
                    [
                        'name'        => 'mail.mailers.smtp.host',
                        'label'       => $t('mail.fields.host', 'SMTP Host'),
                        'type'        => 'text',
                        'width'       => 6,
                        'description' => null,
                        'options'     => ['width' => 6, 'placeholder' => 'smtp.example.com'],
                        'value'       => '',
                    ],
                    [
                        'name'        => 'mail.mailers.smtp.port',
                        'label'       => $t('mail.fields.port', 'Port'),
                        'type'        => 'number',
                        'width'       => 6,
                        'description' => null,
                        'options'     => ['width' => 6, 'min' => 1, 'max' => 65535, 'default' => '587'],
                        'value'       => '587',
                    ],
                    [
                        'name'        => 'mail.mailers.smtp.username',
                        'label'       => $t('mail.fields.username', 'Username'),
                        'type'        => 'text',
                        'width'       => 6,
                        'description' => null,
                        'options'     => ['width' => 6],
                        'value'       => '',
                    ],
                    [
                        'name'        => 'mail.mailers.smtp.password',
                        'label'       => $t('mail.fields.password', 'SMTP Password'),
                        'type'        => 'password',
                        'width'       => 6,
                        'description' => null,
                        'options'     => ['width' => 6],
                        'value'       => '',
                    ],
                    [
                        'name'        => 'mail.from.address',
                        'label'       => $t('mail.fields.from_address', 'From Address'),
                        'type'        => 'email',
                        'width'       => 6,
                        'description' => null,
                        'options'     => ['width' => 6, 'placeholder' => 'noreply@example.com'],
                        'value'       => '',
                    ],
                    [
                        'name'        => 'mail.from.name',
                        'label'       => $t('mail.fields.from_name', 'From Name'),
                        'type'        => 'text',
                        'width'       => 6,
                        'description' => null,
                        'options'     => ['width' => 6],
                        'value'       => '',
                    ],
                ],
            ],
            'seo' => [
                'key'         => 'seo',
                'title'       => $t('seo.title', 'SEO & Analytics'),
                'description' => $t('seo.description', 'Default meta tags, OG image, robots, and head snippet.'),
                'icon'        => 'icon-search',
                'tab'         => $t('seo.tab', 'SEO'),
                'fields'      => [
                    [
                        'name'        => 'seo._section_meta',
                        'label'       => $t('seo.fields.section_meta', 'Meta Defaults'),
                        'type'        => 'section',
                        'width'       => 12,
                        'description' => null,
                        'options'     => ['width' => 12],
                        'value'       => '',
                    ],
                    [
                        'name'        => 'seo.meta_title',
                        'label'       => $t('seo.fields.meta_title', 'Default Meta Title'),
                        'type'        => 'text',
                        'width'       => 6,
                        'description' => null,
                        'options'     => ['width' => 6],
                        'value'       => '',
                    ],
                    [
                        'name'        => 'seo.robots',
                        'label'       => $t('seo.fields.robots', 'Default Robots Directive'),
                        'type'        => 'select',
                        'width'       => 6,
                        'description' => null,
                        'options'     => [
                            'width'   => 6,
                            'choices' => "index, follow:index, follow\nnoindex, follow:noindex, follow\nindex, nofollow:index, nofollow\nnoindex, nofollow:noindex, nofollow",
                            'default' => 'index, follow',
                        ],
                        'value'       => 'index, follow',
                    ],
                    [
                        'name'        => 'seo.meta_description',
                        'label'       => $t('seo.fields.meta_desc', 'Default Meta Description'),
                        'type'        => 'textarea',
                        'width'       => 12,
                        'description' => null,
                        'options'     => ['width' => 12, 'rows' => 3],
                        'value'       => '',
                    ],
                    [
                        'name'        => 'seo.keywords',
                        'label'       => $t('seo.fields.keywords', 'Meta Keywords'),
                        'type'        => 'tags',
                        'width'       => 6,
                        'description' => null,
                        'options'     => ['width' => 6],
                        'value'       => '[]',
                    ],
                    [
                        'name'        => 'seo.og_image',
                        'label'       => $t('seo.fields.og_image', 'Default OpenGraph Image'),
                        'type'        => 'image',
                        'width'       => 6,
                        'description' => null,
                        'options'     => ['width' => 6, 'accept' => '.png,.jpg,.jpeg,.webp'],
                        'value'       => '',
                    ],
                    [
                        'name'        => 'seo._section_track',
                        'label'       => $t('seo.fields.section_track', 'Tracking Codes'),
                        'type'        => 'section',
                        'width'       => 12,
                        'description' => null,
                        'options'     => ['width' => 12],
                        'value'       => '',
                    ],
                    [
                        'name'        => 'seo.head_scripts',
                        'label'       => $t('seo.fields.head_scripts', 'Custom <head> Code'),
                        'type'        => 'code',
                        'width'       => 12,
                        'description' => null,
                        'options'     => ['width' => 12, 'rows' => 5],
                        'value'       => '',
                    ],
                ],
            ],
            'maintenance' => [
                'key'         => 'maintenance',
                'title'       => $t('maintenance.title', 'Maintenance & Access'),
                'description' => $t('maintenance.description', 'Maintenance toggle, visitor message, end time, and IP allowlist.'),
                'icon'        => 'icon-shield-alt',
                'tab'         => $t('maintenance.tab', 'System'),
                'fields'      => [
                    [
                        'name'        => 'maintenance._section_main',
                        'label'       => $t('maintenance.fields.section_maint', 'Maintenance Mode'),
                        'type'        => 'section',
                        'width'       => 12,
                        'description' => null,
                        'options'     => ['width' => 12],
                        'value'       => '',
                    ],
                    [
                        'name'        => 'maintenance.enabled',
                        'label'       => $t('maintenance.fields.enabled', 'Enable Maintenance Mode'),
                        'type'        => 'switch',
                        'width'       => 6,
                        'description' => null,
                        'options'     => [
                            'width'     => 6,
                            'default'   => '0',
                            'on_label'  => $t('maintenance.fields.on_label', 'Active'),
                            'off_label' => $t('maintenance.fields.off_label', 'Normal operation'),
                        ],
                        'value'       => '0',
                    ],
                    [
                        'name'        => 'maintenance.until',
                        'label'       => $t('maintenance.fields.until', 'Estimated Finish'),
                        'type'        => 'datetime',
                        'width'       => 6,
                        'description' => null,
                        'options'     => ['width' => 6],
                        'value'       => '',
                    ],
                    [
                        'name'        => 'maintenance.message',
                        'label'       => $t('maintenance.fields.message', 'Visitor Message'),
                        'type'        => 'textarea',
                        'width'       => 12,
                        'description' => null,
                        'options'     => ['width' => 12, 'rows' => 3],
                        'value'       => '',
                    ],
                    [
                        'name'        => 'maintenance.allowed_ips',
                        'label'       => $t('maintenance.fields.allowed_ips', 'Allowed IP Addresses'),
                        'type'        => 'tags',
                        'width'       => 12,
                        'description' => $t('maintenance.fields.allowed_desc', ''),
                        'options'     => ['width' => 12],
                        'value'       => '[]',
                    ],
                ],
            ],
        ];
    }

    /**
     * Invalidate the forever-cached configuration array.
     *
     * @return void
     */
    public static function flushCache(): void
    {
        try {
            Cache::forget(self::CACHE_KEY);
        } catch (\Throwable) {
        }
    }

    /**
     * Register model lifecycle listeners to keep cache synchronized.
     *
     * @return void
     */
    protected static function booted(): void
    {
        static::saved(function () {
            static::flushCache();
        });

        static::deleted(function () {
            static::flushCache();
        });
    }
}
