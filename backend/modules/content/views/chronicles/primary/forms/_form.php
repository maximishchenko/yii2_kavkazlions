<?php

use backend\widgets\BaseActiveForm;
use backend\widgets\CollapsedAccordionWidget;

/** @var yii\web\View $this */
/** @var backend\modules\content\models\Chronicles $model */
/** @var backend\widgets\BaseActiveForm $form */
?>

<div class="chronicles-form">

    <?php $form = BaseActiveForm::begin([
        'id' => 'chronicles-form',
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
            'content' => $this->render('_form_image', [
                'form' => $form,
                'model' => $model,
            ]),
            'title' => Yii::t('app', 'Image block'),
            'accordionId' => 'backendAccordionImage',
            'headerId' => 'headerImage',
            'collapseId' => 'collapseImage',
    ]) ?>
    <?= CollapsedAccordionWidget::widget([
            'content' => $this->render('_form_media', [
                'form' => $form,
                'model' => $model,
            ]),
            'title' => Yii::t('app', 'Media block'),
            'accordionId' => 'backendAccordionMedia',
            'headerId' => 'headerMedia',
            'collapseId' => 'collapseMedia',
    ]) ?>

    <?php BaseActiveForm::end(); ?>

</div>

<?= $this->render('//layouts/forms/_buttons', ['formId' => 'chronicles-form']); ?>