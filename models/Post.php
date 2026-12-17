<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\helpers\HtmlPurifier;
use yii\web\UploadedFile;

class Post extends ActiveRecord
{
    
    public $imageFile;

    
    public $tagsInput = '';

    public static function tableName()
    {
        return '{{%posts}}';
    }

    
    public function beforeValidate()
    {
        if (is_string($this->title)) {
            $this->title = trim($this->title);
            $this->title = preg_replace('/\s+/u', ' ', $this->title);
        }

        if (is_string($this->content)) {
            $this->content = trim($this->content);
            
            $this->content = str_replace(["\r\n", "\r"], "\n", $this->content);
            $this->content = preg_replace('/[ \t]+/u', ' ', $this->content);
        }

        return parent::beforeValidate();
    }

    public function rules()
    {
        return [
            [['title', 'content', 'date', 'category_id'], 'required', 'message' => 'Поле «{attribute}» є обов’язковим для заповнення.'],
            [['category_id', 'user_id', 'views_count'], 'integer'],
            ['title', 'validateTitleLength'],
            ['date', 'date', 'format' => 'php:Y-m-d', 'message' => 'Дата повинна мати формат РРРР-ММ-ДД.'],
            ['content', 'validateMinUkrainianWords'],
            ['content', 'filter', 'filter' => function ($value) {
                return HtmlPurifier::process($value);
            }],
            [['image', 'tagsInput'], 'string'],
            [
                'imageFile',
                'file',
                'skipOnEmpty' => true,
                'extensions' => ['jpg', 'jpeg', 'png', 'webp'],
                'maxSize' => 5 * 1024 * 1024, 
                'wrongExtension' => 'Дозволені формати зображень: .jpg, .jpeg, .png, .webp.',
                'tooBig' => 'Максимальний розмір зображення не може перевищувати 5 МБ.',
            ],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => Category::class, 'targetAttribute' => ['category_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    
    public function validateTitleLength($attribute, $params)
    {
        $length = mb_strlen((string)$this->$attribute, 'UTF-8');
        if ($length < 5 || $length > 150) {
            $this->addError($attribute, 'Заголовок публікації повинен містити від 5 до 150 символів (зараз: ' . $length . ').');
        }
    }

    
    public function validateMinUkrainianWords($attribute, $params)
    {
        $plainText = strip_tags((string)$this->$attribute);
        preg_match_all('/[\p{Cyrillic}a-zA-Z0-9’\'-]+/u', $plainText, $matches);
        $wordCount = count($matches[0]);

        if ($wordCount < 10) {
            $this->addError(
                $attribute,
                "Текст публікації занадто короткий ({$wordCount} сл.). Будь ласка, доповніть статтю — мінімальний обсяг становить 10 слів."
            );
        }
    }

    
    public function uploadImage(?string $baseWebPath = null): bool
    {
        if (!$this->imageFile instanceof UploadedFile) {
            return true;
        }

        $webDir = $baseWebPath ?? Yii::getAlias('@webroot');
        $uploadDir = rtrim($webDir, '/\\') . DIRECTORY_SEPARATOR . 'uploads';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $uniqueName = uniqid('sport_', true) . '.' . strtolower($this->imageFile->extension);
        $relativePath = 'uploads/' . $uniqueName;
        $fullPath = $uploadDir . DIRECTORY_SEPARATOR . $uniqueName;

        if ($this->imageFile->saveAs($fullPath, false)) {
            $this->image = $relativePath;
            return true;
        }

        return false;
    }

    
    public function syncTags(): void
    {
        if (trim((string)$this->tagsInput) === '') {
            return;
        }

        Yii::$app->db->createCommand()
            ->delete('{{%post_tags}}', ['post_id' => $this->id])
            ->execute();

        $tagNames = array_unique(array_filter(array_map('trim', explode(',', $this->tagsInput))));
        foreach ($tagNames as $name) {
            $tag = Tag::findOne(['name' => $name]);
            if (!$tag) {
                $tag = new Tag(['name' => mb_substr($name, 0, 50, 'UTF-8')]);
                if (!$tag->save()) {
                    continue;
                }
            }
            Yii::$app->db->createCommand()
                ->insert('{{%post_tags}}', [
                    'post_id' => $this->id,
                    'tag_id' => $tag->id,
                ])
                ->execute();
        }
    }

    public function loadTagsInput(): void
    {
        $names = array_map(static fn(Tag $t) => $t->name, $this->tags);
        $this->tagsInput = implode(', ', $names);
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'category_id' => 'Категорія спорту',
            'user_id' => 'Автор',
            'title' => 'Заголовок статті',
            'content' => 'Текст публікації',
            'image' => 'Зображення',
            'imageFile' => 'Обкладинка статті (.jpg, .png, .webp)',
            'date' => 'Дата публікації',
            'views_count' => 'Перегляди',
            'tagsInput' => 'Мітки (через кому)',
        ];
    }

    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }

    public function getAuthor()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getTags()
    {
        return $this->hasMany(Tag::class, ['id' => 'tag_id'])
            ->viaTable('{{%post_tags}}', ['post_id' => 'id']);
    }

    public function getReviews()
    {
        return $this->hasMany(Review::class, ['post_id' => 'id'])->orderBy(['created_at' => SORT_ASC]);
    }
}
