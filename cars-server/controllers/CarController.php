<?php
require_once(__DIR__ . "/../models/Car.php");
require_once(__DIR__ . "/../connection/connection.php");
require_once(__DIR__ . "/../services/ResponseService.php");
require_once(__DIR__ . "/../services/CarServices.php");

class CarController {
    private CarServices $carServices;
    function getCarByID(){
        global $connection;

        if(isset($_GET["id"])){
            $id = $_GET["id"];
        }else{
            echo ResponseService::response(500, "ID is missing");
            return;
        }
        $car = CarServices::findCarByID($connection,$id);
        echo ResponseService::response(200, $car);
        return;
    }
    function getAllCars(){
        global $connection;
        $cars = CarServices::findAllCars($connection);
        echo ResponseService::response(200, $cars);

    }  
    function deleteCar(){
        global $connection;
        if(isset($_GET["id"])){
            $id = $_GET["id"];
        }else{
            echo ResponseService::response(500, "ID is missing");
            return;
        }
        CarServices::deleteCar($connection, $id);
        echo ResponseService::response(200, "The Car is Deleted");
    }
    function saveCar(){ 
        global $connection;
        $data = json_decode(file_get_contents("php://input"), true);
        if($data){
            $car = CarServices::save($connection, $data);
            if($car)
                echo ResponseService::response(200, "The Car is inserted");
        }
        else{echo ResponseService::response(500, "Data is missing");}
    }

 
}

?>