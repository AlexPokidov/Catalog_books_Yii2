<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Author;

class ReportController extends Controller
{
    public function actionTopAuthors()
    {
        $year = Yii::$app->request->get('year', date('Y'));
        $availableYears = $this->getAvailableYears();

        if (!empty($availableYears) && !in_array($year, $availableYears)) {
            $year = max($availableYears);
        }

        $topAuthors = Author::getTopAuthorsByYear($year);

        return $this->render('top-authors', [
            'topAuthors' => $topAuthors,
            'year' => $year,
            'availableYears' => $availableYears,
        ]);
    }

    private function getAvailableYears()
    {
        return (new \yii\db\Query())
            ->select('year')
            ->from('book')
            ->distinct()
            ->orderBy('year DESC')
            ->column();
    }
}
