<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Subscription extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%subscription}}';
    }

    public function rules()
    {
        return [
            [['author_id', 'phone'], 'required'],
            [['user_id', 'author_id'], 'integer'],
            [['phone'], 'string', 'max' => 20],
            [['user_id', 'author_id', 'phone'], 'unique', 'targetAttribute' => ['user_id', 'author_id', 'phone']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Пользователь',
            'author_id' => 'Автор',
            'phone' => 'Телефон для SMS',
            'created_at' => 'Дата подписки',
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getAuthor()
    {
        return $this->hasOne(Author::class, ['id' => 'author_id']);
    }

    public static function findByUserAndAuthor($userId, $authorId)
    {
        return self::findOne(['user_id' => $userId, 'author_id' => $authorId]);
    }

    public static function getSubscribedAuthors($userId)
    {
        return Author::find()
            ->innerJoin('subscription', 'subscription.author_id = author.id')
            ->where(['subscription.user_id' => $userId])
            ->all();
    }
}
