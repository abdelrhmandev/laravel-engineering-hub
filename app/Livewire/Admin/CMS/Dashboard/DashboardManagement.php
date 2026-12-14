<?php

namespace App\Livewire\Admin\CMS\Dashboard;

use App\Models\Block;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Permission\Models\Role;

#[Title('Dashboard')]
#[Layout('layouts.admin.app')]
class DashboardManagement extends Component
{
    private const CACHE_KEY = 'admin_dashboard_data';

    private const CACHE_TTL = 15;

    public array $dashboardData = [];

    public function mount(): void
    {
        $this->dashboardData = $this->getDashboardData();

        $this->dispatchChart();
    }

    public function render(): View
    {
        return view('livewire.admin.cms.dashboard.dashboard', [...$this->dashboardData, 'is_skeleton' => false]);
    }

    public function refresh(): void
    {
        self::clearCache();

        $this->dashboardData = $this->getDashboardData();

        $this->dispatchChart();
    }

    private function dispatchChart(): void
    {
        $this->dispatch('initChart', [
            'counts' => $this->dashboardData['rolesCount'],
            'names' => $this->dashboardData['rolesNames'],
            'userStatus' => $this->dashboardData['userStatus'],
        ]);
    }

    private function getDashboardData(): array
    {
        return Cache::remember(self::CACHE_KEY, now()->addMinutes(self::CACHE_TTL), function () {
            $roles = Role::withCount('users')->get();

            return [
                'rolesNames' => $roles->pluck('name')->all(),
                'rolesCount' => $roles->pluck('users_count')->all(),

                'userStatus' => [
                    'active' => User::where('is_active', true)->count(),
                    'inactive' => User::where('is_active', false)->count(),
                ],

                'stats' => [
                    'total_users' => User::count(),
                    'blocks' => Block::count(),
                ],
            ];
        });
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
