<?php
use frontend\components\ImageHtml as Html;
?>
<?php if(Yii::$app->request->getPathInfo() === ''): ?>
<div class="home-loading" hidden aria-hidden="true">
    <div class="home-loading-indicator">
        <?= Html::img('/images/static/logo.svg', ['class' => 'home-loading-logo', 'width' => 180, 'height' => 180, 'alt' => Yii::$app->name, 'loading' => 'eager', 'fetchpriority' => 'high']) ?>
    </div>
</div>
<?php endif; ?>
