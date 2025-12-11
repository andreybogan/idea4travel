<?php

$this->jsFiles = ['ajax/organizer/autocomplete-reg-fact.js'];

use app\base\App;
use app\services\ProgramFilter;
use app\Models\tour\Tour;
use app\Models\program\Program;

$request = App::get()->request;
$auth = App::get()->auth;
$db = App::get()->db;

/** @var null|string $error */
$error = null;

/** @var int $programId Получаем Id программы */
$programId = $_POST['program_id'];

//----------------------------------------------------------------------------------

//'pattern' => '#^[/]?(?:catalog)[[/]?]?$#',
//$get = "/catalog?label=gen173&sid=528&sb=1&sb_lp=1&src=index&src_elem=sb";
$get = "/catalog";

//$pattern = '#^[/]?(?:catalog)[[/]?(?:\?).*?)?]?$#';
//$pattern = '#^[/]?(?:catalog)[?([a-z0-9-]+=[.]+)+]?$#';
//$pattern = '#^[/]?(?:catalog)(?([a-z0-9-]+=(.)]))?$#';
//$pattern = '#^[/]?(?:catalog)[[?]([a-z0-9_]+[=][a-z0-9_]+)]?$#';
$pattern = '#^[/]?(?:catalog)(?:[?]([a-z0-9_]+[=][a-z0-9_]+))?$#';
//preg_match($pattern, $get, $match);
$a = preg_match($pattern, $get,$match);
//var_dump(preg_match($pattern, $get, $match));
var_dump($a);
var_dump($match);
exit;
// Переданное значение сортировки.
$sort = 'new';

// Значение по умолчанию: ближайшие.
$orderBy = 'min_date';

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

$sql = "SELECT MIN(t.price_compare) min_price, MIN(t.start_at) min_date, MIN(t.created_at) new, p.*
FROM tours t JOIN programs p on t.program_id = p.id
WHERE t.price IS NOT NULL
  AND t.price != 0
  AND t.price_compare IS NOT NULL
  AND t.price_compare != 0
AND t.t_status_admin_id = 3
GROUP BY t.program_id
ORDER BY {$orderBy}";

var_dump($sql, '-----------------------------------');

$result = $db->queryArrObject($sql, Program::class);

foreach ($result as $item){
    var_dump($item->min_price);
    var_dump($item->min_date);
    var_dump($item->id);
    var_dump($item->name);
    var_dump('---------------------------------');
}
