<?php

declare(strict_types=1);

it('binds textures with their samplers to the vertex stage, and checks the list', function (): void {
    $target = gpuTexture(4, 4, SDL_GPU_TEXTUREUSAGE_COLOR_TARGET);
    $texture = gpuTexture(4, 4, SDL_GPU_TEXTUREUSAGE_SAMPLER);
    $sampler = SDL_CreateGPUSampler(gpu(), new SDL_GPUSamplerCreateInfo())
        ?? throw new RuntimeException('SDL_CreateGPUSampler: '.SDL_GetError());
    $binding = new SDL_GPUTextureSamplerBinding();
    $binding->texture = $texture;
    $binding->sampler = $sampler;
    $color = new SDL_GPUColorTargetInfo();
    $color->texture = $target;
    $color->load_op = SDL_GPU_LOADOP_CLEAR;
    $color->store_op = SDL_GPU_STOREOP_STORE;

    $commands = SDL_AcquireGPUCommandBuffer(gpu());
    $pass = SDL_BeginGPURenderPass($commands, [$color], 1, null);
    SDL_BindGPUVertexSamplers($pass, 0, [$binding], 1);

    expect(fn () => SDL_BindGPUVertexSamplers($pass, 0, [$texture], 1))
        ->toThrow(TypeError::class, 'must be a list of SDL_GPUTextureSamplerBinding')
        ->and(fn () => SDL_BindGPUVertexSamplers($pass, 0, [$binding], 2))
        ->toThrow(ValueError::class, 'must be between 0 and the length of argument #3');

    SDL_EndGPURenderPass($pass);
    $fence = SDL_SubmitGPUCommandBufferAndAcquireFence($commands);
    SDL_WaitForGPUFences(gpu(), true, [$fence], 1);
    SDL_ReleaseGPUFence(gpu(), $fence);
    SDL_ReleaseGPUSampler(gpu(), $sampler);
    SDL_ReleaseGPUTexture(gpu(), $texture);
    SDL_ReleaseGPUTexture(gpu(), $target);
});
