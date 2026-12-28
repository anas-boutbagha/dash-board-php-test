<?
session_start();
include 'connexion.php';
$err = "";
$statuses = ['En ligne', 'Hors ligne', 'En maintenance'];
if (isset($_SESSION['err'])) {
    $err = $_SESSION['err'];
}
?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter un équipement</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">
    <main class="w-full max-w-md rounded-2xl bg-white p-8 shadow-lg">
        <h1 class="mb-6 text-2xl font-bold text-slate-800">Ajouter un équipement</h1>

        <?php if ($err): ?>
            <p class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700"><?= htmlspecialchars($err) ?></p>
        <?php endif; ?>

        <form action="addex.php" method="post" class="space-y-4">
            <div>
                <label for="device_name" class="block text-sm font-medium text-slate-700">Nom</label>
                <input type="text" id="device_name" name="device_name" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>
            <div>
                <label for="device_sn" class="block text-sm font-medium text-slate-700">Numéro de série</label>
                <input type="text" id="device_sn" name="device_sn" placeholder="SN-1006" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>
            <div>
                <label for="location_id" class="block text-sm font-medium text-slate-700">l'emplacement</label>
                <select name="location_id" id="location_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                    <?
                    $Query = "SELECT location_name, location_id FROM locations ";
                    $locations = $pdo->prepare($Query);
                    $locations->execute();
                    $theselectednames = $locations->fetchAll();
                    for ($i = 0; $i < count($theselectednames); $i++) { ?>
                        <option value="<? echo ($theselectednames[$i]["location_id"] ?? "") ?> "><? echo $theselectednames[$i]["location_name"] ?></option>
                    <? } ?>
                </select>
            </div>
            <div>
                <label for="device_status" class="block text-sm font-medium text-slate-700">Statut</label>
                <select id="device_status" name="device_status" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                    <?php foreach ($statuses as $s): ?>
                        <option value="<?= $s ?>"><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="w-full rounded-lg bg-blue-600 py-2.5 font-semibold text-white hover:bg-blue-700">Ajouter</button>
        </form>

        <a href="index.php" class="mt-4 block text-center text-sm text-blue-600 hover:underline">Retour à la liste</a>
    </main>
</body>

</html>
<?
session_unset();
?>