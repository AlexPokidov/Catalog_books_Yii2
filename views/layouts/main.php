<?php

use app\assets\AppAsset;
use app\widgets\Alert\Alert;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<header>
    <?php
    NavBar::begin([
        'brandLabel' => Yii::$app->name,
        'brandUrl' => Yii::$app->homeUrl,
        'options' => ['class' => 'navbar-expand-md navbar-dark bg-dark']
    ]);
    
    $menuItems = [
        ['label' => 'Книги', 'url' => ['/books/index']],
        ['label' => 'Авторы', 'url' => ['/authors/index']],
        ['label' => 'Топ авторов', 'url' => ['/report/top-authors']],
    ];
    
    if (Yii::$app->user->can('manageBooks')) {
        $menuItems[] = ['label' => 'Добавить книгу', 'url' => ['/books/create']];
    }
    if (Yii::$app->user->can('manageAuthors')) {
        $menuItems[] = ['label' => 'Добавить автора', 'url' => ['/authors/create']];
    }
    
    if (Yii::$app->user->isGuest) {
        $menuItems[] = ['label' => 'Вход', 'url' => ['/auth/login']];
        $menuItems[] = ['label' => 'Регистрация', 'url' => ['/auth/signup']];
    } else {
        $menuItems[] = '<li class="nav-item">'
            . Html::beginForm(['/auth/logout'])
            . Html::submitButton(
                'Выход (' . Yii::$app->user->identity->username . ')',
                ['class' => 'nav-link btn btn-link']
            )
            . Html::endForm()
            . '</li>';
    }
    
    echo Nav::widget([
        'options' => ['class' => 'navbar-nav'],
        'items' => $menuItems,
    ]);
    
    NavBar::end();
    ?>
</header>

<main class="py-4">
    <div class="container">
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>
</main>

<footer class="py-3 bg-light mt-auto">
    <div class="container text-center text-muted">
        <p>&copy; Каталог книг <?= date('Y') ?></p>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
