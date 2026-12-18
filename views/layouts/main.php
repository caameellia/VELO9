<?php

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap4\Html;
use yii\bootstrap4\Nav;
use yii\bootstrap4\NavBar;
use yii\bootstrap4\Breadcrumbs;

AppAsset::register($this);
$this->beginPage(); ?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1"><?php $this->registerCsrfMetaTags() ?><title><?= Html::encode($this->title) ?> — VELO</title><?php $this->head() ?>
</head>

<body class="d-flex flex-column min-vh-100"><?php $this->beginBody() ?>
    <header>
        <?php
        $identity = Yii::$app->user->identity;
        $items = [
            ['label' => 'Каталог велосипедов', 'url' => ['/site/catalog']],
            ['label' => 'Маршруты и эко-тропы', 'url' => ['/site/routes']],
            ['label' => 'Как арендовать', 'url' => ['/site/about']],
            ['label' => 'Контакты', 'url' => ['/site/contact']],
        ];
        if ($identity) {
            $items[] = ['label' => $identity->isAdmin() ? 'Заявки' : 'Мои заявки', 'url' => ['/rental/index']];
            if ($identity->isAdmin()) {
                $items[] = ['label' => 'Админ-панель', 'url' => ['/admin/index']];
            }
            $items[] = [
                'label' => 'Выход (' . $identity->email . ')',
                'url' => ['/site/logout'],
                'linkOptions' => ['data-method' => 'post', 'class' => 'nav-link velo-account-link'],
            ];
        } else {
            $items[] = ['label' => 'Регистрация', 'url' => ['/user/create']];
            $items[] = ['label' => 'Вход', 'url' => ['/site/login']];
        }

        NavBar::begin([
            'brandLabel' => Html::img('@web/images/logo.svg', ['class' => 'brand-icon', 'alt' => '']) . ' VELO',
            'brandUrl' => Yii::$app->homeUrl,
            'options' => ['class' => 'navbar navbar-expand-xl navbar-light eco-nav'],
        ]);
        echo Nav::widget(['options' => ['class' => 'navbar-nav ml-auto'], 'items' => $items]);
        echo Html::a('Забронировать', ['/site/catalog'], ['class' => 'btn nav-book']);
        NavBar::end();
        ?>
    </header>
    <main class="container flex-grow-1 py-4"><?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs'] ?? []]) ?><?= Alert::widget() ?><?= $content ?></main>
    <footer class="eco-footer mt-auto">
        <div class="container d-flex flex-wrap justify-content-between"><span>© VELO <?= date('Y') ?></span><span>Ближе к природе. Дальше от суеты.</span><?= Html::a('Контакты', ['/site/contact'], ['class' => 'footer-link']) ?></div>
    </footer>
    <?php $this->endBody() ?>
</body>

</html><?php $this->endPage() ?>