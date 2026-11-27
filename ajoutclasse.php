<?php
require_once 'Data.php';

if (isset($_POST["ajout"])) {

    $classe = [
        "code_classe" => $_POST["code_classe"],
        "nom_classe" => $_POST["nom_classe"],
        "filiere" => $_POST["filiere"],
        "niveau" => $_POST["niveau"],
        "capacite" => $_POST["capacite"]
    ];

    $_SESSION["classes"][] = $classe;
    header("Location: classe.php");
    exit;
}

if (!isset($_SESSION["connecte"]) || $_SESSION["connecte"] !== true) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une classe - Ecole 221</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css">
</head>

<body class="bg-[#f4f7fb] m-0 text-slate-800">

    <div class="w-full min-h-screen flex">

        <div id="sidebar" class="w-60 shrink-0 bg-red-800 h-screen fixed left-0 top-0 overflow-hidden z-40 -translate-x-full md:translate-x-0 transition-transform duration-300">

            <a href="Dashboard.php">
                <div class="w-45 h-15 mt-4 ml-9 flex justify-between">
                <div class="w-12 h-12 mt-1 bg-[url(images.jpg)] bg-cover bg-top rounded-xl shrink-0"></div>
                <div class="w-33 max-w-full min-h-[60px] ml-4">
                    <h1 class="text-white text-xl font-bold mt-1">ECOLE 221</h1>
                    <p class="text-orange-200 font-bold text-[10px]">GESTION SCOLAIRE</p>
                </div>
            </div>
            </a>

            <a href="Dashboard.php" class="cursor-pointer block mx-4 md:mx-8">
                <div class="w-45 min-h-8 ml-1 mt-12 rounded-[9px] flex items-center text-white text-sm">
                    <i class="fa-solid fa-house ml-5"></i>
                    <span class="font-bold ml-3">Tableau de bord</span>
                </div>
            </a>

            <a href="filiére.php" class="cursor-pointer block mx-4 md:mx-8">
                <div class="w-45 min-h-8 mt-4 rounded-[9px] flex items-center text-white text-sm">
                    <i class="fa-solid fa-sliders rotate-90 ml-5"></i>
                    <span class="font-bold ml-4">Filières</span>
                </div>
            </a>

            <a href="niveau.php" class="cursor-pointer block mx-4 md:mx-8">
                <div class="w-45 min-h-8 mt-4 rounded-[9px] flex items-center text-white text-sm">
                    <i class="fa-solid fa-sliders ml-5"></i>
                    <span class="font-bold ml-4">Niveaux</span>
                </div>
            </a>

            <a href="classe.php" class="cursor-pointer block mx-4 md:mx-8">
                <div class="w-42 min-h-8 ml-1 bg-orange-200 mt-4 rounded-[9px] flex items-center text-red-800 text-sm">
                    <i class="fa-solid fa-users ml-4"></i>
                    <span class="font-bold ml-4">Classes</span>
                </div>
            </a>

            <a href="etudiant.php" class="cursor-pointer block mx-4 md:mx-8">
                <div class="w-45 min-h-8 mt-4 rounded-[9px] flex items-center text-white text-sm">
                    <i class="fa-solid fa-graduation-cap ml-5"></i>
                    <span class="font-bold ml-4">Etudiants</span>
                </div>
            </a>

            <a href="statistique.php" class="cursor-pointer block mx-4 md:mx-8">
                <div class="w-45 min-h-8 mt-4 rounded-[9px] flex items-center text-white text-sm">
                    <i class="fa-solid fa-chart-line ml-5"></i>
                    <span class="font-bold ml-4">Statistiques</span>
                </div>
            </a>

            <a href="déconnexion.php" class="cursor-pointer block mx-4 md:mx-8">
                <div class="w-45 min-h-8  mt-80 md:mt-30 rounded-[9px] flex items-center text-white text-sm">
                    <i class="fa-solid fa-circle-arrow-left ml-5"></i>
                    <span class="font-bold ml-4">Se déconnecter</span>
                </div>
            </a>

        </div>

        <div id="overlay" class="fixed inset-0 bg-black/40 z-30 hidden md:hidden"></div>

        <div class="w-full md:ml-60 md:w-[calc(100%-15rem)] min-w-0 min-h-screen">

            <div class="w-full md:w-[calc(100%-15rem)] bg-white h-17 flex items-center justify-center fixed top-0 left-0 md:left-60 z-20">

                <div class="w-full max-w-[960px] h-12 flex items-center justify-between px-4 sm:px-5">

                    <button id="menuBurger" type="button" class="md:hidden text-gray-800 text-xl mr-3">
                        <i class="fa-solid fa-bars"></i>
                    </button>

                    <div class="hidden sm:flex w-80 h-7 flex-col justify-center border border-gray-300 rounded-full bg-gray-100">
                        <p class="text-gray-700 text-xs ml-3">
                            <i class="fa-solid fa-magnifying-glass text-gray-500"></i>
                            Recherche une classe.......................
                        </p>
                    </div>

                    <div class="h-12 flex items-center justify-between gap-2 sm:gap-3 ml-auto">

                        <div class="w-10 h-10 flex items-center justify-center relative">
                            <i class="fa-solid fa-bell text-[18px] text-slate-950"></i>
                            <span class="absolute top-1 right-1 bg-red-600 text-white rounded-full text-[9px] w-3 h-3 flex items-center justify-center">3</span>
                        </div>

                        <div class="w-11 h-11 shrink-0 bg-[url(profil.jpg)] bg-cover bg-top rounded-full ml-1 sm:ml-4"></div>

                        <div class="min-w-0 hidden sm:block">
                            <p class="text-[13px] font-bold text-gray-700">Abdou Diop</p>
                            <p class="text-[12px] text-gray-700">Administrateur</p>
                        </div>

                        <div class="w-6 sm:w-10 h-10 flex items-center justify-center">
                            <i class="fa-solid fa-check text-slate-950"></i>
                        </div>

                    </div>
                </div>
            </div>

            <div class="px-4 sm:px-6 lg:px-9 pt-24 pb-5 flex flex-wrap items-center justify-between gap-4">

                <div>

                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center">
                            <i class="fa-solid fa-graduation-cap text-red-700"></i>
                        </div>

                        <span class="text-xs text-gray-500">
                            Gestion scolaire / Classes / Ajout
                        </span>
                    </div>

                    <h2 class="text-xl font-bold text-gray-800">
                        Ajouter une classe
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Remplissez les informations ci-dessous pour créer une nouvelle classe.
                    </p>

                </div>

                <a href="classe.php"
                   class="bg-red-800 hover:bg-red-700 text-white text-xs font-semibold px-4 py-2 rounded-lg flex items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-arrow-left"></i>
                    Retour à la liste
                </a>

            </div>

            <div class="px-4 sm:px-8 pb-10">

                <div class="w-full max-w-[720px] mx-auto bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mt-6">

                    <div class="px-4 sm:px-8 py-3 border-b border-gray-100 flex items-center gap-4">

                        <div class="w-12 h-12 shrink-0 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-users text-red-700 text-xl"></i>
                        </div>

                        <div class="min-w-0">
                            <h3 class="text-base font-bold text-gray-800">
                                Informations de la classe
                            </h3>

                            <p class="text-xs text-gray-500 mt-1">
                                Les champs marqués d'une étoile sont obligatoires.
                            </p>
                        </div>

                    </div>

                    <form action="ajoutclasse.php" method="POST" class="px-4 sm:px-8 py-5">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-5 gap-y-5">

                            <div>
                                <label for="code_classe" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Code de la classe <span class="text-red-600">*</span>
                                </label>

                                <div class="flex items-center border border-gray-300 rounded-lg px-3 h-10 bg-white">
                                    <input
                                        type="text"
                                        id="code_classe"
                                        name="code_classe"
                                        placeholder="Ex : L1 Dev"
                                        required
                                        class="w-full py-3 px-3 text-sm outline-none bg-transparent placeholder:text-gray-400">
                                </div>
                            </div>

                            <div>
                                <label for="nom_classe" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Nom de la classe <span class="text-red-600">*</span>
                                </label>

                                <div class="flex items-center border border-gray-300 rounded-lg px-3 h-10 bg-white">
                                    <input
                                        type="text"
                                        id="nom_classe"
                                        name="nom_classe"
                                        placeholder="Ex : Développement Web L1 - A"
                                        required
                                        class="w-full py-3 px-3 text-sm outline-none bg-transparent placeholder:text-gray-400">
                                </div>
                            </div>

                            <div>
                                <label for="filiere" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Filière <span class="text-red-600">*</span>
                                </label>

                                <select
                                    id="filiere"
                                    name="filiere"
                                    required
                                    class="w-full border border-gray-300 rounded-lg px-3 h-10 text-sm text-gray-600 bg-white outline-none">

                                    <option value="" selected disabled>Ex : Sélectionner une filière</option>
                                    <option value="Développement Web et Mobile">Développement Web et Mobile</option>
                                    <option value="Réseaux et Systèmes">Réseaux et Systèmes</option>
                                    <option value="Développement Mobile">Développement Mobile</option>
                                    <option value="Data Science">Data Science</option>
                                    <option value="UI/UX Design">UI/UX Design</option>
                                    <option value="Cybersécurité">Cybersécurité</option>
                                    <option value="Intelligence Artificielle & Big Data">Intelligence Artificielle & Big Data</option>
                                    <option value="Marketing Digital">Marketing Digital</option>

                                </select>
                            </div>

                            <div>
                                <label for="niveau" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Niveau <span class="text-red-600">*</span>
                                </label>

                                <select
                                    id="niveau"
                                    name="niveau"
                                    required
                                    class="w-full border border-gray-300 rounded-lg px-3 h-10 text-sm text-gray-600 bg-white outline-none">

                                    <option value="" selected disabled>Ex : Sélectionner un niveau</option>
                                    <option value="L1">Licence 1 (L1)</option>
                                    <option value="L2">Licence 2 (L2)</option>
                                    <option value="L3">Licence 3 (L3)</option>
                                    <option value="M1">Master 1 (M1)</option>
                                    <option value="M2">Master 2 (M2)</option>

                                </select>
                            </div>

                            <div>
                                <label for="capacite" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Capacité <span class="text-red-600">*</span>
                                </label>

                                <div class="flex items-center border border-gray-300 rounded-lg px-3 h-10 bg-white">
                                    <input
                                        type="number"
                                        id="capacite"
                                        name="capacite"
                                        placeholder="Ex : 30"
                                        min="1"
                                        required
                                        class="w-full py-3 px-3 text-sm outline-none bg-transparent placeholder:text-gray-400">
                                </div>
                            </div>

                        </div>

                        <div class="mt-4 p-4 flex items-start gap-3">
                            <i class="fa-solid fa-circle-info text-red-700 mt-0.5"></i>

                            <p class="text-xs text-gray-600 leading-5">
                                Vérifiez les informations saisies avant de créer la classe.
                                Les champs obligatoires doivent être renseignés.
                            </p>
                        </div>

                        <div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-3 pt-5 border-t border-gray-100">

                            <a href="classe.php"
                               class="w-full sm:w-auto text-center border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-5 py-2 rounded-lg">
                                <i class="fa-solid fa-xmark mr-2"></i>
                                Annuler
                            </a>

                            <button
                                type="submit"
                                name="ajout"
                                class="w-full sm:w-auto bg-red-800 hover:bg-red-700 text-white text-xs font-semibold px-4 py-2 rounded-lg shadow-sm flex items-center justify-center gap-2">

                                <i class="fa-solid fa-plus"></i>
                                Ajouter une classe

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>

    <script>
        const sidebar = document.getElementById("sidebar");
        const menuBurger = document.getElementById("menuBurger");
        const overlay = document.getElementById("overlay");

        menuBurger.addEventListener("click", function () {
            sidebar.classList.toggle("-translate-x-full");
            overlay.classList.toggle("hidden");
        });

        overlay.addEventListener("click", function () {
            sidebar.classList.add("-translate-x-full");
            overlay.classList.add("hidden");
        });
    </script>

</body>
</html>
