<?php
require_once(__DIR__ . "/../models/Car.php");
require_once(__DIR__ . "/../connection/connection.php");
require_once(__DIR__ . "/../services/ResponseService.php");
require_once(__DIR__ . "/../services/CarServices.php");

class CarController {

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
    function createNewCar(){
        global $connection;
        echo "Test";
       /* if(isset($data["name"]) && isset($data["year"]) && isset($data["color"])){
        $carBody=[
            "id" => 0,
            "name" => $data["name"],
            "year" => $data["year"],
            "color" => $data["color"]
        ];
        $carCreated = CarServices::createNewCar($connection, $carBody);
        /*$car = $carCreated?$carCreated:null;
        echo ResponseService::response(200, $carCreated?"The Car is created successfully":"no car with this id");
    }
    else{
        echo ResponseService::response(400, "Some info are missing");
        return;
    }
    }*/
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

    //try catch 
}

?>