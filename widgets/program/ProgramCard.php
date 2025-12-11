<?php

namespace app\widgets\program;

use app\base\App;
use app\base\Widget;
use app\helpers\PriceHelpers;
use app\Models\Partner;
use app\Models\program\PrCountry;
use app\Models\program\PrImg;
use app\Models\program\Program;
use app\Models\tour\Tour;
use ReflectionException;

class ProgramCard extends Widget
{
    /**
     * @throws ReflectionException
     */
    public function run()
    {
        // Получаем объект Geo.
        $geo = App::get()->geo;

        // Получаем массив городов.
        $countriesArr = $geo->getCountry();

        /** @var Program $program - Получаем объект текущей программы */
        $program = $this->params['program'];

        /** @var Partner $partner */
        $partner = (new Partner())->getOne($program->partner_id);

        // Получаем id всех стран программы.
        $arrCountryProgram = (new PrCountry())->getArrCountriesId($program->id);
        // Получаем массив из id.
        $arrCountryId = [];
        foreach ($arrCountryProgram as $val) {
            $arrCountryId[] = $val['country_id'];
        }

        // Получаем названия стран.
        $countryName = [];
        foreach ($countriesArr as $val) {
            if (in_array($val['id'], $arrCountryId)) {
                $countryName[] = $val['name'];
            }
        }

        // Получаем комфорт.
        $comfort = 0;
        foreach (Program::getArrComfort() as $key => $val) {
            if ($val['id'] == $program->comfort_id) {
                $comfort = $val['value'];
            }
        }

        // Получаем динамику.
        $dynamic = 0;
        foreach (Program::getArrDynamic() as $key => $val) {
            if ($val['id'] == $program->dynamic_id) {
                $dynamic = $val['value'];
            }
        }

        // Получаем питание.
        $meal = 0;
        foreach (Program::getArrMeals() as $key => $val) {
            if ($val['id'] == $program->meal_id) {
                $meal = $val['value'];
            }
        }

        // Получаем заглавное фото.
        $mainImg = (new PrImg())->getOne([
            'partner_id' => $program->partner_id,
            'program_id' => $program->id,
            'type' => 'main',
            'deleted' => 0
        ]);

        // Получаем количество активных туров.
        $tours = (new Tour())->getAllWhere([
            'program_id' => $program->id,
            't_status_admin_id' => Tour::STATUS_PUBLISHED
        ]);

        // Получаем объект валют.
        $currency = App::get()->currency;

        // ID валюты выбранной пользователем для отображения
        $getUserCurrencyID = $currency->getUserCurrencyID();
        // Получаем стоимость тура в зависимости от вабранной пользователем валюты.
        $tourPrice = $currency->convertFormat($program->min_price, 'RUB',
            $getUserCurrencyID);
        // Получаем символ выбранной пользователем валюты.
        $currencySymbol = $currency->$getUserCurrencyID['symbol'];

        // Получаем аватарку партнера.
        if ($partner->avatar) {
            $avatar = "//" . HTTP_HOST_IMG . "/images/avatars/mini/{$partner->avatar}";
        } else {
            $avatar = "//" . HTTP_HOST_IMG . "/images/avatars/mini/avatar.png";
        }

        // Получаем тип партнера.
        if ($partner->getPartnerType()->id == Partner::PARTNER_TYPE_OPERATOR) {
            $typePartner = Partner::ARR_PARTNER_TYPE[$partner->getPartnerType()->id] . ', ' . $partner->getProfile()->rto_number;
        } elseif (in_array($partner->getPartnerType()->id,
            [Partner::PARTNER_TYPE_AGENCY, Partner::PARTNER_TYPE_PERSON, Partner::PARTNER_TYPE_COMPANY])) {
            $typePartner = Partner::ARR_PARTNER_TYPE[$partner->getPartnerType()->id];
        } else {
            $typePartner = 'Компания';
        }

        echo $this->render('program/views/card',
            [
                'program' => $program,
                'partner' => $partner,
                'countryName' => implode(', ', $countryName),
                'comfort' => $comfort,
                'dynamic' => $dynamic,
                'meal' => $meal,
                'mainImg' => $mainImg,
                'toursCount' => count($tours),
                'tourPrice' => $tourPrice,
                'currencySymbol' => $currencySymbol,
                'avatar' => $avatar,
                'typePartner' => $typePartner,
            ]
        );
    }
}
