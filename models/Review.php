<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Review extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%reviews}}';
    }

    public function rules()
    {
        return [
            [['post_id', 'author_name', 'rating', 'comment_text'], 'required'],
            [['post_id', 'parent_id', 'rating'], 'integer'],
            ['rating', 'in', 'range' => [1, 2, 3, 4, 5]],
            ['author_name', 'string', 'min' => 2, 'max' => 50],
            ['comment_text', 'string', 'min' => 10, 'max' => 1000],
            ['status', 'in', 'range' => ['pending_review', 'preliminary_check_passed']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'post_id' => 'Стаття',
            'parent_id' => 'Батьківський коментар',
            'author_name' => 'Автор відгуку',
            'rating' => 'Оцінка (1-5)',
            'comment_text' => 'Текст відгуку',
            'status' => 'Статус модерації',
            'created_at' => 'Дата створення',
        ];
    }

    public function getPost()
    {
        return $this->hasOne(Post::class, ['id' => 'post_id']);
    }

    public function getReplies()
    {
        return $this->hasMany(self::class, ['parent_id' => 'id'])->orderBy(['created_at' => SORT_ASC]);
    }

    
    public static function getPostsStatistics(): array
    {
        $sql = "
            SELECT 
                p.id AS post_id,
                p.title AS post_title,
                c.title AS category_title,
                COUNT(r.id) AS reviews_count,
                ROUND(AVG(r.rating), 2) AS avg_rating,
                MIN(r.rating) AS min_rating,
                MAX(r.rating) AS max_rating,
                SUM(CASE WHEN r.rating = 1 THEN 1 ELSE 0 END) AS rating_1,
                SUM(CASE WHEN r.rating = 2 THEN 1 ELSE 0 END) AS rating_2,
                SUM(CASE WHEN r.rating = 3 THEN 1 ELSE 0 END) AS rating_3,
                SUM(CASE WHEN r.rating = 4 THEN 1 ELSE 0 END) AS rating_4,
                SUM(CASE WHEN r.rating = 5 THEN 1 ELSE 0 END) AS rating_5
            FROM {{%posts}} p
            LEFT JOIN {{%categories}} c ON c.id = p.category_id
            LEFT JOIN {{%reviews}} r ON r.post_id = p.id
            GROUP BY p.id, p.title, c.title
            ORDER BY reviews_count DESC, avg_rating DESC, p.id ASC
        ";

        return Yii::$app->db->createCommand($sql)->queryAll();
    }

    
    public static function getPostsRatingLeaderboard(): array
    {
        $sql = "
            SELECT 
                p.id AS post_id,
                p.title AS post_title,
                c.title AS category_title,
                COUNT(r.id) AS reviews_count,
                ROUND(AVG(r.rating), 2) AS avg_rating
            FROM {{%posts}} p
            LEFT JOIN {{%categories}} c ON c.id = p.category_id
            LEFT JOIN {{%reviews}} r ON r.post_id = p.id
            GROUP BY p.id, p.title, c.title
            ORDER BY avg_rating DESC, reviews_count DESC, p.id ASC
        ";

        return Yii::$app->db->createCommand($sql)->queryAll();
    }
}
