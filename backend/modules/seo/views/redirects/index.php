<?php

use backend\widgets\BaseCrudActionColumn;
use backend\widgets\LinkColumn;
use backend\widgets\ListButtonsWidget;
use backend\widgets\SetColumn;
use common\models\Status;
use common\modules\seo\enums\RedirectCodes;
use yii\bootstrap5\LinkPager;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var backend\modules\seo\models\search\RedirectsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Redirects');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Seo Module'), 'url' => ['/seo']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="redirects-index">

    <p class="text-right">
        <?= ListButtonsWidget::widget() ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pager' => [
            'class' => LinkPager::class
        ],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'id',
                'contentOptions' => ['style' => 'width:100px;'],
            ],
            [
                'class' => LinkColumn::class,
                'attribute' => 'source_url',
                'format' => 'raw',
                'contentOptions' => ['class' => 'text-wrap'],
                'headerOptions' => array(
                    'class' => 'sort-numerical',
                ),
            ],
            'destination_url',
            [
                'class' => SetColumn::class,
                'filter' => RedirectCodes::getRedirectCodesArray(),
                'attribute' => 'redirect_code',
                'name' => function($data) {
                    return ArrayHelper::getValue(RedirectCodes::getRedirectCodesArray(), $data->redirect_code);
                },
                'contentOptions' => ['style' => 'width:100px;'],
                'cssCLasses' => RedirectCodes::getRedirectCodeCssClasses(),
            ],
            [
                'class' => SetColumn::class,
                'filter' => Status::getStatusesArray(),
                'attribute' => 'status',
                'name' => function($data) {
                    return ArrayHelper::getValue(Status::getStatusesArray(), $data->status);
                },
                'contentOptions' => ['style' => 'width:100px;'],
                'cssCLasses' => Status::getValuesCssClasses(),
            ],
            [
                'class' => BaseCrudActionColumn::class,
            ],
        ],
    ]); ?>


</div>
