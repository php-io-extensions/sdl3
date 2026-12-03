<?php

declare(strict_types=1);

/** The bytes a conversion wrote, read through an SDL_IOStream over the surface's pixels. */
function convertedBytes(SDL_Surface $surface): string
{
    $io = SDL_IOFromConstMem($surface->pixels(), $surface->pitch() * $surface->h());
    $bytes = readIO($io, $surface->pitch() * $surface->h());
    SDL_CloseIO($io);

    return $bytes;
}

it('converts pixels between two addresses, each with its own format and row pitch', function (): void {
    $from = SDL_CreateSurface(2, 2, SDL_PIXELFORMAT_RGBA32);
    $into = SDL_CreateSurface(4, 2, SDL_PIXELFORMAT_BGRA32);
    // RGBA32 is the bytes R, G, B, A: on a little-endian machine one 32-bit word 0xAABBGGRR.
    SDL_FillSurfaceRect($from, new SDL_Rect(0, 0, 2, 1), 0x44332211);
    SDL_FillSurfaceRect($from, new SDL_Rect(0, 1, 2, 1), 0x88776655);
    SDL_FillSurfaceRect($into, null, 0);

    expect(SDL_ConvertPixels(2, 2, SDL_PIXELFORMAT_RGBA32, $from->pixels(), $from->pitch(), SDL_PIXELFORMAT_BGRA32, $into->pixels(), $into->pitch()))
        ->toBeTrue(SDL_GetError());

    // Each row of $into is 16 bytes: the two converted pixels, B, G, R, A, then the two it left alone.
    expect(bin2hex(convertedBytes($into)))->toBe(
        '33221144'.'33221144'.'00000000'.'00000000'
        .'77665588'.'77665588'.'00000000'.'00000000'
    );

    SDL_DestroySurface($from);
    SDL_DestroySurface($into);
});

it('answers false for the address 0 on either side, as SDL refuses it', function (): void {
    $surface = SDL_CreateSurface(2, 1, SDL_PIXELFORMAT_RGBA32);

    expect(SDL_ConvertPixels(2, 1, SDL_PIXELFORMAT_RGBA32, 0, 8, SDL_PIXELFORMAT_BGRA32, $surface->pixels(), 8))->toBeFalse()
        ->and(SDL_GetError())->toBe("Parameter 'src' is invalid")
        ->and(SDL_ConvertPixels(2, 1, SDL_PIXELFORMAT_RGBA32, $surface->pixels(), 8, SDL_PIXELFORMAT_BGRA32, 0, 8))->toBeFalse()
        ->and(SDL_GetError())->toBe("Parameter 'dst' is invalid");

    SDL_DestroySurface($surface);
});
