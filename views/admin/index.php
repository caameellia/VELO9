<?php

use yii\helpers\Html;

$this->title = 'Административная панель';
$mainSections = [
    ['Заявки на аренду', 'Просмотр и управление бронированиями', '/rental/index', 'calendar'],
    ['Пользователи', 'Учетные записи и назначение ролей', '/user/index', 'users'],
    ['Электровелосипеды', 'Велопарк, фотографии и доступность', '/bike/index', 'bike'],
];
$directories = [
    ['Типы велосипедов', '/bike-type/index', 'Типы и описания'],
    ['Статусы велосипедов', '/bike-status/index', 'Состояние велопарка'],
    ['Статусы аренды', '/rental-status/index', 'Этапы бронирования'],
    ['Роли', '/role/index', 'Управление ролями'],
];
?>
<section class="admin-index">
    <header class="admin-heading">
        <div>
            <h1><?= Html::encode($this->title) ?></h1>
            <p>Управляйте заявками, велопарком и учетными записями.</p>
        </div>
        <span class="admin-identity"><?= Html::img('@web/images/shield.svg', ['alt' => '']) ?> Администратор</span>
    </header>
    <h2>Управление сервисом</h2>
    <div class="row">
        <?php foreach ($mainSections as $section): ?>
            <div class="col-md-4 mb-4">
                <?= Html::a(
                    Html::img('@web/images/admin-' . $section[3] . '.svg', ['class' => 'admin-icon', 'alt' => '']) .
                    Html::tag('h3', Html::encode($section[0])) .
                    Html::tag('p', Html::encode($section[1])) .
                    Html::tag('span', 'Открыть раздел ' . Html::img('@web/images/arrow.svg', ['alt' => '']), ['class' => 'admin-card-link']),
                    [$section[2]],
                    ['class' => 'admin-card eco-card']
                ) ?>
            </div>
        <?php endforeach; ?>
    </div>
    <h2>Справочники</h2>
    <div class="row">
        <?php foreach ($directories as $section): ?>
            <div class="col-md-6 mb-3">
                <?= Html::a(
                    Html::tag('div', Html::tag('h3', Html::encode($section[0])) . Html::tag('p', Html::encode($section[2]))) .
                    Html::img('@web/images/arrow.svg', ['alt' => '']),
                    [$section[1]],
                    ['class' => 'admin-directory eco-card']
                ) ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>
