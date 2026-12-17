<?php

use yii\helpers\Html;
use yii\helpers\StringHelper;
use yii\helpers\Url;

$this->title = 'Спортивна аналітика, огляди та новини';
?>

<div class="hero-sport">
    <div class="row align-items-center">
        <div class="col-lg-12">
            <span class="badge bg-warning text-dark mb-2">ВАРІАНТ 14 СПОРТ</span>
            <h1 class="display-5 fw-bold">Аналітичний спортивний блог SportPulse</h1>
            <p class="lead mb-3">Тактичні розбори матчів, огляди чемпіонських поєдинків, технічні новинки Формули-1 та баскетбольна статистика.</p>
            <div class="d-flex flex-wrap gap-2">
                <?= Html::a('Усі публікації', ['site/index'], ['class' => 'btn btn-sport']) ?>
                <?= Html::a('Рейтинг та SQL-статистика', ['site/stats'], ['class' => 'btn btn-outline-light']) ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    
    <div class="col-lg-8">
        <?php if ($activeCategory): ?>
            <div class="alert alert-info d-flex justify-content-between align-items-center">
                <span>Категорія: <strong><?= Html::encode($activeCategory->title) ?></strong> — <?= Html::encode($activeCategory->description) ?></span>
                <?= Html::a('Скинути', ['site/index'], ['class' => 'btn btn-sm btn-outline-dark']) ?>
            </div>
        <?php endif; ?>

        <?php if ($activeTag): ?>
            <div class="alert alert-warning d-flex justify-content-between align-items-center">
                <span>Пошук за міткою: <strong>#<?= Html::encode($activeTag->name) ?></strong></span>
                <?= Html::a('Скинути', ['site/index'], ['class' => 'btn btn-sm btn-outline-dark']) ?>
            </div>
        <?php endif; ?>

        <?php if (empty($posts)): ?>
            <div class="alert alert-secondary">У цій категорії ще немає публікацій.</div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($posts as $post): ?>
                    <div class="col-md-6">
                        <article class="card card-sport h-100">
                            <?php if ($post->image && file_exists(Yii::getAlias('@webroot/' . $post->image))): ?>
                                <img src="<?= Yii::getAlias('@web/' . Html::encode($post->image)) ?>" class="card-img-top card-sport-img" alt="<?= Html::encode($post->title) ?>">
                            <?php else: ?>
                                <div class="card-sport-img d-flex align-items-center justify-content-center text-white p-3 text-center">
                                    <div>
                                        <div class="fs-2">🏆</div>
                                        <small class="text-uppercase tracking-wider"><?= Html::encode($post->category->title ?? 'Спорт') ?></small>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <?php if ($post->category): ?>
                                        <?= Html::a(Html::encode($post->category->title), ['site/index', 'category' => $post->category->slug], ['class' => 'badge-sport-cat small']) ?>
                                    <?php endif; ?>
                                    <small class="text-muted">📅 <?= Html::encode($post->date) ?></small>
                                </div>

                                <h5 class="card-title fw-bold">
                                    <?= Html::a(Html::encode($post->title), ['site/post', 'id' => $post->id], ['class' => 'text-dark text-decoration-none']) ?>
                                </h5>

                                <p class="card-text text-muted small flex-grow-1">
                                    <?= Html::encode(StringHelper::truncateWords(strip_tags($post->content), 22)) ?>
                                </p>

                                <?php if (!empty($post->tags)): ?>
                                    <div class="mb-3">
                                        <?php foreach ($post->tags as $tagItem): ?>
                                            <?= Html::a('#' . Html::encode($tagItem->name), ['site/index', 'tag' => $tagItem->name], ['class' => 'badge-sport-tag']) ?>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                    <small class="text-muted">👁 <?= (int)$post->views_count ?></small>
                                    <div>
                                        <?= Html::a('Відгук ⭐', ['site/comment', 'id' => $post->id], ['class' => 'btn btn-sm btn-outline-secondary me-1']) ?>
                                        <?= Html::a('Читати →', ['site/post', 'id' => $post->id], ['class' => 'btn btn-sm btn-sport']) ?>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    
    <aside class="col-lg-4 mt-4 mt-lg-0">
        <div class="card card-sport p-3 mb-4">
            <h5 class="fw-bold border-bottom pb-2 mb-3">🏅 Категорії спорту</h5>
            <div class="list-group list-group-flush">
                <?php foreach ($categories as $cat): ?>
                    <a href="<?= Url::to(['site/index', 'category' => $cat->slug]) ?>"
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?= ($activeCategory && $activeCategory->id === $cat->id) ? 'active' : '' ?>">
                        <?= Html::encode($cat->title) ?>
                        <span class="badge bg-secondary rounded-pill"><?= count($cat->posts) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card card-sport p-3">
            <h5 class="fw-bold border-bottom pb-2 mb-3">🏷 Пошук за мітками</h5>
            <div>
                <?php foreach ($tags as $tagItem): ?>
                    <?= Html::a('#' . Html::encode($tagItem->name), ['site/index', 'tag' => $tagItem->name], ['class' => 'badge-sport-tag']) ?>
                <?php endforeach; ?>
            </div>
        </div>
    </aside>
</div>
