<?php

namespace app\models;

use Yii;
use yii\base\Model;

class SignupForm extends Model
{
    public $username;
    public $email;
    public $password;

    public function rules()
    {
        return [
            [['username', 'email', 'password'], 'required'],
            ['username', 'string', 'min' => 3, 'max' => 50],
            ['email', 'email'],
            ['password', 'string', 'min' => 6],
        ];
    }

    public function signup()
    {
        if (!$this->validate()) {
            return null;
        }

        // ✅ Only check email uniqueness now
        if (User::find()->where(['email' => $this->email])->exists()) {
            $this->addError('email', 'This email is already registered.');
            return null;
        }

        $user = new User();
        $user->username = $this->username;   // can be duplicate
        $user->email = $this->email;         // must be unique
        $user->setPassword($this->password);
        $user->generateAuthKey();
        $user->created_at = time();
        $user->updated_at = time();

        return $user->save() ? $user : null;
    }
}
