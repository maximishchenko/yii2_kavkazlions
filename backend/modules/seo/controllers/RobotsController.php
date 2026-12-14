<?php

declare(strict_types=1);

namespace backend\modules\seo\controllers;

use backend\modules\seo\models\Robots;
use Yii;
use yii\web\Response;
use backend\controllers\BaseController;

final class RobotsController extends BaseController
{
    public function actionIndex(): string|Response
    {
        $model = new Robots();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $model->RobotsWriteFile();
            Yii::$app->session->setFlash('success', Yii::t('app', 'Record changed'));
            return $this->refresh();
        } else {
            $model->createRobotsFile();
            $model->filecontent = $model->RobotsReadFile();
            return $this->render('index', [
                'model' => $model,
            ]);
        }
    }

}