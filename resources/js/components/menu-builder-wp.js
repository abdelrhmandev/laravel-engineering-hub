import Sortable from 'sortablejs';
import '../../css/menu-builder.css';

const MAX_DEPTH = 5;
const NEST_THRESHOLD = 35;
const REORDER_DELAY = 250;

let reorderTimer = null;
let initializedLists = new WeakSet();
let reinitTimer = null;

/*
|--------------------------------------------------------------------------
| Elements
|--------------------------------------------------------------------------
*/

function getWrapper() {
    return document.querySelector('#menu-builder');
}

function getRootList() {
    return document.querySelector('#nestable');
}

/*
|--------------------------------------------------------------------------
| Helpers
|--------------------------------------------------------------------------
*/

function getDepth(item) {
    let depth = 0;
    let parent = item.parentElement;

    while (parent) {
        if (parent.matches('ol.dd-list')) {
            const parentItem = parent.parentElement;

            if (parentItem?.matches('li.dd-item')) {
                depth++;
            }
        }

        parent = parent.parentElement;
    }

    return Math.max(0, depth - 1);
}

function getDirectItems(list) {
    return Array.from(
        list.children
    ).filter(
        el => el.matches('li.dd-item')
    );
}

function getChildList(item) {
    return Array.from(item.children).find(
        el =>
            el.matches('ol.dd-list')
    );
}

function ensureChildList(item) {
    let childList = getChildList(item);

    if (!childList) {
        childList =
            document.createElement('ol');

        childList.className = 'dd-list';

        childList.dataset.parentId =
            item.dataset.id;

        item.appendChild(childList);
    }

    return childList;
}

function isDescendant(parent, child) {
    return parent.contains(child);
}

/*
|--------------------------------------------------------------------------
| Calculate complete tree
|--------------------------------------------------------------------------
*/

function buildStructure(list) {
    const result = [];

    getDirectItems(list).forEach(item => {
        const id = Number(
            item.dataset.id
        );

        if (!id) {
            return;
        }

        const data = {
            id,
        };

        const childList =
            getChildList(item);

        if (childList) {
            const children =
                buildStructure(childList);

            if (children.length) {
                data.children =
                    children;
            }
        }

        result.push(data);
    });

    return result;
}

/*
|--------------------------------------------------------------------------
| Livewire save
|--------------------------------------------------------------------------
*/

function dispatchReorder() {
    clearTimeout(reorderTimer);

    reorderTimer = setTimeout(() => {
        const root =
            getRootList();

        if (!root) {
            return;
        }

        const structure =
            buildStructure(root);

        console.log(
            'MENU BUILDER STRUCTURE:',
            structure
        );

        if (
            window.Livewire &&
            typeof Livewire.dispatch ===
                'function'
        ) {
            Livewire.dispatch(
                'reorder',
                {
                    structure,
                }
            );
        }
    }, REORDER_DELAY);
}

/*
|--------------------------------------------------------------------------
| Move item into previous item
|--------------------------------------------------------------------------
|
| This is the important part.
|
| When the user drags an item to the right
| of another item, it becomes a child.
|
|--------------------------------------------------------------------------
*/

function tryNestItem(item, originalEvent) {
    if (!item) {
        return false;
    }

    const list =
        item.parentElement;

    if (
        !list ||
        !list.matches('ol.dd-list')
    ) {
        return false;
    }

    const items =
        getDirectItems(list);

    const index =
        items.indexOf(item);

    if (index <= 0) {
        return false;
    }

    const previous =
        items[index - 1];

    if (
        !previous ||
        previous === item
    ) {
        return false;
    }

    /*
     * Never nest inside itself.
     */
    if (
        isDescendant(
            item,
            previous
        )
    ) {
        return false;
    }

    const row =
        previous.querySelector(
            ':scope > .dd-item-row'
        );

    if (!row) {
        return false;
    }

    const rect =
        row.getBoundingClientRect();

    const clientX =
        originalEvent?.clientX ??
        rect.left;

    /*
     * Only nest when the user
     * drags to the right.
     */
    if (
        clientX <
        rect.left + NEST_THRESHOLD
    ) {
        return false;
    }

    const childList =
        ensureChildList(previous);

    /*
     * Move item into previous item's
     * child list.
     */
    childList.appendChild(item);

    return true;
}

/*
|--------------------------------------------------------------------------
| Outdent
|--------------------------------------------------------------------------
*/

function tryOutdentItem(item, originalEvent) {
    if (!item) {
        return false;
    }

    const currentList =
        item.parentElement;

    if (
        !currentList ||
        !currentList.matches(
            'ol.dd-list'
        )
    ) {
        return false;
    }

    /*
     * Root item cannot outdent.
     */
    const parentItem =
        currentList.parentElement;

    if (
        !parentItem ||
        !parentItem.matches(
            'li.dd-item'
        )
    ) {
        return false;
    }

    const row =
        parentItem.querySelector(
            ':scope > .dd-item-row'
        );

    if (!row) {
        return false;
    }

    const rect =
        row.getBoundingClientRect();

    const clientX =
        originalEvent?.clientX ??
        rect.left;

    /*
     * Dragging left = outdent.
     */
    if (
        clientX >
        rect.left + NEST_THRESHOLD
    ) {
        return false;
    }

    const parentList =
        parentItem.parentElement;

    if (
        !parentList ||
        !parentList.matches(
            'ol.dd-list'
        )
    ) {
        return false;
    }

    /*
     * Put the item immediately
     * after its current parent.
     */
    parentList.insertBefore(
        item,
        parentItem.nextSibling
    );

    return true;
}

/*
|--------------------------------------------------------------------------
| Fix depth
|--------------------------------------------------------------------------
*/

function normalizeDepths() {
    const root =
        getRootList();

    if (!root) {
        return;
    }

    function walk(list, depth) {
        getDirectItems(list).forEach(
            item => {

                item.dataset.depth =
                    Math.min(
                        depth,
                        MAX_DEPTH - 1
                    );

                const childList =
                    getChildList(item);

                if (childList) {
                    walk(
                        childList,
                        depth + 1
                    );
                }
            }
        );
    }

    walk(root, 0);
}

/*
|--------------------------------------------------------------------------
| Check maximum depth
|--------------------------------------------------------------------------
*/

function getItemDepth(item) {
    let depth = 0;

    let list =
        item.parentElement;

    while (list) {

        if (
            list.matches('ol.dd-list')
        ) {
            const parentItem =
                list.parentElement;

            if (
                parentItem?.matches(
                    'li.dd-item'
                )
            ) {
                depth++;
            }
        }

        list =
            list.parentElement;
    }

    return Math.max(
        0,
        depth - 1
    );
}

function exceedsMaxDepth(item) {
    return (
        getItemDepth(item) >=
        MAX_DEPTH
    );
}

/*
|--------------------------------------------------------------------------
| Sortable initialization
|--------------------------------------------------------------------------
*/

function createSortable(list) {
    if (!list) {
        return;
    }

    /*
     * Already initialized.
     */
    if (
        list._menuSortable
    ) {
        return;
    }

    const sortable =
        Sortable.create(
            list,
            {
                /*
                 * IMPORTANT:
                 * Only direct li children.
                 */
                draggable:
                    'li.dd-item',

                /*
                 * Drag only from handle.
                 */
                handle:
                    '.dd-handle, .drag-handle',

                group: {
                    name:
                        'menu-builder',

                    pull: true,

                    put: true,
                },

                animation: 180,

                easing:
                    'cubic-bezier(0.2, 0, 0, 1)',

                ghostClass:
                    'dd-ghost',

                chosenClass:
                    'dd-chosen',

                dragClass:
                    'dd-drag',

                /*
                 * Helps nested dragging.
                 */
                fallbackOnBody: true,

                swapThreshold: 0.65,

                invertSwap: true,

                invertedSwapThreshold:
                    0.75,

                emptyInsertThreshold:
                    20,

                forceFallback: false,

                /*
                 * Prevent dragging children
                 * through their parent.
                 */
                onMove(evt) {

                    const dragged =
                        evt.dragged;

                    const related =
                        evt.related;

                    if (
                        dragged &&
                        related &&
                        isDescendant(
                            dragged,
                            related
                        )
                    ) {
                        return false;
                    }

                    return true;
                },

                /*
                 * Start
                 */
                onStart(evt) {

                    const wrapper =
                        getWrapper();

                    evt.item.classList.add(
                        'dd-dragging'
                    );

                    wrapper?.classList.add(
                        'dd-is-dragging'
                    );

                    console.log(
                        'MENU DRAG START:',
                        evt.item.dataset.id
                    );
                },

                /*
                 * End
                 */
                onEnd(evt) {

                    const item =
                        evt.item;

                    const originalEvent =
                        evt.originalEvent;

                    /*
                     * Try to nest.
                     */
                    const nested =
                        tryNestItem(
                            item,
                            originalEvent
                        );

                    /*
                     * If not nested,
                     * try outdent.
                     */
                    if (!nested) {
                        tryOutdentItem(
                            item,
                            originalEvent
                        );
                    }

                    /*
                     * Maximum depth protection.
                     */
                    if (
                        exceedsMaxDepth(
                            item
                        )
                    ) {
                        console.warn(
                            'Maximum menu depth reached.'
                        );

                        /*
                         * Move item back one
                         * level if necessary.
                         */
                        const currentList =
                            item.parentElement;

                        const parentItem =
                            currentList?.parentElement;

                        if (
                            parentItem?.matches(
                                'li.dd-item'
                            )
                        ) {
                            const parentList =
                                parentItem.parentElement;

                            parentList?.insertBefore(
                                item,
                                parentItem.nextSibling
                            );
                        }
                    }

                    normalizeDepths();

                    item.classList.remove(
                        'dd-dragging'
                    );

                    getWrapper()?.classList.remove(
                        'dd-is-dragging'
                    );

                    console.log(
                        'MENU DRAG END:',
                        item.dataset.id,
                        'depth:',
                        getItemDepth(item)
                    );

                    /*
                     * New child lists may have
                     * been created.
                     */
                    initializeNestedLists();

                    dispatchReorder();
                },
            }
        );

    list._menuSortable =
        sortable;

    initializedLists.add(
        list
    );
}

/*
|--------------------------------------------------------------------------
| Initialize ALL nested lists
|--------------------------------------------------------------------------
*/

function initializeNestedLists() {
    const root =
        getRootList();

    if (!root) {
        return;
    }

    /*
     * Root + every child list.
     */
    const lists = [
        root,
        ...root.querySelectorAll(
            'ol.dd-list'
        ),
    ];

    lists.forEach(
        list => {
            createSortable(list);
        }
    );

    normalizeDepths();
}

/*
|--------------------------------------------------------------------------
| Main init
|--------------------------------------------------------------------------
*/

export function initMenuBuilder() {

    const root =
        getRootList();

    if (!root) {
        return;
    }

    requestAnimationFrame(() => {

        initializeNestedLists();

        console.log(
            '================================'
        );

        console.log(
            'MENU BUILDER READY'
        );

        console.log(
            'Root:',
            root
        );

        console.log(
            'Sortable lists:',
            root.querySelectorAll(
                'ol.dd-list'
            ).length + 1
        );

        console.log(
            'Menu items:',
            root.querySelectorAll(
                'li.dd-item'
            ).length
        );

        console.log(
            '================================'
        );
    });
}

/*
|--------------------------------------------------------------------------
| Global
|--------------------------------------------------------------------------
*/

window.initMenuBuilder =
    initMenuBuilder;

window.initSortableMenu =
    initMenuBuilder;

window.initNestableMenu =
    initMenuBuilder;

/*
|--------------------------------------------------------------------------
| Livewire
|--------------------------------------------------------------------------
*/

function scheduleReinit() {

    clearTimeout(
        reinitTimer
    );

    reinitTimer =
        setTimeout(() => {

            /*
             * Livewire may have replaced
             * the DOM completely.
             *
             * Old Sortable instances are
             * attached to old DOM nodes,
             * so the new lists simply get
             * initialized.
             */

            initMenuBuilder();

        }, 50);
}

document.addEventListener(
    'livewire:init',
    () => {

        initMenuBuilder();

        if (
            window.Livewire &&
            typeof Livewire.hook ===
                'function'
        ) {

            Livewire.hook(
                'morph.updated',
                ({ el }) => {

                    const root =
                        getRootList();

                    if (!root) {
                        return;
                    }

                    if (
                        el === root ||
                        el.contains?.(root) ||
                        root.contains?.(el)
                    ) {
                        scheduleReinit();
                    }
                }
            );
        }
    }
);

document.addEventListener(
    'livewire:initialized',
    () => {
        initMenuBuilder();
    }
);

document.addEventListener(
    'livewire:navigated',
    () => {
        initMenuBuilder();
    }
);
/*
|--------------------------------------------------------------------------
| Toggle children
|--------------------------------------------------------------------------
*/

document.addEventListener('click', (event) => {
    const toggle =
        event.target.closest('.dd-toggle');

    if (!toggle) {
        return;
    }

    event.preventDefault();
    event.stopPropagation();

    const item =
        toggle.closest('.dd-item');

    if (!item) {
        return;
    }

    const childList =
        item.querySelector(
            ':scope > .dd-list'
        );

    if (!childList) {
        return;
    }

    const isHidden =
        childList.classList.toggle(
            'dd-collapsed'
        );

    toggle.classList.toggle(
        'dd-toggle-open',
        !isHidden
    );
});
/*
|--------------------------------------------------------------------------
| Livewire
|--------------------------------------------------------------------------
*/

let livewireReinitTimer = null;

function scheduleMenuReinit() {

    clearTimeout(livewireReinitTimer);

    livewireReinitTimer = setTimeout(() => {

        const root = getRootList();

        if (!root) {
            return;
        }

        initializeNestedLists();

    }, 50);
}

document.addEventListener(
    'livewire:init',
    () => {

        initMenuBuilder();

        Livewire.hook(
            'morph.updated',
            ({ el }) => {

                const wrapper =
                    document.querySelector(
                        '#menu-builder'
                    );

                if (!wrapper) {
                    return;
                }

                /*
                 * Only reinitialize when the menu
                 * itself was actually updated.
                 */
                if (
                    el === wrapper ||
                    wrapper.contains(el) ||
                    el.contains?.(wrapper)
                ) {
                    scheduleMenuReinit();
                }
            }
        );
    }
);

document.addEventListener(
    'livewire:initialized',
    () => {
        initMenuBuilder();
    }
);

document.addEventListener(
    'livewire:navigated',
    () => {
        initMenuBuilder();
    }
);

/*
|--------------------------------------------------------------------------
| Destroy ALL Sortable instances
|--------------------------------------------------------------------------
*/

function destroyMenuBuilder() {
    const root = getRootList();

    if (!root) {
        return;
    }

    const lists = [
        root,
        ...root.querySelectorAll('ol.dd-list'),
    ];

    lists.forEach(list => {
        if (list._menuSortable) {
            list._menuSortable.destroy();
            list._menuSortable = null;
        }
    });

    /*
     * Clear initialized references.
     */
    initializedLists = new WeakSet();
}

/*
|--------------------------------------------------------------------------
| Global
|--------------------------------------------------------------------------
*/

window.destroyMenuBuilder = destroyMenuBuilder;
