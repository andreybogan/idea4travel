<?php

use app\services\renderer\TemplateRenderer;

/* @var $errors */
/* @var $this TemplateRenderer */

$this->title = "Главная страница сайта ideas4travel.ru";
$this->description = "Главная страница сайта ideas4travel.ru";

$this->cssFiles = ['index/index.css'];
//$this->jsFiles = ['partnership/partnership.js'];

?>

<div class="container">

    <section class="main-image">
        <h1></h1>
        <h2></h2>
    </section>

    <section class="container how-it-works">

        <div class="how-it-works__box">
            <div class="how-it-works__where-to-go"></div>
            <h3>Не знаешь как провести отпуск?</h3>
            <p>Здесь ты найдешь массу идей для будущего путешествия!
                Долой поиск туров по странам! Ищи приключения по своим увлечениям,
                по ожидаемым впечатлениям, по интересным тебе местам и активностям.</p>
        </div>

        <div class="how-it-works__box">
            <div class="how-it-works__how-to-choose"></div>
            <h3>Как выбрать лучшее предложение?</h3>
            <p>Просто сохраняй понравившиеся предложения и используй опцию "Сравнить", чтобы
                сравнивать путешествия по ценам, скрытым затратам, по наличию
                активностей и других доп.услуг.</p>
        </div>

        <div class="how-it-works__box">
            <div class="how-it-works__subscribe"></div>
            <h3>Нет подходящих вариантов?</h3>
            <p>Подпишись на интересующие направления и активности. Мы свистнем, как только по твоим интересам
                появятся новые предложения.</p>
        </div>
    </section>

    <!--Коллекции-->
    <section class="container">
        <!--<div class="collections">
                <div class="collection-box-A">
                    <div class="collection-image-1"><a href="#">Куда поехать без визы<i class="icofont-simple-right"></i></a></div>
                    <div class="collection-image-2"><a href="#">На майские праздники<i class="icofont-simple-right"></i></a></div>
                 </div>

                <div class="collection-box-B">
                    <div class="collection-image-3"><a href="#">По чудесам света<i class="icofont-simple-right"></i></a></div>
                    <div class="collection-image-4"><a href="#">Незнакомая Европа<i class="icofont-simple-right"></i></a></div>
                </div>
        </div>-->
    </section>

    <!--Популярные туры-->
    <section class="container">
        <div class="popular-tours"></div>
    </section>

</div>
