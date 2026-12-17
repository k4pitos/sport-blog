<?php

use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Адміністративна панель публікацій (CRUD)';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="card card-sport p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold mb-0">⚙️ Керування публікаціями блогу</h2>
        <?= Html::a('+ Створити статтю', ['create'], ['class' => 'btn btn-sport']) ?>
    </div>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'id',
            [
                'attribute' => 'category_id',
                'value' => static fn($model) => $model->category->title ?? '—',
            ],
            'title',
            'date',
            'views_count',
            [
                'class' => 'yii\grid\ActionColumn',
            ],
        ],
    ]); ?>
</div>
