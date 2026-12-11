<?php

/** @generate-class-entries */

/**
 * An address other than 0 is trusted.
 *
 * @not-serializable
 */
final class SDL_IOStream
{
    private function __construct() {}

    public function pointer(): int {}

    public static function fromPointer(int $pointer): ?static {}
}

/**
 * An address other than 0 is trusted. A string passed to SDL_CreateSurfaceFrom()
 * is kept alive until SDL_DestroySurface().
 *
 * @not-serializable
 */
final class SDL_Surface
{
    private function __construct() {}

    public function pointer(): int {}

    public static function fromPointer(int $pointer): ?static {}

    public function flags(): int {}

    public function format(): int {}

    public function w(): int {}

    public function h(): int {}

    public function pitch(): int {}

    public function pixels(): int {}
}

/**
 * @not-serializable
 */
final class SDL_Rect
{
    public int $x = 0;

    public int $y = 0;

    public int $w = 0;

    public int $h = 0;

    public function __construct(int $x = 0, int $y = 0, int $w = 0, int $h = 0) {}
}

/**
 * @not-serializable
 */
final class SDL_Point
{
    public int $x = 0;

    public int $y = 0;

    public function __construct(int $x = 0, int $y = 0) {}
}

/**
 * @var int
 * @cvalue SDL_PIXELFORMAT_RGBA32
 */
const SDL_PIXELFORMAT_RGBA32 = UNKNOWN;

/**
 * @var int
 * @cvalue SDL_PIXELFORMAT_BGRA32
 */
const SDL_PIXELFORMAT_BGRA32 = UNKNOWN;

/**
 * @var int
 * @cvalue SDL_PIXELFORMAT_ARGB32
 */
const SDL_PIXELFORMAT_ARGB32 = UNKNOWN;

/**
 * @var int
 * @cvalue SDL_PIXELFORMAT_ABGR32
 */
const SDL_PIXELFORMAT_ABGR32 = UNKNOWN;

/**
 * @var int
 * @cvalue SDL_PIXELFORMAT_RGB24
 */
const SDL_PIXELFORMAT_RGB24 = UNKNOWN;

/**
 * @var int
 * @cvalue SDL_PIXELFORMAT_BGR24
 */
const SDL_PIXELFORMAT_BGR24 = UNKNOWN;

/**
 * @var int
 * @cvalue SDL_PIXELFORMAT_RGB565
 */
const SDL_PIXELFORMAT_RGB565 = UNKNOWN;

/**
 * @var int
 * @cvalue SDL_PIXELFORMAT_BGR565
 */
const SDL_PIXELFORMAT_BGR565 = UNKNOWN;

/**
 * @var int
 * @cvalue SDL_PIXELFORMAT_XRGB8888
 */
const SDL_PIXELFORMAT_XRGB8888 = UNKNOWN;

/**
 * @var int
 * @cvalue SDL_PIXELFORMAT_XBGR8888
 */
const SDL_PIXELFORMAT_XBGR8888 = UNKNOWN;

/**
 * @var int
 * @cvalue SDL_PIXELFORMAT_ARGB8888
 */
const SDL_PIXELFORMAT_ARGB8888 = UNKNOWN;

/**
 * @var int
 * @cvalue SDL_PIXELFORMAT_ABGR8888
 */
const SDL_PIXELFORMAT_ABGR8888 = UNKNOWN;

/**
 * @var int
 * @cvalue SDL_BLENDMODE_NONE
 */
const SDL_BLENDMODE_NONE = UNKNOWN;

/**
 * @var int
 * @cvalue SDL_BLENDMODE_BLEND
 */
const SDL_BLENDMODE_BLEND = UNKNOWN;

/**
 * @var int
 * @cvalue SDL_BLENDMODE_BLEND_PREMULTIPLIED
 */
const SDL_BLENDMODE_BLEND_PREMULTIPLIED = UNKNOWN;

/**
 * @var int
 * @cvalue SDL_BLENDMODE_ADD
 */
const SDL_BLENDMODE_ADD = UNKNOWN;

/**
 * @var int
 * @cvalue SDL_BLENDMODE_ADD_PREMULTIPLIED
 */
const SDL_BLENDMODE_ADD_PREMULTIPLIED = UNKNOWN;

/**
 * @var int
 * @cvalue SDL_BLENDMODE_MOD
 */
const SDL_BLENDMODE_MOD = UNKNOWN;

/**
 * @var int
 * @cvalue SDL_BLENDMODE_MUL
 */
const SDL_BLENDMODE_MUL = UNKNOWN;

/**
 * @var int
 * @cvalue SDL_BLENDMODE_INVALID
 */
const SDL_BLENDMODE_INVALID = UNKNOWN;

/**
 * @var int
 * @cvalue SDL_SCALEMODE_NEAREST
 */
const SDL_SCALEMODE_NEAREST = UNKNOWN;

/**
 * @var int
 * @cvalue SDL_SCALEMODE_LINEAR
 */
const SDL_SCALEMODE_LINEAR = UNKNOWN;

function SDL_IOFromFile(string $file, string $mode): ?SDL_IOStream {}

/** $mem other than 0 is trusted. */
function SDL_IOFromMem(int $mem, int $size): ?SDL_IOStream {}

/** $mem other than 0 is trusted. */
function SDL_IOFromConstMem(int $mem, int $size): ?SDL_IOStream {}

/** $ptr is an address trusted to have room for $size bytes. */
function SDL_ReadIO(SDL_IOStream $context, int $ptr, int $size): int {}

function SDL_WriteIO(SDL_IOStream $context, string $ptr, int $size): int {}

function SDL_CloseIO(SDL_IOStream $context): bool {}

function SDL_GetWindowSurface(SDL_Window $window): ?SDL_Surface {}

function SDL_UpdateWindowSurface(SDL_Window $window): bool {}

/** $rects is a list of SDL_Rect; $numrects past the list is a ValueError. */
function SDL_UpdateWindowSurfaceRects(SDL_Window $window, array $rects, int $numrects): bool {}

function SDL_WindowHasSurface(SDL_Window $window): bool {}

function SDL_DestroyWindowSurface(SDL_Window $window): bool {}

function SDL_SetWindowSurfaceVSync(SDL_Window $window, int $vsync): bool {}

function SDL_GetWindowSurfaceVSync(SDL_Window $window, ?int &$vsync): bool {}

/**
 * $pixels as a string must hold $pitch × $height bytes and is kept until SDL_DestroySurface().
 * $pixels as an address: 0 is refused, any other address is trusted.
 */
function SDL_CreateSurfaceFrom(int $width, int $height, int $format, string|int $pixels, int $pitch): ?SDL_Surface {}

function SDL_DestroySurface(SDL_Surface $surface): void {}

function SDL_BlitSurface(SDL_Surface $src, ?SDL_Rect $srcrect, SDL_Surface $dst, ?SDL_Rect $dstrect): bool {}

function SDL_BlitSurfaceScaled(SDL_Surface $src, ?SDL_Rect $srcrect, SDL_Surface $dst, ?SDL_Rect $dstrect, int $scaleMode): bool {}

function SDL_SetSurfaceBlendMode(SDL_Surface $surface, int $blendMode): bool {}

function SDL_GetSurfaceBlendMode(SDL_Surface $surface, ?int &$blendMode): bool {}

function SDL_SetSurfaceClipRect(SDL_Surface $surface, ?SDL_Rect $rect): bool {}

function SDL_GetSurfaceClipRect(SDL_Surface $surface, SDL_Rect $rect): bool {}

function SDL_FillSurfaceRect(SDL_Surface $dst, ?SDL_Rect $rect, int $color): bool {}

/** A surface with SDL's own zeroed pixel memory, freed by SDL_DestroySurface(). */
function SDL_CreateSurface(int $width, int $height, int $format): ?SDL_Surface {}

/** A new surface holding $surface's pixels in $format; $surface is unchanged. */
function SDL_ConvertSurface(SDL_Surface $surface, int $format): ?SDL_Surface {}

/**
 * Converts $width by $height pixels at the address $src, rows $src_pitch bytes apart in $src_format, into the address
 * $dst, rows $dst_pitch bytes apart in $dst_format. Both addresses are trusted; SDL answers false for the address 0.
 */
function SDL_ConvertPixels(int $width, int $height, int $src_format, int $src, int $src_pitch, int $dst_format, int $dst, int $dst_pitch): bool {}

/** $alpha is an Uint8: its low 8 bits are used. */
function SDL_SetSurfaceAlphaMod(SDL_Surface $surface, int $alpha): bool {}

function SDL_GetSurfaceAlphaMod(SDL_Surface $surface, ?int &$alpha): bool {}

/** $r, $g and $b are Uint8s: their low 8 bits are used. */
function SDL_SetSurfaceColorMod(SDL_Surface $surface, int $r, int $g, int $b): bool {}

function SDL_GetSurfaceColorMod(SDL_Surface $surface, ?int &$r, ?int &$g, ?int &$b): bool {}
