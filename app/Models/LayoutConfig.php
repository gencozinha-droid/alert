<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class LayoutConfig extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'description',
    ];

    /**
     * Obter valor da configuração com cache
     */
    public static function getValue($key, $default = null)
    {
        return Cache::remember("layout_config_{$key}", 3600, function () use ($key, $default) {
            $config = self::where('key', $key)->first();
            return $config ? self::parseValue($config->value, $config->type) : $default;
        });
    }

    /**
     * Definir valor da configuração
     */
    public static function setValue($key, $value, $type = 'text', $group = 'general', $description = null)
    {
        $config = self::updateOrCreate(
            ['key' => $key],
            [
                'value' => is_array($value) ? json_encode($value) : $value,
                'type' => $type,
                'group' => $group,
                'description' => $description,
            ]
        );

        Cache::forget("layout_config_{$key}");
        
        return $config;
    }

    /**
     * Parse do valor baseado no tipo
     */
    private static function parseValue($value, $type)
    {
        switch ($type) {
            case 'json':
                return json_decode($value, true);
            case 'boolean':
                return filter_var($value, FILTER_VALIDATE_BOOLEAN);
            case 'integer':
                return (int) $value;
            default:
                return $value;
        }
    }

    /**
     * Limpar cache de todas as configurações
     */
    public static function clearCache()
    {
        $keys = self::pluck('key');
        foreach ($keys as $key) {
            Cache::forget("layout_config_{$key}");
        }
    }
}
