<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Залишити відгук до публікації';
$this->params['breadcrumbs'][] = ['label' => $post->title, 'url' => ['site/post', 'id' => $post->id]];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="row">
    <div class="col-lg-7 mx-auto">
        <div class="card card-sport p-4">
            <h2 class="fw-bold mb-2">⭐ Оцінювання та відгук до статті</h2>
            <p class="text-muted mb-4">Публікація: <strong>«<?= Html::encode($post->title) ?>»</strong></p>

            <?php $form = ActiveForm::begin(['id' => 'comment-form']); ?>

            <?= Html::activeHiddenInput($model, 'post_id') ?>
            <?= Html::activeHiddenInput($model, 'parent_id') ?>

            <?= $form->field($model, 'author_name')->textInput([
                'placeholder' => 'Введіть ваше ім’я (від 2 до 50 символів)',
                'maxlength' => 50,
            ]) ?>

            <?= $form->field($model, 'rating')->radioList([
                1 => '★☆☆☆☆ (1)',
                2 => '★★☆☆☆ (2)',
                3 => '★★★☆☆ (3)',
                4 => '★★★★☆ (4)',
                5 => '★★★★★ (5)',
            ], [
                'class' => 'star-rating-group d-flex flex-wrap gap-2 mt-1',
            ]) ?>

            <?= $form->field($model, 'comment_text')->textarea([
                'rows' => 5,
                'placeholder' => 'Напишіть ваш відгук про спортивну статтю (від 10 до 1000 символів)...',
            ]) ?>

            <div class="d-flex justify-content-between mt-4">
                <?= Html::a('← Повернутися до статті', ['site/post', 'id' => $post->id], ['class' => 'btn btn-outline-secondary']) ?>
                <?= Html::submitButton('Надіслати відгук', ['class' => 'btn btn-sport px-4']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
