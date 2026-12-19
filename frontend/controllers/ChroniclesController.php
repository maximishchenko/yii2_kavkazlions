<?php

declare(strict_types=1);

namespace frontend\controllers;

use frontend\controllers\BaseController;
use frontend\models\Chronicles;
use frontend\models\ChroniclesCategory;
use frontend\models\MaterialsImages;
use frontend\models\search\ChroniclesCategorySearch;
use frontend\widgets\MaterialsBlock;
use Yii;
use yii\web\NotFoundHttpException;

final class ChroniclesController extends BaseController
{
    public function actionIndex(): string
    {
        return $this->render('index', [
            'loadFragmentData' => function (): array {
                $searchModel = new ChroniclesCategorySearch();
                $dataProvider = $searchModel->search($this->request->queryParams);
                return array_merge([
                    'dataProvider' => $dataProvider,
                ], $this->getParallaxData());
            },
        ]);
    }

    public function actionView(string $slug): string
    {
        $category = $this->findCategory($slug);

        return $this->render('view', [
            'category' => $category,
            'loadFragmentData' => static fn (): array => ['categories' => ChroniclesCategory::find()->all()],
        ]);
    }

    public function actionYear(string $slug, int $year): string
    {
        $category = $this->findCategory($slug);

        return $this->render('year', [
            'category' => $category,
            'year' => $year,
            'loadFragmentData' => static function () use ($category, $year): array {
                $query = Chronicles::find()
                    ->andWhere(['category_id' => $category->id])
                    ->andWhere('YEAR(FROM_UNIXTIME(published_at)) = :year', ['year' => $year])
                    ->orderBy(['published_at' => SORT_DESC, 'id' => SORT_DESC]);

                return [
                    'categories' => ChroniclesCategory::find()->all(),
                    'dataProvider' => new \yii\data\ActiveDataProvider([
                        'query' => $query,
                        'sort' => false,
                        'pagination' => ['pageSize' => 21],
                    ]),
                ];
            },
        ]);
    }

    public function actionDetail(string $slug, string $chronicleSlug): string
    {
        $category = $this->findCategory($slug);

        $model = Chronicles::find()
            ->andWhere(['category_id' => $category->id, 'slug' => $chronicleSlug])
            ->one();

        if ($model === null) {
            throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
        }

        return $this->render('detail', [
            'category' => $category,
            'model' => $model,
            'loadFragmentData' => static fn (): array => [
                'categories' => ChroniclesCategory::find()->all(),
                'latest' => Chronicles::find()
                    ->andWhere(['!=', 'id', $model->id])
                    ->orderBy(['published_at' => SORT_DESC])
                    ->limit(6)->all(),
            ],
        ]);
    }

    private function findCategory(string $slug): ChroniclesCategory
    {
        $category = ChroniclesCategory::find()
            ->andWhere(['slug' => $slug])
            ->one();

        if ($category === null) {
            throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
        }

        return $category;
    }

    private function getParallaxData(): array
    {
        $topParallaxTextID = Yii::$app->configManager->getItemValue('chroniclesTopParallaxTitleID');
        $bottomParallaxTextID = Yii::$app->configManager->getItemValue('chroniclesBottomParallaxTitleID');
        $topParallaxImageID = Yii::$app->configManager->getItemValue('chroniclesTopParallaxImageID');
        $bottomParallaxImageID = Yii::$app->configManager->getItemValue('chroniclesBottomParallaxImageID');

        $findParallaxImageUrl = static function ($imageID): ?string {
            if (!is_numeric($imageID) || (int) $imageID <= 0) {
                return null;
            }
            return MaterialsImages::find()->where(['id' => (int) $imageID])->one()?->getImageUrl();
        };

        return [
            'topParallaxText' => MaterialsBlock::widget(['id' => $topParallaxTextID]),
            'bottomParallaxText' => MaterialsBlock::widget(['id' => $bottomParallaxTextID]),
            'topParallaxImageUrl' => $findParallaxImageUrl($topParallaxImageID),
            'bottomParallaxImageUrl' => $findParallaxImageUrl($bottomParallaxImageID),
        ];
    }
}
