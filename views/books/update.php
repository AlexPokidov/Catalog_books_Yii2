<?php

/** @var yii\web\View $this */
/** @var app\models\Book $model */
/** @var app\models\Author[] $authors */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Редактировать книгу';
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>

<h1><?= Html::encode($this->title) ?></h1>

<div class="row">
    <div class="col-md-8">
        <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]) ?>

        <?= $form->field($model, 'title') ?>

        <?= $form->field($model, 'year') ?>

        <?= $form->field($model, 'isbn') ?>

        <?= $form->field($model, 'description')->textarea(['rows' => 5]) ?>

        <?php if ($model->photo): ?>
            <div class="mb-3">
                <img src="<?= $model->photo ?>" alt="<?= Html::encode($model->title) ?>" style="max-height: 200px;">
            </div>
        <?php endif; ?>

        <?= $form->field($model, 'photoFile')->fileInput() ?>

        <?= $form->field($model, 'authorIds')->checkboxList(
            \yii\helpers\ArrayHelper::map($authors, 'id', 'full_name'),
            ['separator' => '<br>']
        ) ?>

        <div class="form-group">
            <?= Html::submitButton('Сохранить', ['class' => 'btn btn-primary']) ?>
        </div>

        <?php ActiveForm::end() ?>
    </div>
</div>
