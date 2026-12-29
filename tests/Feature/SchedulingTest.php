<?php

use Illuminate\Console\Scheduling\Schedule;

it('does not build the scheduler while booting', function () {
    expect(app()->resolved(Schedule::class))->toBeFalse();
});

it('schedules the commands enabled by default', function (string $command, string $expression) {
    $event = collect(app(Schedule::class)->events())->first(
        fn ($event) => str_contains($event->command ?? '', $command)
    );

    expect($event)->not->toBeNull()
        ->and($event->expression)->toBe($expression);
})->with([
    ['short-url:aggregate-and-prune', '0 2 * * *'],
    ['short-url:detect-anomalies', '0 * * * *'],
    ['short-url:send-scheduled-reports', '0 0 * * *'],
]);
