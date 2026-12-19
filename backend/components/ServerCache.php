<?php

declare(strict_types=1);

namespace backend\components;

use Throwable;
use Yii;
use yii\base\Component;
use yii\caching\CacheInterface;
use yii\caching\Dependency;
use yii\di\Instance;

final class ServerCache extends Component
{
    public array $caches = ['cache', 'frontendCache', 'frontendFragmentCache'];

    public function clear(): bool
    {
        $success = true;
        foreach ($this->caches as $id) {
            try {
                $cache = Instance::ensure($id, CacheInterface::class);
                if (!$cache->flush()) {
                    $success = false;
                    Yii::error('Could not flush cache component: ' . $id, __METHOD__);
                }
            } catch (Throwable $exception) {
                $success = false;
                Yii::error($exception, __METHOD__);
            }
        }
        Dependency::resetReusableData();
        return $success;
    }
}
