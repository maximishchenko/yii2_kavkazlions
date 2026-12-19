<?php

declare(strict_types=1);

namespace frontend\controllers;

use frontend\controllers\BaseController;
use frontend\models\ManagementCompany;
use frontend\models\ManagementLeader;
use frontend\models\MaterialsImages;
use frontend\models\search\ManagementCompanySearch;
use frontend\widgets\MaterialsBlock;
use Yii;
use yii\web\NotFoundHttpException;
use yii\web\Response;

final class ManagementController extends BaseController
{
    public function actionIndex(): string
    {
        return $this->render('index', [
            'loadFragmentData' => function (): array {
                $searchModel = new ManagementCompanySearch();
                $dataProvider = $searchModel->search($this->request->queryParams);
                return array_merge([
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                ], $this->getParallaxData());
            },
        ]);
    }

    public function actionView(string $slug): string | Response
    {
        $model = $this->findModel($slug);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Страница руководителя организации
     *
     * @param string $companySlug slug организации
     * @param string $slug slug руководителя
     */
    public function actionLeader(string $companySlug, string $slug): string | Response
    {
        $company = $this->findModel($companySlug);
        $model = $this->findLeaderModel($company, $slug);

        return $this->render('leader', [
            'company' => $company,
            'model' => $model,
        ]);
    }

    /**
     * Производит поиск активного руководителя по slug организации и slug руководителя
     *
     * @param ManagementCompany $company
     * @param string $slug
     */
    protected function findLeaderModel(ManagementCompany $company, string $slug): ManagementLeader
    {
        $model = ManagementLeader::find()
            ->active()
            ->andWhere(['slug' => $slug, 'management_company_id' => $company->id])
            ->one();

        if ($model !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    /**
     * Производит поиск модели по значению $slug
     *
     * @param string $slug
     */
    protected function findModel(string $slug): ManagementCompany
    {
        $collection = ManagementCompany::findOne(['slug' => $slug]);

        if (($model = $collection) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    private function getParallaxData(): array
    {
        $topParallaxTextID = Yii::$app->configManager->getItemValue('managementTopParallaxTitleID');
        $bottomParallaxTextID = Yii::$app->configManager->getItemValue('managementBottomParallaxTitleID');
        $topParallaxImageID = Yii::$app->configManager->getItemValue('managementTopParallaxImageID');
        $bottomParallaxImageID = Yii::$app->configManager->getItemValue('managementBottomParallaxImageID');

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
