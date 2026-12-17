<?php

declare(strict_types=1);

namespace frontend\controllers;

use frontend\controllers\BaseController;
use frontend\models\Advantages;
use frontend\models\ChroniclesCategory;
use frontend\models\Contacts;
use frontend\models\Events;
use frontend\models\Slider;
use yii\web\ErrorAction;

final class SiteController extends BaseController
{
    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
        ];
    }

    public function actionIndex(): string
    {
        $advantages = Advantages::find()
            ->orderBy(['sort' => SORT_ASC])
            ->all();

        $categories = ChroniclesCategory::find()
            ->orderBy(['sort' => SORT_ASC])
            ->with([
                'chronicles' => function (\frontend\models\query\ChroniclesQuery $query) {
                    $query->andWhere(['not', ['published_at' => null]])
                        ->orderBy(['published_at' => SORT_DESC]);
                },
            ])
            ->all();

        $contacts = Contacts::find()->all();

        $sliders = Slider::find()
            ->active()
            ->orderBy(['sort' => SORT_ASC])
            ->all();

        return $this->render('index', [
            'advantages' => $advantages,
            'categories' => $categories,
            'contacts' => $contacts,
            'events' => Events::find()->orderBy(['date_start' => SORT_DESC])->all(),
            'sliders' => $sliders,
        ]);
    }
}
