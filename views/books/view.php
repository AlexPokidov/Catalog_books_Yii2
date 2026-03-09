<?php

/** @var yii\web\View $this */
/** @var app\models\Book $model */

use yii\helpers\Html;

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="row">
    <div class="col-md-4">
        <?php if ($model->photo): ?>
            <img src="<?= $model->photo ?>" class="img-fluid" alt="<?= Html::encode($model->title) ?>">
        <?php else: ?>
            <div class="bg-light text-center py-5">
                <span class="text-muted">Нет фото</span>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-md-8">
        <h1><?= Html::encode($model->title) ?></h1>

        <table class="table">
            <tr>
                <th style="width: 150px;">Год выпуска</th>
                <td><?= $model->year ?></td>
            </tr>
            <tr>
                <th>ISBN</th>
                <td><?= $model->isbn ?: '—' ?></td>
            </tr>
            <tr>
                <th>Авторы</th>
                <td>
                    <?php if ($model->authors): ?>
                        <?= implode(', ', array_map(function($a) {
                            return Html::a(Html::encode($a->full_name), ['authors/view', 'id' => $a->id]);
                        }, $model->authors)) ?>
                    <?php else: ?>
                        —
                    <?php endif; ?>
                </td>
            </tr>
        </table>

        <?php if ($model->description): ?>
            <h3>Описание</h3>
            <p><?= nl2br(Html::encode($model->description)) ?></p>
        <?php endif; ?>

        <?php if (Yii::$app->user->can('manageBooks')): ?>
            <div class="mt-4">
                <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger',
                    'data' => ['confirm' => 'Вы уверены?', 'method' => 'post'],
                ]) ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= Html::a('← Назад к списку', ['index'], ['class' => 'btn btn-link mt-3']) ?>
