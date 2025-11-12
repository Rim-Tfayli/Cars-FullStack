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
        if(isset($_GET["name"]) && isset($_GET["year"]) && isset($_GET["color"])){
        $carBody = array(
            $_GET["name"],
            $_GET["year"],
            $_GET["color"]
        );

        $clmns= Array("name", "year", "color");
        CarServices::createNewCar($connection, $carBody, $clmns);
        }
        else{
            echo ResponseService::response(400, "Some info are missing");
            return;
        }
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
    function updateCar(){
        global $connection;
        if(isset($_GET["name"]) && isset($_GET["year"]) && isset($_GET["color"]) && isset($_GET["id"])){
        $carBody = array(
            $_GET["name"],
            $_GET["year"],
            $_GET["color"]
        );
        $id = $_GET["id"];
        $clmns= Array("name", "year", "color");
        CarServices::updateCar($connection, $carBody, $clmns, $id);
        }
        else{
            echo ResponseService::response(400, "Some info are missing");
            return;
        }
    }

 
}

?>