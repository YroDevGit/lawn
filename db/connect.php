<?php

defined("db") or define("db", "lawn");
class Connect
{
    public function __construct(Type $var = null)
    {
        //$this->var = $var;
    }

    function pdo(string|null|array $db = null, $no_database = false)
    {
        static $pdo = null;
        try {

            if (is_array($db)) {
                $host = $db['host'] ?? "localhost";
                $user =  $db['user'] ?? "root";
                $pass = $db['password'] ?? "";
                $driver = $db['driver'] ?? "mysql";
                $dbname = $db['database'];
                if (! $dbname) {
                    add_sql_log("No database found. please check DB()", "be_errors");
                    error_response(["code" => "404", "status" => "notfound", "message" => "No database found. please check DB() "]);
                }

                if ($pdo == null) {
                    $pdo = new PDO("$driver:host=$host;dbname=$dbname", "$user", "$pass", [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]);
                    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                }
                return $pdo;
            }
            $host = "localhost";
            $user =  "root";
            $pass = "";
            $dbname = $db == null ? db : $db;
            if ($dbname == "" || $dbname == null) {
                throw new Exception("DB name not found.!");
            }
            if ($pdo == null) {
                $dbdriver =  "mysql";
                $ddb = "dbname=$dbname";
                if ($no_database) {
                    $ddb = "";
                }
                $pdo = new PDO("$dbdriver:host=$host;$ddb", "$user", "$pass", [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            }
            return $pdo;
        } catch (PDOException $e) {
            throw new Exception($e->getMessage());
        }
    }
}
