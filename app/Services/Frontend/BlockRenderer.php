<?php

namespace App\Services\Frontend;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\View as ViewFactory;

class BlockRenderer
{
    /**
     * Render a page block.
     */
    public function render($pageBlock): string
    {
        if (! $pageBlock) {
            return '';
        }

        $block = $pageBlock->block ?? null;

        if (! $block) {
            return '';
        }

        $view = $this->resolveView($block);

        if (! $view) {
            return '';
        }

        $data = $this->resolveData($pageBlock, $block);

        return view($view, $data)->render();
    }

    /**
     * Resolve the frontend view for the block.
     *
     * Priority:
     * 1. Explicit frontend_view column
     * 2. Block settings frontend_view
     * 3. Block type frontend_view
     * 4. Fallback to block slug
     */
    protected function resolveView($block): ?string
    {
        /*
         * Explicit view stored on the block.
         */
        if (! empty($block->frontend_view) && ViewFactory::exists($block->frontend_view)) {
            return $block->frontend_view;
        }

        /*
         * View stored inside block settings.
         */
        $settings = $this->getSettings($block);

        if (! empty($settings['frontend_view']) && ViewFactory::exists($settings['frontend_view'])) {
            return $settings['frontend_view'];
        }

        /*
         * If the block has a type object/relation.
         */
        if (isset($block->type) && is_object($block->type) && ! empty($block->type->frontend_view) && ViewFactory::exists($block->type->frontend_view)) {
            return $block->type->frontend_view;
        }

        /*
         * Fallback.
         *
         * This is only a fallback and not the main architecture.
         */
        if (! empty($block->slug) && ViewFactory::exists('frontend.blocks.'.$block->slug)) {
            return 'frontend.blocks.'.$block->slug;
        }

        return null;
    }

    /**
     * Prepare data available inside the block view.
     */
    protected function resolveData($pageBlock, $block): array
    {
        return [
            'pageBlock' => $pageBlock,
            'block' => $block,
            'fields' => $this->resolveFields($pageBlock),
        ];
    }

    /**
     * Resolve block field values.
     */
    protected function resolveFields($pageBlock): array
    {
        /*
         * We intentionally don't assume a specific relation
         * until the existing PageBlock model defines it.
         */

        if (method_exists($pageBlock, 'fieldValues') && $pageBlock->relationLoaded('fieldValues')) {
            return $pageBlock->fieldValues
                ->mapWithKeys(function ($value) {
                    $key = $value->field->key ?? ($value->key ?? null);

                    if (! $key) {
                        return [];
                    }

                    return [
                        $key => $value->value,
                    ];
                })
                ->toArray();
        }

        return [];
    }

    /**
     * Safely get block settings.
     */
    protected function getSettings($block): array
    {
        $settings = $block->settings ?? [];

        if (is_string($settings)) {
            $settings = json_decode($settings, true) ?: [];
        }

        return is_array($settings) ? $settings : [];
    }
}
