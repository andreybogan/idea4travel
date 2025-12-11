<?php

namespace app\widgets\header;

use app\base\Widget;

class HeaderRightWidget extends Widget
{
    public function run()
    {
        echo $this->render('header/views/header_right', ['user' => $this->user]);
    }
}
