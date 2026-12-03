<?php

declare(strict_types=1);

// Site sdl3-memcpy-null-address (outcome 1): SDL_memcpy is the C library's memcpy, which writes to and reads from
// the addresses it is given. The address 0 there dereferences NULL.

beforeEach(fn () => requireProbeBuild());

it('refuses the address 0 for SDL_memcpy, which writes or reads NULL (SIGSEGV) without the refusal', function (string $call, string $message): void {
    $code = "\$surface = SDL_CreateSurface(4, 4, 376840196);\n{$call};";

    $kept = sdl3Probe($code, null);
    $off = sdl3Probe($code, 'sdl3-memcpy-null-address');

    expect($kept['signal'])->toBeNull()
        ->and($kept['stdout'])->toContain('REFUSED ValueError: '.$message)
        ->and($off['signal'])->toBeIn([PROBE_SIGSEGV, PROBE_SIGBUS]);
})->with([
    'destination' => ['SDL_memcpy(0, $surface->pixels(), 64)', 'SDL_memcpy(): Argument #1 ($dst) must not be the address 0 when $len is not 0'],
    'source' => ['SDL_memcpy($surface->pixels(), 0, 64)', 'SDL_memcpy(): Argument #2 ($src) must not be the address 0 when $len is not 0'],
]);
