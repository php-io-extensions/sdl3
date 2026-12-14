# Log

## 2026-12-14

* **`SDL_SCANCODE_NONUSBACKSLASH`** bound (SDL_scancode.h, in 3.2): the key an ISO keyboard has between left Shift and Z, which topside's input names `IntlBackslash`. [bindings](api/bindings.md)

## 2026-12-10

* **`SDL_PIXELFORMAT_XRGB8888`, `XBGR8888`, `ARGB8888`, `ABGR8888`** bound (SDL_pixels.h, in 3.2): the packed 32-bit formats, one word a pixel, as DRM names them. A window surface is lent in one of them. `SurfaceBytesTest` checks that `ARGB8888` and `ABGR8888` are the byte-order names that match on the machine and that each lays a pixel out as one little-endian word; `WindowSurfaceTest` checks a window surface's format is one of the four. The tests read native memory with ext-posi (`posi_mem_alloc`, `posi_mem_read`, `posi_mem_free`) in place of ext-fb, which is gone; `tests/Pest.php` stops when ext-posi is not loaded. The whole suite: 131 passed, 16 skipped, 1703 assertions on Homebrew PHP 8.4 NTS; 135 passed, 12 skipped, 1717 assertions on ZTS. On x86_64 Ubuntu 24.04 under X11 (runtime SDL 3.4.15) the new tests pass on NTS and ZTS; the suite is 128 passed, 17 skipped on NTS and 129 passed, 16 skipped on ZTS, with `HooksTest`'s GL context and `InitTest`'s audio subsystem failing in that SSH session. [bindings](api/bindings.md)

## 2026-12-09

* **`SDL_RegisterEvents`** bound 1:1 (SDL_events.h, in 3.2) in `stubs/SDL_init.stub.php`, with the constants `SDL_EVENT_USER` and `SDL_EVENT_LAST`. No refusal: SDL answers 0 for a count of 0 or less. Measured: the call whose count passes `SDL_EVENT_LAST` still answers a type, and every call after it answers 0. `tests/RegisterEventsTest.php` registers two runs of types, reads the exhausted answer in a child process, pushes and polls a registered type, and on a ZTS PHP with ext-parallel pushes one from a second thread 150 ms into a 2 s `SDL_WaitEventTimeout` on the first, which returns it. Those four, `EventTest` and `SurfaceTest` pass on Homebrew PHP 8.4 NTS (the thread test skipped) and ZTS, and on x86_64 Ubuntu 24.04 under X11 with PHP 8.4 NTS and ZTS. The rest of the suite was not the gate: 26 tests there need `FbBuffer`, which neither Homebrew PHP has loaded. [bindings](api/bindings.md)

## 2026-12-03

* **`SDL_ConvertPixels`** bound 1:1 (SDL_surface.h, in 3.2) in `stubs/SDL_surface.stub.php`, after `SDL_ConvertSurface`: `$width` by `$height` pixels from one trusted address to another, each with its format and row pitch; formats are ints, as `SDL_ConvertSurface` takes them. No refusal: SDL answers false with "Parameter 'src' is invalid" or "Parameter 'dst' is invalid" for the address 0, and does not crash under libgmalloc. `tests/ConvertPixelsTest.php` converts a 2x2 RGBA32 surface into a 4x2 BGRA32 one at its own pitch and reads B, G, R, A and the columns it left alone, and checks SDL's answer for the address 0 on each side. [bindings](api/bindings.md)

* **`SDL_memcpy`** bound 1:1 (SDL_stdinc.h, in 3.2) in `stubs/SDL_init.stub.php`, after Angel's `sdl3-memcpy-null-address` site: copies `$len` bytes between two trusted addresses and answers the destination. The address 0 with a length above 0 is refused: SDL_memcpy is the C library's memcpy, which dereferences it. `tests/MemcpyTest.php` copies a filled surface's pixels into another and reads both back, copies nothing at length 0, and checks the refusal. `tests/Probes/NullAddressTest.php`: each address refused with the site on, SIGSEGV with it off. [bindings](api/bindings.md)

## 2026-12-02

* **`SDL_BindGPUVertexSamplers`** bound 1:1 (SDL_gpu.h, in 3.2), the vertex twin of `SDL_BindGPUFragmentSamplers`: a list of `SDL_GPUTextureSamplerBinding`, its count the next parameter, a count past the list refused by the existing site `sdl3-list-count`; no new site. `tests/GpuVertexSamplerTest.php` binds a texture and sampler in a render pass and checks the list's class and count. 120 passed and 10 skipped on Homebrew PHP 8.4 NTS and ZTS.

## 2026-11-19

* **`SDL_RenderGeometryRaw`** bound 1:1 (SDL_render.h, in 3.2), after Angel's `typemap` entries for `float*` and `SDL_FColor*` and the `sdl3-geometry-raw-length` site. Each array is a packed string or an address. A string must hold `(count - 1) * stride + element` bytes (8 for a position or texture coordinate, 16 for an `SDL_FColor`, `size_indices` for an index) and have a stride of 0 or more; an address is trusted. `tests/RendererTest.php` draws a triangle with corner colours, then by 16-bit index with one colour at stride 0, and checks three refusals; it fails with the call made one vertex short. `tests/Probes/LengthTest.php`: 65,535 vertices read from a 2-byte string are refused with the site on, and fault under libgmalloc with it off. 118 passed and 10 skipped on Homebrew PHP 8.4.27 NTS and ZTS (the skip added is the probe, which needs a probe build); all 8 probes pass on a probe build. Not yet built on Linux.

## 2026-11-18

* **`SDL_SetSurfaceClipRect`, `SDL_GetSurfaceClipRect`** bound 1:1 (SDL_surface.h, in 3.2). Set takes `?SDL_Rect` (null clears the clip to the whole surface); Get fills a passed `SDL_Rect`. A clip rect silently clips a later `SDL_FillSurfaceRect` on that surface. `SurfaceClipRectTest` checks the clipped fill, the null restore, and the Get values. 118 passed, 9 skipped on NTS and ZTS.

## 2026-11-15

* **Linux**: built and installed on the Pi 5 (Debian trixie, PHP 8.4 ZTS, distro SDL 3.2.10, Mesa V3DV) and on an x86_64 Ubuntu 24.04 box (PHP 8.4 NTS, SDL 3.4.15 in /usr/local, NVIDIA under Vulkan). `GpuComputeTest`'s two dispatches now carry a SPIR-V kernel beside the MSL one (base64 in the test, its GLSL in a comment) and run on Vulkan too: 7 passed, 1 skipped (a bad MSL kernel; a missing SPIR-V entry point is undefined in Vulkan) on both, under `SDL_VIDEODRIVER=offscreen`. The GPU files (Compute, Resource, Types, Gate) pass on the Pi. Over ssh the Pi's SDL found no video device with `WAYLAND_DISPLAY=wayland-0` set, so the display, window and event tests did not run there.

* **`SDL_BeginGPUComputePass`, `SDL_PushGPUComputeUniformData`** bound 1:1 (SDL_gpu.h, in 3.2), after `typemap` entries for the two binding lists and the `sdl3-compute-uniform-length` site. `GpuComputeTest` dispatches two MSL kernels: one writes a storage buffer from a pushed uniform, one writes a storage texture; both read back exact. The probe for the new site passes on a probe build (SIGSEGV under libgmalloc without the refusal). 255 / 1233. Measured: SDL's Metal backend numbers a compute kernel's `[[buffer]]` slots uniform buffers first, then read-write storage buffers.

* **SDL_GPU compute, storage binds and GPU-to-GPU copies** bound 1:1 (SDL_gpu.h, in 3.2): handles `SDL_GPUComputePipeline`, `SDL_GPUComputePass`; structs `SDL_GPUComputePipelineCreateInfo`, `SDL_GPUStorageBufferReadWriteBinding`, `SDL_GPUStorageTextureReadWriteBinding`, `SDL_GPUTextureLocation`, `SDL_GPUBufferLocation`; 16 functions, listed in [bindings](api/bindings.md). `GpuComputeTest` covers them. 253 / 1233. Suite 112 passed, 8 skipped on Homebrew PHP 8.4 NTS and ZTS. Two wait on `bindings.json`: `SDL_BeginGPUComputePass` on `typemap` entries for `SDL_GPUStorageTextureReadWriteBinding*` and `SDL_GPUStorageBufferReadWriteBinding*`, and `SDL_PushGPUComputeUniformData` on a `sites` entry of its own for its length check (one id marks one site).
* **Measured**: `SDL_GPUSupportsShaderFormats` answers false for every format until video is initialised. With video up it is true for MSL and METALLIB on `metal`, SPIR-V on `vulkan`, and any of them with no name. `SDL_CreateGPUComputePipeline` with a bad kernel or a missing entry point returns NULL and logs the Metal compiler's message; `SDL_GetError()` stays empty.

## 2026-11-14

* **Software renderer and surface mods** bound 1:1 (SDL_surface.h and SDL_render.h, in 3.2): `SDL_CreateSurface`, `SDL_ConvertSurface`, `SDL_Set/GetSurfaceAlphaMod`, `SDL_Set/GetSurfaceColorMod`; handles `SDL_Renderer`, `SDL_Texture`; structs `SDL_FPoint`, `SDL_Vertex`; `SDL_CreateSoftwareRenderer`, `SDL_DestroyRenderer`, `SDL_CreateTextureFromSurface`, `SDL_DestroyTexture`, `SDL_SetTextureBlendMode`, `SDL_SetTextureScaleMode`, `SDL_SetTextureAlphaMod`, `SDL_SetTextureColorMod`, `SDL_SetRenderClipRect`, `SDL_RenderGeometry`, `SDL_FlushRenderer`. `RendererTest` covers them. 237 / 1233. Suite 107 passed, 8 skipped on Homebrew PHP 8.4 NTS and ZTS; the probe for `SDL_RenderGeometry`'s vertex count passes on a probe build (SIGSEGV under libgmalloc without the refusal).
* **Measured**: a software renderer needs no `SDL_Init()`. Drawn into a surface it rasterises a rotated textured quad with no video up. Over a transparent surface `SDL_BLENDMODE_BLEND` leaves the colour scaled by alpha (a quad at alpha 0.5 reads `80000080` for red), as the blend sums `src * a + dst * (1 - a)` without dividing by the result alpha. The software renderer takes colour and alpha from the vertices: a texture's own `SDL_SetTextureAlphaMod` and `SDL_SetTextureColorMod` succeed and change nothing in `SDL_RenderGeometry`. With no indices, `SDL_RenderGeometry` refuses a vertex count that is not a multiple of 3 ("Parameter 'num_vertices' is invalid").
* **Lifetime**: `SDL_DestroyRenderer` destroys the renderer's textures, so the renderer's handle keeps its textures and releases them with it; `SDL_DestroyTexture` drops its texture from that list. A surface a software renderer draws into must outlive the renderer. [handles](architecture/handles.md)

## 2026-11-13

* **`SDL_SetSurfaceBlendMode`, `SDL_GetSurfaceBlendMode`** bound 1:1 (SDL_surface.h, in 3.2), with the `SDL_BLENDMODE_*` constants and six more pixel formats: `ARGB32`, `ABGR32`, `RGB24`, `BGR24`, `RGB565`, `BGR565`. With `SDL_BLENDMODE_NONE` on the source, `SDL_BlitSurface` copies translucent pixels unchanged. `SurfaceBytesTest` checks NONE against BLEND, and fills and copies in the 24- and 16-bit formats. 220 / 1233.

## 2026-11-11

* **Public API, 0.11.2**: `php_sdl3_api.h` (includes `src/runtime.h`) is installed with `php_sdl3.h` into `$(php-config --include-dir)/ext/sdl3/` by both installers and by `PHP_INSTALL_HEADERS`. An extension that requires sdl3 compiles against it and boxes its handles in sdl3's registry. `sdl3_add_audio_quit_hooks(before, after)`: `SDL_QuitSubSystem` and `SDL_Quit` run the before hooks while audio is up and the after hooks once audio is down, since SDL destroys every audio stream then. `ApiHeaderTest`; suite 90 passed, 7 skipped on Homebrew PHP 8.4 NTS and ZTS. [handles](architecture/handles.md)
* **`SDL_INIT_AUDIO`, `SDL_WasInit`** bound 1:1 (SDL_init.h, in 3.2). `InitTest` brings audio up and down on the dummy output. 217 / 1233. Suite 91 passed, 7 skipped on NTS and ZTS.
* **`SDL_IOFromFile`** bound 1:1 (SDL_iostream.h, in 3.2): a path and an fopen mode; `null` and `SDL_GetError()` when SDL cannot open it. `SurfaceBytesTest` reads a file back through it. 218 / 1233. Suite 92 passed, 7 skipped on NTS and ZTS.
* **Debian installer**: `-isystem /usr/include`, not `-I`. GCC drops `-I` for a system directory, so a `/usr/local` SDL build (3.4.9 on the Pi) shadowed the distro 3.2.10 headers the library came from.

## 2026-11-06

* **`SDL_GetModState`** bound 1:1 (SDL_keyboard.h:186, in 3.2): returns the `SDL_Keymod` bits held now as an int, the `SDL_KMOD_*` constants name them. `KeyboardTest` has a behaviour test; NTS and ZTS built and installed. 216 / 1233.

* **1:1 under ext-guard** (audit 0). A build with every check off showed which calls crash. Kept, each behind `SDL3_PROBE_OFF` with a `tests/Probes` test: surface pixels shorter than pitch × height, uniform data past its string, `SDL_WriteIO` size past its string, a list's count past the list, a released `SDL_Surface`'s field getters. Dropped: "has been destroyed" for SDL calls (a released handle is NULL; SDL answers "Invalid window", "Invalid GPU device" and the like), null-address and negative-size checks, `fromPointer(0)` (null). API: the five list functions take their C count; `SDL_ReadIO(ctx, ptr, size): int`; `SDL_Vulkan_GetInstanceExtensions(?int &$count)`; `SDL_SetWindowHitTest(window, callback)`. `--enable-sdl3-probes` builds the switch. Mac, SDL 3.4.4: probe build 5 probes pass; release NTS and ZTS 49 passed, 6 skipped across the files that open no visible window. Window tests and the Pi not run yet.

## 2026-10-28

* **Version**: 0.11.0 in `PHP_SDL3_VERSION` (`php_sdl3.h`), `AGENTS.md`, README and the index; `branch-alias` `dev-main` is `0.11.x-dev`. Promoted with the Venusian 0.11 ecosystem. No API or behaviour change. Built and loaded on Homebrew PHP 8.4 NTS and ZTS (81 passed, 2 skipped each), the Pi on 8.4 ZTS (78 passed, 5 skipped) and an x86_64 8.4 NTS box (77 passed, 5 skipped; `HooksTest`'s GL context fails where that box's X session has no GL).
* **Coverage**: `scripts/support.php` writes `SUPPORT.md` and the README's API badge: every `extern SDL_DECLSPEC … SDLCALL` function of the public headers at the release-3.2.0 tag (the floor), all of SDL, bound when a stub declares the function of the same name; `SDL_test*.h` and `SDL_oldnames.h` are not read. Headers download once into `scripts/.support-cache/` (gitignored); `--check` exits 1 when the list or badge is stale. 215 / 1233 (17.4%).

## 2026-10-09


## 2026-10-08

Bound pad identity and player lights for HumanInput slice 18b: `SDL_GetGamepadSerial`, `SDL_GetJoystickSerial`, `SDL_GetGamepadPath`, `SDL_GetJoystickPath`, `SDL_Get/SetGamepadPlayerIndex`, `SDL_Get/SetJoystickPlayerIndex`. A virtual device has neither serial nor path. Measured: on the Pi without /dev/hidraw access SDL reads a DualSense through evdev with no serial; its path is the /dev/input/event node. Suite: Mac NTS and ZTS 81 passed, 2 skipped; Pi 78 passed, 5 skipped (after the path bindings too).

Bound input for HumanInput's sdl3 engine: keyboard, text and mouse events both ways with `SDL_PushEvent`, event switches, `SDL_QuitSubSystem`, keyboard focus and text input, scancodes, gamepads, joysticks and virtual joysticks with counted opens. Measured: SDL keeps a pushed text event's pointer, so the binding keeps the bytes; every `SDL_UpdateGamepads()` queues a `JOYSTICK_UPDATE_COMPLETE` even with gamepad and joystick events off, and only `SDL_SetEventEnabled` over 0x600–0x6FF stops them. Suite: Mac NTS and ZTS 78 passed, 2 skipped; Pi 75 passed, 5 skipped. Review fixes: a gamepad-only quit releases `SDL_Gamepad` handles, and a poll into an unset part throws instead of crashing (80 passed on the Mac).

GPU swapchain pacing: wait for a swapchain, wait-and-acquire, frames in flight, composition support. Suite: Homebrew PHP 8.4 NTS and ZTS 60 passed, 2 skipped; Pi 57 passed, 5 skipped under Wayland and X11.

Bound what a staged window needs from SDL 3.2, input excluded: window position, size limits, aspect ratio, safe area, border sizes, maximize/minimize/restore/sync, border/resize/stacking/focus toggles, opacity, icon, flash, PHP hit tests, screen saver, the simple message box; displays, display modes, orientation, content scale, display lookup, borderless and exclusive fullscreen; HDR and native-handle properties with string/float/boolean property access; window surface rects, surface lifetime and surface vsync; the GL swap interval getter and the GPU present-mode query; `SDL_DisplayEvent` and the remaining window and display event types; `SDL_ClearError`, `SDL_EGL_GetCurrentDisplay`. Every new symbol is in the distro SDL 3.2.10 headers. The suite is 59 passed, 2 skipped, 1097 assertions on Homebrew PHP 8.4 NTS and ZTS, and 56 passed, 5 skipped on the Pi under both Wayland and X11 (runtime SDL 3.2.10). Hit-test clicks and dialog dismissal are driven through AppKit on the Mac only.

## 2026-10-04

Created the bundle for 0.10.0. The extension binds SDL 3.2: core and events, windows and properties, surfaces and memory streams, the GL, Metal and Vulkan hooks, and SDL_GPU through blit. The suite is 28 passed, 1 skipped, 622 assertions on Homebrew PHP 8.4 NTS and ZTS, and 28 passed, 1 skipped, 618 assertions on the Pi (distro SDL 3.2.10, Vulkan). The skipped test is Vulkan instance extensions on the Mac and the Metal view on the Pi. The gate's stencil-then-cover triangle, resolved from 4 samples and blitted, reads back the same on Metal and on V3DV, with the hypotenuse neither solid red nor solid clear.
