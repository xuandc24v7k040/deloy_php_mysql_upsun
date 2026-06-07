<?php

declare(strict_types=1);

session_start();

try {

    if (isset($_ENV['PLATFORM_RELATIONSHIPS'])) {

        $relationships = json_decode(
            base64_decode($_ENV['PLATFORM_RELATIONSHIPS']),
            true
        );

        $db = $relationships['mysql'][0];

        $dsn =
            "mysql:host={$db['host']};" .
            "port={$db['port']};" .
            "dbname={$db['path']};" .
            "charset=utf8mb4";

        $pdo = new PDO(
            $dsn,
            $db['username'],
            $db['password'],
            [
                PDO::ATTR_ERRMODE =>
                PDO::ERRMODE_EXCEPTION,

                PDO::ATTR_DEFAULT_FETCH_MODE =>
                PDO::FETCH_ASSOC
            ]
        );
    } else {

        $pdo = new PDO(
            "mysql:host=localhost;dbname=qlsinhvien;charset=utf8mb4",
            "root",
            "",
            [
                PDO::ATTR_ERRMODE =>
                PDO::ERRMODE_EXCEPTION,

                PDO::ATTR_DEFAULT_FETCH_MODE =>
                PDO::FETCH_ASSOC
            ]
        );
    }
} catch (PDOException $e) {

    die("Lỗi kết nối cơ sở dữ liệu: "
        . $e->getMessage());
}
