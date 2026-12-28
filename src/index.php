<?php
session_start();
$statuses = ['En ligne', 'Hors ligne', 'En maintenance'];
include 'connexion.php';
if (isset($_SESSION["data_return"])) {
    $device_data = $_SESSION["data_return"];
} else {
    $Query = "SELECT * FROM devices ";
    $result_decices = $pdo->prepare($Query);
    $result_decices->execute();
    $device_data = $result_decices->fetchALL();
}

$En_ligne_cnt = null;
$Hors_ligne_cnt = null;
$En_maintenance_cnt = null;

for ($i = 0; $i < count($device_data); $i++) {
    if ($device_data[$i]["device_status"] == "En ligne") {
        $En_ligne_cnt++;
    }
    if ($device_data[$i]["device_status"] == "Hors ligne") {
        $Hors_ligne_cnt++;
    }
    if ($device_data[$i]["device_status"] == "En maintenance") {
        $En_maintenance_cnt++;
    }
}
?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des équipements IoT</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">
    <header class="flex justify-between bg-slate-800 px-6 py-4 text-white">
        <p>Dash_board</p>
        <form action="addform.php" method="POST">
            <button type="submit">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" style="width: 30px;height: 30px;vertical-align: middle;fill: #000000;overflow: hidden;" version="1.1" viewBox="0 0 1024 1024">
                    <path d="M857.6 512A345.6 345.6 0 1 0 166.4 512 345.6 345.6 0 0 0 857.6 512z m76.8 0A422.4 422.4 0 1 1 89.6 512 422.4 422.4 0 0 1 934.4 512z" fill="#ffffff" />
                    <path d="M640 473.6a38.4 38.4 0 1 1 0 76.8H384a38.4 38.4 0 1 1 0-76.8h256z" fill="#ffffff" />
                    <path d="M473.6 640V384a38.4 38.4 0 1 1 76.8 0v256a38.4 38.4 0 1 1-76.8 0z" fill="#ffffff" />
                </svg>
            </button>
        </form>
    </header>
    <main class="mx-auto w-full max-w-5xl flex-1 px-6 py-8">
        <h1 class="mb-6 text-2xl font-bold">Tableau de bord</h1>

        <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <a href="/devices/index.php" class="flex flex-col gap-3 rounded-lg border border-slate-200 border-t-4 border-t-blue-700 bg-white p-5 shadow-sm hover:shadow-md">
                <span class="text-sm text-slate-600">Total des équipements</span>
                <strong class="text-4xl text-blue-800"><? echo count($device_data); ?></strong>
            </a>

            <a href="/devices/index.php?etat=En+ligne" class="flex flex-col gap-3 rounded-lg border border-slate-200 border-t-4 border-t-green-600 bg-white p-5 shadow-sm hover:shadow-md">
                <span class="text-sm text-slate-600">En ligne</span>
                <strong class="text-4xl text-green-700"><? echo $En_ligne_cnt; ?></strong>
            </a>

            <a href="/devices/index.php?etat=Hors+ligne" class="flex flex-col gap-3 rounded-lg border border-slate-200 border-t-4 border-t-red-600 bg-white p-5 shadow-sm hover:shadow-md">
                <span class="text-sm text-slate-600">Hors ligne</span>
                <strong class="text-4xl text-red-700"><? echo $Hors_ligne_cnt; ?></strong>
            </a>

            <a href="/devices/index.php?etat=En+maintenance" class="flex flex-col gap-3 rounded-lg border border-slate-200 border-t-4 border-t-amber-500 bg-white p-5 shadow-sm hover:shadow-md">
                <span class="text-sm text-slate-600">En maintenance</span>
                <strong class="text-4xl text-amber-700"><? echo $En_maintenance_cnt; ?></strong>
            </a>
        </section>
        <section class="w-full px-4 py-6">
            <div class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-3 shadow-sm md:flex-row md:items-center md:justify-between">

                <form action="livesearch.php" method="POST" role="search" class="flex w-full items-center gap-2 md:max-w-md">
                    <div class="relative min-w-0 flex-1">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.3-4.3"></path>
                        </svg>
                        <label for="device_search" class="sr-only">Rechercher un équipement</label>
                        <input id="device_search" type="search" name="search_input" placeholder="Rechercher..."
                            class="h-10 w-full rounded-lg border border-slate-300 bg-white pl-9 pr-3 text-sm text-slate-700 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                    </div>
                    <button type="submit"
                        class="h-10 shrink-0 rounded-lg bg-blue-600 px-4 text-sm font-medium text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300">
                        Rechercher
                    </button>
                </form>

                <form action="index.php" method="GET" class="flex w-full items-center gap-2 md:w-auto">
                    <label for="device_status" class="text-sm font-medium text-slate-600">Statut</label>
                    <select id="device_status" name="device_status"
                        class="h-10 min-w-0 flex-1 rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 md:w-44 md:flex-none">
                        <? if (isset($_GET["device_status"]) == false) { ?>
                            <option value="all" selected> all </option>
                            <?php foreach ($statuses as $s): ?>
                                <option value="<?= htmlspecialchars($s) ?>">
                                    <?= htmlspecialchars($s) ?>
                                </option>
                            <?php endforeach; ?>
                        <? } ?>
                        <? if (isset($_GET["device_status"]) == true) { ?>
                            <option value="all" > all </option>
                            <?php foreach ($statuses as $s): ?>
                                <? if ($s == $_GET["device_status"]) { ?>
                                    <option value="<?= htmlspecialchars($s) ?> "selected>
                                        <?= htmlspecialchars($s) ?>
                                    </option>
                                <? } ?>
                                <? if ($s <> $_GET["device_status"]) { ?>
                                    <option value="<?= htmlspecialchars($s) ?>">
                                        <?= htmlspecialchars($s) ?>
                                    </option>
                                <? } ?>
                            <?php endforeach; ?>
                        <? } ?>
                    </select>
                    <button type="submit"
                        class="h-10 shrink-0 rounded-lg border border-slate-300 bg-white px-4 text-sm font-medium text-slate-700 transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-200">
                        Filtrer
                    </button>
                </form>

            </div>
        </section>

        <section>
            <?
            if (isset($_GET["device_status"]) == false) {
                for ($i = 0; $i < count($device_data); $i++) { ?>
                    <? if ($device_data[$i]["device_status"] == "En ligne") { ?>
                        <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                            <div class="flex items-start justify-between gap-3">
                                <h2 class="text-lg font-semibold"><? echo $device_data[$i]["device_name"] ?></h2>
                                <span class="shrink-0 rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700"><? echo $device_data[$i]["device_status"] ?></span>
                            </div>
                            <dl class="mt-4 space-y-2 text-sm">
                                <div class="flex justify-between gap-3">
                                    <dt class="text-slate-500">N° de série:</dt>
                                    <dd class="font-mono"><? echo $device_data[$i]["device_sn"] ?></dd>
                                </div>
                                <? $Query = "SELECT location_name FROM locations WHERE location_id = ?";
                                $location_slected = $pdo->prepare($Query);
                                $location_slected->execute([(int)($device_data[$i]["location_id"] ?? "")]);
                                $theselectedname = $location_slected->fetchAll(); ?>
                                <div class="flex justify-between gap-3">
                                    <dt class="text-slate-500">l'emplacement :</dt>
                                    <dd class="font-mono"><? echo $theselectedname[0]["location_name"] ?></dd>
                                </div>
                            </dl>
                            <div class="mt-5 flex gap-2 border-t border-slate-100 pt-4">
                                <form action="editform.php" method="POST" class="flex-1">
                                    <input type="hidden" name="id" value="<? echo $device_data[$i]["device_id"] ?>">
                                    <button type="submit" class="w-full cursor-pointer rounded-lg border border-green-300 px-3 py-2 text-sm font-medium text-green-600 hover:bg-green-50">Modifier</button>
                                </form>
                                <form action="delete.php" method="POST" class="flex-1" onsubmit="return confirm('Supprimer cet équipement ?')">
                                    <input type="hidden" name="id" value="<? echo $device_data[$i]["device_id"] ?>">
                                    <button type="submit" class="w-full cursor-pointer rounded-lg border border-red-300 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50">Supprimer</button>
                                </form>
                            </div>
                        </article>
                    <? } ?>
                    <? if ($device_data[$i]["device_status"] == "Hors ligne") { ?>
                        <article class="rounded-xl border border-red-300 bg-white p-5 shadow-sm transition hover:shadow-md">
                            <div class="flex items-start justify-between gap-3">
                                <h2 class="text-lg font-semibold"><? echo $device_data[$i]["device_name"] ?></h2>
                                <span class="shrink-0 rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700"><? echo $device_data[$i]["device_status"] ?></span>
                            </div>
                            <dl class="mt-4 space-y-2 text-sm">
                                <div class="flex justify-between gap-3">
                                    <dt class="text-slate-500">N° de série:</dt>
                                    <dd class="font-mono"><? echo $device_data[$i]["device_sn"] ?></dd>
                                </div>
                                <? $Query = "SELECT location_name FROM locations WHERE location_id = ?";
                                $location_slected = $pdo->prepare($Query);
                                $location_slected->execute([(int)($device_data[$i]["location_id"] ?? "")]);
                                $theselectedname = $location_slected->fetchAll(); ?>
                                <div class="flex justify-between gap-3">
                                    <dt class="text-slate-500">l'emplacement :</dt>
                                    <dd class="font-mono"><? echo $theselectedname[0]["location_name"] ?></dd>
                                </div>
                            </dl>
                            <div class="mt-5 flex gap-2 border-t border-slate-100 pt-4">
                                <form action="editform.php" method="POST" class="flex-1">
                                    <input type="hidden" name="id" value="<? echo $device_data[$i]["device_id"] ?>">
                                    <button type="submit" class="w-full cursor-pointer rounded-lg border border-green-300 px-3 py-2 text-sm font-medium text-green-600 hover:bg-green-50">Modifier</button>
                                </form>
                                <form action="delete.php" method="POST" class="flex-1" onsubmit="return confirm('Supprimer cet équipement ?')">
                                    <input type="hidden" name="id" value="<? echo $device_data[$i]["device_id"] ?>">
                                    <button type="submit" class="w-full cursor-pointer rounded-lg border border-red-300 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50">Supprimer</button>
                                </form>
                            </div>
                        </article>
                    <? } ?>
                    <? if ($device_data[$i]["device_status"] == "En maintenance") { ?>
                        <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                            <div class="flex items-start justify-between gap-3">
                                <h2 class="text-lg font-semibold"><? echo $device_data[$i]["device_name"] ?></h2>
                                <span class="shrink-0 rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-700"><? echo $device_data[$i]["device_status"] ?></span>
                            </div>
                            <dl class="mt-4 space-y-2 text-sm">
                                <div class="flex justify-between gap-3">
                                    <dt class="text-slate-500">N° de série:</dt>
                                    <dd class="font-mono"><? echo $device_data[$i]["device_sn"] ?></dd>
                                </div>
                                <? $Query = "SELECT location_name FROM locations WHERE location_id = ?";
                                $location_slected = $pdo->prepare($Query);
                                $location_slected->execute([(int)($device_data[$i]["location_id"] ?? "")]);
                                $theselectedname = $location_slected->fetchAll(); ?>
                                <div class="flex justify-between gap-3">
                                    <dt class="text-slate-500">l'emplacement :</dt>
                                    <dd class="font-mono"><? echo $theselectedname[0]["location_name"] ?></dd>
                                </div>
                            </dl>
                            <div class="mt-5 flex gap-2 border-t border-slate-100 pt-4">
                                <form action="editform.php" method="GET" class="flex-1">
                                    <input type="hidden" name="id" value="<? echo $device_data[$i]["device_id"] ?>">
                                    <button type="submit" class="w-full cursor-pointer rounded-lg border border-green-300 px-3 py-2 text-sm font-medium text-green-600 hover:bg-green-50">Modifier</button>
                                </form>
                                <form action="delete.php" method="POST" class="flex-1" onsubmit="return confirm('Supprimer cet équipement ?')">
                                    <input type="hidden" name="id" value="<? echo $device_data[$i]["device_id"] ?>">
                                    <button type="submit" class="w-full cursor-pointer rounded-lg border border-red-300 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50">Supprimer</button>
                                </form>
                            </div>
                        </article>
                    <? } ?>
            <? }
            } ?>

            <?
            if (isset($_GET["device_status"]) == true) {
                for ($i = 0; $i < count($device_data); $i++) { ?>
                    <? if ($device_data[$i]["device_status"] == $_GET["device_status"]) { ?>
                        <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                            <div class="flex items-start justify-between gap-3">
                                <h2 class="text-lg font-semibold"><? echo $device_data[$i]["device_name"] ?></h2>
                                <span class="shrink-0 rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700"><? echo $device_data[$i]["device_status"] ?></span>
                            </div>
                            <dl class="mt-4 space-y-2 text-sm">
                                <div class="flex justify-between gap-3">
                                    <dt class="text-slate-500">N° de série:</dt>
                                    <dd class="font-mono"><? echo $device_data[$i]["device_sn"] ?></dd>
                                </div>
                                <? $Query = "SELECT location_name FROM locations WHERE location_id = ?";
                                $location_slected = $pdo->prepare($Query);
                                $location_slected->execute([(int)($device_data[$i]["location_id"] ?? "")]);
                                $theselectedname = $location_slected->fetchAll(); ?>
                                <div class="flex justify-between gap-3">
                                    <dt class="text-slate-500">l'emplacement :</dt>
                                    <dd class="font-mono"><? echo $theselectedname[0]["location_name"] ?></dd>
                                </div>
                            </dl>
                            <div class="mt-5 flex gap-2 border-t border-slate-100 pt-4">
                                <form action="editform.php" method="POST" class="flex-1">
                                    <input type="hidden" name="id" value="<? echo $device_data[$i]["device_id"] ?>">
                                    <button type="submit" class="w-full cursor-pointer rounded-lg border border-green-300 px-3 py-2 text-sm font-medium text-green-600 hover:bg-green-50">Modifier</button>
                                </form>
                                <form action="delete.php" method="POST" class="flex-1" onsubmit="return confirm('Supprimer cet équipement ?')">
                                    <input type="hidden" name="id" value="<? echo $device_data[$i]["device_id"] ?>">
                                    <button type="submit" class="w-full cursor-pointer rounded-lg border border-red-300 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50">Supprimer</button>
                                </form>
                            </div>
                        </article>
                    <? } ?>
                    <? if ($_GET["device_status"] == "all") {
                        for ($i = 0; $i < count($device_data); $i++) { ?>
                            <? if ($device_data[$i]["device_status"] == "En ligne") { ?>
                                <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                                    <div class="flex items-start justify-between gap-3">
                                        <h2 class="text-lg font-semibold"><? echo $device_data[$i]["device_name"] ?></h2>
                                        <span class="shrink-0 rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700"><? echo $device_data[$i]["device_status"] ?></span>
                                    </div>
                                    <dl class="mt-4 space-y-2 text-sm">
                                        <div class="flex justify-between gap-3">
                                            <dt class="text-slate-500">N° de série:</dt>
                                            <dd class="font-mono"><? echo $device_data[$i]["device_sn"] ?></dd>
                                        </div>
                                        <? $Query = "SELECT location_name FROM locations WHERE location_id = ?";
                                        $location_slected = $pdo->prepare($Query);
                                        $location_slected->execute([(int)($device_data[$i]["location_id"] ?? "")]);
                                        $theselectedname = $location_slected->fetchAll(); ?>
                                        <div class="flex justify-between gap-3">
                                            <dt class="text-slate-500">l'emplacement :</dt>
                                            <dd class="font-mono"><? echo $theselectedname[0]["location_name"] ?></dd>
                                        </div>
                                    </dl>
                                    <div class="mt-5 flex gap-2 border-t border-slate-100 pt-4">
                                        <form action="editform.php" method="POST" class="flex-1">
                                            <input type="hidden" name="id" value="<? echo $device_data[$i]["device_id"] ?>">
                                            <button type="submit" class="w-full cursor-pointer rounded-lg border border-green-300 px-3 py-2 text-sm font-medium text-green-600 hover:bg-green-50">Modifier</button>
                                        </form>
                                        <form action="delete.php" method="POST" class="flex-1" onsubmit="return confirm('Supprimer cet équipement ?')">
                                            <input type="hidden" name="id" value="<? echo $device_data[$i]["device_id"] ?>">
                                            <button type="submit" class="w-full cursor-pointer rounded-lg border border-red-300 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50">Supprimer</button>
                                        </form>
                                    </div>
                                </article>
                            <? } ?>
                            <? if ($device_data[$i]["device_status"] == "Hors ligne") { ?>
                                <article class="rounded-xl border border-red-300 bg-white p-5 shadow-sm transition hover:shadow-md">
                                    <div class="flex items-start justify-between gap-3">
                                        <h2 class="text-lg font-semibold"><? echo $device_data[$i]["device_name"] ?></h2>
                                        <span class="shrink-0 rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700"><? echo $device_data[$i]["device_status"] ?></span>
                                    </div>
                                    <dl class="mt-4 space-y-2 text-sm">
                                        <div class="flex justify-between gap-3">
                                            <dt class="text-slate-500">N° de série:</dt>
                                            <dd class="font-mono"><? echo $device_data[$i]["device_sn"] ?></dd>
                                        </div>
                                        <? $Query = "SELECT location_name FROM locations WHERE location_id = ?";
                                        $location_slected = $pdo->prepare($Query);
                                        $location_slected->execute([(int)($device_data[$i]["location_id"] ?? "")]);
                                        $theselectedname = $location_slected->fetchAll(); ?>
                                        <div class="flex justify-between gap-3">
                                            <dt class="text-slate-500">l'emplacement :</dt>
                                            <dd class="font-mono"><? echo $theselectedname[0]["location_name"] ?></dd>
                                        </div>
                                    </dl>
                                    <div class="mt-5 flex gap-2 border-t border-slate-100 pt-4">
                                        <form action="editform.php" method="POST" class="flex-1">
                                            <input type="hidden" name="id" value="<? echo $device_data[$i]["device_id"] ?>">
                                            <button type="submit" class="w-full cursor-pointer rounded-lg border border-green-300 px-3 py-2 text-sm font-medium text-green-600 hover:bg-green-50">Modifier</button>
                                        </form>
                                        <form action="delete.php" method="POST" class="flex-1" onsubmit="return confirm('Supprimer cet équipement ?')">
                                            <input type="hidden" name="id" value="<? echo $device_data[$i]["device_id"] ?>">
                                            <button type="submit" class="w-full cursor-pointer rounded-lg border border-red-300 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50">Supprimer</button>
                                        </form>
                                    </div>
                                </article>
                            <? } ?>
                            <? if ($device_data[$i]["device_status"] == "En maintenance") { ?>
                                <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                                    <div class="flex items-start justify-between gap-3">
                                        <h2 class="text-lg font-semibold"><? echo $device_data[$i]["device_name"] ?></h2>
                                        <span class="shrink-0 rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-700"><? echo $device_data[$i]["device_status"] ?></span>
                                    </div>
                                    <dl class="mt-4 space-y-2 text-sm">
                                        <div class="flex justify-between gap-3">
                                            <dt class="text-slate-500">N° de série:</dt>
                                            <dd class="font-mono"><? echo $device_data[$i]["device_sn"] ?></dd>
                                        </div>
                                        <? $Query = "SELECT location_name FROM locations WHERE location_id = ?";
                                        $location_slected = $pdo->prepare($Query);
                                        $location_slected->execute([(int)($device_data[$i]["location_id"] ?? "")]);
                                        $theselectedname = $location_slected->fetchAll(); ?>
                                        <div class="flex justify-between gap-3">
                                            <dt class="text-slate-500">l'emplacement :</dt>
                                            <dd class="font-mono"><? echo $theselectedname[0]["location_name"] ?></dd>
                                        </div>
                                    </dl>
                                    <div class="mt-5 flex gap-2 border-t border-slate-100 pt-4">
                                        <form action="editform.php" method="GET" class="flex-1">
                                            <input type="hidden" name="id" value="<? echo $device_data[$i]["device_id"] ?>">
                                            <button type="submit" class="w-full cursor-pointer rounded-lg border border-green-300 px-3 py-2 text-sm font-medium text-green-600 hover:bg-green-50">Modifier</button>
                                        </form>
                                        <form action="delete.php" method="POST" class="flex-1" onsubmit="return confirm('Supprimer cet équipement ?')">
                                            <input type="hidden" name="id" value="<? echo $device_data[$i]["device_id"] ?>">
                                            <button type="submit" class="w-full cursor-pointer rounded-lg border border-red-300 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50">Supprimer</button>
                                        </form>
                                    </div>
                                </article>
                            <? } ?>
                    <? }
                    } ?>
                <? } ?>
            <? } ?>
        </section>
    </main>
    <footer class="py-4 text-center text-sm text-slate-500">
        Gestion des équipements IoT
    </footer>
</body>
<? session_unset(); ?>

</html>