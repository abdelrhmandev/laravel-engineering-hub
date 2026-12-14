<?php

use App\Support\CMS\BlockDefinitions;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

uses(TestCase::class);

it('removes optional feature routes while keeping core user management', function () {
    expect(Route::has('admin.registeredusers.index'))->toBeFalse();

    foreach ([
        'jobs.show',
        'jobs.apply',
        'jobs.store',
        'jobs.submitCv.store',
        'jobs.filter',
        'jobs.titles-by-category',
        'courses.show',
        'courses.register',
        'courses.store',
        'course-dates.show',
        'admin.jobs.index',
        'admin.jobcategories.index',
        'admin.jobtitles.index',
        'admin.jobsapproval.index',
        'admin.courses.index',
        'admin.coursecategories.index',
        'admin.courseregisterusers.index',
        'admin.fulltrainingcalendar.index',
        'admin.awards.index',
        'admin.awards.create',
        'admin.awards.edit',
    ] as $routeName) {
        expect(Route::has($routeName))->toBeFalse();
    }

    expect(BlockDefinitions::get('recognitions'))->toBe([]);
    expect(Route::has('admin.users.index'))->toBeTrue();
});
