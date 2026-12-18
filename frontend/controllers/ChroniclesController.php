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
        $searchModel = new ChroniclesCategorySearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', array_merge([
            'dataProvider' => $dataProvider,
        ], $this->getParallaxData()));
    }

    public function actionView(string $slug): string
    {
        $category = $this->findCategory($slug);

        $years = Yii::$app->db->createCommand(
            'SELECT DISTINCT YEAR(FROM_UNIXTIME(published_at)) AS year
             FROM {{%chronicles}}
             WHERE category_id = :categoryId AND status = :status AND published_at IS NOT NULL
             ORDER BY year DESC'
        )->bindValues([
            'categoryId' => $category->id,
            'status' => \common\models\Status::STATUS_ACTIVE->value,
        ])->queryColumn();

        $categories = ChroniclesCategory::find()->all();

        return $this->render('view', [
            'category' => $category,
            'categories' => $categories,
            'years' => $years,
        ]);
    }

    public function actionYear(string $slug, int $year): string
    {
        $category = $this->findCategory($slug);

        $query = Chronicles::find()
            ->andWhere(['category_id' => $category->id])
            ->andWhere('YEAR(FROM_UNIXTIME(published_at)) = :year', ['year' => $year])
            ->orderBy(['published_at' => SORT_DESC]);

        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'sort' => false,
            'pagination' => ['pageSize' => 21],
        ]);

        $categories = ChroniclesCategory::find()->all();

        return $this->render('year', [
            'category' => $category,
            'categories' => $categories,
            'year' => $year,
            'dataProvider' => $dataProvider,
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

        $latest = Chronicles::find()
            ->andWhere(['!=', 'id', $model->id])
            ->orderBy(['published_at' => SORT_DESC])
            ->limit(6)
            ->all();

        $categories = ChroniclesCategory::find()->all();

        return $this->render('detail', [
            'category' => $category,
            'categories' => $categories,
            'model' => $model,
            'latest' => $latest,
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
