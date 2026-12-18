<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    public $password;

    public static function tableName()
    {
        return 'user';
    }

    public function rules()
    {
        return [
            [['email', 'role_id'], 'required'],
            ['password', 'required', 'on' => 'register'],
            ['email', 'email'],
            ['email', 'unique'],
            ['email', 'string', 'max' => 255],
            ['phone', 'string', 'max' => 20],
            ['password', 'string', 'min' => 6, 'max' => 72],
            ['role_id', 'integer'],
            ['role_id', 'exist',
                'targetClass' => Role::class,
                'targetAttribute' => 'id'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'email' => 'Электронная почта',
            'password' => 'Пароль',
            'password_hash' => 'Хеш пароля',
            'phone' => 'Телефон',
            'role_id' => 'Роль',
        ];
    }

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return null;
    }

    public function validateAuthKey($authKey)
    {
        return false;
    }

    public function validatePassword($password)
    {
        if (!is_string($password) || $password === '') {
            return false;
        }

        $hash = (string) $this->password_hash;

        if (password_verify($password, $hash)) {
            return true;
        }

        // Учебный вход по хешу: разрешен только локально в режиме dev
        if (YII_ENV_DEV
            && in_array(Yii::$app->request->userIP, ['127.0.0.1', '::1'], true)
            && password_get_info($hash)['algoName'] !== 'unknown') {
            return hash_equals($hash, $password);
        }

        return false;
    }
    // Функция досейва
    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        if (!empty($this->password)) {
            $this->password_hash =
                Yii::$app->security->generatePasswordHash(
                    $this->password
                );
        }

        return true;
    }

    public function isAdmin()
    {
        return $this->role !== null && in_array(mb_strtolower(trim($this->role->name)), ['admin', 'администратор'], true);
    }

    public function getRole()
    {
        return $this->hasOne(Role::class, ['id' => 'role_id']);
    }

    public function getRentals()
    {
        return $this->hasMany(Rental::class, ['user_id' => 'id']);
    }
    public static function findByEmail($email)
    {
        return static::findOne(['email' => $email]);
    }
}
