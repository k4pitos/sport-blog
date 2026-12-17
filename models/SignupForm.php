<?php

namespace app\models;

use Yii;
use yii\base\Model;

class SignupForm extends Model
{
    public $username;
    public $email;
    public $password;
    public $password_repeat;

    public function rules()
    {
        return [
            [['username', 'email', 'password', 'password_repeat'], 'trim'],
            [['username', 'email', 'password', 'password_repeat'], 'required', 'message' => 'Поле «{attribute}» є обов’язковим для заповнення.'],
            ['username', 'string', 'min' => 3, 'max' => 50,
                'tooShort' => 'Логін повинен містити щонайменше 3 символи.',
                'tooLong' => 'Логін не може перевищувати 50 символів.',
            ],
            ['username', 'match', 'pattern' => '/^[a-zA-Z0-9_-]+$/',
                'message' => 'Логін може містити лише латинські літери, цифри, дефіс та підкреслення.'
            ],
            ['username', 'unique', 'targetClass' => User::class, 'targetAttribute' => 'username',
                'message' => 'Користувач із таким логіном уже зареєстрований.'
            ],
            ['email', 'email', 'message' => 'Введіть коректну адресу електронної пошти.'],
            ['email', 'string', 'max' => 100],
            ['email', 'unique', 'targetClass' => User::class, 'targetAttribute' => 'email',
                'message' => 'Ця електронна пошта вже використовується.'
            ],
            ['password', 'string', 'min' => 6, 'max' => 64,
                'tooShort' => 'Пароль повинен містити щонайменше 6 символів.',
                'tooLong' => 'Пароль не може перевищувати 64 символи.',
            ],
            ['password_repeat', 'compare', 'compareAttribute' => 'password',
                'message' => 'Пароль та його підтвердження не збігаються.'
            ],
        ];
    }

    public function attributeLabels()
    {
        return [
            'username' => 'Логін',
            'email' => 'Електронна пошта',
            'password' => 'Пароль',
            'password_repeat' => 'Підтвердження пароля',
        ];
    }

    
    public function signup(): ?User
    {
        if (!$this->validate()) {
            return null;
        }

        $user = new User();
        $user->username = $this->username;
        $user->email = $this->email;
        $user->setPassword($this->password);
        $user->generateAuthKey();
        $user->role = User::ROLE_USER;

        return $user->save() ? $user : null;
    }
}
