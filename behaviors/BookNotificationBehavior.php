<?php

namespace app\behaviors;

use Yii;
use yii\base\Behavior;
use app\models\Book;
use app\models\Subscription;

class BookNotificationBehavior extends Behavior
{
    public function events()
    {
        return [
            Book::EVENT_AFTER_INSERT => 'afterBookInsert',
        ];
    }

    public function afterBookInsert($event)
    {
        $book = $event->sender;
        $authorIds = $book->getAuthorIds();

        if (empty($authorIds)) {
            return;
        }

        $subscriptions = Subscription::find()
            ->where(['author_id' => $authorIds])
            ->with('author')
            ->all();

        foreach ($subscriptions as $subscription) {
            $message = "Новая книга: {$book->title} ({$subscription->author->full_name})";
            Yii::$app->smspilot->send($subscription->phone, $message);
        }
    }
}
