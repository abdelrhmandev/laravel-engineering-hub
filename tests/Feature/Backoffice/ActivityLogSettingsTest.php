<?php

use App\Livewire\Admin\CMS\ActivityLogSettings\Manager;
use App\Models\ActivityLogSetting;
use App\Models\ClientCategory;
use App\Models\ClientCategoryTranslation;
use App\Models\Page;
use App\Models\PageTranslation;
use App\Models\Setting;
use App\Models\User;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;

it('allows authorized admins to enable logging for registered models', function () {
    $user = User::factory()->create(['name' => 'Before']);
    $setting = Setting::create([
        'key' => 'test_setting',
        'label' => 'Test Setting',
        'type' => 'textbox',
        'value' => 'before',
    ]);

    $userActivitySetting = ActivityLogSetting::create([
        'model_class' => User::class,
        'table_name' => 'users',
        'is_enabled' => false,
    ]);
    $settingActivitySetting = ActivityLogSetting::create([
        'model_class' => Setting::class,
        'table_name' => 'settings',
        'is_enabled' => false,
    ]);

    actingAsAdmin(['activity_log_settings.index', 'activity_log_settings.edit', 'activity_logs.index']);

    $response = $this->get(route('admin.activity-log-settings.index'))->assertOk();

    $response
        ->assertSee(route('admin.activitylogs.index'), false)
        ->assertSee(
            'href="'.route('admin.activity-log-settings.index').'" data-current="data-current"',
            false,
        )
        ->assertSee('data-flux-navlist-group', false)
        ->assertSee('grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4', false)
        ->assertSee('transition-all duration-200 ease-in-out', false)
        ->assertSee('has-[[data-checked]]:border-primary-400', false)
        ->assertSee('has-[[data-checked]]:bg-primary-50', false)
        ->assertSee('has-[[data-checked]]:shadow-sm', false)
        ->assertSee('transition-colors duration-200', false)
        ->assertDontSee((new PageTranslation)->getTable())
        ->assertDontSee('Translation of');

    foreach (array_keys(ActivityLogSetting::discoverModels()) as $modelClass) {
        $response->assertSee(class_basename($modelClass));
    }

    $this->get(route('admin.activitylogs.index'))->assertOk();

    Livewire::test(Manager::class)
        ->set('enabled', [
            $userActivitySetting->id => true,
            $settingActivitySetting->id => true,
        ])
        ->call('save')
        ->assertHasNoErrors();

    Livewire::test(Manager::class)
        ->assertSet('enabled.'.$userActivitySetting->id, true)
        ->assertSet('enabled.'.$settingActivitySetting->id, true);

    $user->update(['name' => 'After']);
    $setting->update(['value' => 'after']);

    $this->assertDatabaseHas('activity_log', [
        'subject_type' => User::class,
        'subject_id' => $user->id,
        'event' => 'updated',
    ]);
    $this->assertDatabaseHas('activity_log', [
        'subject_type' => Setting::class,
        'subject_id' => $setting->id,
        'event' => 'updated',
    ]);

    expect(Activity::query()
        ->where('subject_type', User::class)
        ->where('subject_id', $user->id)
        ->where('event', 'updated')
        ->count())->toBe(1);

    expect(Activity::query()
        ->where('subject_type', Setting::class)
        ->where('subject_id', $setting->id)
        ->where('event', 'updated')
        ->count())->toBe(1);
});

it('stops logging for models disabled by an authorized admin', function () {
    $user = User::factory()->create(['name' => 'Before']);
    $setting = Setting::create([
        'key' => 'test_setting',
        'label' => 'Test Setting',
        'type' => 'textbox',
        'value' => 'before',
    ]);

    $userActivitySetting = ActivityLogSetting::create([
        'model_class' => User::class,
        'table_name' => 'users',
        'is_enabled' => true,
    ]);
    $settingActivitySetting = ActivityLogSetting::create([
        'model_class' => Setting::class,
        'table_name' => 'settings',
        'is_enabled' => true,
    ]);

    actingAsAdmin(['activity_log_settings.index', 'activity_log_settings.edit']);

    Livewire::test(Manager::class)
        ->set('enabled', [
            $userActivitySetting->id => false,
            $settingActivitySetting->id => false,
        ])
        ->call('save')
        ->assertHasNoErrors();

    $user->update(['name' => 'After']);
    $setting->update(['value' => 'after']);

    $this->assertDatabaseMissing('activity_log', [
        'subject_type' => User::class,
        'subject_id' => $user->id,
        'event' => 'updated',
    ]);
    $this->assertDatabaseMissing('activity_log', [
        'subject_type' => Setting::class,
        'subject_id' => $setting->id,
        'event' => 'updated',
    ]);
});

it('requires activity log settings permissions', function () {
    actingAsAdmin();

    Livewire::test(Manager::class)->assertForbidden();
});

it('discovers application models and groups explicitly related translations', function () {
    actingAsAdmin(['activity_log_settings.index', 'activity_log_settings.edit']);

    Livewire::test(Manager::class)
        ->assertOk()
        ->assertSee('Video')
        ->assertSee('PageTranslation');

    $models = ActivityLogSetting::discoverModels();

    expect($models[PageTranslation::class]['translation_parent'])->toBe(Page::class)
        ->and($models[ClientCategoryTranslation::class]['translation_parent'])->toBe(ClientCategory::class);

    $this->assertDatabaseHas('activity_log_settings', [
        'model_class' => User::class,
        'is_enabled' => true,
    ]);
    $this->assertDatabaseHas('activity_log_settings', [
        'model_class' => Page::class,
        'is_enabled' => false,
    ]);
});

it('logs parent and translation models according to their independent settings', function () {
    actingAsAdmin(['activity_log_settings.index', 'activity_log_settings.edit']);

    $component = Livewire::test(Manager::class)->assertOk();

    $pageSetting = ActivityLogSetting::query()
        ->where('model_class', Page::class)
        ->firstOrFail();
    $translationSetting = ActivityLogSetting::query()
        ->where('model_class', PageTranslation::class)
        ->firstOrFail();

    $page = Page::create();
    $translation = PageTranslation::create([
        'page_id' => $page->id,
        'title' => 'Original title',
        'slug' => 'original-title',
        'locale' => 'en',
    ]);

    $component
        ->set('enabled', [
            $pageSetting->id => true,
            $translationSetting->id => false,
        ])
        ->call('save')
        ->assertHasNoErrors();

    $page->update(['is_active' => false]);
    $translation->update(['title' => 'First update']);

    $this->assertDatabaseHas('activity_log', [
        'subject_type' => Page::class,
        'subject_id' => $page->id,
        'event' => 'updated',
    ]);
    $this->assertDatabaseMissing('activity_log', [
        'subject_type' => PageTranslation::class,
        'subject_id' => $translation->id,
        'event' => 'updated',
    ]);

    $component
        ->set('enabled', [
            $pageSetting->id => false,
            $translationSetting->id => true,
        ])
        ->call('save')
        ->assertHasNoErrors();

    $page->update(['is_active' => true]);
    $translation->update(['title' => 'Second update']);

    expect(Activity::query()
        ->where('subject_type', Page::class)
        ->where('subject_id', $page->id)
        ->where('event', 'updated')
        ->count())->toBe(1);

    expect(Activity::query()
        ->where('subject_type', PageTranslation::class)
        ->where('subject_id', $translation->id)
        ->where('event', 'updated')
        ->count())->toBe(1);
});
