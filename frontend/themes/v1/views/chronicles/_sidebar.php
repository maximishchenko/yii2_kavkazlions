<?php

use yii\helpers\Html;

/** @var frontend\models\ChroniclesCategory[] $categories */
/** @var frontend\models\ChroniclesCategory|null $category */
?>
<aside class="sidebar">
    <div class="box">
        <h3><?= Html::encode(Yii::t('app', 'Chronicles')) ?></h3>
        <ul>
            <?php foreach ($categories as $item): ?>
                <li>
                    <?= Html::a(
                        Html::encode($item->name),
                        ['/chronicles/view', 'slug' => $item->slug],
                        $category !== null && $item->id === $category->id ? ['class' => 'active', 'aria-current' => 'page'] : []
                    ) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</aside>
