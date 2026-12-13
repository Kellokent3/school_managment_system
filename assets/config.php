<?php
    $server = getenv("DB_HOST") ?: "localhost";
    $user = getenv("DB_USER") ?: "root";
    $password = getenv("DB_PASSWORD") ?: "";
    $db = getenv("DB_NAME") ?: "_sms";
    $port = (int) (getenv("DB_PORT") ?: 3306);
    $sslCa = getenv("DB_SSL_CA") ?: null;

    $conn = mysqli_init();
    if ($sslCa !== null) {
        mysqli_ssl_set($conn, null, null, $sslCa, null, null);
        mysqli_options($conn, MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, true);
    }

    $flags = $sslCa !== null ? MYSQLI_CLIENT_SSL : 0;
    try {
        $connected = mysqli_real_connect($conn, $server, $user, $password, $db, $port, null, $flags);
    } catch (mysqli_sql_exception $exception) {
        error_log("Database connection failed: " . $exception->getMessage());
        header('Location: ../errors/error.html');
        exit();
    }

    if (!$connected) {
        error_log("Database connection failed: " . mysqli_connect_error());
        header('Location: ../errors/error.html');
        exit();
    }

    mysqli_set_charset($conn, "utf8mb4");
?>
