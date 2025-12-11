<?php

use app\widgets\program\ProgramCard;
use app\services\ProgramFilter;

/* @var $errors */
/* @var $programs array */

$this->title = "Каталог туров";
$this->description = "Каталог туров";

$this->cssFiles = ['catalog/catalog.css'];
$this->jsFiles = [
    //'organizer/organizer_common.js',
    //'organizer/organizer_programs.js',
    //'ajax/program/create_program.js',
    //'ajax/tour/tour-ajax.js',
];

// Вычисляем дату старта нового тура.
$date = new DateTime();
$dateStartMin = $date->add(new DateInterval('P2D'));
$dateStartMinString = $dateStartMin->format('Y-m-d');

// Получаем тип сортировки из get запроса.
$sort = $_GET['sort'] ?? ProgramFilter::SORT_DEFAULT;

?>

<section class="container organizer__programs">

    <div style="margin: 24px 0;">
        <a href="/catalog?sort=min_date" class="<?php if ($sort == 'min_date'): ?> bold <?php endif; ?>">Ближайшие</a>&nbsp;|&nbsp;
        <a href="/catalog?sort=new" class="<?php if ($sort == 'new'): ?> bold <?php endif; ?>">Новинки</a>&nbsp;|&nbsp;
        <a href="/catalog?sort=min_price" class="<?php if ($sort == 'min_price'): ?> bold <?php endif; ?>">Цена по
            возрастанию</a>&nbsp;|&nbsp;
        <a href="/catalog?sort=max_price" class="<?php if ($sort == 'max_price'): ?> bold <?php endif; ?>">Цена по
            убыванию</a>
    </div>

    <div class="programs__block">
        <?php if (empty($programs)): ?>
            <div class="no-programs">На данный момент нет активных туров</div>
        <?php else: ?>
            <?php foreach ($programs as $program): ?>
                <?php new ProgramCard(['program' => $program]); ?>
            <?php endforeach; ?>
        <?php endif; ?>

    </div>

</section>