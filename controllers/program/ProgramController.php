<?php

namespace app\controllers\program;

use app\base\App;
use app\controllers\Controller;
use app\Models\Partner;
use app\Models\program\Program;

class ProgramController extends Controller
{
    /**
     * URL: /program
     */
    public function actionIndex()
    {
        echo $this->render('program/index');
    }

    /**
     * URL: /programs/<id>
     */
    public function actionPreview()
    {
        // Получаем из url ID программы
        $program_id = App::get()->request->getUrlParams()['id'];
        $program = (new Program())->getOne($program_id);
        /** @var Partner $partner */
        $partner = (new Partner())->getOne($program->partner_id);

        echo $this->render('program/preview', ['program' => $program, 'partner' => $partner]);
    }
}
