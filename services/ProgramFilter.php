<?php

namespace app\services;

use app\base\App;
use app\Models\program\Program;
use app\Models\tour\Tour;

/**
 * Данный сервис реализует фильтрацию программ в зависимости от получаемых от пользоателя запросов.
 * Class ProgramFilter
 * @package app\services
 */
class ProgramFilter
{
    // Сортировка по умолчанию.
    const SORT_DEFAULT = 'min_date';

    // Соединение с базой данных.
    private $db;
    // Инициализируем переменную вывода результата.
    private $result = [];
    // Параметры фильтров из get запроса.
    private $params;
    // ID отфильтрованных программ по которым будет выборка.
    private $program_ids = null;
    // Статус программы по которому будет вестись выборка.
    private $status = Tour::STATUS_PUBLISHED;

    /**
     * ProgramFilter constructor.
     * @param array $params
     */
    public function __construct(array $params = [])
    {
        $this->params = $params;
        $this->db = App::get()->db;
    }

    /**
     * Метод возвращает список либо список всех опубликованных программ, либо программ из списка выбранных ID программ.
     * @return array
     */
    public function get(): array
    {
        $sort = $this->params['sort'] ?? '';
        // Проверяем и получаем значение сортировки переданное через get запрос.
        if ($this->params['sort'] && in_array($sort, ['new', 'min_price', 'max_price', 'min_date',])) {
            $sort = $this->params['sort'];
        } else {
            $sort = self::SORT_DEFAULT;
        }

        // Ближайшие туры. Задается по умолчанию.
        if ($sort == 'min_date' || $sort == '') {
            $orderBy = 'min_date';
        }

        // Новые.
        if ($sort == 'new') {
            $orderBy = 'new';
        }

        // Цена по возрастанию.
        if ($sort == 'min_price') {
            $orderBy = 'min_price';
        }

        // Цена по убыванию.
        if ($sort == 'max_price') {
            $orderBy = 'min_price desc';
        }

        // Если есть ID отфильтрованных программ, то выборку делаем по ним.
        $isProgramIds = $this->program_ids ? " AND p.id IN (" . implode($this->program_ids, ',') . ")" : '';

        $sql = "SELECT MIN(t.price_compare) min_price, MIN(t.start_at) min_date, MIN(t.created_at) new, p.*
                FROM tours t JOIN programs p on t.program_id = p.id
                WHERE t.price IS NOT NULL
                    AND t.price != 0
                    AND t.price_compare IS NOT NULL
                    AND t.price_compare != 0
                    AND t.t_status_admin_id = :status
                    {$isProgramIds}
                GROUP BY t.program_id
                ORDER BY {$orderBy}";

        return $this->db->queryArrObject($sql, Program::class, [':status' => $this->status]);
    }
}
