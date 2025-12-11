<?php

use app\helpers\HtmlHelpers;
use app\Models\program\PrImg;
use app\Models\program\Program;
use app\Models\tour\Tour;
use app\services\Currency;
use app\helpers\PriceHelpers;
use app\helpers\DateHelpers;
use app\Models\Partner;

/** @var $program Program */
/** @var $partner Partner */
/** @var $countryName array */
/** @var $comfort int */
/** @var $dynamic int */
/** @var $meal int */
/** @var $mainImg PrImg */
/** @var $toursCount int */
/** @var $tourPrice number */
/** @var $currencySymbol string */
/** @var $avatar string */
/** @var $typePartner string */

?>

<div class="program-box" data-program-id="<?= $program->id ?>" data-program-status="<?= $program->status ?>">

    <div class="program__image">

        <?php if ($mainImg): ?>
            <?php $src = "//" . HTTP_HOST_IMG . "/images/tours/{$mainImg->partner_id}/{$mainImg->program_id}/big/{$mainImg->img}"; ?>
        <?php else: ?>
            <?php $src = "//" . HTTP_HOST_IMG . "/images/tours/default/big/tour_default.jpg"; ?>
        <?php endif; ?>

        <a href="/programs/<?= $program->id ?>"><img src='<?= $src ?>' alt=''></a>

        <div class="image__bottom-left-tag">
            <?php if ($program->status == Program::STATUS_REJECTED): ?>
                <div class="rejected"></div>
            <?php endif; ?>
            <span><?= $program->duration ?> <?= HtmlHelpers::dayDeclination($program->duration) ?> - от <?= $tourPrice ?> <?= $currencySymbol ?></span>
        </div>

    </div>

    <div class="program__info">

        <div class="program__country"><?= $countryName ?></div>

        <div class="program__name"><a href="/programs/<?= $program->id ?>"><?= $program->name ?></a></div>

        <div class="program__date" style="display: none;">Ближайшая дата
            тура: <?= DateHelpers::getDayMonth($program->min_date) ?> <?= date('Y',
                strtotime($program->min_date)) ?></div>
        <div class="program__tours_count" style="display: none;">Количество активных туров: <?= $toursCount ?></div>
        <div class="program__partner" style="display: none;">
            <div>Тип партнера: <?= $typePartner ?> </div>
            <div>Название партнера: <?= $partner->name_profile ?></div>
            <img src="<?= $avatar ?>" alt="">
        </div>

        <div class="program__stats">

            <div class="program__comfort">
                <span><?= $comfort ?></span>
                <span class="slash-txt">3</span>
                <span class="txt-small-narrow">комфорт</span>
            </div>

            <div class="program__dynamics">
                <span><?= $dynamic ?></span>
                <span class="slash-txt">3</span>
                <span class="txt-small-narrow">динамика</span>
            </div>

            <div class="program__meal">
                <span><?= $meal ?></span>
                <span class="slash-txt">3</span>
                <span class="txt-small-narrow">питание</span>
            </div>

        </div>

    </div>

</div>