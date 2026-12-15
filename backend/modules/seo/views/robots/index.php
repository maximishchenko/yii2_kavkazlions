<?php

use backend\widgets\BaseActiveForm;
use backend\widgets\CollapsedAccordionWidget;

/** @var \backend\modules\seo\models\Robots $model */
/** @var backend\widgets\BaseActiveForm $form */

$this->title = Yii::t('app', 'ROBOTS TXT');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Seo Module'), 'url' => ['/seo']];
$this->params['breadcrumbs'][] = $this->title;
?>

        <?php $form = BaseActiveForm::begin([
            'id' => 'robots_txt_form',
        ]); ?>
        <?php echo $form->errorSummary($model); ?>
        
    <?= CollapsedAccordionWidget::widget([
            'content' => $this->render('_form', [
                'form' => $form,
                'model' => $model,
            ]),
            'title' => "<code>" . Yii::getAlias($model->filename)."</code>.",
            'accordionId' => 'backendAccordion',
            'headerId' => 'headerPrimary',
            'collapseId' => 'collapsePrimary',
    ]) ?>

    <?php BaseActiveForm::end(); ?>

<?= $this->render('//layouts/forms/_buttons', ['formId' => 'robots_txt_form']); ?>