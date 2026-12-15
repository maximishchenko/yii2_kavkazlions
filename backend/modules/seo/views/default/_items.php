<?php

use yii\helpers\Url;
use hail812\adminlte\widgets\SmallBox;
?>

    <div class="accordion" id="contentAccordion">

        <div class="accordion-item">
            <h2 class="accordion-header" id="contentHeaderPrimary">
                <button class="accordion-button" type="button" data-toggle="collapse" data-target="#contentCollapsePrimary" aria-expanded="true" aria-controls="contentCollapsePrimary">
                    <strong>
                        <h1><?= Yii::t('app', 'SEO_MODULE'); ?></h1>
                    </strong>
                </button>
            </h2>
            <div id="contentCollapsePrimary" class="accordion-collapse collapse show" aria-labelledby="contentHeaderPrimary" data-parent="#contentAccordion">
                <div class="accordion-body">
                    <div class="row">
                        <div class="col-md-12">

                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                    <?= SmallBox::widget([
                                        'title' => Yii::t('app', 'Robots'),
                                        'text' => Yii::t('app', 'Robots Edit'),
                                        'icon' => 'fas fa-pen',
                                        'theme' => 'info',
                                        'linkText' => Yii::t('app', 'GO_LINK'),
                                        'linkUrl' => Url::to(['/seo/robots'])
                                    ]) ?>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                    <?= SmallBox::widget([
                                        'title' => Yii::t('app', 'Scripts'),
                                        'text' => Yii::t('app', 'Scripts Edit'),
                                        'icon' => 'fas fa-pen',
                                        'theme' => 'info',
                                        'linkText' => Yii::t('app', 'GO_LINK'),
                                        'linkUrl' => Url::to(['/seo/scripts'])
                                    ]) ?>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                    <?= SmallBox::widget([
                                        'title' => Yii::t('app', 'Meta Tags'),
                                        'text' => Yii::t('app', 'Meta Tags Edit'),
                                        'icon' => 'fas fa-pen',
                                        'theme' => 'info',
                                        'linkText' => Yii::t('app', 'GO_LINK'),
                                        'linkUrl' => Url::to(['/seo/meta-tags'])
                                    ]) ?>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                    <?= SmallBox::widget([
                                        'title' => Yii::t('app', 'Redirects'),
                                        'text' => Yii::t('app', 'Redirects Edit'),
                                        'icon' => 'fas fa-pen',
                                        'theme' => 'info',
                                        'linkText' => Yii::t('app', 'GO_LINK'),
                                        'linkUrl' => Url::to(['/seo/redirects'])
                                    ]) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
