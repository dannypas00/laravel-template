<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FileGroup extends Model
{
    protected $fillable = [
        'user_id',
        'parent_id',
        'name',
        'file_access_rule_id',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(__CLASS__, 'parent_id');
    }

    public function subgroups(): HasMany
    {
        return $this->hasMany(__CLASS__, 'parent_id');
    }

    public function fileAccessRule(): BelongsTo
    {
        return $this->belongsTo(FileAccessRule::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(File::class);
    }

    protected static function boot(): void
    {
        static::creating(function (FileGroup $model): void {
            if ($model->parent_id) {
                // Assign the parent's user when one isn't specified
                if (!$model->user_id) {
                    $model->loadMissing('parent');
                    $model->user_id = $model->parent->user_id;
                }

                // Assign the parent's file access rule when one isn't specified
                if (!$model->file_access_rule_id) {
                    $model->loadMissing('parent');
                    $model->file_access_rule_id = $model->parent->file_access_rule_id;
                }
            }
        });

        parent::boot();
    }
}
