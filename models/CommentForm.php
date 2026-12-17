<?php

namespace app\models;

use Yii;
use yii\base\Model;

class CommentForm extends Model
{
    public $post_id;
    public $parent_id;
    public $author_name;
    public $rating;
    public $comment_text;

    
    public static array $forbiddenWords = [
        'спам',
        'реклама',
        'казино',
        'ставки на спорт',
        'шахраї',
        'образа',
        'дурень',
        'лох',
        'spam',
        'casino',
    ];

    public function rules()
    {
        return [
            [['author_name', 'comment_text'], 'trim'],
            [['author_name', 'rating', 'comment_text'], 'required', 'message' => 'Поле «{attribute}» є обов’язковим для заповнення.'],
            ['author_name', 'string', 'min' => 2, 'max' => 50,
                'tooShort' => 'Ім’я автора повинно містити щонайменше 2 символи.',
                'tooLong' => 'Ім’я автора не може перевищувати 50 символів.',
            ],
            ['rating', 'integer', 'min' => 1, 'max' => 5,
                'message' => 'Оцінка повинна бути цілим числом від 1 до 5.',
                'tooSmall' => 'Мінімальна оцінка — 1 зірка.',
                'tooBig' => 'Максимальна оцінка — 5 зірок.',
            ],
            ['comment_text', 'string', 'min' => 10, 'max' => 1000,
                'tooShort' => 'Текст відгуку повинен містити щонайменше 10 символів.',
                'tooLong' => 'Текст відгуку не може перевищувати 1000 символів.',
            ],
            [['post_id', 'parent_id'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'author_name' => 'Ваше ім’я',
            'rating' => 'Оцінка публікації (1–5 зірок)',
            'comment_text' => 'Текст відгуку',
        ];
    }

    
    public static function getRatingCategory(int $rating): string
    {
        if ($rating <= 2) {
            return 'низька';
        }
        if ($rating === 3) {
            return 'середня';
        }
        return 'висока';
    }

    
    public static function moderateText(string $text): array
    {
        $normalized = mb_strtolower($text, 'UTF-8');
        $matched = [];

        foreach (self::$forbiddenWords as $word) {
            $needle = mb_strtolower($word, 'UTF-8');
            if (mb_strpos($normalized, $needle, 0, 'UTF-8') !== false) {
                $matched[] = $word;
            }
        }

        if (!empty($matched)) {
            return [
                'status' => 'pending_review',
                'message' => 'Відгук потребує додаткової перевірки модератором (виявлено стоп-слова: ' . implode(', ', $matched) . ').',
                'matched' => $matched,
            ];
        }

        return [
            'status' => 'preliminary_check_passed',
            'message' => 'Відгук пройшов попередню автоматизовану перевірку. Зверніть увагу: перевірка за списком слів є базовим фільтром і не означає остаточного схвалення до публікації.',
            'matched' => [],
        ];
    }

    
    public static function getJsonFilePath(?string $customPath = null): string
    {
        return $customPath ?? Yii::getAlias('@app/data/comments.json');
    }

    
    public static function readCommentsFromJson(?string $filePath = null): array
    {
        $path = self::getJsonFilePath($filePath);
        if (!file_exists($path)) {
            return [];
        }

        $raw = @file_get_contents($path);
        if ($raw === false || trim($raw) === '') {
            return [];
        }

        $decoded = json_decode($raw, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
            return [];
        }

        return $decoded;
    }

    
    public static function writeCommentsToJson(array $comments, ?string $filePath = null): bool
    {
        $path = self::getJsonFilePath($filePath);
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $json = json_encode($comments, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($json === false) {
            return false;
        }

        return file_put_contents($path, $json, LOCK_EX) !== false;
    }

    
    public static function calculateAverageRating(array $comments, ?int $postId = null): float
    {
        $filtered = $comments;
        if ($postId !== null) {
            $filtered = array_filter($comments, static fn($item) => (int)($item['post_id'] ?? 0) === $postId);
        }

        if (empty($filtered)) {
            return 0.0;
        }

        $sum = 0;
        foreach ($filtered as $item) {
            $sum += (int)($item['rating'] ?? 0);
        }

        return round($sum / count($filtered), 2);
    }

    
    public function processAndSave(?string $jsonFilePath = null, bool $saveToDb = true): ?array
    {
        if (!$this->validate()) {
            return null;
        }

        $numericRating = (int)$this->rating;
        $category = self::getRatingCategory($numericRating);
        $moderation = self::moderateText($this->comment_text);
        $createdAt = date('Y-m-d H:i:s');

        $comments = self::readCommentsFromJson($jsonFilePath);

        $record = [
            'id' => count($comments) + 1,
            'post_id' => (int)($this->post_id ?: 1),
            'parent_id' => $this->parent_id ? (int)$this->parent_id : null,
            'author_name' => $this->author_name,
            'rating' => $numericRating,
            'rating_category' => $category,
            'comment_text' => $this->comment_text,
            'status' => $moderation['status'],
            'moderation_message' => $moderation['message'],
            'created_at' => $createdAt,
        ];

        $comments[] = $record;
        if (!self::writeCommentsToJson($comments, $jsonFilePath)) {
            return null;
        }

        if ($saveToDb && Yii::$app->has('db')) {
            $review = new Review();
            $review->post_id = $record['post_id'];
            $review->parent_id = $record['parent_id'];
            $review->author_name = $record['author_name'];
            $review->rating = $record['rating'];
            $review->comment_text = $record['comment_text'];
            $review->status = $record['status'];
            $review->save(false);
        }

        $avgRating = self::calculateAverageRating($comments, $record['post_id']);

        return [
            'review' => $record,
            'average_rating' => $avgRating,
            'total_reviews' => count(array_filter($comments, static fn($c) => (int)($c['post_id'] ?? 0) === $record['post_id'])),
        ];
    }
}
