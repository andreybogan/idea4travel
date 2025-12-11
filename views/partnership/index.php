<?php

use app\services\renderer\TemplateRenderer;

/* @var $errors */
/* @var $this TemplateRenderer */

$this->title = "Организаторам";
$this->description = "Описание страницы Организаторам";

$this->cssFiles = ['partnership/partnership.css'];
//$this->jsFiles = ['partnership/partnership.js'];

?>

<div class="container">

    <section class="partnership">

        <h2 class="block-title">Приглашаем&nbsp;к&nbsp;сотрудничеству</h2>

        <div class="content-block">
            <h4>Гидов&nbsp;и&nbsp;трэвел-экспертов</h4>
            <p>Планируете организовать групповое путешествие, но не готовы отдавать агрегатору комиссию за переданный
                заказ? Разместите информацию на сайте и общайтесь с заинтересованными людьми напрямую без
                посредников.</p>
        </div>

        <div class="content-block">
            <h4>Организаторов&nbsp;авторских&nbsp;туров</h4>
            <p>Привлекайте именно ту целевую аудиторию для которой разработано ваше путешествие. Удобная система фильтров
                и тегов поможет выделить и подчеркнуть уникальность вашего предложения среди прочих.</p>
        </div>

        <div class="content-block">
            <h4>Туроператоров&nbsp;активных&nbsp;туров</h4>
            <p>Все ваши программы и расписание туров в одном месте. Легко управлять ценами и условиями бронирования на
                разные даты в рамках одной программы тура.</p>
        </div>

        <div class="content-block">
            <h4>Турагентства</h4>
            <p>Запланирован групповой тур на конкретную дату и в нем еще есть свободные места? Разместите публикацию о туре и
                получайте новых клиентов.</p>
        </div>

        <div class="btn-blue">
            <!--            <a href="//partner.<? /*= $_SERVER['SERVER_NAME'] */ ?>/auth/auth-signup" target="_blank">В&nbsp;кабинет&nbsp;организатора</a>-->
            <a href="//partner.<?= $_SERVER['SERVER_NAME'] ?>/auth/auth-signup">В&nbsp;кабинет&nbsp;организатора</a>
        </div>

        <div class="content-block">
            <a href="/offer" class="link">Договор-оферта&nbsp;для&nbsp;организатора</a>
        </div>



    </section>

</div>