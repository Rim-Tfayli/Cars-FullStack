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

    public static function createNew(mysqli $connection, array $array, array $clmns){
        $in = str_repeat('?,', count($array)-1) . '?';
        $strings = str_repeat('s', count($array));
        $columns = implode(',', $clmns);
        $sql = sprintf("INSERT INTO %s (%s) VALUES (%s)",
                       static::$table,
                       $columns,
                       $in);      
        $query  = $connection->prepare($sql); //prepare
        $query->bind_param($strings, ...$array); //bind array at once
        return $query->execute();
    }

    public static function delete(mysqli $connection, int $id, string $primary_key = "id"){
        $sql = sprintf("DELETE from %s WHERE %s = ?",
                       static::$table,
                       $primary_key);
        $query = $connection->prepare($sql);
        $query->bind_param("i", $id);
        return $query->execute();
    }

    public static function update(mysqli $connection, array $array, array $clmns, int $id,  string $primary_key = "id"){
        $in = str_repeat('?,', count($array)-1) . '?';
        $strings = str_repeat('s', count($array)).'i';
        $new = implode(' = ?, ', $clmns) . ' = ?';
        $sql = sprintf("UPDATE %s SET %s WHERE %s = ?",
                       static::$table,
                       $new,
                       $primary_key);      
        $query  = $connection->prepare($sql); //prepare
        $array[] =  $id;
        $query->bind_param($strings, ...$array); //bind array at once
        return $query->execute();
    }

}



?>
