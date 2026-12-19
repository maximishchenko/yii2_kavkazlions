<?php

declare(strict_types=1);

namespace frontend\components;

use Yii;
use yii\caching\ChainedDependency;

/** Options for Yii view fragment caching, isolated from the query cache. */
final class FragmentCache
{
    private const PAGE_MODELS = [
        'history/index' => ['History', 'Materials', 'MaterialsImages'],
        'contacts/index' => ['Contacts', 'Materials', 'MaterialsImages'],
        'management/index' => ['ManagementCompany', 'Materials', 'MaterialsImages'],
        'management/view' => ['ManagementCompany', 'ManagementLeader'],
        'management/leader' => ['ManagementCompany', 'ManagementLeader'],
        'documents/index' => ['DocumentsCategory', 'Materials', 'MaterialsImages'],
        'documents/category' => ['DocumentsCategory', 'Documents', 'Materials', 'MaterialsImages'],
        'documents/view' => ['DocumentsCategory', 'Documents', 'DocumentsAttach', 'Materials', 'MaterialsImages'],
        'chronicles/index' => ['ChroniclesCategory', 'Materials', 'MaterialsImages'],
        'chronicles/view' => ['ChroniclesCategory', 'Chronicles'],
        'chronicles/year' => ['ChroniclesCategory', 'Chronicles'],
        'chronicles/detail' => ['ChroniclesCategory', 'Chronicles', 'ChroniclesMedia'],
        'sponsors/index' => ['Partners', 'MaterialsImages'],
        'sponsors/proposal' => ['Materials', 'MaterialsImages'],
        'sponsors/partners-services' => ['PartnerServices', 'PartnerServicesImages', 'Materials', 'MaterialsImages'],
        'sponsors/partners-services-view' => ['PartnerServices', 'PartnerServicesImages', 'Materials', 'MaterialsImages'],
        'calendar/index' => ['Events'],
        'calendar/view' => ['Events'],
    ];

    public static function options(
        string $id,
        string $template,
        array $variations = [],
        array $models = []
    ): array
    {
        $settings = array_replace([
            'enabled' => YII_ENV_PROD,
            'duration' => 300,
            'version' => '1',
            'invalidateOnDataChange' => true,
            'fragments' => [],
        ], Yii::$app->params['fragmentCache'] ?? []);
        $fragment = $settings['fragments'][$id] ?? [];
        $view = Yii::$app->view;
        $file = $view->theme === null ? $template : $view->theme->applyTo($template);

        // Library image names/versions can change without editing the containing text.
        if ($id === 'materials' || $id === 'header' || $id === 'footer'
            || $id === 'home/chronicles' || str_starts_with($id, 'content/')) {
            $models[] = \frontend\models\MaterialsImages::class;
        }

        $dependencies = [
            new ViewFilesDependency(['reusable' => true, 'paths' => [
                dirname($file),
                Yii::getAlias('@frontend/themes/v1/views'),
                Yii::getAlias('@frontend/messages'),
                Yii::getAlias('@frontend/runtime/app_config.php'),
                __FILE__,
                __DIR__ . '/ImageHtml.php',
            ]]),
        ];
        if ($fragment['invalidateOnDataChange'] ?? $settings['invalidateOnDataChange']) {
            foreach (array_unique($models) as $model) {
                $dependencies[] = new ContentDependency(['modelClass' => $model, 'reusable' => true]);
            }
        }

        return [
            'cache' => 'fragmentCache',
            'enabled' => ($fragment['enabled'] ?? $settings['enabled'])
                && Yii::$app->request->isGet && Yii::$app->user->isGuest,
            'duration' => $fragment['duration'] ?? $settings['duration'],
            'variations' => [
                $settings['version'],
                $fragment['version'] ?? '1',
                $settings['fragments']['materials'] ?? [],
                Yii::$app->language,
                Yii::$app->name,
                Yii::$app->request->baseUrl,
                Yii::$app->request->hostInfo,
                $file,
                date('Y-m-d'),
                $variations,
            ],
            'dependency' => new ChainedDependency([
                'dependencies' => $dependencies,
            ]),
        ];
    }

    public static function pageOptions(string $template): array
    {
        $controller = Yii::$app->controller;
        $models = array_map(
            static fn (string $name): string => 'frontend\\models\\' . $name,
            self::PAGE_MODELS[$controller->route] ?? []
        );

        return self::options('content/' . $controller->route, $template, [
            Yii::$app->request->pathInfo,
            self::sortParameters(Yii::$app->request->queryParams),
        ], $models);
    }

    /** For plain HTML producers that do not register assets or view state. */
    public static function remember(
        string $id,
        string $source,
        callable $producer,
        array $variations = [],
        array $models = []
    ): string {
        $options = self::options($id, $source, $variations, $models);
        if (!$options['enabled']) {
            return $producer();
        }

        return Yii::$app->get('fragmentCache')->getOrSet(
            ['frontend-fragment-value', $id, $options['variations']],
            $producer,
            $options['duration'],
            $options['dependency']
        );
    }

    private static function sortParameters(array $parameters): array
    {
        ksort($parameters);
        foreach ($parameters as &$value) {
            if (is_array($value)) {
                $value = self::sortParameters($value);
            }
        }
        return $parameters;
    }
}
