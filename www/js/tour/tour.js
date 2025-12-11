"use strict";

(function ($) {
    $(document).ready(
        function () {

            // при ресайзе проверяет размер экрана
            // при ширине экрана 630px+ скрывает меню для мобильных устройств
            // иначе обнуляет навигацию для мобилок
            $(window).on('resize', function () {
                if (window.matchMedia('all and (min-width: 630px)').matches) {
                    $('section').css('display', 'block');
                }
                //else {
                //    $('.mobile-section-heading').next('section').css('display', 'none')
                //        .prev('.mobile-section-heading').children('.toggle').addClass('down-arr').removeClass('up-arr');
                //}
            });

            // открыть галерею при клике по img-галереи или по иконке с камерой
            //$('.tour__top-gallery img, .switch-to-gallery .icon-camera').on('click', function (event) {
            $('.tour__top-gallery img, #show-gallery').on('click', function (event) {
                images.renderGallery(event);
                oftenUsed.scrollToTop($("html, body"));
                oftenUsed.bodyFix($('body'));
            });

            $('#play-video').on('click', function () {

                let videoList = $(this).children('#gallery-video').attr('data-video-id').split(',');

                console.log(videoList[0]);

                if(videoList[0] !== ''){
                    let firstVideo = videoList.shift();

                    let playlist = videoList.join(',');

                    let frame = '<div class="video-box"><span class="delete-clone"></span><iframe width="310" height="190" src="https://www.youtube.com/embed/'
                        + firstVideo + '?controls=1&autoplay=1&rel=0&version=3&loop=1&playlist=' + playlist +'" frameborder="0" allowfullscreen class="video"></iframe></div>'; // создать фрейм и добавить в него ID видео

                    $(this).parent().parent().prepend(frame);
                }
            });

            $('.tour__top-gallery').on('click', '.video-box .delete-clone', function () {
                console.log($(this).parent().remove());
            });

            //todo настроить скрипт только на ширину экрана до 630px
            $('.mobile-section-heading').on('click', function () {
                $(this).next('section').fadeToggle();
                $(this).children('.toggle').toggleClass('down-arr up-arr');
            });

            // аккордеон для статистики программы по дням
            $('.stats__heading').on('click', (function () {
                $(this).children('.toggle').toggleClass('down-arr up-arr').parent().parent().toggleClass('opened');
                $(this).siblings('.stats__content').toggleClass('hide-element');
            }));

            // скрыть/показать содержимое бокса ДЕНЬ
            $('.program__day-box').on('click', function () {
                $(this).children('.day-box__heading').find('.toggle').toggleClass('down-arr up-arr');
                $(this).children('.day-box__min-content').toggleClass('narrow-txt').find('.day-box__title, .day-box__stats, i').toggleClass('hide-element');
                $(this).children('.day-box__max-content').toggleClass('hide-element');
                $(this).children('.day-box__toggle').find('.toggle').toggleClass('hide-element');
            });


            $('#show-contacts').on('click', function (e) {
                ajaxTourObject.getOrganizerContacts(e); // ajax-запрос контактов с организатора
                $(this).addClass('hide-element').prev('div').fadeIn().removeClass('hide-element');
                $('#show-all-tours').css('text-align', 'left');
            });


            $('.extra-costs__title span').on('click', function () {
                $(this).siblings('.toggle').toggleClass('down-arr up-arr')
                    .parent().siblings('.extra-costs__list').fadeToggle()
                    .parent().find('#extra-costs__sum-btn').toggleClass('opened');
            });

            $('#show-contacts').on('click', function (e) {
                tourGetContacts.getOrganizerContacts(e); // ajax-запрос контактов с организатора
                $(this).addClass('hide-element').prev('div').fadeIn().removeClass('hide-element');
                $('#show-all-tours').css('text-align', 'left');
            });

        });


})

(jQuery);
