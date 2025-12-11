<?php


namespace app\controllers;


class AjaxController extends Controller
{
    public function actionIndex()
    {
        echo $this->render('ajax', [], false);
    }

    /**
     * URL: /ajax/autocomplete
     * Подгрузка городов.
     */
    public function actionAutocomplete()
    {
        echo $this->render('ajax/organizer/autocomplete', [], false);
    }

    /**
     * URL: /ajax/new-password
     * Проверка и сохранение нового пароля
     */
    public function actionNewPassword()
    {
        echo $this->render('ajax/organizer/new-password', [], false);
    }

}