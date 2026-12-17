<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Реєстрація нового користувача';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card card-sport p-4">
            <h2 class="fw-bold mb-2">📝 Реєстрація читача</h2>
            <p class="text-muted mb-4">Створіть обліковий запис для участі в обговоренні спортивних подій.</p>

            <?php $form = ActiveForm::begin(['id' => 'form-signup']); ?>

            <?= $form->field($model, 'username')->textInput(['autofocus' => true, 'placeholder' => 'Наприклад: sport_fan2026']) ?>
            <?= $form->field($model, 'email')->input('email', ['placeholder' => 'name@example.com']) ?>
            <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Мінімум 6 символів']) ?>
            <?= $form->field($model, 'password_repeat')->passwordInput(['placeholder' => 'Повторіть введений пароль']) ?>

            <div class="d-grid mt-4">
                <?= Html::submitButton('Зареєструватися', ['class' => 'btn btn-sport btn-lg', 'name' => 'signup-button']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
