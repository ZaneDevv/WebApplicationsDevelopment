<?php

declare(strict_types = 1);

namespace Core;

use PDO;
use PDOStatement;

use PDOException;
use RuntimeException;
use InvalidArgumentException;

final class DataBase
{
    // ----------------------------------------------------------------------------------------
    // ATTRIBUTES
    // ----------------------------------------------------------------------------------------

    private static ?self $SINGLETON_INSTANCE = null;

    private ?PDO $connection = null;
    private ?PDOStatement $statement = null;

    // ----------------------------------------------------------------------------------------
    // CONSTRUCTORS
    // ----------------------------------------------------------------------------------------

    private function __construct(
        private readonly string $host = DB_HOST,
        private readonly string $user = DB_USER,
        private readonly string $password = DB_PASSWORD,
        private readonly string $database = DB_DATABASE,
        private readonly string $charset = DB_CHARSET,
    )
    {
        $this->connection = $this->connect();
    }

    // ----------------------------------------------------------------------------------------
    // METHODS
    // ----------------------------------------------------------------------------------------

    public static function get_instance() : self
    {
        return is_null(self::$SINGLETON_INSTANCE) ? new self() : self::$SINGLETON_INSTANCE;
    }

    private function connect() : PDO
    {
        try
        {
            return new PDO(
                username: $this->user,
                password: $this->password,
                dsn: "mysql:host={$this->host};dbname={$this->database};charset={$this->charset}",
                options: [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        }
        catch (PDOException $exception)
        {
            throw new RuntimeException(
                message: 'Connection failed',
                previous: $exception
            );
        }
    }

    public function execute(string $query, array $values = []) : void
    {
        try
        {
            $this->statement = $this->connection->prepare($query);
            
            foreach ($values as $name => $data)
            {
                if (!isset($data['value']))
                    throw new InvalidArgumentException('The ' . $name . ' parameter has no value set');

                $type = match(gettype($data['value']))
                {
                    'string' => PDO::PARAM_STR,
                    'int' => PDO::PARAM_INT,
                    'null' => PDO::PARAM_NULL,
                    'bool' => PDO::PARAM_BOOL,
                    default => PDO::PARAM_STR
                };
                
                $this->statement->bindValue($name, $data['value'], $type);
            }
    
            $this->statement->execute();
        }
        catch (PDOException $exception)
        {
            throw new PDOException($exception->getMessage());
        }
        catch (InvalidArgumentException $exception)
        {
            throw new InvalidArgumentException($exception->getMessage());
        }
    }

    public function fetch_all() : array
    {
        if (is_null($this->statement))
            return [];

        $response = $this->statement->fetchAll(PDO::FETCH_ASSOC);
        $this->statement = null;

        return $response;
    }

    public function fetch_row() : array | null
    {
        if (is_null($this->statement))
            return null;

        $row = $this->statement->fetch();
        if ($row === false)
        {
            $this->statement = null;
            return null;
        }

        return $row;
    }
}