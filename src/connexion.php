<?
// $options = [
//     PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,          // Defines how PDO handles errors (ERRMODE_EXCEPTION => Throws exceptions when errors occur)
//     PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,     // Defines how results are retrieved (FETCH_ASSOC => Returns results as associative arrays)
//     PDO::ATTR_EMULATE_PREPARES => false                   // Controls emulated prepared statements (Native (false) / Emulated (true))
//     ];

// $host = "database";
// $dbname = "iot_platform";
// $user = "iot_user";
// $password = "iot_password";

// try{

// $pdo = new PDO(
//     "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
//     $user,
//     $password,
//     $options );

// }
// catch(PDOException $e){

//    echo "Connection failed: " . $e->getMessage();
//    exit();

// }

$host = "database";
$dbname = "iot_platform";
$user = "iot_user";
$password = "iot_password";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,          // Defines how PDO handles errors (ERRMODE_EXCEPTION => Throws exceptions when errors occur)
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,     // Defines how results are retrieved (FETCH_ASSOC => Returns results as associative arrays)
    PDO::ATTR_EMULATE_PREPARES => false                   // Controls emulated prepared statements (Native (false) / Emulated (true))
    ];
try{
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4",
    $user,
    $password,
    $options
    );
    }
    catch(PDOException $e){
        echo "error";
    }
    ?>
