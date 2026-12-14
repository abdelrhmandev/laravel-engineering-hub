<?php

namespace App\Livewire\Admin\CMS\Blocks;

use App\Models\Block;
use App\Traits\AuthorizesActions;
use Flux\Flux;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

#[Layout('layouts.admin.app')]
#[Title('Block List')]
class BlockList extends Component
{
    use AuthorizesActions;

    public string $search = '';

    public ?int $deletingId = null;

    public string $module = 'Blocks';

    public string $route = 'blocks';

    public string $permissionPrefix = 'blocks';

    public array $permittedActions = ['delete', 'index'];

    public function toggleActive(int $id): void
    {
        $block = $this->findBlock($id);

        $block->update([
            'is_active' => ! $block->is_active,
        ]);

        Flux::toast(variant: 'success', heading: 'Success!', text: 'Status updated successfully.');
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingId = $id;

        Flux::modal('confirm-delete')->show();
    }

    public function delete(): void
    {
        $this->authorizeAction('delete');

        if (! $this->deletingId) {
            return;
        }

        $this->findBlock($this->deletingId)->delete();

        $this->deletingId = null;

        Flux::modal('confirm-delete')->close();

        Flux::toast(variant: 'success', heading: 'Success!', text: 'Block deleted successfully.');
    }

    protected function locales(): array
    {
        return array_keys(LaravelLocalization::getSupportedLocales());
    }

    protected function findBlock(int $id): Block
    {
        return Block::findOrFail($id);
    }

    public function render()
    {
        $this->authorizeAction('index');
        $blocks = Block::query()
            ->when(
                $this->search,
                fn ($q) => $q->where(function ($query) {
                    foreach ($this->locales() as $locale) {
                        $expression = match (DB::getDriverName()) {
                            'sqlite' => "LOWER(json_extract(title, '$.\"{$locale}\"'))",
                            'pgsql' => "LOWER(title->>'{$locale}')",
                            'sqlsrv' => "LOWER(JSON_VALUE(title, '$.{$locale}'))",
                            default => "LOWER(JSON_UNQUOTE(JSON_EXTRACT(title, '$.\"{$locale}\"')))",
                        };

                        $query->orWhereRaw("{$expression} LIKE LOWER(?)", ['%'.$this->search.'%']);
                    }
                }),
            )
            ->withCount('fields')
            ->latest()
            ->paginate(15);

        return view('livewire.admin.cms.blocks.block-list', compact('blocks'));
    }
}
