<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;
use Spatie\Activitylog\Traits\LogsActivity;

class ActivityLogSetting extends Model
{
    protected $fillable = [
        'model_class',
        'table_name',
        'is_enabled',
    ];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
        ];
    }

    public static function isEnabledFor(string $modelClass): bool
    {
        $isEnabled = static::query()
            ->where('model_class', $modelClass)
            ->value('is_enabled');

        return $isEnabled === null
            ? static::usesSpatieLogging($modelClass)
            : (bool) $isEnabled;
    }

    /**
     * @return array<class-string<Model>, array{table_name: string, translation_parent: class-string<Model>|null}>
     */
    public static function discoverModels(): array
    {
        $models = [];
        $modelsPath = app_path('Models');

        if (! File::isDirectory($modelsPath)) {
            return $models;
        }

        foreach (File::allFiles($modelsPath) as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }

            $relativePath = str_replace(['/', '\\'], '\\', $file->getRelativePathname());
            $modelClass = 'App\\Models\\'.substr($relativePath, 0, -4);

            if (! class_exists($modelClass) || ! is_subclass_of($modelClass, Model::class)) {
                continue;
            }

            $reflection = new ReflectionClass($modelClass);

            if ($reflection->isAbstract() || $modelClass === static::class) {
                continue;
            }

            $models[$modelClass] = [
                'table_name' => (new $modelClass)->getTable(),
                'translation_parent' => null,
            ];
        }

        $translationParents = [];

        foreach ($models as $modelClass => $model) {
            if (! method_exists($modelClass, 'translations')) {
                continue;
            }

            $method = new ReflectionMethod($modelClass, 'translations');

            if (! $method->isPublic() || $method->isStatic() || $method->getNumberOfRequiredParameters() > 0) {
                continue;
            }

            $relation = (new $modelClass)->translations();

            if (! $relation instanceof HasMany && ! $relation instanceof HasOne) {
                continue;
            }

            $translationModel = $relation->getRelated();
            $translationClass = $translationModel::class;

            if (
                isset($models[$translationClass])
                && Str::endsWith(class_basename($translationClass), 'Translation')
            ) {
                $translationParents[$translationClass][$modelClass] = true;
            }
        }

        foreach ($models as $modelClass => $model) {
            if (! Str::endsWith(class_basename($modelClass), 'Translation')) {
                continue;
            }

            $reflection = new ReflectionClass($modelClass);

            foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
                $returnType = $method->getReturnType();

                if (
                    $method->getDeclaringClass()->getName() !== $modelClass
                    || $method->isStatic()
                    || $method->getNumberOfRequiredParameters() > 0
                    || ! $returnType instanceof ReflectionNamedType
                    || ! is_a($returnType->getName(), BelongsTo::class, true)
                ) {
                    continue;
                }

                $relation = (new $modelClass)->{$method->getName()}();

                if (! $relation instanceof BelongsTo) {
                    continue;
                }

                $parentModel = $relation->getRelated();
                $parentClass = $parentModel::class;

                if (isset($models[$parentClass])) {
                    $translationParents[$modelClass][$parentClass] = true;
                }
            }
        }

        foreach ($translationParents as $translationClass => $parents) {
            if (count($parents) === 1) {
                $models[$translationClass]['translation_parent'] = array_key_first($parents);
            }
        }

        return $models;
    }

    /**
     * @return array<class-string<Model>, array{table_name: string, translation_parent: class-string<Model>|null}>
     */
    public static function registerDiscoveredModels(): array
    {
        $models = static::discoverModels();

        foreach ($models as $modelClass => $model) {
            static::query()->firstOrCreate(
                ['model_class' => $modelClass],
                [
                    'table_name' => $model['table_name'],
                    'is_enabled' => static::usesSpatieLogging($modelClass),
                ],
            );
        }

        return $models;
    }

    public static function registerLoggingListeners(): void
    {
        foreach (array_keys(static::discoverModels()) as $modelClass) {
            if (static::usesSpatieLogging($modelClass)) {
                continue;
            }

            $modelClass::created(static fn (Model $model) => static::logModelEvent($model, 'created'));
            $modelClass::updated(static fn (Model $model) => static::logModelEvent($model, 'updated'));
            $modelClass::deleted(static fn (Model $model) => static::logModelEvent($model, 'deleted'));
        }
    }

    private static function usesSpatieLogging(string $modelClass): bool
    {
        return in_array(LogsActivity::class, class_uses_recursive($modelClass), true);
    }

    private static function logModelEvent(Model $model, string $eventName): void
    {
        if (! static::isEnabledFor($model::class)) {
            return;
        }

        $attributes = $eventName === 'deleted'
            ? $model->getAttributes()
            : $model->getChanges();
        $attributes = Arr::except($attributes, $model->getHidden());

        if ($attributes === []) {
            return;
        }

        $properties = $eventName === 'deleted'
            ? ['old' => $attributes]
            : ['attributes' => $attributes];

        if ($eventName === 'updated') {
            $oldAttributes = Arr::except(
                Arr::only($model->getRawOriginal(), array_keys($attributes)),
                $model->getHidden(),
            );

            if ($oldAttributes !== []) {
                $properties['old'] = $oldAttributes;
            }
        }

        activity(Str::snake(class_basename($model)))
            ->performedOn($model)
            ->event($eventName)
            ->withProperties($properties)
            ->log(class_basename($model).' '.$eventName);
    }
}
