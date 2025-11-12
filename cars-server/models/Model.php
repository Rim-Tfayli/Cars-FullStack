<?php
abstract class Model{

    protected static string $table;
    //protected static string $primary_key = "id";

    public static function find(mysqli $connection, int $id, string $primary_key = "id"){
        $sql = sprintf("SELECT * from %s WHERE %s = ?",
                       static::$table,
                       $primary_key);

        $query = $connection->prepare($sql);
        $query->bind_param("i", $id);
        $query->execute();               

        $data = $query->get_result()->fetch_assoc();

        return $data ? new static($data) : null;
    }

    public static function findAll(mysqli $connection){
         $sql = sprintf("SELECT * from %s",
            static::$table
        );
        $query = $connection->prepare($sql);
        $query->execute();
        $data = $query->get_result();
        $rows=[];
        while($row = $data->fetch_assoc()){
            $rows[] = $row ? new static($row) : null;
        }
        return $rows;
    }

   /* public static function createNew(mysqli $connection, array $array){
        $in = str_repeat('?,', count($array)-1) . '?';
        $sql = sprintf("INSERT INTO %s VALUES",
                       static::$table);
        
        $stmt  = $connection->prepare($sql); //prepare
        $types = str_repeat('s', count($array)); //types
        $stmt->bind_param($types, ...$array); //bind array at once
        $stmt->execute();
    }*/

    public static function delete(mysqli $connection, int $id, string $primary_key = "id"){
        $sql = sprintf("DELETE from %s WHERE %s = ?",
                       static::$table,
                       $primary_key);
        $query = $connection->prepare($sql);
        $query->bind_param("i", $id);
        $query->execute(); 
        return TRUE;
    }

}



?>
