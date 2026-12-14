<?php

use yii\bootstrap5\ActiveForm;
use backend\widgets\CollapsedAccordionWidget;

/* @var $model \backend\modules\seo\models\Robots */

$this->title = Yii::t('app', 'ROBOTS TXT');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Seo Module'), 'url' => ['/seo']];
$this->params['breadcrumbs'][] = $this->title;
?>

        <?php $form = ActiveForm::begin([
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

    <?php ActiveForm::end(); ?>

<?= $this->render('//layouts/forms/_buttons', ['formId' => 'robots_txt_form']); ?>