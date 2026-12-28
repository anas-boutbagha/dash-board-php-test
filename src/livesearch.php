<?
session_start();
include 'connexion.php';
if(isset($_POST["search_input"])){
    $input_value = $_POST["search_input"] ?? "";
    if ($input_value <> "") {
        $Query = "SELECT * FROM devices WHERE device_name LIKE '$input_value%'";
        $result_decices = $pdo->prepare($Query);
        $result_decices->execute();
        $device_data = $result_decices->fetchALL();
        header('location: index.php');
    }
    if ($input_value == "") {
        $Query = "SELECT * FROM devices ";
        $result_decices = $pdo->prepare($Query);
        $result_decices->execute();
        $device_data = $result_decices->fetchALL();
        header('location: index.php');
    }

    $_SESSION["data_return"] = $device_data ?? "";
}
?>