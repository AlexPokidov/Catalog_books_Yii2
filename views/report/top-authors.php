<?php

/** @var yii\web\View $this */
/** @var array $topAuthors */
/** @var int $year */
/** @var array $availableYears */

use yii\helpers\Html;
use yii\bootstrap5\Html as BootstrapHtml;

$this->title = 'Топ авторов';
?>

<h1 class="mb-4">Топ-10 авторов по году</h1>

<div class="mb-4">
    <?= BootstrapHtml::beginForm([''], 'get', ['class' => 'row g-2 align-items-center']) ?>
    <div class="col-auto">
        <label for="year" class="col-form-label">Год:</label>
    </div>
    <div class="col-auto">
        <select name="year" id="year" class="form-select">
            <?php foreach ($availableYears as $y): ?>
                <option value="<?= $y ?>" <?= $y == $year ? 'selected' : '' ?>><?= $y ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-auto">
        <?= BootstrapHtml::submitButton('Показать', ['class' => 'btn btn-primary']) ?>
    </div>
    <?= BootstrapHtml::endForm() ?>
</div>

<?php if (empty($topAuthors)): ?>
    <p class="text-muted">За <?= $year ?> год книг нет</p>
<?php else: ?>
    <table class="table table-striped">
        <thead>
            <tr>
                <th style="width: 50px;">#</th>
                <th>Автор</th>
                <th style="width: 150px;" class="text-end">Книг</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($topAuthors as $index => $author): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= Html::a(Html::encode($author['full_name']), ['authors/view', 'id' => $author['id']]) ?></td>
                    <td class="text-end"><strong><?= $author['books_count'] ?></strong></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
