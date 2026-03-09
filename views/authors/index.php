<?php

/** @var yii\web\View $this */
/** @var app\models\Author[] $authors */

use yii\helpers\Html;

$this->title = 'Авторы';
?>

<h1 class="mb-4"><?= Html::encode($this->title) ?></h1>

<?php if (empty($authors)): ?>
    <p class="text-muted">Авторов пока нет</p>
<?php else: ?>
    <div class="row">
        <?php foreach ($authors as $author): ?>
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            <?= Html::a(Html::encode($author->full_name), ['view', 'id' => $author->id]) ?>
                        </h5>
                        <p class="card-text text-muted">
                            Книг: <?= $author->books ? count($author->books) : 0 ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
