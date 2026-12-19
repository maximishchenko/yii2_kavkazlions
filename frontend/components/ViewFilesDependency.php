<?php

declare(strict_types=1);

namespace frontend\components;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use FilesystemIterator;
use yii\caching\Dependency;

/** Includes nested partials and detects added/deleted files as well as edits. */
final class ViewFilesDependency extends Dependency
{
    public $paths = [];

    protected function generateDependencyData($cache)
    {
        $files = [];
        foreach ($this->paths as $path) {
            if (!is_dir($path)) {
                $files[$path] = is_file($path) ? hash_file('sha256', $path) : false;
                continue;
            }
            foreach (new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS)
            ) as $file) {
                if ($file->isFile() && $file->getExtension() === 'php') {
                    $files[$file->getPathname()] = hash_file('sha256', $file->getPathname());
                }
            }
        }
        ksort($files);
        return $files;
    }
}
