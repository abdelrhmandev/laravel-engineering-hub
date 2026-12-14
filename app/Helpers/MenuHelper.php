<?php

namespace App\Helpers;

class MenuHelper
{
    public static function buildNestedHtml($items): string
    {
        if ($items->isEmpty()) {
            return '
                <ol class="dd-list" id="nestable">
                    <li class="menu-empty-state">
                        <div class="p-10 border border-dashed text-center rounded">
                            Add menu items.
                        </div>
                    </li>
                </ol>
            ';
        }

        $byParent = [];

        foreach ($items as $item) {
            $parentId = (int) ($item->parent_id ?: 0);

            $byParent[$parentId][] = $item;
        }

        foreach ($byParent as &$group) {
            usort($group, fn ($a, $b) => ((int) ($a->order ?? 0)) <=> ((int) ($b->order ?? 0)));
        }

        unset($group);

        return self::renderBranch($byParent, 0, true);
    }

    private static function renderBranch(array $byParent, int $parentId, bool $root = false): string
    {
        $class = 'dd-list';

        $id = $root ? ' id="nestable"' : '';

        $parentAttribute = $root ? '' : ' data-parent-id="'.$parentId.'"';

        $html = '<ol class="'.$class.'"'.$id.$parentAttribute.'>';

        if (! isset($byParent[$parentId])) {
            return $html.'</ol>';
        }

        foreach ($byParent[$parentId] as $node) {
            $html .= view('livewire.admin.partials.menu.menu-item', [
                'node' => $node,
                'byParent' => $byParent,
            ])->render();
        }

        $html .= '</ol>';

        return $html;
    }
}
