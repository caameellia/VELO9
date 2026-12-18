<?php
use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;
use yii\captcha\Captcha;
$this->title = 'Контакты';
?>
<section class="contact-grid">
<div class="contact-info"><span class="eyebrow">МЫ РЯДОМ</span><h1>Давайте знакомиться.</h1><p class="lead-copy">Поможем выбрать велосипед, подобрать маршрут и спланировать вашу следующую прогулку.</p>
<?php foreach ([['pin','Пункт проката','Санкт-Петербург, Приморский парк Победы'],['phone','Телефон','+7 (900) 000-00-00'],['mail','Электронная почта','hello@velo.example'],['clock','Режим работы','Ежедневно, 09:00–20:00']] as $item): ?>
<div class="contact-item"><?= Html::img('@web/images/'.$item[0].'.svg',['alt'=>'']) ?><div><strong><?= $item[1] ?></strong><p><?= $item[2] ?></p></div></div><?php endforeach; ?>
</div>
<div class="form-panel"><span class="eyebrow">ОБРАТНАЯ СВЯЗЬ</span><h2>Напишите нам</h2><p>Расскажите, чем мы можем помочь.</p>
<?php if (Yii::$app->session->hasFlash('contactFormSubmitted')): ?><div class="alert alert-success">Спасибо! Ваше сообщение сохранено.</div><?php endif; ?>
<?php $form = ActiveForm::begin(['id'=>'contact-form']); ?>
<div class="row"><div class="col-md-6"><?= $form->field($model,'name')->textInput(['placeholder'=>'Ваше имя']) ?></div><div class="col-md-6"><?= $form->field($model,'email')->input('email',['placeholder'=>'name@example.com']) ?></div></div>
<?= $form->field($model,'subject')->textInput(['placeholder'=>'Например, аренда велосипеда','value'=>$model->subject ?: Yii::$app->request->get('subject','')]) ?>
<?= $form->field($model,'body')->textarea(['rows'=>5,'placeholder'=>'Ваш вопрос или пожелания']) ?>
<?= $form->field($model,'verifyCode')->widget(Captcha::className(),['template'=>'<div class="captcha-row">{image}{input}</div>']) ?>
<?= Html::submitButton('Отправить сообщение',['class'=>'btn eco-btn btn-block']) ?>
<?php ActiveForm::end(); ?></div></section>
<section class="contact-bottom"><div><h2>До встречи на тропе!</h2><p>Выберите маршрут заранее и проведите день на свежем воздухе.</p></div><?= Html::a('Посмотреть маршруты',['/site/routes'],['class'=>'btn eco-btn']) ?></section>
