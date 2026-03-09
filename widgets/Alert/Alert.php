<?php

namespace app\widgets\Alert;

use yii\bootstrap5\Widget;
use yii\bootstrap5\Html;

class Alert extends Widget
{
    public function run()
    {
        $session = \Yii::$app->session;
        $flashes = [];

        foreach (['success', 'danger', 'warning', 'info'] as $type) {
            $messages = $session->getFlash($type, [], true);
            foreach ((array)$messages as $message) {
                $flashes[] = $this->renderAlert($message, $type);
            }
        }

        return implode("\n", $flashes);
    }

    private function renderAlert($message, $type)
    {
        return Html::tag('div', $message, [
            'class' => "alert alert-{$type} alert-dismissible fade show",
            'role' => 'alert',
        ]) . Html::button('&times;', [
            'type' => 'button',
            'class' => 'btn-close',
            'data-bs-dismiss' => 'alert',
            'aria-label' => 'Close',
        ]);
    }
}
