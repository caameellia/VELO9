<?php
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;
$this->title = 'Вход в аккаунт';
?>
<div class="auth-page">
    <div class="auth-card eco-card">
        <h1>С возвращением!</h1>
        <p>Войдите, чтобы управлять своими велопрогулками.</p>
        <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>
        <?= $form->field($model, 'email')->input('email', ['autocomplete' => 'email'])->label('Электронная почта') ?>
        <?= $form->field($model, 'password')->passwordInput(['autocomplete' => 'current-password'])->label('Пароль') ?>
        <?= Html::submitButton('Войти', ['class' => 'btn eco-btn btn-block']) ?>
        <?php ActiveForm::end(); ?>
        <p class="mt-3">Нет аккаунта? <?= Html::a('Зарегистрироваться', ['/user/create']) ?></p>
    </div>
</div>
