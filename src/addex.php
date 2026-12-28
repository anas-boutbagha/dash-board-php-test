<?
include 'connexion.php';
session_start();
    $device_name = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST["device_name"] == "") {
        $_SESSION["err"] = "entrez-vous un nom";
        header("location: addform.php");
        exit();
    }
    if ($_POST["device_sn"] == "") {
        $_SESSION["err"] = "entrez-vous un nombre de serie";
        header("location: addform.php");
        exit();
    }
    else {
        $insertedData = [
            'location_id' => $_POST["location_id"],
            'device_name' => $_POST["device_name"], 
            'device_status' => $_POST["device_status"],
            'device_sn' => $_POST["device_sn"]
        ];
        $Query = "INSERT INTO devices (location_id, device_name, device_status, device_sn) VALUES (:location_id,:device_name,:device_status,:device_sn)";
        $ajout = $pdo->prepare($Query);
        $ajout->execute($insertedData);
        $_SESSION["err"] = "ajoutee avec succes !!";
        header("location: addform.php");
        exit();
    }
}
?>