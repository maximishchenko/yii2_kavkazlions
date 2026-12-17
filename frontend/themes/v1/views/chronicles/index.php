<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

use yii\widgets\ListView;

$this->title = Yii::t('app', 'Chronicles Title');
$this->params['breadcrumbs'][] = $this->title;
?>
<h1 class="page-title">
    <?= $this->title ?>
</h1>

<?= ListView::widget([
    'dataProvider' => $dataProvider,
    'itemView' => '_item',
    'layout' => "{items}\n{pager}",
    'options' => [
        'tag' => 'div',
        'class' => 'cards chronicles-list',
    ],
    'itemOptions' => [
        'tag' => 'article',
        'class' => 'card',
        'data-animate' => true,
    ],
    'emptyText' => '',
]) ?>
