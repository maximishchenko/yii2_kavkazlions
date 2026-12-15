<?php

/** @var backend\widgets\BaseActiveForm $form */
/** @var backend\modules\seo\models\Robots $model */
?>

<div class="col-md-12">
    <?= $form->field($model, 'filecontent', ['template' => '{input} {error}'])
        ->textarea(['rows' => 15, 'id' => 'filecontent']) ?>
</div>