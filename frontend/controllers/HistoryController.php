<?php

declare(strict_types=1);

namespace frontend\controllers;

use frontend\controllers\BaseController;
use frontend\models\MaterialsImages;
use frontend\models\search\HistorySearch;
use frontend\widgets\MaterialsBlock;
use Yii;

final class HistoryController extends BaseController
{

    public function actionIndex(): string
    {
        return $this->render('index', [
            'loadFragmentData' => function (): array {
                $historyTopParallaxTextID = Yii::$app->configManager->getItemValue('historyTopParallaxTitleID');
                $historyBottomParallaxTextID = Yii::$app->configManager->getItemValue('historyBottomParallaxTitleID');
                $historyParallaxImageID = Yii::$app->configManager->getItemValue('historyParallaxImageID');
                $historyTopParallaxText = MaterialsBlock::widget(['id' => $historyTopParallaxTextID]);
                $historyBottomParallaxText = MaterialsBlock::widget(['id' => $historyBottomParallaxTextID]);
                $parallaxImage = is_numeric($historyParallaxImageID) && (int) $historyParallaxImageID > 0
                    ? MaterialsImages::find()->where(['id' => (int) $historyParallaxImageID])->one()
                    : null;

                $searchModel = new HistorySearch();
                $dataProvider = $searchModel->search($this->request->queryParams);
                return [
                    'dataProvider' => $dataProvider,
                    'historyTopParallaxText' => $historyTopParallaxText,
                    'historyBottomParallaxText' => $historyBottomParallaxText,
                    'parallaxImageUrl' => $parallaxImage?->getImageUrl(),
                ];
            },
        ]);
    }
}
