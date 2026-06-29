<?php

declare(strict_types=1);

Route::prefix('auth')->middleware('guest:web')->group(static function (): void {
    include_once __DIR__.'/auth.php';
});

Route::prefix('creator')->middleware('auth:web')->group(static function (): void {
    include_once __DIR__.'/creator/creator.php';
});
