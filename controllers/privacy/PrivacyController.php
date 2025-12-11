<?php

namespace app\controllers\privacy;

use app\controllers\Controller;

class PrivacyController extends Controller
{
    /**
     * URL: /privacy-policy
     */
    public function actionIndex()
    {
        echo $this->render('privacy/index');
    }
}