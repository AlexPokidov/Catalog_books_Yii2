<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

use yii\helpers\Html;
use yii\widgets\LinkPager;

$this->title = 'Книги';
?>

<h1 class="mb-4"><?= Html::encode($this->title) ?></h1>

<?php if (empty($dataProvider->models)): ?>
    <p class="text-muted">Книг пока нет</p>
<?php else: ?>
    <div class="row">
        <?php foreach ($dataProvider->models as $book): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <?php if ($book->photo): ?>
                        <img src="<?= $book->photo ?>" class="card-img-top" alt="<?= Html::encode($book->title) ?>" style="height: 250px; object-fit: cover;">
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

    <div class="d-flex justify-content-center">
        <?= LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
    </div>
<?php endif; ?>
