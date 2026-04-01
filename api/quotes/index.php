<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

include_once '../config/Database.php';
include_once '../models/Quote.php';

$database = new Database();
$db = $database->connect();

$quote_obj = new Quote($db);

$author_name = "";
$category_name = "";

if (isset($_GET['id'])) {
    $quote_obj->id = $_GET['id'];
    $result = $quote_obj->read_single();
    $num = $result->rowCount();

    if ($num > 0) {
        $row = $result->fetch(PDO::FETCH_ASSOC);
        extract($row);
        $quote_item = array(
            'id' => $id,
            'quote' => $quote,
            'author' => $author_name,
            'category' => $category_name
        );
        echo json_encode($quote_item);
    } else {
        echo json_encode(array('message' => 'Quote Not Found'));
    }
} elseif (isset($_GET['author_id']) && isset($_GET['category_id'])) {
    $quote_obj->author_id = $_GET['author_id'];
    $quote_obj->category_id = $_GET['category_id'];
    $result = $quote_obj->read_by_author_and_category();
    $num = $result->rowCount();

    if ($num > 0) {
        $quotes_arr = array();
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            extract($row);
            $quote_item = array(
                'id' => $id,
                'quote' => $quote,
                'author' => $author_name,
                'category' => $category_name
            );
            array_push($quotes_arr, $quote_item);
        }
        echo json_encode($quotes_arr);
    } else {
        echo json_encode(array('message' => 'No Quotes Found for Given Author and Category'));
    }
} else {
    
    $result = $quote_obj->read();
    $num = $result->rowCount();

    if ($num > 0) {
        $quotes_arr = array();
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            extract($row);
            $quote_item = array(
                'id' => $id,
                'quote' => $quote,
                'author' => $author_name,
                'category' => $category_name
            );
            array_push($quotes_arr, $quote_item);
        }
        echo json_encode($quotes_arr);
    } else {
        echo json_encode(array('message' => 'No Quotes Found'));
    }
}
?>
