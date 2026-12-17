<?php
use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Адмін-панель', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card card-sport p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold mb-0"><?= Html::encode($this->title) ?></h2>
        <div>
            <?= Html::a('Редагувати', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Видалити', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => ['confirm' => 'Ви впевнені, що хочете видалити цю публікацію?', 'method' => 'post'],
            ]) ?>
        </div>
    </div>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            ['attribute' => 'category_id', 'value' => $model->category->title ?? '—'],
            'title',
            'date',
            'image',
            'views_count',
            'content:ntext',
        ],
    ]) ?>
</div>
