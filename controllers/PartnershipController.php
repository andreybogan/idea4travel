<?php

namespace app\controllers;

class PartnershipController extends Controller
{
    /**
     * URL: /partnership
     */
    public function actionIndex()
    {
        echo $this->render('partnership/index');
    }
}