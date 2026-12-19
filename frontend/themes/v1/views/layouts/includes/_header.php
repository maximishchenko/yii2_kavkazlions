<?php


/** @var \frontend\models\Contacts $contacts */

use yii\helpers\ArrayHelper;
use frontend\components\ImageHtml as Html;
use yii\helpers\Url;
?>
<header class="header">
    <div class="container bar">
        <a class="brand" href="/">
            <?= Html::img('/images/static/logo.svg', ['class' => 'logo', 'width' => 56, 'height' => 56, 'alt' => Yii::$app->name, 'loading' => 'eager']) ?>
            <span class="brand-name">
                <?= Yii::$app->name; ?>
            </span>
        </a>
        <button class="burger" type="button" aria-controls="nav" aria-expanded="false">
            <span class="burger-icon" aria-hidden="true">☰</span> <?= Yii::t('app', 'Menu') ?>
        </button>
        <nav class="nav" id="nav" aria-label="Главное меню">
            <ul>
                <li>
                    <a href="<?= Url::toRoute('/history') ?>">
                        <?= Yii::t('app', 'History') ?>
                    </a>
                </li>
                <li>
                    <a href="<?= Url::toRoute('/chronicles') ?>">
                        <?= Yii::t('app', 'Chronicles') ?>
                    </a>
                </li>
                <li>
                    <a href="<?= Url::toRoute('/calendar') ?>">
                        <?= Yii::t('app', 'Calendar Title') ?>
                    </a>
                </li>
                <li class="has-sub">
                    <a href="javascript::void(0);">
                        <?= Yii::t('app', 'Sponsors') ?>
                    </a>
                    <ul>
                        <li>
                            <a href="<?= Url::toRoute('/sponsors') ?>">
                                <?= Yii::t('app', 'Our Partners') ?>
                            </a>
                        </li>
                        <li>
                            <a href="<?= Url::toRoute('/sponsors/proposal/') ?>">
                                <?= Yii::t('app', 'Proposal for sponsors') ?>
                            </a>
                        </li>
                        <li>
                            <a href="<?= Url::toRoute('/sponsors/partners-services/') ?>">
                                <?= Yii::t('app', 'Partners Services') ?>
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="<?= Url::toRoute('/management') ?>">
                        <?= Yii::t('app', 'Management Title') ?>
                    </a>
                </li>
                <li>
                    <a href="<?= Url::toRoute('/documents') ?>">
                        <?= Yii::t('app', 'Documents') ?>
                    </a>
                </li>
                <li>
                    <a href="<?= Url::toRoute('/contacts') ?>">
                        <?= Yii::t('app', 'Contacts') ?>
                    </a>
                </li>
            </ul>
            <address class="header-contacts">
                <?php foreach (array_unique(ArrayHelper::getColumn($contacts, 'address')) as $address): ?>
                    <?php if (trim((string) $address) !== ''): ?>
                    <span><?= Html::encode(trim($address)) ?></span>
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php foreach (array_unique(ArrayHelper::getColumn($contacts, 'email')) as $email): ?>
                    <?php if (trim((string) $email) !== ''): ?>
                    <a href="mailto:<?= Html::encode(trim($email)) ?>">
                        <?= Html::encode(trim($email)) ?>
                    </a>
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php foreach (array_unique(ArrayHelper::getColumn($contacts, 'phone')) as $phone): ?>
                    <?php if (trim((string) $phone) !== ''): ?>
                    <a href="tel:<?= Html::encode(preg_replace('/[^\d+]/', '', trim($phone))) ?>">
                        <?= Html::encode(trim($phone)) ?>
                    </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </address>
        </nav>
    </div>
</header>
