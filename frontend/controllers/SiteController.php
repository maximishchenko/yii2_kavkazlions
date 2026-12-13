<?php

declare(strict_types=1);

namespace frontend\controllers;

use frontend\controllers\BaseController;
use frontend\models\ChroniclesCategory;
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
        $categories = ChroniclesCategory::find()
            ->orderBy(['sort' => SORT_ASC])
            ->with([
                'chronicles' => function (\frontend\models\query\ChroniclesQuery $query) {
                    $query->andWhere(['not', ['published_at' => null]])
                        ->orderBy(['published_at' => SORT_DESC]);
                },
            ])
            ->all();

        return $this->render('index', [
            'categories' => $categories,
        ]);
    }
}
