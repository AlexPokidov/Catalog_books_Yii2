<?php

/** @var yii\web\View $this */
/** @var app\models\Author $author */
/** @var app\models\Book[] $books */
/** @var app\models\Subscription|null $subscription */
/** @var app\models\SubscribeForm $subscribeForm */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = $author->full_name;
$this->params['breadcrumbs'][] = ['label' => 'Авторы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="row">
    <div class="col-md-8">
        <h1><?= Html::encode($author->full_name) ?></h1>

        <?php if (empty($books)): ?>
            <p class="text-muted">У этого автора пока нет книг</p>
        <?php else: ?>
            <h3 class="mt-4">Книги автора</h3>
            <ul class="list-group">
                <?php foreach ($books as $book): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <?= Html::a(Html::encode($book->title), ['books/view', 'id' => $book->id]) ?>
                            <span class="text-muted">(<?= $book->year ?>)</span>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Подписка</h5>
            </div>
            <div class="card-body">
                <?php if ($subscription): ?>
                    <p class="text-success">Вы подписаны на этого автора</p>
                <?php else: ?>
                    <p class="text-muted mb-2">Получать SMS о новых книгах</p>
                    <?php $form = ActiveForm::begin(['action' => ['authors/subscribe', 'id' => $author->id]]) ?>
                    
                    <?= $form->field($subscribeForm, 'phone')
                        ->textInput(['placeholder' => '+79991234567', 'maxlength' => 15])
                        ->label(false) ?>
                    
                    <?= Html::submitButton('Подписаться', ['class' => 'btn btn-success btn-sm mt-2']) ?>
                    
                    <?php ActiveForm::end() ?>
                <?php endif; ?>
            </div>
        </div>

        <?php if (Yii::$app->user->can('manageAuthors')): ?>
            <div class="mt-3">
                <?= Html::a('Редактировать', ['update', 'id' => $author->id], ['class' => 'btn btn-primary']) ?>
                <?= Html::a('Удалить', ['delete', 'id' => $author->id], [
                    'class' => 'btn btn-danger',
                    'data' => ['confirm' => 'Вы уверены?', 'method' => 'post'],
                ]) ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= Html::a('← Назад к списку', ['index'], ['class' => 'btn btn-link mt-3']) ?>
