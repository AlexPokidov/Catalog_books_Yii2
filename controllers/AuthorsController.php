<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use app\models\Author;
use app\models\Book;
use app\models\Subscription;
use app\models\SubscribeForm;

class AuthorsController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['actions' => ['index', 'view', 'subscribe'], 'allow' => true, 'roles' => ['?', '@']],
                    ['actions' => ['create', 'update', 'delete'], 'allow' => true, 'roles' => ['manageAuthors']],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $authors = Author::find()->orderBy('full_name ASC')->all();
        return $this->render('index', [
            'authors' => $authors,
        ]);
    }

    public function actionView($id)
    {
        $author = $this->findModel($id);
        $books = Book::findBooksByAuthor($id);
        
        $subscription = null;
        $subscribeForm = new SubscribeForm();
        
        if (!Yii::$app->user->isGuest) {
            $subscription = Subscription::find()
                ->where(['user_id' => Yii::$app->user->id, 'author_id' => $id])
                ->one();
        }

        return $this->render('view', [
            'author' => $author,
            'books' => $books,
            'subscription' => $subscription,
            'subscribeForm' => $subscribeForm,
        ]);
    }

    public function actionCreate()
    {
        $model = new Author();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        return $this->redirect(['index']);
    }

    public function actionSubscribe($id)
    {
        $author = $this->findModel($id);
        $form = new SubscribeForm();

        if ($form->load(Yii::$app->request->post()) && $form->subscribe($id)) {
            Yii::$app->session->setFlash('success', 'Вы подписаны на новые книги автора "' . $author->full_name . '"');
        } else {
            Yii::$app->session->setFlash('error', 'Ошибка при подписке: ' . json_encode($form->errors));
        }

        return $this->redirect(['view', 'id' => $id]);
    }

    protected function findModel($id)
    {
        if (($model = Author::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Автор не найден');
    }
}
