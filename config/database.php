<?php
/**
 * Clase Database - Gestión de conexiones a PostgreSQL
 */

class Database {
    private static $instance = null;
    private $connection;

    /**
     * Constructor privado para patrón Singleton
     */
    private function __construct() {
        try {
            $connectionString = sprintf(
                "host=%s port=%s dbname=%s user=%s password=%s",
                DB_HOST,
                DB_PORT,
                DB_NAME,
                DB_USER,
                DB_PASS
            );

            $this->connection = pg_connect($connectionString);

            if (!$this->connection) {
                throw new Exception("Error al conectar con la base de datos PostgreSQL");
            }

            // Establecer el encoding UTF-8
            pg_set_client_encoding($this->connection, 'UTF8');

        } catch (Exception $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }

    /**
     * Obtener instancia única de la conexión
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Obtener la conexión
     */
    public function getConnection() {
        return $this->connection;
    }

    /**
     * Ejecutar una consulta y retornar resultados
     */
    public function query($sql, $params = []) {
        if (empty($params)) {
            $result = pg_query($this->connection, $sql);
        } else {
            $result = pg_query_params($this->connection, $sql, $params);
        }

        if (!$result) {
            throw new Exception("Error en la consulta: " . pg_last_error($this->connection));
        }

        return $result;
    }

    /**
     * Obtener todos los resultados como array asociativo
     */
    public function fetchAll($result) {
        return pg_fetch_all($result);
    }

    /**
     * Obtener una fila como array asociativo
     */
    public function fetch($result) {
        return pg_fetch_assoc($result);
    }

    /**
     * Obtener el número de filas afectadas
     */
    public function affectedRows($result) {
        return pg_affected_rows($result);
    }

    /**
     * Obtener el último ID insertado
     */
    public function lastInsertId($table, $column = 'id') {
        $result = $this->query("SELECT currval(pg_get_serial_sequence('$table', '$column')) as id");
        $row = $this->fetch($result);
        return $row['id'];
    }

    /**
     * Escapar strings para prevenir SQL injection
     */
    public function escape($string) {
        return pg_escape_string($this->connection, $string);
    }

    /**
     * Iniciar transacción
     */
    public function beginTransaction() {
        return pg_query($this->connection, "BEGIN");
    }

    /**
     * Confirmar transacción
     */
    public function commit() {
        return pg_query($this->connection, "COMMIT");
    }

    /**
     * Revertir transacción
     */
    public function rollback() {
        return pg_query($this->connection, "ROLLBACK");
    }

    /**
     * Cerrar conexión
     */
    public function close() {
        if ($this->connection) {
            pg_close($this->connection);
        }
    }

    /**
     * Prevenir clonación
     */
    private function __clone() {}

    /**
     * Prevenir deserialización
     */
    public function __wakeup() {
        throw new Exception("No se puede deserializar un singleton");
    }
}
