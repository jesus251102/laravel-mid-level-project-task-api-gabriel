<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;


class Task extends Model
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['project_id', 'title', 'description', 'status', 'prioriy', 'due_date'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    public function tasks(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }
}
