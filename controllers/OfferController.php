<?php

namespace app\controllers;

class OfferController extends Controller
{
    /**
     * URL: /offer
     */
    public function actionIndex()
    {
        echo $this->render('offer/index');
    }
}
