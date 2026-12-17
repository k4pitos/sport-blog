<?php

namespace tests\unit\models;

use app\models\CommentForm;
use Codeception\Test\Unit;
use yii\helpers\Html;

class CommentFormTest extends Unit
{
    private string $tempJsonPath;

    protected function _before()
    {
        $this->tempJsonPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'test_comments_' . uniqid() . '.json';
    }

    protected function _after()
    {
        if (file_exists($this->tempJsonPath)) {
            @unlink($this->tempJsonPath);
        }
    }

    public function testEmptyAndInvalidRatingValidation()
    {
        $emptyForm = new CommentForm();
        $this->assertFalse($emptyForm->validate());

        $outOfRange = new CommentForm([
            'author_name' => 'Тарас',
            'rating' => 6,
            'comment_text' => 'Коротко',
        ]);
        $this->assertFalse($outOfRange->validate());
        $this->assertArrayHasKey('rating', $outOfRange->errors);
        $this->assertArrayHasKey('comment_text', $outOfRange->errors);
    }

    public function testCaseInsensitiveModeration()
    {
        $clean = CommentForm::moderateText('Чудовий огляд баскетбольного матчу!');
        $this->assertEquals('preliminary_check_passed', $clean['status']);

        $flagged = CommentForm::moderateText('Найкраще КАЗИНО та швидкі виплати тут!');
        $this->assertEquals('pending_review', $flagged['status']);
    }

    public function testJsonPersistenceCyrillicAverageAndCorruptedFileHandling()
    {
        
        $this->assertEquals([], CommentForm::readCommentsFromJson($this->tempJsonPath));

        
        file_put_contents($this->tempJsonPath, '{broken_json_structure');
        $this->assertEquals([], CommentForm::readCommentsFromJson($this->tempJsonPath));
        @unlink($this->tempJsonPath);

        
        $form1 = new CommentForm([
            'post_id' => 1,
            'author_name' => 'Олена Петренко',
            'rating' => 5,
            'comment_text' => 'Неймовірна перемога української команди, дякую за розбір!',
        ]);
        $res1 = $form1->processAndSave($this->tempJsonPath, false);
        $this->assertNotNull($res1);
        $this->assertEquals(5.0, $res1['average_rating']);

        $form2 = new CommentForm([
            'post_id' => 1,
            'author_name' => 'Ігор <script>alert(1)</script>',
            'rating' => 3,
            'comment_text' => 'Непоганий матеріал, але хотілося б більше інфографіки.',
        ]);
        $res2 = $form2->processAndSave($this->tempJsonPath, false);
        $this->assertEquals(4.0, $res2['average_rating']);

        $rawContent = file_get_contents($this->tempJsonPath);
        $this->assertStringContainsString('Олена Петренко', $rawContent);

        
        $encoded = Html::encode($res2['review']['author_name']);
        $this->assertStringNotContainsString('<script>', $encoded);
    }
}
