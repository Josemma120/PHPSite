<?php
class Bd
{
    private static ?PDO $pdo = null;

    static function pdo(): PDO
    {
        if (self::$pdo === null) {
            self::$pdo = new PDO(
                "sqlite:" . dirname(__DIR__) . "/bd.db",
                null,
                null,
                [PDO::ATTR_PERSISTENT => false, PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );

            self::$pdo->exec(
                "CREATE TABLE IF NOT EXISTS USUARIO (
                    USU_ID INTEGER,
                    USU_ALIAS TEXT NOT NULL,
                    USU_CLAVE TEXT NOT NULL, 
                    CONSTRAINT USU_PK PRIMARY KEY(USU_ID),
                    CONSTRAINT USU_ALIAS_UNQ UNIQUE(USU_ALIAS),
                    CONSTRAINT USU_ALIAS_NV CHECK(LENGTH(USU_ALIAS) > 0)
                )"
            );
        }
        return self::$pdo;
    }
}