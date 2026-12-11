<?php

declare(strict_types=1);

/** Empties SDL's queue into $sink: a null SDL_PollEvent only peeks. */
function emptyQueue(SDL_Event $sink): void
{
    while (SDL_PollEvent($sink)) {
    }
}

it('sets event types aside for the caller from SDL_EVENT_USER up', function (): void {
    video();
    $first = SDL_RegisterEvents(2);
    $next = SDL_RegisterEvents(1);

    expect($first)->toBeGreaterThanOrEqual(SDL_EVENT_USER)->toBeLessThan(SDL_EVENT_LAST)
        ->and($next)->toBe($first + 2)
        ->and(SDL_RegisterEvents(0))->toBe(0);
});

it('answers 0 once the types handed out have passed SDL_EVENT_LAST', function (): void {
    $script = tempnam(sys_get_temp_dir(), 'sdl3-register-').'.php';
    file_put_contents($script, '<?php
        SDL_InitSubSystem(SDL_INIT_VIDEO);
        echo SDL_RegisterEvents(SDL_EVENT_LAST) >= SDL_EVENT_USER ? "handed" : "refused", " ", SDL_RegisterEvents(1);');

    $out = shell_exec(escapeshellarg(PHP_BINARY).' -d memory_limit=128M '.escapeshellarg($script).' 2>&1');
    unlink($script);

    expect(trim((string) $out))->toBe('handed 0');
});

it('pushes and polls an event of a registered type', function (): void {
    video();
    $event = new SDL_Event();
    emptyQueue($event);

    $push = new SDL_Event();
    $push->type = SDL_RegisterEvents(1);

    expect(SDL_PushEvent($push))->toBeTrue()
        ->and(SDL_PollEvent($event))->toBeTrue()
        ->and($event->type)->toBe($push->type);
});

it('ends a wait on the first thread when a second thread pushes a registered event', function (): void {
    video();
    $event = new SDL_Event();
    emptyQueue($event);
    $type = SDL_RegisterEvents(1);

    $runtime = new parallel\Runtime();
    $pushed = $runtime->run(static function (int $type): bool {
        usleep(150000);
        $event = new SDL_Event();
        $event->type = $type;

        return SDL_PushEvent($event);
    }, [$type]);

    $started = microtime(true);
    $got = SDL_WaitEventTimeout($event, 2000);
    $waited = microtime(true) - $started;

    expect($pushed->value())->toBeTrue();
    $runtime->close();

    expect($got)->toBeTrue()
        ->and($event->type)->toBe($type)
        ->and($waited)->toBeGreaterThan(0.1)->toBeLessThan(1.0);
})->skip(fn (): bool => !PHP_ZTS || !extension_loaded('parallel'), 'needs a ZTS PHP with ext-parallel');
