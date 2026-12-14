<?php

use yii\bootstrap5\Html;

?>
<div class="float-btns">
    <?= Html::a(
        '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>'
        . Html::tag('span', Yii::t('app', 'Sponsors Proposal Title')),
        ['/sponsors/proposal'],
        [
            'title' => Yii::t('app', 'Sponsors Proposal Title'),
            'aria-label' => Yii::t('app', 'Sponsors Proposal Title'),
        ]
    ) ?>
    <?= Html::a(
        '<svg viewBox="0 0 24 24" aria-hidden="true"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/></svg>'
        . Html::tag('span', Yii::t('app', 'Calendar Title')),
        ['/calendar'],
        [
            'title' => Yii::t('app', 'Calendar Title'),
            'aria-label' => Yii::t('app', 'Calendar Title'),
        ]
    ) ?>
</div>
