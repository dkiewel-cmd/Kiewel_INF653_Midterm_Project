<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Methods, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

include_once 'config/Database.php';
include_once 'models/Quote.php';
include_once 'models/Author.php';
include_once 'models/Category.php';

$database = new Database();
$db = $database->connect();

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri_segments = explode('/', $uri);

$key = array_search('api', $uri_segments);
$endpoint = ($key !== false && isset($uri_segments[$key + 1])) ? $uri_segments[$key + 1] : '';

switch($endpoint) {
    case 'quotes':
        include_once 'quotes/index.php';
        break;
    case 'authors':
        include_once 'authors/index.php';
        break;
    case 'categories':
        include_once 'categories/index.php';
        break;
    default:
        echo json_encode(array('message' => 'Invalid Endpoint'));
        break;
}
?>
