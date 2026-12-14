<?php

namespace App\Livewire\Admin\CMS\Newsletters;

use App\Models\Newsletter;
use App\Traits\AuthorizesActions;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin.app')]
#[Title('Newsletters')]
class NewsletterManager extends Component
{
    use AuthorizesActions, WithPagination;

    public string $pagetitle = 'Newsletters';

    public string $module = 'Newsletters';

    public string $route = 'newsletters';

    public string $permissionPrefix = 'newsletters';

    public string $search = '';

    public string $subscriptionStatus = 'all';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedSubscriptionStatus(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $this->authorizeAction('index');

        $search = trim($this->search);

        $newsletters = Newsletter::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($this->subscriptionStatus === 'subscribed', function ($query) {
                $query->whereNotNull('subscribed_at')
                    ->whereNull('unsubscribed_at');
            })
            ->when($this->subscriptionStatus === 'unsubscribed', function ($query) {
                $query->whereNotNull('unsubscribed_at');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.cms.newsletters.index', compact('newsletters'));
    }

    public function subscribe(int $id): void
    {
        $newsletter = Newsletter::findOrFail($id);

        if ($newsletter->subscribed_at && ! $newsletter->unsubscribed_at) {
            Flux::toast(
                variant: 'warning',
                heading: __('Warning!'),
                text: __('This subscriber is already subscribed.')
            );

            return;
        }

        $newsletter->update([
            'subscribed_at' => now(),
            'unsubscribed_at' => null,
        ]);

        Flux::toast(
            variant: 'success',
            heading: __('Success!'),
            text: __('Subscriber activated successfully.')
        );
    }

    public function unsubscribe(int $id): void
    {
        $newsletter = Newsletter::findOrFail($id);

        if ($newsletter->unsubscribed_at) {
            Flux::toast(
                variant: 'warning',
                heading: __('Warning!'),
                text: __('This subscriber is already unsubscribed.')
            );

            return;
        }

        $newsletter->update([
            'unsubscribed_at' => now(),
        ]);

        Flux::toast(
            variant: 'success',
            heading: __('Success!'),
            text: __('Subscriber unsubscribed successfully.')
        );
    }

    public function rendering($view, $data): void
    {
        $view->layoutData([
            'title' => $this->pagetitle,
            'module' => $this->module,
            'route' => $this->route,
            'permissionPrefix' => $this->permissionPrefix,
        ]);
    }
}
