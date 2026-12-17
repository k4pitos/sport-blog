<?php

namespace tests\unit\models;

use app\models\SignupForm;
use app\models\User;
use Codeception\Test\Unit;

class SignupFormTest extends Unit
{
    protected function _before()
    {
        User::deleteAll(['username' => 'test_athlete_99']);
    }

    protected function _after()
    {
        User::deleteAll(['username' => 'test_athlete_99']);
    }

    public function testEmptyFieldsValidation()
    {
        $model = new SignupForm();
        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('username', $model->errors);
        $this->assertArrayHasKey('email', $model->errors);
        $this->assertArrayHasKey('password', $model->errors);
        $this->assertArrayHasKey('password_repeat', $model->errors);
    }

    public function testLengthAndEmailFormatValidation()
    {
        $model = new SignupForm([
            'username' => 'ab',
            'email' => 'invalid-email-format',
            'password' => '123',
            'password_repeat' => '456',
        ]);

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('username', $model->errors);
        $this->assertArrayHasKey('email', $model->errors);
        $this->assertArrayHasKey('password', $model->errors);
        $this->assertArrayHasKey('password_repeat', $model->errors);
    }

    public function testDuplicateUsernameAndEmailValidation()
    {
        $model = new SignupForm([
            'username' => 'admin',
            'email' => 'admin@sportblog.ua',
            'password' => 'Secret123',
            'password_repeat' => 'Secret123',
        ]);

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('username', $model->errors);
        $this->assertArrayHasKey('email', $model->errors);
    }

    public function testSuccessfulSignup()
    {
        $model = new SignupForm([
            'username' => 'test_athlete_99',
            'email' => 'athlete99@sportblog.ua',
            'password' => 'SportPass2026',
            'password_repeat' => 'SportPass2026',
        ]);

        $user = $model->signup();
        $this->assertNotNull($user);
        $this->assertEquals('test_athlete_99', $user->username);
        $this->assertTrue($user->validatePassword('SportPass2026'));
    }
}
