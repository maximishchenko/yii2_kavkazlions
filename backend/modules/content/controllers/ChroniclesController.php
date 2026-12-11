<?php

declare(strict_types=1);

namespace backend\modules\content\controllers;

use backend\modules\content\models\Chronicles;
use backend\modules\content\models\search\ChroniclesSearch;
use backend\controllers\BaseCrudController;
use backend\modules\content\models\ChroniclesMedia;
use Yii;
use yii\web\NotFoundHttpException;
use yii\web\Response;

final class ChroniclesController extends BaseCrudController
{
    const VERBS_ACTIONS = [
        'save-media-sort' => ['POST'],
        'delete-image' => ['POST'],
        'delete-media' => ['POST'],
    ];

    public function actionIndex(): string
    {
        $searchModel = new ChroniclesSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate(): string | Response
    {
        $model = new Chronicles();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                Yii::$app->session->setFlash('success', Yii::t('app', 'Record added'));
                return $this->redirect(['update', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('primary/create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate(int $id): string | Response
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('info', Yii::t('app', 'Record changed'));
            return $this->refresh();
        }

        return $this->render('primary/update', [
            'model' => $model,
        ]);
    }

    public function actionDelete(int $id): Response
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('warning', Yii::t('app', 'Record deleted'));

        return $this->redirect(['index']);
    }

    protected function getModelClass(): string
    {
        return Chronicles::class;
    }
        
    /**
     * Drag'n'Drop сортировка изображений
     */
    public function actionSaveMediaSort()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $order = Yii::$app->request->post('order');
        foreach($order as $sort => $mediaId) {
            if(isset($mediaId) && !empty($mediaId)) {
                $image = ChroniclesMedia::findOne($mediaId);
                if ($image !== null) {
                    $image->sort = $sort;
                    $image->save();
                }
            }
        }
        return ['success' => true];
    }
    
    /**
     * Удаление единственного изображения
     *
     * @param int $id ID записи в которой удаляется изображение
     * @return Response
     */
    public function actionDeleteImage(int $id): Response
    {
        /** @var Chronicles $model */
        $model = $this->findModel($id);
        $file = $model->getPath(Chronicles::UPLOAD_PATH, $model->image);
        $model->removeSingleFileIfExist($file);
        $model->image = null;
        $model->save();
        Yii::$app->session->setFlash('danger', 'Запись удалена!');
        return $this->redirect(Yii::$app->request->referrer);
    }
    
    public function actionDeleteMedia(int $id): Response
    {
        $model = $this->findChroniclesMediaModel($id);
        $model->delete();
        Yii::$app->session->setFlash('danger', 'Запись удалена!');
        return $this->redirect(Yii::$app->request->referrer);
    }

    protected function findChroniclesMediaModel(int $id): ChroniclesMedia
    {
        if (($model = ChroniclesMedia::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
