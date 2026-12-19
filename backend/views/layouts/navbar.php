<?php

use yii\helpers\Html;
use yii\helpers\Url;

?>
<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">

        <?php if (!Yii::$app->user->isGuest): ?>
        <li class="nav-item">
            <?= Html::beginForm(['/cache/flush'], 'post', ['class' => 'm-0']) ?>
            <?= Html::hiddenInput('returnUrl', Url::current()) ?>
            <?= Html::submitButton(
                '<i class="fas fa-broom" aria-hidden="true"></i> ' . Html::encode(Yii::t('app', 'Clear server cache')),
                ['class' => 'btn btn-link nav-link', 'title' => Yii::t('app', 'Clear query and fragment caches')]
            ) ?>
            <?= Html::endForm() ?>
        </li>
        <?php endif; ?>

        <li class="nav-item">
            <?= Html::a('<i class="fas fa-sign-out-alt"></i>', ['/site/logout'], ['data-method' => 'post', 'class' => 'nav-link']) ?>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
                <i class="fas fa-th-large"></i>
            </a>
        </li>
    </ul>
</nav>
<!-- /.navbar -->
