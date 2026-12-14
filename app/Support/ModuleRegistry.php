<?php

namespace App\Support;

use App\Contracts\Module;
use Illuminate\Support\Facades\File;
use ReflectionClass;

class ModuleRegistry
{
    /**
     * Get all available CMS modules.
     */
    public static function all(): array
    {
        $path = app_path('Models');
        $modules = [];

        foreach (File::files($path) as $file) {
            $class = 'App\\Models\\'.$file->getBasename('.php');

            // Make sure the class exists
            if (! class_exists($class)) {
                continue;
            }

            // Only Models implementing Module
            if (! is_subclass_of($class, Module::class)) {
                continue;
            }

            $reflection = new ReflectionClass($class);

            // Skip abstract classes
            if ($reflection->isAbstract()) {
                continue;
            }

            $shortName = $reflection->getShortName();

            $key = str($shortName)
                ->snake()
                ->toString();

            $label = str($shortName)
                ->headline()
                ->toString();

            $modules[$key] = [
                'label' => $label,
                'model' => $class,
            ];
        }

        return $modules;
    }

    /**
     * Get a specific module.
     */
    public static function get(string $key): ?array
    {
        return static::all()[$key] ?? null;
    }

    /**
     * Check if a module exists.
     */
    public static function has(string $key): bool
    {
        return isset(static::all()[$key]);
    }
}
