<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Methods, Authorization, X-Requested-With");

include_once '../config/Database.php';
include_once '../models/Author.php';

$database = new Database();
$db = $database->connect();

$author = new Author($db);

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        if(isset($_GET['id'])) {
            $author->id = $_GET['id'];
            $result = $author->read_single();
            if($result) {
                echo json_encode($result);
            } else {
                echo json_encode(array('message' => 'author_id Not Found'));
            }
        } else {
            $result = $author->read();
            $num = $result->rowCount();
            if($num > 0) {
                $author_arr = array();
                while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                    extract($row);
                    $author_item = array('id' => $id, 'author' => $author);
                    array_push($author_arr, $author_item);
                }
                echo json_encode($author_arr);
            } else {
                echo json_encode(array('message' => 'author_id Not Found'));
            }
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        if(!empty($data->author)) {
            $author->author = $data->author;
            if($author->create()) {
                echo json_encode(array('id' => $db->lastInsertId(), 'author' => $author->author));
            }
        } else {
            echo json_encode(array('message' => 'Missing Required Parameters'));
        }
        break;

    case 'PUT':
        $data = json_decode(file_get_contents("php://input"));
        if(!empty($data->id) && !empty($data->author)) {
            $author->id = $data->id;
            $author->author = $data->author;
            if($author->update()) {
                echo json_encode(array('id' => $author->id, 'author' => $author->author));
            } else {
                echo json_encode(array('message' => 'author_id Not Found'));
            }
        } else {
            echo json_encode(array('message' => 'Missing Required Parameters'));
        }
        break;

    case 'DELETE':
        $data = json_decode(file_get_contents("php://input"));
        if(!empty($data->id)) {
            $author->id = $data->id;
            if($author->delete()) {
                echo json_encode(array('id' => $author->id));
            } else {
                echo json_encode(array('message' => 'author_id Not Found'));
            }
        } else {
            echo json_encode(array('message' => 'Missing Required Parameters'));
        }
        break;
}
?>
