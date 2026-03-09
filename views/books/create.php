<?php

/** @var yii\web\View $this */
/** @var app\models\Book $model */
/** @var app\models\Author[] $authors */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Добавить книгу';
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<h1><?= Html::encode($this->title) ?></h1>

<div class="row">
    <div class="col-md-8">
        <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]) ?>

        <?= $form->field($model, 'title') ?>

        <?= $form->field($model, 'year') ?>

        <?= $form->field($model, 'isbn') ?>

        <?= $form->field($model, 'description')->textarea(['rows' => 5]) ?>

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
