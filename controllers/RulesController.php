<?php

namespace app\controllers;

class RulesController extends Controller
{
    /**
     * URL: /rules
     */
    public function actionIndex()
    {
        echo $this->render('rules/index');
    }
}
