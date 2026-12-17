<?php

use yii\helpers\Html;

$review = $result['review'];
$stars = str_repeat('★', (int)$review['rating']) . str_repeat('☆', 5 - (int)$review['rating']);

$this->title = 'Результат опрацювання відгуку';
?>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card card-sport p-4">
            <h2 class="fw-bold text-success mb-3">✅ Відгук успішно опрацьовано та збережено</h2>
            <p class="text-muted">Стаття: <strong>«<?= Html::encode($post->title) ?>»</strong></p>

            <table class="table table-bordered mt-3">
                <tbody>
                    <tr>
                        <th style="width: 35%;">Автор відгуку</th>
                        <td><?= Html::encode($review['author_name']) ?></td>
                    </tr>
                    <tr>
                        <th>Оцінка публікації</th>
                        <td><span class="text-warning fs-5"><?= $stars ?></span> (<?= (int)$review['rating'] ?> / 5)</td>
                    </tr>
                    <tr>
                        <th>Категорія оцінки</th>
                        <td><span class="badge bg-primary text-uppercase"><?= Html::encode($review['rating_category']) ?></span></td>
                    </tr>
                    <tr>
                        <th>Середня оцінка допису</th>
                        <td><strong><?= number_format((float)$result['average_rating'], 2) ?></strong> (на основі <?= (int)$result['total_reviews'] ?> відгуків)</td>
                    </tr>
                    <tr>
                        <th>Статус попередньої модерації</th>
                        <td>
                            <span class="badge <?= $review['status'] === 'preliminary_check_passed' ? 'bg-success' : 'bg-warning text-dark' ?>">
                                <?= Html::encode($review['status']) ?>
                            </span>
                            <div class="small text-muted mt-1"><?= Html::encode($review['moderation_message']) ?></div>
                        </td>
                    </tr>
                    <tr>
                        <th>Дата та час створення</th>
                        <td><?= Html::encode($review['created_at']) ?></td>
                    </tr>
                    <tr>
                        <th>Текст відгуку (безпечний вивід)</th>
                        <td><?= Html::encode($review['comment_text']) ?></td>
                    </tr>
                </tbody>
            </table>

            <div class="d-flex gap-2 mt-3">
                <?= Html::a('← До тексту статті', ['site/post', 'id' => $post->id], ['class' => 'btn btn-sport']) ?>
                <?= Html::a('Переглянути статистику оцінок', ['site/stats'], ['class' => 'btn btn-outline-dark']) ?>
            </div>
        </div>
    </div>
</div>
