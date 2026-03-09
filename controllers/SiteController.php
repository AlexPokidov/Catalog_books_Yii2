<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Book;
use app\models\Author;

class SiteController extends Controller
{
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }

    public function actionIndex()
    {
        $recentBooks = Book::find()
            ->with('authors')
            ->orderBy('created_at DESC')
            ->limit(6)
            ->all();

        $authors = Author::find()->orderBy('full_name')->all();

        return $this->render('index', [
            'recentBooks' => $recentBooks,
            'authors' => $authors,
        ]);
    }
}
