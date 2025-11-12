<?php 
    class CarServices{

        public static function findCarByID(mysqli $connection, int $id){
            $car = Car::find($connection, $id);
            $car = $car ? $car->toArray() : [];
            return $car;
        }
        public static function findAllCars(mysqli $connection){
            $cars = Car::findAll($connection);
            $carsArray = [];
            foreach ($cars as $car) {
                $carsArray[] = $car->toArray(); 
            }
                echo ResponseService::response(200, $carsArray);
        }
       /* public static function createNewCar(mysqli $connection, array $carBody){
            $newCar = Car::createNew($connection, $carBody);
            echo ResponseService::response(200, "New Car Created");
        }*/
        public static function deleteCar(mysqli $connection,int $id){
            Car::delete($connection, $id);
        }

        
    }
?>