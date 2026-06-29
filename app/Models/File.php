<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class File extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'file_access_rule_id',
        'user_id',
        'file_group_id',
        'name',
        'path',
        'original_file_name',
        'thumbnail_url',
        'preview_content',
    ];

    public function fileGroup(): BelongsTo
    {
        return $this->belongsTo(FileGroup::class);
    }

    public function fileAccessRule(): BelongsTo
    {
        return $this->belongsTo(FileAccessRule::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function casts(): array
    {
        return [
            'preview_content' => 'array'
        ];
    }
}
