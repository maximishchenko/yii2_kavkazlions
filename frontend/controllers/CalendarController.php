<?php

declare(strict_types=1);

namespace frontend\controllers;

use frontend\controllers\BaseController;
use frontend\models\Events;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

final class CalendarController extends BaseController
{
    public function actionIndex(): string
    {
        return $this->render('index', [
            'loadFragmentData' => function (): array {
                $dataProvider = new ActiveDataProvider([
                    'query' => Events::find()->orderBy(['date_start' => SORT_DESC]),
                    'pagination' => false,
                    'sort' => false,
                ]);
                return [
                    'dataProvider' => $dataProvider,
                ];
            },
        ]);
    }

    public function actionView(string $slug): string
    {
        $model = $this->findModel($slug);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    protected function findModel(string $slug): Events
    {
        $model = Events::findOne(['slug' => $slug]);

        if ($model !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
