<?php

namespace app\components;

use Yii;
use yii\base\Component;
use yii\base\InvalidConfigException;

class SmsPilot extends Component
{
    public $apiKey;

    public function init()
    {
        parent::init();
        if (!$this->apiKey) {
            throw new InvalidConfigException('API key для SMSpilot не настроен');
        }
    }

    public function send($phone, $message)
    {
        $url = 'https://smspilot.ru/api.php';
        $params = [
            'send' => $message,
            'to' => $phone,
            'api_key' => $this->apiKey,
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200 && $response) {
            Yii::info("SMS отправлено на {$phone}: {$response}", 'smspilot');
            return true;
        }

        Yii::error("Ошибка отправки SMS на {$phone}: {$response}", 'smspilot');
        return false;
    }
}
