<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Rental $model */
/** @var yii\widgets\ActiveForm $form */
/** @var array $bikes */
/** @var array $statuses */
/** @var array $users */

?>

<div class="rental-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php if (Yii::$app->user->identity->isAdmin()): ?>
    <?= $form->field($model, 'user_id')->dropDownList(
        $users,
        ['prompt' => 'Выберите пользователя']
    )->label('Пользователь') ?>
    <?php endif; ?>

    <?= $form->field($model, 'bike_id')->dropDownList(
        $bikes,
        ['prompt' => 'Выберите велосипед']
    )->label('Электровелосипед') ?>

    <?= $form->field($model, 'status_id')->dropDownList(
        $statuses,
        ['prompt' => 'Выберите статус']
    )->label('Статус аренды') ?>

    <?= $form->field($model, 'start_time')->input('datetime-local', [
        'step' => 1,
        'value' => str_replace(' ', 'T', (string) $model->start_time),
    ])->label('Начало аренды') ?>

    <?= $form->field($model, 'end_time')->input('datetime-local', [
        'step' => 1,
        'value' => str_replace(' ', 'T', (string) $model->end_time),
    ])->label('Окончание аренды') ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
