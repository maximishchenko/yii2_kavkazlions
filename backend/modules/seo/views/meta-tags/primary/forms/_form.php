<?php

use backend\widgets\BaseActiveForm;
use backend\widgets\CollapsedAccordionWidget;

/** @var yii\web\View $this */
/** @var backend\modules\seo\models\MetaTags $model */
/** @var backend\widgets\BaseActiveForm $form */
?>

<div class="meta-tags-form">

    <?php $form = BaseActiveForm::begin([
        'id' => 'meta-tags-form',
    ]); ?>
    <?= $form->errorSummary($model, ['class' => 'alert alert-danger']); ?>
    
    <?= CollapsedAccordionWidget::widget([
            'content' => $this->render('_form_primary', [
                'form' => $form,
                'model' => $model,
            ]),
            'title' => Yii::t('app', 'Primary block'),
            'accordionId' => 'backendAccordion',
            'headerId' => 'headerPrimary',
            'collapseId' => 'collapsePrimary',
    ]) ?>

    <?= CollapsedAccordionWidget::widget([
            'content' => $this->render('_form_meta', [
                'form' => $form,
                'model' => $model,
            ]),
            'title' => Yii::t('app', 'Meta block'),
            'accordionId' => 'backendAccordion',
            'headerId' => 'headerPrimary',
            'collapseId' => 'collapsePrimary',
    ]) ?>

    <?= CollapsedAccordionWidget::widget([
            'content' => $this->render('_form_og', [
                'form' => $form,
                'model' => $model,
            ]),
            'title' => Yii::t('app', 'OG block'),
            'accordionId' => 'backendAccordion',
            'headerId' => 'headerPrimary',
            'collapseId' => 'collapsePrimary',
    ]) ?>

    <?php BaseActiveForm::end(); ?>

</div>
<?= $this->render('//layouts/forms/_buttons', ['formId' => 'meta-tags-form']); ?>
