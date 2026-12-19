<?php

declare(strict_types=1);

namespace frontend\controllers;

use frontend\controllers\BaseController;
use frontend\models\MaterialsImages;
use frontend\models\PartnerServices;
use frontend\models\search\PartnerServicesSearch;
use frontend\models\search\PartnersSearch;
use frontend\widgets\MaterialsBlock;
use Yii;
use yii\web\NotFoundHttpException;

final class SponsorsController extends BaseController
{

    public function actionIndex(): string
    {
        return $this->render('index', [
            'loadFragmentData' => function (): array {
                $searchModel = new PartnersSearch();
                $dataProvider = $searchModel->search($this->request->queryParams);
                return [
                    'dataProvider' => $dataProvider,
                    'parallaxImageUrl' => $this->getParallaxImageUrl('sponsorsIndexParallaxImageID'),
                ];
            },
        ]);
    }

    public function actionProposal(): string
    {
        return $this->render('proposal', [
            'loadFragmentData' => function (): array {
                $materialID = Yii::$app->configManager->getItemValue('sponsorsProposalId');
                $materialBottomID = Yii::$app->configManager->getItemValue('sponsorsProposalBottomId');
                $sponsorsProposal = MaterialsBlock::widget(['id' => $materialID]);
                $sponsorsBottomProposal = MaterialsBlock::widget(['id' => $materialBottomID]);

                $searchModel = new PartnersSearch();
                $dataProvider = $searchModel->search($this->request->queryParams);

                return [
                    'sponsorsProposal' => $sponsorsProposal,
                    'sponsorsBottomProposal' => $sponsorsBottomProposal,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'parallaxImageUrl' => $this->getParallaxImageUrl('sponsorsProposalParallaxImageID'),
                ];
            },
        ]);
    }

    public function actionPartnersServices(): string
    {
        return $this->render('partners-services', [
            'loadFragmentData' => function (): array {
                $materialID = Yii::$app->configManager->getItemValue('partnersServicesTopParallaxTitleID');
                $materialBottomID = Yii::$app->configManager->getItemValue('partnersServicesBottomParallaxTitleID');
                $sponsorsServices = MaterialsBlock::widget(['id' => $materialID]);
                $sponsorsBottomServices = MaterialsBlock::widget(['id' => $materialBottomID]);

                $searchModel = new PartnerServicesSearch();
                $dataProvider = $searchModel->search($this->request->queryParams);
                return [
                    'sponsorsServices' => $sponsorsServices,
                    'sponsorsBottomServices' => $sponsorsBottomServices,
                    'dataProvider' => $dataProvider,
                    'parallaxImageUrl' => $this->getParallaxImageUrl('partnersServicesParallaxImageID'),
                ];
            },
        ]);
    }

    public function actionPartnersServicesView(string $slug): string
    {
        $model = $this->findModel($slug);
        return $this->render('partners-services-view', [
            'model' => $model,
            'loadFragmentData' => function (): array {
                return [
                    'sponsorsServices' => MaterialsBlock::widget([
                        'id' => Yii::$app->configManager->getItemValue('partnersServicesTopParallaxTitleID'),
                    ]),
                    'sponsorsBottomServices' => MaterialsBlock::widget([
                        'id' => Yii::$app->configManager->getItemValue('partnersServicesBottomParallaxTitleID'),
                    ]),
                    'parallaxImageUrl' => $this->getParallaxImageUrl('partnersServicesViewParallaxImageID'),
                ];
            },
        ]);
    }

    protected function findModel(string $slug): PartnerServices
    {
        $service = PartnerServices::findOne(['slug' => $slug]);

        if (($model = $service) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    private function getParallaxImageUrl(string $configKey): ?string
    {
        $imageID = Yii::$app->configManager->getItemValue($configKey);

        if (!is_numeric($imageID) || (int) $imageID <= 0) {
            return null;
        }

        return MaterialsImages::find()->where(['id' => (int) $imageID])->one()?->getImageUrl();
    }
}
