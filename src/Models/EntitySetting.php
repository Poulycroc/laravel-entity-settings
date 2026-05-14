<?php

namespace Poulycroc\EntitySettings\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class EntitySetting extends Model
{
    protected $table = 'entity_settings';

    protected $fillable = [
        'settings',
    ];

    protected function casts(): array
    {
        return [
            'settings' => 'array',
        ];
    }

    public function settingable(): MorphTo
    {
        return $this->morphTo();
    }
}
