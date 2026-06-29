<?php

namespace App\Observers;

use App\Models\User;
use Str;

class UserObserver
{
    public function created(User $user): void
    {
        $uiAvatarOptions = [
            'format' => 'webp',
            'background' => 'random',
            'size' => '128',
            'name' => $user->name,
        ];
        $uiAvatarUrl = 'https://ui-avatars.com/api?'.http_build_query($uiAvatarOptions);
        $user->addMediaFromUrl($uiAvatarUrl)
            ->setFileName(Str::uuid()->toString())
            ->toMediaLibrary('icons');
    }

    public function deleted(User $user): void
    {
        // TODO: Delete media files
    }
}
