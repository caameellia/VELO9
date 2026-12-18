<?php
use yii\helpers\Html;
$this->title = 'Электровелосипеды для прогулок';
?>
<section class="hero"><div class="hero-copy"><span class="eyebrow"> ПРИРОДА • ДВИЖЕНИЕ • СВОБОДА </span><h1>За городом начинается свобода.</h1><p>Арендуйте электровелосипед и отправляйтесь по живописным эко-тропам без лишних усилий.</p><?= Html::a('Выбрать велосипед',['/site/catalog'],['class'=>'btn eco-btn pulse-button']) ?><?= Html::a('Смотреть маршруты',['/site/routes'],['class'=>'btn secondary-btn']) ?></div><?= Html::img('@web/images/hero.jpg',['alt'=>'Велосипедист на прогулке у озера','class'=>'hero-image']) ?></section>
<section class="section"><h2>Почему VELO?</h2><div class="row"><?php foreach ([['bolt','Легко ехать','Электромотор помогает на подъёмах.'],['shield','Всё готово','Шлем и инструктаж включены.'],['leaf','Ближе к природе','Тихие прогулки по зелёным маршрутам.']] as $item): ?><div class="col-md-4 mb-3"><article class="eco-card"><?= Html::img('@web/images/'.$item[0].'.svg',['class'=>'feature-icon','alt'=>'']) ?><h3><?= $item[1] ?></h3><p><?= $item[2] ?></p></article></div><?php endforeach; ?></div></section>
<section class="section"><h2>Популярные маршруты</h2><?= $this->render('_routes') ?><?= Html::a('Все маршруты',['/site/routes'],['class'=>'eco-link']) ?></section>
<section class="cta"><h2>Готовы к прогулке?</h2><p>Выберите велосипед и узнайте, как оформить аренду.</p><?= Html::a('Как арендовать',['/site/about'],['class'=>'btn eco-btn']) ?></section>
