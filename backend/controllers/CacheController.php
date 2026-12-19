<?php

declare(strict_types=1);

namespace backend\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Response;

final class CacheController extends BaseController
{
    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['flush' => ['POST']],
            ],
            'access' => [
                'class' => AccessControl::class,
                'rules' => [['allow' => true, 'roles' => ['@']]],
            ],
        ];
    }

    public function actionFlush(): Response
    {
        $success = Yii::$app->get('serverCache')->clear();
        Yii::$app->session->setFlash($success ? 'success' : 'error', Yii::t('app', $success
            ? 'Server cache cleared.'
            : 'Could not clear all server caches. See application logs.'));

        $returnUrl = Yii::$app->request->post('returnUrl');
        if (is_string($returnUrl)
            && strpos($returnUrl, Yii::$app->request->baseUrl . '/') === 0
            && strpos($returnUrl, '//') !== 0
            && strpos($returnUrl, '\\') === false
            && !preg_match('/[\r\n]/', $returnUrl)) {
            return $this->redirect($returnUrl);
        }
        return $this->redirect(['/site/index']);
    }
}
