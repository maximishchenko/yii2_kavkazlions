<?php

use backend\modules\content\models\Events;
use common\modules\content\models\EventLevels;
use backend\widgets\BaseCrudActionColumn;
use backend\widgets\LinkColumn;
use backend\widgets\ListButtonsWidget;
use backend\widgets\SetColumn;
use common\models\Status;
use kartik\daterange\DateRangePicker;
use yii\bootstrap5\LinkPager;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var backend\modules\content\models\search\EventsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Events');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'CONTENT_MODULE'), 'url' => ['/content']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="events-index">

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
                'attribute' => 'name',
                'contentOptions' => ['class' => 'text-wrap'],
                'headerOptions' => array(
                    'class' => 'sort-numerical',
                ),
            ],
            'location',
            [
                'class' => SetColumn::class,
                'filter' => EventLevels::getLevelsArray(),
                'attribute' => 'level',
                'name' => function($data) {
                    return ArrayHelper::getValue(EventLevels::getLevelsArray(), $data->level);
                },
                'cssCLasses' => EventLevels::getValuesCssClasses(),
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
                'label' => Yii::t('app', 'Event Dates'),
                'value' => function (Events $model) {
                    return $model->getEventPeriodRange();
                },
                'filter' => DateRangePicker::widget([
                    'model' => $searchModel,
                    'attribute' => 'dates_range',
                    'pluginOptions' => [
                        'locale' => ['format' => 'DD.MM.YYYY', 'separator' => ' - '],
                    ],
                    'pluginEvents' => [
                        'cancel.daterangepicker' => 'function(ev, picker) { $(this).val("").trigger("change"); }',
                    ],
                ]),
            ],
            [
                'label' => Yii::t('app', 'Event Age'),
                'value' => function (Events $model) {
                    return $model->getAgeRangeText();
                },
            ],
            [
                'class' => BaseCrudActionColumn::class,
            ],
        ],
    ]); ?>


</div>
