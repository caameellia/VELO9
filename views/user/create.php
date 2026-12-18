<?php
use yii\helpers\Html;
$this->title = Yii::$app->user->isGuest ? 'Регистрация' : 'Добавление пользователя';
?>
<div class="auth-page">
    <div class="auth-card eco-card">
        <h1><?= Html::encode($this->title) ?></h1>
        <?= $this->render('_form', ['model' => $model, 'roles' => $roles]) ?>
        <?php if (Yii::$app->user->isGuest): ?>
            <p>Уже есть аккаунт? <?= Html::a('Войти', ['/site/login']) ?></p>
        <?php endif; ?>
    </div>
</div>
