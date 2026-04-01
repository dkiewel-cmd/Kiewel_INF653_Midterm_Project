<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Methods, Authorization, X-Requested-With");

include_once '../config/Database.php';
include_once '../models/Category.php';

$database = new Database();
$db = $database->connect();

$category = new Category($db);

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        if(isset($_GET['id'])) {
            $category->id = $_GET['id'];
            $result = $category->read_single();
            if($result) {
                echo json_encode($result);
            } else {
                echo json_encode(array('message' => 'category_id Not Found'));
            }
        } else {
            $result = $category->read();
            $num = $result->rowCount();
            if($num > 0) {
                $cat_arr = array();
                while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                    extract($row);
                    $cat_item = array('id' => $id, 'category' => $category);
                    array_push($cat_arr, $cat_item);
                }
                echo json_encode($cat_arr);
            } else {
                echo json_encode(array('message' => 'category_id Not Found'));
            }
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        if(!empty($data->category)) {
            $category->category = $data->category;
            if($category->create()) {
                echo json_encode(array(
                    'id' => $db->lastInsertId(), 
                    'category' => $category->category
                ));
            }
        } else {
            echo json_encode(array('message' => 'Missing Required Parameters'));
        }
        break;

    case 'PUT':
        $data = json_decode(file_get_contents("php://input"));
        if(!empty($data->id) && !empty($data->category)) {
            $category->id = $data->id;
            $category->category = $data->category;
            if($category->update()) {
                echo json_encode(array(
                    'id' => $category->id, 
                    'category' => $category->category
                ));
            } else {
                echo json_encode(array('message' => 'category_id Not Found'));
            }
        } else {
            echo json_encode(array('message' => 'Missing Required Parameters'));
        }
        break;

    case 'DELETE':
        $data = json_decode(file_get_contents("php://input"));
        if(!empty($data->id)) {
            $category->id = $data->id;
            if($category->delete()) {
                echo json_encode(array('id' => $category->id));
            } else {
                echo json_encode(array('message' => 'category_id Not Found'));
            }
        } else {
            echo json_encode(array('message' => 'Missing Required Parameters'));
        }
        break;
}
?>
