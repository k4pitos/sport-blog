<?php

use yii\helpers\Html;

$this->title = 'Статистичне опрацювання відгуків (SQL)';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="card card-sport p-4 mb-4">
    <h2 class="fw-bold mb-2">📊 Статистичний аналіз відгуків на публікації</h2>
    <p class="text-muted mb-4">Агреговані показники оцінок користувачів (COUNT, AVG, MIN, MAX, розподіл за балами 1–5).</p>

    <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Публікація</th>
                    <th>Категорія</th>
                    <th class="text-center">Кількість відгуків</th>
                    <th class="text-center">Середня оцінка</th>
                    <th class="text-center">Мін / Макс</th>
                    <th class="text-center">1★</th>
                    <th class="text-center">2★</th>
                    <th class="text-center">3★</th>
                    <th class="text-center">4★</th>
                    <th class="text-center">5★</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($statistics as $row): ?>
                    <?php $hasReviews = (int)$row['reviews_count'] > 0; ?>
                    <tr>
                        <td><?= Html::a(Html::encode($row['post_title']), ['site/post', 'id' => $row['post_id']], ['class' => 'fw-semibold text-decoration-none']) ?></td>
                        <td><span class="badge bg-secondary"><?= Html::encode($row['category_title']) ?></span></td>
                        <td class="text-center fw-bold"><?= (int)$row['reviews_count'] ?></td>
                        <td class="text-center">
                            <?php if ($hasReviews): ?>
                                <span class="badge bg-success fs-6"><?= number_format((float)$row['avg_rating'], 2) ?> ★</span>
                            <?php else: ?>
                                <span class="text-muted fst-italic">Відгуків ще немає</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?= $hasReviews ? ((int)$row['min_rating'] . ' / ' . (int)$row['max_rating']) : '—' ?>
                        </td>
                        <td class="text-center"><?= (int)$row['rating_1'] ?></td>
                        <td class="text-center"><?= (int)$row['rating_2'] ?></td>
                        <td class="text-center"><?= (int)$row['rating_3'] ?></td>
                        <td class="text-center"><?= (int)$row['rating_4'] ?></td>
                        <td class="text-center"><?= (int)$row['rating_5'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card card-sport p-4">
    <h3 class="fw-bold mb-3">🏆 Рейтинг спортивних публікацій за середньою оцінкою</h3>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Місце</th>
                    <th>Назва статті</th>
                    <th>Вид спорту</th>
                    <th>Середній бал</th>
                    <th>Кількість оцінок</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($leaderboard as $index => $item): ?>
                    <tr>
                        <td class="fw-bold">#<?= $index + 1 ?></td>
                        <td><?= Html::a(Html::encode($item['post_title']), ['site/post', 'id' => $item['post_id']]) ?></td>
                        <td><?= Html::encode($item['category_title']) ?></td>
                        <td>
                            <?php if ((int)$item['reviews_count'] > 0): ?>
                                <strong><?= number_format((float)$item['avg_rating'], 2) ?></strong> / 5.00
                            <?php else: ?>
                                <span class="text-muted">Не оцінено</span>
                            <?php endif; ?>
                        </td>
                        <td><?= (int)$item['reviews_count'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
