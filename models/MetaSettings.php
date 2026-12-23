<?php declare(strict_types=1);

namespace RatMD\BlogHub\Models;

use Backend\FormWidgets\TagList;
use Cms\Classes\Theme;
use October\Rain\Database\Model;
use Symfony\Component\Yaml\Exception\ParseException;
use Symfony\Component\Yaml\Yaml;
use ValidationException;

class MetaSettings extends Model
{
    /**
     * Implement Interfaces
     * @var array
     */
    public $implement = ['System.Behaviors.SettingsModel'];

    /**
     * Settings Mode
     * @var string
     */
    public $settingsCode = 'ratmd_bloghub_meta_settings';

    /**
     * Settings Fields
     * @var string
     */
    public $settingsFields = 'fields.yaml';

    /**
     * Reject invalid field definitions before replacing the saved settings.
     * @return void
     * @throws ValidationException
     */
    public function beforeSave(): void
    {
        $items = $this->getSettingsValue('meta_data', []);
        foreach (array_values((array) $items) as $index => $item) {
            if (self::parseField($item) === null) {
                throw new ValidationException([
                    'meta_data' => trans('ratmd.bloghub::lang.settings.meta.invalid', [
                        'row' => $index + 1,
                    ]),
                ]);
            }
        }
    }

    /**
     * Parse one global field. Older installations may contain invalid YAML or scalar values.
     * @param mixed $item
     * @return array|null
     */
    private static function parseField(mixed $item): ?array
    {
        if (!is_array($item) || !is_string($item['config'] ?? null)
            || !is_string($item['name'] ?? null) || trim($item['name']) === ''
            || !is_string($item['type'] ?? null) || $item['type'] === '') {
            return null;
        }

        try {
            $field = Yaml::parse($item['config']);
        } catch (ParseException) {
            return null;
        }

        if (!is_array($field) || !$field || array_filter(array_keys($field), 'is_int')) {
            return null;
        }

        $field['type'] = $item['type'];
        $field['label'] = $field['label'] ?? $item['name'];

        return $field;
    }

    /**
     * Merge global, parent and active theme fields for the current post editor.
     * @param array $values
     * @return array
     */
    public static function postFields(array $values): array
    {
        $fields = [];
        foreach ((array) self::get('meta_data', []) as $item) {
            $field = self::parseField($item);
            if ($field !== null) {
                $fields[$item['name']] = $field;
            }
        }

        $theme = Theme::getActiveTheme();
        foreach ([$theme?->getParentTheme(), $theme] as $source) {
            $definitions = $source?->getConfig()['ratmd.bloghub']['post'] ?? [];
            if (is_array($definitions)) {
                $fields = array_replace_recursive($fields, array_filter($definitions, 'is_array'));
            }
        }

        $result = [];
        foreach ($fields as $key => $field) {
            $type = $field['type'] ?? 'text';
            if (!is_string($type) || $type === '') {
                continue;
            }

            $field['type'] = $type;
            $field['tab'] = ($field['tab'] ?? '') ?: 'ratmd.bloghub::lang.settings.meta.defaultTab';
            if ($type === 'taglist' && empty($field['options']) && ($field['mode'] ?? null) !== 'relation') {
                $field['customTags'] ??= true;
            }

            $result[$key] = self::keepSelectedOptions($field, $values[$key] ?? null);
        }

        return $result;
    }

    /**
     * Keep stored choices visible when a theme no longer offers them on new posts.
     * @param array $field
     * @param mixed $value
     * @return array
     */
    private static function keepSelectedOptions(array $field, mixed $value): array
    {
        if (!is_array($field['options'] ?? null)
            || !in_array($field['type'], ['dropdown', 'radio', 'balloon-selector', 'checkboxlist', 'taglist'], true)) {
            return $field;
        }

        if ($field['type'] === 'taglist') {
            // Keyless widgets already append the selected labels. OCv3 and OCv4 differ here.
            $useKey = $field['useKey'] ?? get_class_vars(TagList::class)['useKey'];
            if (!$useKey || !empty($field['customTags'])) {
                return $field;
            }

            if (is_string($value) && ($field['mode'] ?? 'string') === 'string') {
                $separator = ($field['separator'] ?? 'comma') === 'space' ? ' ' : ',';
                $value = explode($separator, $value);
            }
        }

        foreach ((array) $value as $key) {
            if ((is_string($key) || is_int($key)) && $key !== '' && !array_key_exists($key, $field['options'])) {
                $field['options'][$key] = (string) $key;
            }
        }

        return $field;
    }
}
