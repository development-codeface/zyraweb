<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Event;
use Illuminate\Validation\ValidationException;

/** Shared input rules for CMS page builders, without changing their save actions. */
class CmsValidation
{
    public const SHORT_TEXT_LIMIT = 255;
    public const LONG_TEXT_LIMIT = 50000;
    public const URL_LIMIT = 2048;

    public const CONTROLLERS = [
        'PagesController', 'PageAdditionalSectionController', 'HomeController', 'HomeMediaController',
        'AboutController', 'CareerController', 'PharmacyController', 'AmbulanceController',
        'QualityController', 'BloodBankController', 'DirectorsController', 'LeadershipController',
        'HealthPackagesController', 'InsuranceController', 'IcuController', 'SecondOpinionController',
        'SpacialityController', 'ServiceController', 'RehabController', 'OtController', 'TestingController',
        'MedicalTurism', 'InternationalController', 'VisionController', 'RoomsController', 'BlogPageController',
    ];

    public static function isBuilder(Request $request): bool
    {
        $controller = $request->route()?->getAction('controller') ?? '';
        return str_starts_with($controller, 'App\\Http\\Controllers\\Admin\\')
            && in_array(class_basename(explode('@', $controller)[0]), self::CONTROLLERS, true);
    }

    public static function isMainText(string $field): bool
    {
        return !str_starts_with($field, 'seo_')
            && (bool) preg_match('/(^|[._])(titles?|sub_?titles?|headings?)([._]|$)/i', $field);
    }

    public static function rules(array $rules): array
    {
        foreach (array_keys($rules) as $field) {
            if (preg_match('/^([^.]+)\.\*/', $field, $match) && !array_key_exists($match[1], $rules)) {
                $rules[$match[1]] = (self::isMainText($match[1]) ? 'required' : 'nullable') . '|array';
            }
        }
        foreach ($rules as $field => $definition) {
            $parts = is_array($definition) ? $definition : explode('|', $definition);
            if (self::isMainText($field) && self::hasRule($parts, 'array') && !isset($rules[$field . '.*'])) {
                $rules[$field . '.*'] = 'required|string|max:' . self::SHORT_TEXT_LIMIT;
            }
        }
        foreach ($rules as $field => $definition) {
            $parts = is_array($definition) ? $definition : explode('|', $definition);
            $array = self::hasRule($parts, 'array');
            $file = self::hasRule($parts, 'image') || self::hasRule($parts, 'file');
            // Keep identifiers and content type selectors intact: they drive relationships and save routing.
            $structural = (bool) preg_match('/(^|[._])(ids?|[a-z_]+_ids?)([.*]|$)/i', $field)
                || (str_ends_with($field, '.type') && in_array('in:blog,video,news', $parts, true))
                || $field === 'menu' || $field === 'menu.*';
            $main = !$file && self::isMainText($field)
                && $field !== 'sections.*.items.*.title'; // Home media enforces news titles in its type-specific checks.
            $containsMain = $array && collect(array_keys($rules))->contains(
                fn ($child) => str_starts_with($child, $field . '.') && self::isMainText($child)
            );

            if (!$structural) {
                $parts = array_values(array_filter($parts, function ($rule) use ($main, $array, $containsMain) {
                    if (!is_string($rule)) return true;
                    if ($rule === 'nullable' || $rule === 'sometimes' || str_starts_with($rule, 'required') || $rule === 'present' || $rule === 'filled') return false;
                    return !($array && !$main && !$containsMain && (str_starts_with($rule, 'min:') || str_starts_with($rule, 'size:')));
                }));
                array_unshift($parts, $main ? 'required' : 'nullable');
                // Preserve required row collections containing titles/headings.
                if ($containsMain && (in_array('required', (array) (is_array($definition) ? $definition : explode('|', $definition)), true))) {
                    $parts[0] = 'required';
                }
            }

            if (!$array && !$file && !$structural) {
                if ($main) {
                    $parts = array_values(array_filter($parts, fn ($rule) => !is_string($rule) || !str_starts_with($rule, 'max:')));
                    $parts[] = 'max:' . self::SHORT_TEXT_LIMIT;
                }
                $typed = self::hasRule($parts, 'integer') || self::hasRule($parts, 'numeric')
                    || self::hasRule($parts, 'boolean') || self::hasRule($parts, 'date')
                    || self::hasRule($parts, 'date_format') || self::hasRule($parts, 'uuid');
                if (!$typed && !self::hasRule($parts, 'string')) $parts[] = 'string';
                if (!$typed && !self::hasRule($parts, 'max')) {
                    $parts[] = 'max:' . (preg_match('/url|link/i', $field) ? self::URL_LIMIT
                        : (preg_match('/description|content|answer|body|icon|svg/i', $field) && !$main ? self::LONG_TEXT_LIMIT : self::SHORT_TEXT_LIMIT));
                }
            } elseif ($file && !self::hasRule($parts, 'max')) {
                $parts[] = 'max:2048';
            }
            $rules[$field] = $parts;
        }

        $rules['_cms_remove_images'] = 'nullable|array|max:100';
        $rules['_cms_remove_images.*'] = 'string|max:2048';
        return $rules;
    }

    public static function validate(Request $request, array $rules, array $messages = [], array $attributes = []): array
    {
        $rules = self::rules($rules);
        $data = $request->input();
        // Supply missing optional keys so existing controllers can keep their current assignments and loops.
        foreach ($rules as $field => $parts) {
            $parts = is_array($parts) ? $parts : explode('|', $parts);
            if (!in_array('nullable', $parts, true) || self::hasRule($parts, 'image') || self::hasRule($parts, 'file')) continue;
            self::optionalDefaults($data, explode('.', $field), self::hasRule($parts, 'array') ? [] : null);
        }
        $request->merge($data);
        $request->attributes->set('cms_validation', true);
        return $request->validate($rules, $messages, $attributes);
    }

    private static function optionalDefaults(array &$data, array $segments, mixed $default): void
    {
        $segment = array_shift($segments);
        if ($segment === '*') {
            foreach ($data as &$value) {
                if ($segments && is_array($value)) self::optionalDefaults($value, $segments, $default);
            }
            return;
        }
        if (!$segments) {
            if (!array_key_exists($segment, $data) || ($default === [] && $data[$segment] === null)) $data[$segment] = $default;
        } elseif (isset($data[$segment]) && is_array($data[$segment])) {
            self::optionalDefaults($data[$segment], $segments, $default);
        }
    }

    private static function hasRule(array $rules, string $name): bool
    {
        foreach ($rules as $rule) {
            if (is_string($rule) && explode(':', $rule, 2)[0] === $name) return true;
        }
        return false;
    }

    public static function boot(): void
    {
        Event::listen('eloquent.saving: *', function (string $event, array $models) {
            $request = request();
            $model = $models[0] ?? null;
            if (!$request->attributes->get('cms_validation') || !$model instanceof Model
                || !str_starts_with(get_class($model), 'App\\Models\\')) return;

            $cache = $request->attributes->get('cms_column_definitions', []);
            $key = $model->getConnectionName() . ':' . $model->getTable();
            $columns = $cache[$key] ??= $model->getConnection()->getSchemaBuilder()->getColumns($model->getTable());
            $request->attributes->set('cms_column_definitions', $cache);
            $removals = $request->input('_cms_remove_images', []);

            foreach ($columns as $column) {
                $name = $column['name'];
                if (preg_match('/(^|_)(image|images|icon)(_|$)/', $name)) {
                    $value = $model->getAttribute($name);
                    if (is_string($value) && $value !== '' && in_array($value, $removals, true)) {
                        $model->setAttribute($name, $column['nullable'] ? null : '');
                    }
                }

                // Existing databases use non-null columns for several optional CMS fields.
                if (!$column['nullable'] && !$column['auto_increment']
                    && !preg_match('/(^id$|_id$|_at$)/', $name) && $model->getAttribute($name) === null) {
                    if ($column['default'] !== null) $model->setAttribute($name, trim((string) $column['default'], "'\""));
                    elseif (preg_match('/char|text|clob/i', $column['type_name'])) $model->setAttribute($name, '');
                    elseif (preg_match('/int|decimal|float|double|real|bool/i', $column['type_name'])) $model->setAttribute($name, 0);
                }

                $value = $model->getAttribute($name);
                if (!$model->isDirty($name) || !is_string($value) || preg_match('/(^|_)(image|icon)(_|$)/', $name)) continue;
                if (preg_match('/(?:var)?char\((\d+)\)/i', $column['type'], $length) && mb_strlen($value) > (int) $length[1]) {
                    $field = array_search($value, Arr::dot($request->input()), true);
                    throw ValidationException::withMessages([
                        $field ?: $name => 'This text must not exceed ' . $length[1] . ' characters.',
                    ]);
                }
            }
        });
    }
}
