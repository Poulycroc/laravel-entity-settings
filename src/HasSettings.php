<?php

namespace Poulycroc\EntitySettings;

use Illuminate\Database\Eloquent\Relations\MorphOne;
use Poulycroc\EntitySettings\Models\EntitySetting;

trait HasSettings
{
    public function entitySettings(): MorphOne
    {
        return $this->morphOne(EntitySetting::class, 'settingable');
    }

    public function getSetting(string $key): mixed
    {
        $value = $this->entitySettings()->first()?->settings[$key] ?? null;

        if ($value === null && method_exists($this, 'settingsSchema')) {
            return $this->settingsSchema()[$key]['default'] ?? null;
        }

        return $value;
    }

    public function getSettings(): array
    {
        return $this->entitySettings()->first()?->settings ?? [];
    }

    public function setSetting(string $key, mixed $value): void
    {
        if (method_exists($this, 'settingsSchema')) {
            $schema = $this->settingsSchema();
            if (! array_key_exists($key, $schema)) {
                throw new \InvalidArgumentException(
                    "Unknown setting key [{$key}] for ".static::class
                );
            }
        }

        $record = $this->entitySettings()->first();

        if ($record) {
            $record->update(['settings' => array_merge($record->settings ?? [], [$key => $value])]);
        } else {
            $this->entitySettings()->create(['settings' => [$key => $value]]);
        }
    }
}
