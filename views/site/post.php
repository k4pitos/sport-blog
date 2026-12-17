<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $post->title;
$this->params['breadcrumbs'][] = ['label' => $post->category->title ?? 'Спорт', 'url' => ['site/index', 'category' => $post->category->slug ?? null]];
$this->params['breadcrumbs'][] = $this->title;

$shareUrl = urlencode(Url::to(['site/post', 'id' => $post->id], true));
$shareTitle = urlencode($post->title);
?>

<div class="row">
    <div class="col-lg-9 mx-auto">
        <article class="card card-sport p-4 mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                <span class="badge-sport-cat"><?= Html::encode($post->category->title ?? 'Спорт') ?></span>
                <span class="text-muted small">
                    Автор: <strong><?= Html::encode($post->author->username ?? 'Редакція') ?></strong> •
                    Дата: <?= Html::encode($post->date) ?> •
                    Переглядів: <?= (int)$post->views_count ?>
                </span>
            </div>

            <h1 class="fw-bold mb-3"><?= Html::encode($post->title) ?></h1>

            <?php if ($post->image && file_exists(Yii::getAlias('@webroot/' . $post->image))): ?>
                <img src="<?= Yii::getAlias('@web/' . Html::encode($post->image)) ?>" class="img-fluid rounded-3 mb-4" alt="<?= Html::encode($post->title) ?>">
            <?php endif; ?>

            <div class="fs-5 lh-base mb-4">
                <?= nl2br($post->content) ?>
            </div>

            <?php if (!empty($post->tags)): ?>
                <div class="mb-4">
                    <strong class="me-2">Мітки:</strong>
                    <?php foreach ($post->tags as $tag): ?>
                        <?= Html::a('#' . Html::encode($tag->name), ['site/index', 'tag' => $tag->name], ['class' => 'badge-sport-tag']) ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            
            <div class="border-top pt-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <span class="fw-semibold me-2">Поділитися в соцмережах:</span>
                    <a href="https://t.me/share/url?url=<?= $shareUrl ?>&text=<?= $shareTitle ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">Telegram</a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $shareUrl ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">Facebook</a>
                    <a href="https://twitter.com/intent/tweet?url=<?= $shareUrl ?>&text=<?= $shareTitle ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary">X (Twitter)</a>
                </div>
                <?= Html::a('⭐ Залишити оцінку та відгук', ['site/comment', 'id' => $post->id], ['class' => 'btn btn-sport']) ?>
            </div>
        </article>

        
        <section class="card card-sport p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold mb-0">💬 Відгуки та обговорення (<?= count($rootReviews) ?>)</h4>
                <?= Html::a('+ Додати відгук', ['site/comment', 'id' => $post->id], ['class' => 'btn btn-sm btn-sport']) ?>
            </div>

            <?php if (empty($rootReviews)): ?>
                <p class="text-muted mb-0">Ще немає відгуків до цієї публікації. Будьте першим!</p>
            <?php else: ?>
                <?php foreach ($rootReviews as $review): ?>
                    <div class="review-card rounded-3 p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <strong class="review-author"><?= Html::encode($review->author_name) ?></strong>
                                <span class="text-warning ms-2"><?= str_repeat('★', (int)$review->rating) . str_repeat('☆', 5 - (int)$review->rating) ?></span>
                            </div>
                            <small class="review-date"><?= Html::encode($review->created_at) ?></small>
                        </div>
                        <p class="review-text mb-2"><?= Html::encode($review->comment_text) ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge <?= $review->status === 'preliminary_check_passed' ? 'bg-success' : 'bg-warning text-dark' ?>">
                                <?= $review->status === 'preliminary_check_passed' ? 'Перевірено автоматично' : 'Очікує модерації' ?>
                            </span>
                            <?= Html::a('↩ Відповісти', ['site/comment', 'id' => $post->id, 'parent_id' => $review->id], ['class' => 'btn btn-sm btn-outline-info']) ?>
                        </div>

                        <?php if (!empty($review->replies)): ?>
                            <div class="ms-4 mt-3 border-start border-3 border-success ps-3">
                                <?php foreach ($review->replies as $reply): ?>
                                    <div class="review-reply-card rounded p-2 mb-2">
                                        <div class="d-flex justify-content-between mb-1">
                                            <strong class="review-author"><?= Html::encode($reply->author_name) ?></strong>
                                            <small class="review-date"><?= Html::encode($reply->created_at) ?></small>
                                        </div>
                                        <p class="review-text mb-0 small"><?= Html::encode($reply->comment_text) ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </div>
</div>
