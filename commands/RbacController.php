<?php

namespace app\commands;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use app\models\User;

class RbacController extends Controller
{
    public function actionAssign($username, $role)
    {
        $user = User::findByUsername($username);
        if (!$user) {
            $this->stderr("Пользователь '{$username}' не найден\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }

        $auth = Yii::$app->authManager;
        $roleObj = $auth->getRole($role);
        if (!$roleObj) {
            $this->stderr("Роль '{$role}' не найдена\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }

        $auth->revokeAll($user->id);
        $auth->assign($roleObj, $user->id);

        $this->stdout("Пользователю '{$username}' назначена роль '{$role}'\n");
        return ExitCode::OK;
    }

    public function actionCreateUser($username, $email, $password, $role = 'guest')
    {
        $user = new User();
        $user->username = $username;
        $user->email = $email;
        $user->setPassword($password);
        $user->generateAuthKey();

        if (!$user->save()) {
            $this->stderr("Ошибка создания пользователя: " . json_encode($user->errors) . "\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }

        $auth = Yii::$app->authManager;
        $roleObj = $auth->getRole($role);
        if ($roleObj) {
            $auth->assign($roleObj, $user->id);
        }

        $this->stdout("Пользователь '{$username}' создан с ролью '{$role}'\n");
        return ExitCode::OK;
    }
}
