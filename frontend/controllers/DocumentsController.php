<?php

declare(strict_types=1);

namespace frontend\controllers;

use frontend\controllers\BaseController;
use frontend\models\DocumentsCategory;
use frontend\models\Documents;
use frontend\models\MaterialsImages;
use frontend\widgets\MaterialsBlock;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

final class DocumentsController extends BaseController
{
    public function actionIndex(): string
    {
        return $this->render('index', [
            'loadFragmentData' => function (): array {
                $dataProvider = new ActiveDataProvider([
                    'query' => DocumentsCategory::find()->andWhere(['parent_id' => 0])->orderBy(['sort' => SORT_ASC, 'id' => SORT_ASC]),
                    'pagination' => false,
                ]);
                return array_merge([
                    'dataProvider' => $dataProvider,
                ], $this->getParallaxData());
            },
        ]);
    }

    public function actionCategory(string $slug): string
    {
        $category = DocumentsCategory::find()->andWhere(['slug' => $slug])->one();
        if ($category === null) {
            throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
        }

        return $this->render('category', [
            'category' => $category,
            'loadFragmentData' => function () use ($category): array {
                $categories = new ActiveDataProvider([
                    'query' => DocumentsCategory::find()->andWhere(['parent_id' => $category->id])->orderBy(['sort' => SORT_ASC, 'id' => SORT_ASC]),
                    'pagination' => false,
                ]);
                $documents = new ActiveDataProvider([
                    'query' => Documents::find()->andWhere(['category_id' => $category->id])->orderBy(['sort' => SORT_ASC, 'id' => SORT_ASC]),
                    'pagination' => false,
                ]);
                $rootCategories = $this->findRootCategories();
                return array_merge(compact('categories', 'documents', 'rootCategories'), $this->getParallaxData());
            },
        ]);
    }

    public function actionView(string $slug): string
    {
        $document = Documents::find()->andWhere(['slug' => $slug])->one();
        if ($document === null) {
            throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
        }

        $category = DocumentsCategory::find()->andWhere(['id' => $document->category_id])->one();
        return $this->render('view', [
            'document' => $document,
            'category' => $category,
            'loadFragmentData' => fn (): array => array_merge([
                'rootCategories' => $this->findRootCategories(),
            ], $this->getParallaxData()),
        ]);
    }

    private function findRootCategories(): array
    {
        return DocumentsCategory::find()
            ->andWhere(['parent_id' => 0])
            ->orderBy(['sort' => SORT_ASC, 'id' => SORT_ASC])
            ->all();
    }

    private function getParallaxData(): array
    {
        $topParallaxTextID = Yii::$app->configManager->getItemValue('documentsTopParallaxTitleID');
        $bottomParallaxTextID = Yii::$app->configManager->getItemValue('documentsBottomParallaxTitleID');
        $topParallaxImageID = Yii::$app->configManager->getItemValue('documentsTopParallaxImageID');
        $bottomParallaxImageID = Yii::$app->configManager->getItemValue('documentsBottomParallaxImageID');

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
