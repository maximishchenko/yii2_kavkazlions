<?php

declare(strict_types=1);

namespace frontend\controllers;

use frontend\controllers\BaseController;
use frontend\widgets\MaterialsBlock;
use frontend\models\Contacts;
use frontend\models\MaterialsImages;
use Yii;

final class ContactsController extends BaseController
{
    public function actionIndex(): string
    {
        return $this->render('index', [
            'loadFragmentData' => function (): array {
                $contactsParallaxTitleID = Yii::$app->configManager->getItemValue('contactsParallaxTitleID');
                $contactsParallaxSubTitleID =Yii::$app->configManager->getItemValue('contactsParallaxSubTitleID');
                $contactsParallaxImageID = Yii::$app->configManager->getItemValue('contactsParallaxImageID');
                $contactsBottomParallaxTitleID = Yii::$app->configManager->getItemValue('contactsBottomParallaxTitleID');
                $contactsBottomParallaxSubTitleID =Yii::$app->configManager->getItemValue('contactsBottomParallaxSubTitleID');
                $contactsParallaxTitle = MaterialsBlock::widget(['id' => $contactsParallaxTitleID]);
                $contactsParallaxSubTitle = MaterialsBlock::widget(['id' => $contactsParallaxSubTitleID]);
                $contactsBottomParallaxTitle = MaterialsBlock::widget(['id' => $contactsBottomParallaxTitleID]);
                $contactsBottomParallaxSubTitle = MaterialsBlock::widget(['id' => $contactsBottomParallaxSubTitleID]);
                $contactsParallaxImage = is_numeric($contactsParallaxImageID) && (int) $contactsParallaxImageID > 0
                    ? MaterialsImages::find()->where(['id' => (int) $contactsParallaxImageID])->one()
                    : null;
                $contacts = Contacts::find()->all();
                return [
                    'contactsParallaxTitle' => $contactsParallaxTitle,
                    'contactsParallaxSubTitle' => $contactsParallaxSubTitle,
                    'contactsParallaxImageUrl' => $contactsParallaxImage?->getImageUrl(),
                    'contacts' => $contacts,
                    'contactsBottomParallaxTitle' => $contactsBottomParallaxTitle,
                    'contactsBottomParallaxSubTitle' => $contactsBottomParallaxSubTitle,
                ];
            },
        ]);
    }
}
