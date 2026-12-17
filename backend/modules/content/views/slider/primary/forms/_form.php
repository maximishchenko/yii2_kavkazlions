<?php

use backend\widgets\BaseActiveForm;
use backend\widgets\CollapsedAccordionWidget;

/** @var yii\web\View $this */
/** @var backend\modules\content\models\Slider $model */
/** @var backend\widgets\BaseActiveForm $form */
?>

<div class="slider-form">

    <?php $form = BaseActiveForm::begin([
        'id' => 'slider-form',
        'options' => ['enctype' => 'multipart/form-data']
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
            'content' => $this->render('_form_media', [
                'form' => $form,
                'model' => $model,
            ]),
            'title' => Yii::t('app', 'Media block'),
            'accordionId' => 'backendMediaAccordion',
            'headerId' => 'headerMedia',
            'collapseId' => 'collapseMedia',
    ]) ?>




    <?php BaseActiveForm::end(); ?>

</div>

<?= $this->render('//layouts/forms/_buttons', ['formId' => 'slider-form']); ?>