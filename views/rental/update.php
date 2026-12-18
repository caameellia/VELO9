<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Rental */

$this->title = 'Редактирование заявки №' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Заявки на аренду', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>
<div class="rental-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'bikes' => $bikes,
        'statuses' => $statuses,
        'users' => $users,
    ]) ?>

</div>
