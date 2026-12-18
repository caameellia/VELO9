<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\RentalStatus */

$this->title = 'Create Rental Status';
$this->params['breadcrumbs'][] = ['label' => 'Rental Statuses', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rental-status-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
