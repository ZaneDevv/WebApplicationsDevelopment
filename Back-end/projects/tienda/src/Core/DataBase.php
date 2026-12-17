<?php

declare(strict_types = 1);

namespace src\Core;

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

    private readonly string $host;
    private readonly string $user;
    private readonly string $password;
    private readonly string $database;
    private readonly string $charset;

    // ----------------------------------------------------------------------------------------
    // CONSTRUCTORS
    // ----------------------------------------------------------------------------------------

    private function __construct()
    {
        $this->host = $_ENV['DB_HOST'];
        $this->user = $_ENV['DB_USER'];
        $this->password = $_ENV['DB_PASSWORD'];
        $this->database = $_ENV['DB_DATABASE'];
        $this->charset = $_ENV['DB_CHARSET'] ?? 'utf8mb4';

        $this->connection = $this->connect();
    }

    // ----------------------------------------------------------------------------------------
    // METHODS
    // ----------------------------------------------------------------------------------------

    /**
     * get_instance
     *
     * @return self
     */
    public static function get_instance() : self
    {
        return is_null(self::$SINGLETON_INSTANCE) ? new self() : self::$SINGLETON_INSTANCE;
    }

    /**
     * connect
     *
     * @return PDO
     */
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

    /**
     * execute
     *
     * @param string $query
     * @param array $values
     * @return void
     */
    public function execute(string $query, array $values = []) : void
    {
        try
        {
            if (is_null($this->connection))
                throw new RuntimeException('The connection is not set');
            
            $this->statement = $this->connection->prepare($query);
            
            foreach ($values as $name => $data)
            {
                if (!is_array($data) || !array_key_exists('value', $data))
                    throw new InvalidArgumentException('The ' . $name . ' parameter has no value set');

                $type = $values['type'] ?? match(gettype($data['value']))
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
        catch (RuntimeException $exception)
        {
            throw new RuntimeException($exception->getMessage());
        }
    }

    /**
     * fetch_all
     *
     * @return array
     */
    public function fetch_all() : array
    {
        if (is_null($this->statement))
            return [];

        $response = $this->statement->fetchAll(PDO::FETCH_ASSOC);

        $this->statement->closeCursor();
        $this->statement = null;

        return $response;
    }

    /**
     * fetch_row
     *
     * @return array|null
     */
    public function fetch_row() : array | null
    {
        if (is_null($this->statement))
            return null;

        $row = $this->statement->fetch();
        if ($row === false)
        {
            $this->statement->closeCursor();    
            $this->statement = null;
            return null;
        }

        return $row;
    }

    /**
     * last_insert_id
     *
     * @return int
     */
    public function last_insert_id() : int
    {
        return (int)$this->connection->lastInsertId();
    }

    /**
     * affected_rows
     *
     * @return int
     */
    public function affected_rows() : int
    {
        return $this->statement ? $this->statement->rowCount() : 0;
    }

    /**
     * begin_transaction
     *
     * @return void
     */
    public function begin_transaction()
    {
        try
        {
            $this->connection->beginTransaction();
        }
        catch (PDOException $exception)
        {
            throw new RuntimeException("Cannot create a transaction if the connection was not made yet");
        }
    }

    /**
     * commit
     *
     * @return void
     */
    public function commit() : void
    {
        try
        {
            $this->connection->commit();
        }
        catch (PDOException $exception)
        {
            throw new RuntimeException("It is not possible to commit if there is no transactions");
        }
    }

    /**
     * roll_back
     *
     * @return void
     */
    public function roll_back() : void
    {
        try
        {
            $this->connection->rollBack();
        }
        catch (PDOException $exception)
        {
            throw new RuntimeException("It is not possible to commit if there is no transactions");
        }
    }

    /**
     * in_transaction
     *
     * @return bool
     */
    public function in_transaction() : bool
    {
        return !is_null($this->connection) && $this->connection->inTransaction();
    }

    /**
     * close
     *
     * @return void
     */
    public function close()
    {
        $this->statement = null;
        $this->connection = null;
        
        self::$SINGLETON_INSTANCE = null;
    }
}