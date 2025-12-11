<?php

namespace app\controllers\user;

use app\controllers\Controller;

class UserController extends Controller
{
    /**
     * @inheritDoc
     */
    protected function behavior()
    {
        parent::behavior();
        // Если пользователь НЕ авторизован перенаправляем его на главную страницу.
        if (!$this->auth->getUserId()) {
            $this->go();
        }
    }

    /**
     * URL: /user
     */
    public function actionIndex()
    {
        echo $this->render('user/index');
    }
}
