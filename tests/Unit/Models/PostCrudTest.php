<?php

namespace tests\unit\models;

use app\models\Post;
use Codeception\Test\Unit;

class PostCrudTest extends Unit
{
    public function testValidationRulesAndUkrainianWordsCount()
    {
        $post = new Post([
            'category_id' => 1,
            'user_id' => 1,
            'title' => '   Короткий   заголовок   матчу   ',
            'content' => 'Занадто короткий текст статті.',
            'date' => '2026-11-24',
        ]);

        $this->assertFalse($post->validate());
        $this->assertEquals('Короткий заголовок матчу', $post->title);
        $this->assertArrayHasKey('content', $post->errors);
    }

    public function testCreateReadUpdateDeleteLifecycle()
    {
        
        $post = new Post([
            'category_id' => 1,
            'user_id' => 1,
            'title' => 'Тестовий аналіз чемпіонату України з легкої атлетики у 2026 році',
            'content' => 'Українські легкоатлети продемонстрували високі результати на національній першості та встановили кілька нових рекордів сезону.',
            'date' => '2026-11-24',
        ]);

        $this->assertTrue($post->save());
        $createdId = $post->id;
        $this->assertNotNull($createdId);

        
        $found = Post::findOne($createdId);
        $this->assertNotNull($found);
        $this->assertEquals('2026-11-24', $found->date);

        
        $found->title = 'Оновлений заголовок аналізу чемпіонату України з легкої атлетики';
        $this->assertTrue($found->save());
        $this->assertEquals('Оновлений заголовок аналізу чемпіонату України з легкої атлетики', Post::findOne($createdId)->title);

        
        $this->assertEquals(1, $found->delete());
        $this->assertNull(Post::findOne($createdId));
    }

    public function testNonExistentRecordReturnsNull()
    {
        $this->assertNull(Post::findOne(9999999));
    }
}
