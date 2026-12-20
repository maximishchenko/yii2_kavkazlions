<?php

/** @var \yii\web\View $this */
/** @var string $content */

use frontend\models\Contacts;
use frontend\components\FragmentCache;
use frontend\modules\seo\components\SeoProperties\PagePropertyManager;
use frontend\modules\seo\components\SeoScripts\SeoScriptsManager;
use frontend\themes\v1\assets\AppAsset;
use yii\bootstrap5\Html;

// die(print_r($_SERVER));

(new PagePropertyManager($this))->register();
(new SeoScriptsManager($this))->register();

AppAsset::register($this);
$this->registerLinkTag(['rel' => 'manifest', 'href' => '/manifest.webmanifest']);
$this->registerMetaTag(['name' => 'theme-color', 'content' => '#493331']);
$this->registerMetaTag(['name' => 'apple-mobile-web-app-capable', 'content' => 'yes']);
$this->registerMetaTag(['name' => 'apple-mobile-web-app-title', 'content' => 'Львы Кавказа']);
$this->registerJsFile('/pwa/register.js?v=2', ['defer' => true]);
$this->registerCss('#pwa-install[hidden], #pwa-install-help[hidden] { display: none !important; } .pwa-install { padding: 20px; text-align: center; background: #161616; color: #f2f2f2; } .pwa-install p { max-width: 520px; margin: 12px auto 0; }');
$contacts = null;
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

<?php if ($this->beginCache('header', FragmentCache::options('header', __DIR__ . '/includes/_header.php', [], [Contacts::class]))): ?>
    <?= $this->render('includes/_header', ['contacts' => $contacts ?? ($contacts = Contacts::find()->all())]) ?>
    <?php $this->endCache(); ?>
<?php endif; ?>

<main id="content">
    <div class="container">
        <?= $this->render('includes/_breadcrumbs') ?>
        <?= $content ?>
    </div>
</main>

<?php if ($this->beginCache('footer', FragmentCache::options('footer', __DIR__ . '/includes/_footer.php', [], [Contacts::class, \frontend\models\Materials::class]))): ?>
    <?= $this->render('includes/_footer', ['contacts' => $contacts ?? ($contacts = Contacts::find()->all())]) ?>
    <?php $this->endCache(); ?>
<?php endif; ?>

<?= $this->render('includes/_pwa-install') ?>

<?= $this->render('includes/_floating-buttons') ?>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage();
