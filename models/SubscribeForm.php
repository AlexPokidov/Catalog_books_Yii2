<?php

namespace app\models;

use Yii;
use yii\base\Model;

class SubscribeForm extends Model
{
    public $phone;

    public function rules()
    {
        return [
            [['phone'], 'required'],
            [['phone'], 'string', 'max' => 20],
            [['phone'], 'match', 'pattern' => '/^\+?[0-9]{10,15}$/', 'message' => 'Неверный формат телефона'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'phone' => 'Телефон для SMS',
        ];
    }

    public function subscribe($authorId)
    {
        if (!$this->validate()) {
            return false;
        }

        $userId = Yii::$app->user->isGuest ? null : Yii::$app->user->id;

        $existing = Subscription::find()
            ->where([
                'author_id' => $authorId,
                'phone' => $this->phone,
            ])
            ->one();

        if ($existing) {
            $this->addError('phone', 'Этот телефон уже подписан на автора');
            return false;
        }

        $subscription = new Subscription();
        $subscription->user_id = $userId;
        $subscription->author_id = $authorId;
        $subscription->phone = $this->phone;

        return $subscription->save();
    }
}
