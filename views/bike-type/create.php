<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\BikeType */

$this->title = 'Create Bike Type';
$this->params['breadcrumbs'][] = ['label' => 'Bike Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="bike-type-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
