<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Вхід до системи';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="row">
    <div class="col-md-5 mx-auto">
        <div class="card card-sport p-4">
            <h2 class="fw-bold mb-3">🔐 Авторизація</h2>

            <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

            <?= $form->field($model, 'username')->textInput(['autofocus' => true]) ?>
            <?= $form->field($model, 'password')->passwordInput() ?>
            <?= $form->field($model, 'rememberMe')->checkbox() ?>

            <div class="d-grid mt-3">
                <?= Html::submitButton('Увійти', ['class' => 'btn btn-sport btn-lg', 'name' => 'login-button']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
