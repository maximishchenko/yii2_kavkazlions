<?php

declare(strict_types=1);

namespace frontend\modules\seo\controllers;

use frontend\controllers\BaseController;
use frontend\models\Chronicles;
use frontend\models\ChroniclesCategory;
use frontend\models\Documents;
use frontend\models\DocumentsCategory;
use frontend\models\Events;
use frontend\models\ManagementCompany;
use frontend\models\ManagementLeader;
use frontend\models\PartnerServices;
use Yii;
use yii\web\Response;
use yii2tech\sitemap\File;

class SitemapController extends BaseController
{
    private const CACHE_DURATION = 3600;

    public function actionSitemap(): Response
    {
        $manager = Yii::$app->urlManager;
        $content = Yii::$app->cache->getOrSet(
            ['sitemap.xml', $manager->hostInfo, $manager->baseUrl],
            fn () => $this->buildSitemap(),
            self::CACHE_DURATION
        );

        $response = Yii::$app->getResponse();
        $response->format = Response::FORMAT_RAW;
        $response->headers->set('Content-Type', 'application/xml; charset=UTF-8');
        $response->content = $content;

        return $response;
    }

    private function buildSitemap(): string
    {
        $file = new File(['fileName' => 'php://memory']);
        $file->writeUrl(['site/index'], ['priority' => '0.9']);

        // /management/index matches the organization slug rule.
        foreach ([
            'management', 'history/index', 'contacts/index', 'documents/index',
            'calendar/index', 'chronicles/index', 'sponsors/index',
            'sponsors/proposal', 'sponsors/partners-services',
        ] as $route) {
            $file->writeUrl([$route]);
        }

        foreach ([
            'calendar/view' => Events::class,
            'documents/category' => DocumentsCategory::class,
            'documents/view' => Documents::class,
            'sponsors/partners-services-view' => PartnerServices::class,
        ] as $route => $model) {
            $slugs = $model::find()->select('slug')->andWhere(['<>', 'slug', ''])->distinct();
            foreach ($slugs->asArray()->each() as $row) {
                $file->writeUrl([$route, 'slug' => $row['slug']]);
            }
        }

        $this->writeManagement($file);
        $this->writeChronicles($file);

        return $file->getContent();
    }

    private function writeManagement(File $file): void
    {
        $companies = ManagementCompany::find()->select(['slug', 'id'])
            ->andWhere(['<>', 'slug', ''])->indexBy('id')->column();
        foreach ($companies as $slug) {
            $file->writeUrl(['management/view', 'slug' => $slug]);
        }

        $leaders = ManagementLeader::find()->active()->select(['management_company_id', 'slug'])
            ->andWhere(['management_company_id' => array_keys($companies)])
            ->andWhere(['<>', 'slug', '']);
        foreach ($leaders->asArray()->each() as $leader) {
            $file->writeUrl([
                'management/leader',
                'companySlug' => $companies[$leader['management_company_id']],
                'slug' => $leader['slug'],
            ]);
        }
    }

    private function writeChronicles(File $file): void
    {
        $categories = ChroniclesCategory::find()->select(['slug', 'id'])
            ->andWhere(['<>', 'slug', ''])->indexBy('id')->column();
        foreach ($categories as $slug) {
            $file->writeUrl(['chronicles/view', 'slug' => $slug]);
        }

        $years = [];
        $chronicles = Chronicles::find()
            ->select(['category_id', 'slug', 'year' => 'YEAR(FROM_UNIXTIME(published_at))'])
            ->andWhere(['category_id' => array_keys($categories)]);
        foreach ($chronicles->asArray()->each() as $row) {
            $slug = $categories[$row['category_id']];
            $year = $row['year'];
            if ($year !== null && !isset($years[$slug][$year])) {
                $file->writeUrl(['chronicles/year', 'slug' => $slug, 'year' => $year]);
                $years[$slug][$year] = true;
            }

            // Four-digit slugs resolve to the year archive.
            if ($row['slug'] !== null && $row['slug'] !== '' && !preg_match('/^\d{4}$/D', $row['slug'])) {
                $file->writeUrl(['chronicles/detail', 'slug' => $slug, 'chronicleSlug' => $row['slug']]);
            }
        }
    }
}
