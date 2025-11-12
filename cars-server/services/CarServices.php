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
        public static function createNewCar(mysqli $connection, array $carBody, array $clmns){
            $newCar = Car::createNew($connection, $carBody, $clmns);
            echo ResponseService::response(200, $newCar?"The Car is created successfully":"Something went Wrong");
        }
        public static function deleteCar(mysqli $connection,int $id){
            Car::delete($connection, $id);
        }
        public static function updateCar($connection, $carBody, $clmns, $id){
            $updatedCar = Car::update($connection, $carBody, $clmns, $id);
            echo ResponseService::response(200, $updatedCar?"The Car is updated successfully":"Something went Wrong");
        }

        
    }
?>