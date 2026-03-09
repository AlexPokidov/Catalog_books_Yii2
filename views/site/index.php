<?php

/** @var yii\web\View $this */
/** @var app\models\Book[] $recentBooks */
/** @var app\models\Author[] $authors */

use yii\helpers\Html;

$this->title = 'Каталог книг';
?>

<h1 class="mb-4">Добро пожаловать в каталог книг</h1>

<div class="row">
    <div class="col-md-8">
        <h2 class="mb-3">Новые поступления</h2>
        <?php if (empty($recentBooks)): ?>
            <p class="text-muted">Книг пока нет</p>
        <?php else: ?>
            <div class="row">
                <?php foreach ($recentBooks as $book): ?>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100">
                            <?php if ($book->photo): ?>
                                <img src="<?= $book->photo ?>" class="card-img-top" alt="<?= Html::encode($book->title) ?>" style="height: 200px; object-fit: cover;">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?= Html::encode($book->title) ?></h5>
                                <p class="card-text text-muted"><?= $book->year ?></p>
                                <?php if ($book->authors): ?>
                                    <p class="card-text small">
                                        Авторы: <?= implode(', ', array_column($book->authors, 'full_name')) ?>
                                    </p>
                                <?php endif; ?>
                                <?= Html::a('Подробнее', ['books/view', 'id' => $book->id], ['class' => 'btn btn-sm btn-primary']) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Все авторы</h5>
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach (array_slice($authors, 0, 10) as $author): ?>
                    <li class="list-group-item">
                        <?= Html::a(Html::encode($author->full_name), ['authors/view', 'id' => $author->id]) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="card-body">
                <?= Html::a('Все авторы', ['authors/index'], ['class' => 'btn btn-sm btn-outline-primary']) ?>
            </div>
        </div>
    </div>
</div>
