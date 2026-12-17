<?php
use yii\helpers\Html;

$this->title = 'Редагування статті #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Адмін-панель', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card card-sport p-4">
    <h2 class="fw-bold mb-3"><?= Html::encode($this->title) ?></h2>
    <?= $this->render('_form', ['model' => $model, 'categories' => $categories]) ?>
</div>
