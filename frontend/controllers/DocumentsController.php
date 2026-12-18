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
        $dataProvider = new ActiveDataProvider([
            'query' => DocumentsCategory::find()->andWhere(['parent_id' => 0])->orderBy(['sort' => SORT_ASC, 'id' => SORT_ASC]),
            'pagination' => false,
        ]);

        return $this->render('index', array_merge([
            'dataProvider' => $dataProvider,
        ], $this->getParallaxData()));
    }

    public function actionCategory(string $slug): string
    {
        $category = DocumentsCategory::find()->andWhere(['slug' => $slug])->one();
        if ($category === null) {
            throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
        }

        $categories = new ActiveDataProvider([
            'query' => DocumentsCategory::find()->andWhere(['parent_id' => $category->id])->orderBy(['sort' => SORT_ASC, 'id' => SORT_ASC]),
            'pagination' => false,
        ]);
        $documents = new ActiveDataProvider([
            'query' => Documents::find()->andWhere(['category_id' => $category->id])->orderBy(['sort' => SORT_ASC, 'id' => SORT_ASC]),
            'pagination' => false,
        ]);
        $rootCategories = DocumentsCategory::find()
            ->andWhere(['parent_id' => 0])
            ->orderBy(['sort' => SORT_ASC, 'id' => SORT_ASC])
            ->all();

        return $this->render('category', array_merge(compact('category', 'categories', 'documents', 'rootCategories'), $this->getParallaxData()));
    }

    public function actionView(string $slug): string
    {
        $document = Documents::find()->andWhere(['slug' => $slug])->with('attachments')->one();
        if ($document === null) {
            throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
        }

        $category = DocumentsCategory::find()->andWhere(['id' => $document->category_id])->one();
        $rootCategories = DocumentsCategory::find()
            ->andWhere(['parent_id' => 0])
            ->orderBy(['sort' => SORT_ASC, 'id' => SORT_ASC])
            ->all();

        return $this->render('view', array_merge(compact('document', 'category', 'rootCategories'), $this->getParallaxData()));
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
