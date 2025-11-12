<?php
abstract class Model{

    protected static string $table;
    protected static string $primary_key = "id";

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


    public static function delete(mysqli $connection, int $id, string $primary_key = "id"){
        $sql = sprintf("DELETE from %s WHERE %s = ?",
                        static::$table,
                        $primary_key);
        $query = $connection->prepare($sql);
        $query->bind_param("i", $id);
        return $query->execute();
    }


    public function save(mysqli $connection, string $primary_key = "id") {
        $exist = static::find($connection, $this->$primary_key);
        if($exist){
            return $this->update($connection);
        }
        return $this->createNew($connection);
    }
    public function createNew(mysqli $connection){
        $properties = get_object_vars($this);
        unset($properties[static::$primary_key]);

        $in = str_repeat('?,', count($properties)-1) . '?';
        $strings = str_repeat('s', count($properties));
        $columns = implode(", ", array_keys($properties));
        $sql = sprintf("INSERT INTO %s (%s) VALUES (%s)",
                       static::$table,
                       $columns,
                       $in);      
        $query  = $connection->prepare($sql); //prepare
        $query->bind_param($strings, ...array_values($properties)); //bind array at once
        return  $query->execute();
    }
    public function update(mysqli $connection,  string $primary_key = "id"){
        $properties = get_object_vars($this);
        $primary_key = static::$primary_key;
        $id = $properties[$primary_key];
        unset($properties[$primary_key]);

        $types = str_repeat('s', count($properties)).'i';
        $new = implode(' = ?, ', array_keys($properties)) . ' = ?';
        $sql = sprintf("UPDATE %s SET %s WHERE %s = ?",
                       static::$table,
                       $new,
                       $primary_key);      
        $query  = $connection->prepare($sql); //prepare
        $values = array_values($properties);
        $values[] = $id;
        $query->bind_param($types, ...$values); //bind array at once
        return $query->execute();
    }

}



?>
