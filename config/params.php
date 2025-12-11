<?php

// Пути.
define("DOCUMENT_ROOT", __DIR__ . "/../");
define("WWW_DIR", __DIR__ . "/../www/");
define("SERVICES_DIR", __DIR__ . "/../services/");
define("VIEWS_DIR", __DIR__ . "/../views/");
define("VIEWS_WIDGETS_DIR", __DIR__ . "/../widgets/");
define("CSS_DIR", WWW_DIR . "/css/");
define("JS_DIR", WWW_DIR . "/js/");
define("IMG_DIR", WWW_DIR . "/images/");

define("EMAIL_SUPPORT", "support@ideas4.travel");

// Базы данных кабинета партнера.
define("DB_P_USERS", "m_users");
define("DB_P_AUTH_KEYS", "m_auth_keys");
define("DB_P_AUTH_LOGS", "m_auth_logs");

// Подключение к MySQL и другие константы в зависимости от локали.
if ($_SERVER["REMOTE_ADDR"] == "127.0.0.1") {
    define("MYSQL_DRIVER", "mysql");
    define("MYSQL_CHARSET", "utf8");
    define("MYSQL_HOST", "localhost");
    define("MYSQL_LOGIN", "root");
    define("MYSQL_PASS", "");
    define("MYSQL_DB", "i4t");

    define("HTTP_HOST_IMG", "partner.ideas4travel.loc");
} elseif ($_SERVER["SERVER_NAME"] == "ideas100travel.ru") {
    define("MYSQL_DRIVER", "mysql");
    define("MYSQL_CHARSET", "utf8");
    define("MYSQL_HOST", "localhost");
    define("MYSQL_LOGIN", "u0748865_partner");
    define("MYSQL_PASS", "PeM34oN7seKr");
    define("MYSQL_DB", "u0748865_partner");

    define("HTTP_HOST_IMG", "partner.ideas100travel.ru");
} elseif ($_SERVER["SERVER_NAME"] == "ideas4travel.ru") {
    define("MYSQL_DRIVER", "mysql");
    define("MYSQL_CHARSET", "utf8");
    define("MYSQL_HOST", "localhost");
    define("MYSQL_LOGIN", "u0863851_partner");
    define("MYSQL_PASS", "AeL74oN9seKr");
    define("MYSQL_DB", "u0863851_partner");

    define("HTTP_HOST_IMG", "partner.ideas4travel.ru");
}
