<?php

/** @var \yii\web\View $this */
/** @var string $content */

use frontend\models\Contacts;
use frontend\modules\seo\components\SeoProperties\PagePropertyManager;
use frontend\modules\seo\components\SeoScripts\SeoScriptsManager;
use frontend\themes\v1\assets\AppAsset;
use yii\bootstrap5\Html;

// die(print_r($_SERVER));

(new PagePropertyManager($this))->register();
(new SeoScriptsManager($this))->register();


AppAsset::register($this);
$contacts = Contacts::find()->all();
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <script>document.documentElement.classList.add('js');</script>
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->registerLinkTag(['rel' => 'icon', 'type' => 'image/png', 'sizes' => '32x32', 'href' => '/favicon-32x32.png']) ?>
    <?php $this->registerLinkTag(['rel' => 'apple-touch-icon', 'href' => '/apple-touch-icon.png']) ?>
    <?php $this->head() ?>
</head>
<body class="<?= Yii::$app->request->getPathInfo() === '' ? 'home' : '' ?>">
<?php $this->beginBody() ?>

<?= $this->render('includes/_loading') ?>

<?= $this->render('includes/_header', ['contacts' => $contacts]) ?>

<main id="content">
    <div class="container">
        <?= $this->render('includes/_breadcrumbs') ?>
        <?= $content ?>
    </div>
</main>

<?= $this->render('includes/_footer', ['contacts' => $contacts]) ?>

<?= $this->render('includes/_floating-buttons') ?>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage();
