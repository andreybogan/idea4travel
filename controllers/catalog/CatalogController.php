<?php

namespace app\controllers\catalog;

use app\base\App;
use app\controllers\Controller;
use app\services\ProgramFilter;

class CatalogController extends Controller
{
    /**
     * URL: /catalog
     */
    public function actionIndex()
    {
        $programs = (new ProgramFilter($_GET))->get();

        echo $this->render('catalog/index', ['programs' => $programs]);
    }

}
