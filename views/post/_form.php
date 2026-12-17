<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\ArrayHelper;
?>

<?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

<?= $form->field($model, 'category_id')->dropDownList(
    ArrayHelper::map($categories, 'id', 'title'),
    ['prompt' => 'Оберіть вид спорту...']
) ?>

<?= $form->field($model, 'title')->textInput(['maxlength' => 150, 'placeholder' => 'Від 5 до 150 символів']) ?>

<?= $form->field($model, 'date')->input('date') ?>

<?= $form->field($model, 'content')->textarea(['rows' => 8, 'placeholder' => 'Введіть текст статті (мінімум 10 слів)...']) ?>

<?= $form->field($model, 'tagsInput')->textInput(['placeholder' => 'Наприклад: Футбол, Збірна України, Тактика']) ?>

<?= $form->field($model, 'imageFile')->fileInput(['accept' => '.jpg,.jpeg,.png,.webp']) ?>

<div class="form-group mt-4">
    <?= Html::submitButton('Зберегти публікацію', ['class' => 'btn btn-sport px-4']) ?>
    <?= Html::a('Скасувати', ['index'], ['class' => 'btn btn-outline-secondary ms-2']) ?>
</div>

<?php ActiveForm::end(); ?>
