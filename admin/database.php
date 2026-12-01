<?php
require_once __DIR__ . '/../config.php';

class Database
{
    private static $connection = null;
    
    public static function connect()
    {
        if(self::$connection == null)
        {
            try
            {
              $cfg = db_config();
              self::$connection = new PDO("mysql:host=" . $cfg['host'] . ";dbname=" . $cfg['name'] . ";charset=utf8", $cfg['user'], $cfg['password']);
            }
            catch(PDOException $e)
            {
                die($e->getMessage());
            }
        }
        return self::$connection;
    }
    
    public static function disconnect()
    {
        self::$connection = null;
    }

}
?>
