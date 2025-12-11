<?php

namespace app\services;

use app\base\App;

class Geo
{
    /** @var Db */
    protected $db;

    /**
     * Geo constructor.
     */
    public function __construct()
    {
        $this->db = App::get()->db;
    }

    /**
     * Метод возвращает массив стран.
     * @return array Массив стран.
     */
    public function getCountry(): array
    {
        if (empty($this->arrCountry)) {
            // Получаем массив всех городов отсортированных по имени.
            $sql = "SELECT name, id FROM pb_country GROUP BY name";

            return $this->db->queryAll($sql);
        }

        return $this->arrCountry;
    }

    /**
     * Получаем данные по городу из основной базы.
     * @param int|null $id
     * @return mixed
     */
    public function getCity(?int $id)
    {
        if (is_null($id)) {
            return false;
        }

        $sql = "SELECT * FROM pb_city WHERE id = :id";
        return $this->db->queryOne($sql, [':id' => $id]);
    }


    /**
     * Получаем данные по региону из основной базы.
     * @param int|null $id
     * @return mixed
     */
    public function getArea(?int $id)
    {
        if (is_null($id)) {
            return false;
        }

        $sql = "SELECT * FROM pb_area WHERE id = :id";
        return $this->db->queryOne($sql, [':id' => $id]);
    }

    /**
     * Получаем название города из основной базы.
     * @param int|null $id
     * @return mixed
     */
    public function getCityName(?int $id)
    {
        if (is_null($id)) {
            return '';
        }

        $sql = "SELECT name FROM pb_city WHERE id = :id";
        $result = $this->db->queryOne($sql, [':id' => $id]);

        return $result['name'];
    }

    public function getCountryName(?string $id) {
        if (is_null($id)) {
            return '';
        }

        $sql = "SELECT name FROM pb_country WHERE id = :id";
        $result = $this->db->queryOne($sql, [':id' => $id]);

        return $result['name'];
    }
}