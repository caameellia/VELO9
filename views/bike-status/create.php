<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\BikeStatus */

$this->title = 'Create Bike Status';
$this->params['breadcrumbs'][] = ['label' => 'Bike Statuses', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="bike-status-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
