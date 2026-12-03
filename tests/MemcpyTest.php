<?php

declare(strict_types=1);

it('copies bytes from one address to another and answers the destination', function (): void {
    // 376840196 is SDL_PIXELFORMAT_RGBA8888: one 32-bit word a pixel.
    $from = SDL_CreateSurface(2, 1, 376840196);
    $into = SDL_CreateSurface(2, 1, 376840196);
    SDL_FillSurfaceRect($from, null, 0x11223344);
    SDL_FillSurfaceRect($into, null, 0);

    expect(SDL_memcpy($into->pixels(), $from->pixels(), 8))->toBe($into->pixels());

    $io = SDL_IOFromConstMem($into->pixels(), 8);
    $bytes = readIO($io, 8);
    SDL_CloseIO($io);
    $io = SDL_IOFromConstMem($from->pixels(), 8);
    $source = readIO($io, 8);
    SDL_CloseIO($io);

    expect(bin2hex($bytes))->toBe(bin2hex($source))
        ->and(bin2hex($bytes))->not->toBe('0000000000000000');

    SDL_DestroySurface($from);
    SDL_DestroySurface($into);
});

it('copies nothing when the length is 0, whatever the addresses', function (): void {
    expect(SDL_memcpy(0, 0, 0))->toBe(0);
});

it('refuses the address 0 with a length above 0', function (): void {
    $surface = SDL_CreateSurface(2, 1, 376840196);

    expect(fn () => SDL_memcpy(0, $surface->pixels(), 8))->toThrow(ValueError::class, 'Argument #1 ($dst) must not be the address 0')
        ->and(fn () => SDL_memcpy($surface->pixels(), 0, 8))->toThrow(ValueError::class, 'Argument #2 ($src) must not be the address 0');

    SDL_DestroySurface($surface);
});
