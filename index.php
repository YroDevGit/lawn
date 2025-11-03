<?php
session_start();
include "db/connect.php";
include "db/DB.php";
define("root", "/");
define("page", "pages/");


define("tblplot", "phase3");
define("tblgrave", "grave");
define("tblbooking", "booking");
define('tblservices', 'services');
define('tblpricelist', 'lawn_pricelist');


$page = $_GET['page'] ?? "admin";
$controller = $_GET['route'] ?? null;

if (! $page) {
    throw new Exception("Page not found.!");
}

function now($dateformat = "Y-m-d H:i:s")
{
    return date($dateformat);
}

function response(array|null $data, int $status = 200)
{
    header('Content-Type: application/json');
    http_response_code($status);
    echo json_encode($data);
    exit;
}

if (! function_exists("post")) {
    function post(string $inputname)
    {
        $post = [];
        if (isset($_SERVER['CONTENT_TYPE']) && $_SERVER['CONTENT_TYPE'] === 'application/json') {
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $post = $data;
            } else {
                $post = [];
            }
        } else {
            $post = $_POST;
        }
        return isset($post[$inputname]) ? $post[$inputname] : null;
    }
}
$page = substr($page, -4) == ".php" ? $page : $page . ".php";
if ($controller) {
    $controller = substr($controller, -4) == ".php" ? $controller : $controller . ".php";
    include "controller/" . $controller;
    exit;
}

include 'pages/' . $page;
exit;
