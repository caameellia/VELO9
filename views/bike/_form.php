<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Bike */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="bike-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'type_id')->dropDownList(
    $types, ['prompt' => 'Выберите тип']
)->label('Тип электровелосипеда') ?>

<?= $form->field($model, 'status_id')->dropDownList(
    $statuses, ['prompt' => 'Выберите статус']
)->label('Статус велосипеда') ?>

    <?= $form->field($model, 'image')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
