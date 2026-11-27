
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un niveau - Gestion Scolaire</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css">
</head>

<body class="bg-gray-100 m-0">

    <div class="w-full min-h-screen">

        <!-- Overlay mobile -->
        <div id="overlay" class="fixed inset-0 bg-black/40 z-30 hidden md:hidden"></div>

        <!-- Sidebar -->
        <div id="sidebar" class="w-60 shrink-0 bg-red-800 h-screen fixed left-0 top-0 overflow-hidden z-40 -translate-x-full md:translate-x-0 transition-transform duration-300">

            <div class="w-45 h-15 mt-4 ml-9 flex justify-between">

                <div class="w-12 h-12 mt-1 bg-[url(images.jpg)] bg-cover bg-top rounded-xl shrink-0"></div>

                <div class="w-33 max-w-full min-h-[60px] ml-4">
                    <h1 class="text-white text-xl font-bold mt-1">ECOLE 221</h1>
                    <p class="text-orange-200 font-bold text-[10px]">GESTION SCOLAIRE</p>
                </div>

            </div>

            <a href="Dashboard.php" class="block mx-4 md:mx-8">
                <div class="w-45 min-h-8 mt-12 rounded-[9px] flex items-center text-white text-sm">
                    <i class="fa-solid fa-house ml-5"></i>
                    <span class="font-bold ml-4">Tableau de bord</span>
                </div>
            </a>

            <a href="filiére.php" class="block mx-4 md:mx-8">
                <div class="w-45 min-h-8 mt-4 rounded-[9px] flex items-center text-white text-sm">
                    <i class="fa-solid fa-sliders ml-5 rotate-90"></i>
                    <span class="font-bold ml-4">Filières</span>
                </div>
            </a>

            <a href="niveau.php" class="block mx-4 md:mx-8">
                <div class="w-42 min-h-8 ml-1 bg-orange-200 mt-4 rounded-[9px] flex items-center text-red-800 text-sm">
                    <i class="fa-solid fa-sliders ml-4"></i>
                    <span class="font-bold ml-4">Niveaux</span>
                </div>
            </a>

            <a href="classe.php" class="block mx-4 md:mx-8">
                <div class="w-45 min-h-8 mt-4 rounded-[9px] flex items-center text-white text-sm">
                    <i class="fa-solid fa-users ml-5"></i>
                    <span class="font-bold ml-4">Classes</span>
                </div>
            </a>

            <a href="etudiant.php" class="block mx-4 md:mx-8">
                <div class="w-45 min-h-8 mt-4 rounded-[9px] flex items-center text-white text-sm">
                    <i class="fa-solid fa-graduation-cap ml-5"></i>
                    <span class="font-bold ml-4">Etudiants</span>
                </div>
            </a>

            <a href="statistique.php" class="block mx-4 md:mx-8">
                <div class="w-45 min-h-8 mt-4 rounded-[9px] flex items-center text-white text-sm">
                    <i class="fa-solid fa-chart-line ml-5"></i>
                    <span class="font-bold ml-4">Statistiques</span>
                </div>
            </a>

            <a href="deconnexion.php" class="block mx-4 md:mx-8">
                <div class="w-45 min-h-8 mt-30 rounded-[9px] flex items-center text-white text-sm">
                    <i class="fa-solid fa-circle-arrow-left ml-5"></i>
                    <span class="font-bold ml-4">Se déconnecter</span>
                </div>
            </a>

        </div>

        <!-- Contenu principal -->
        <div class="w-full md:ml-60 md:w-[calc(100%-15rem)] min-w-0 min-h-screen">

            <!-- Header -->
            <div class="w-full h-13 md:h-17 bg-white border-b border-gray-200 flex items-center justify-between px-4 sm:px-6 md:px-8 fixed top-0 left-0 md:left-60 md:w-[calc(100%-15rem)] z-20">

                <!-- Menu hamburger -->
                <button id="menuBurger" type="button" class="md:hidden text-gray-700 text-xl cursor-pointer">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <!-- Recherche -->
                <div class="hidden md:flex w-80 h-8 items-center border border-gray-300 rounded-full bg-gray-100">
                    <p class="text-gray-700 text-xs ml-3">
                        <i class="fa-solid fa-magnifying-glass text-gray-500"></i>
                        Recherche un niveau...
                    </p>
                </div>

                <!-- Profil et notifications -->
                <div class="flex items-center gap-3 sm:gap-4">

                    <div class="w-8 sm:w-10 h-10 flex items-center justify-center relative">
                        <i class="fa-solid fa-bell text-[18px] text-slate-950"></i>
                        <span class="absolute top-1 right-0 bg-red-600 text-white rounded-full text-[9px] w-3 h-3 flex items-center justify-center">3</span>
                    </div>

                    <div class="w-9 sm:w-11 h-9 sm:h-11 shrink-0 bg-[url(profil.jpg)] bg-cover bg-top rounded-full"></div>

                    <div class="hidden sm:block">
                        <p class="text-[13px] font-bold text-gray-700">Abdou Diop</p>
                        <p class="text-[12px] text-gray-700">Administrateur</p>
                    </div>

                    <div class="flex w-6 sm:w-10 h-10 items-center justify-center">
                        <i class="fa-solid fa-check text-slate-950"></i>
                    </div>

                </div>

            </div>

            <!-- Zone de contenu -->
            <div class="pt-13 md:pt-17 min-h-screen bg-slate-50">

                <!-- Fil d'Ariane -->
                <div class="flex items-center gap-2 pt-6 px-4 sm:px-8 lg:px-10">

                    <div class="w-6 h-6 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-graduation-cap text-red-700 text-sm"></i>
                    </div>

                    <span class="text-[10px] sm:text-xs text-gray-500">
                        Gestion scolaire / Niveaux / Ajout
                    </span>

                </div>

                <!-- Titre et retour -->
                <div class="w-full px-4 sm:px-8 lg:px-10 mt-3">

                    <div>
                        <h2 class="text-[20px] sm:text-[22px] font-bold text-gray-900">
                            Ajouter un niveau
                        </h2>

                        <p class="text-[11px] sm:text-xs text-gray-600 mt-1 leading-relaxed">
                            Remplissez les informations pour créer un nouveau niveau d'études.
                        </p>
                    </div>

                    <a href="niveau.php" class="inline-flex items-center justify-center bg-red-800 hover:bg-red-700 text-white text-[11px] font-bold rounded-lg px-3 h-8 mt-3 transition">
                        <i class="fa-solid fa-arrow-left mr-2"></i>
                        Retour à la liste
                    </a>

                </div>

                <!-- Formulaire -->
                <div class="w-full px-4 sm:px-8 lg:px-10 mt-8 pb-8">

                    <div class="w-full bg-white border border-gray-200 rounded-xl overflow-hidden">

                        <!-- En-tête du formulaire -->
                        <div class="flex items-center gap-3 px-5 py-4 border-b border-gray-100">

                            <div class="w-9 h-9 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-file-circle-plus text-red-700 text-lg"></i>
                            </div>

                            <div>
                                <h3 class="text-[13px] sm:text-[15px] font-bold text-gray-800">
                                    Informations du niveau
                                </h3>

                                <p class="text-[10px] sm:text-[11px] text-gray-500 mt-1">
                                    Les champs marqués d'une étoile sont obligatoires.
                                </p>
                            </div>

                        </div>

                        <!-- Corps du formulaire -->
                        <form action="ajoutniveaux.php" method="POST" class="p-4 sm:p-6">

                            <!-- Code du niveau -->
                            <div class="w-full mb-5">

                                <label for="code_niveau" class="block text-[11px] sm:text-xs font-semibold text-gray-800 mb-2">
                                    Code du niveau <span class="text-red-600">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="code_niveau"
                                    name="code_niveau"
                                    placeholder="Ex : L1, L2, L3, M1, M2"
                                    required
                                    class="w-full h-10 border border-gray-300 rounded-lg px-3 outline-none focus:border-red-700 focus:ring-1 focus:ring-red-100 text-[11px] sm:text-xs text-gray-700">

                            </div>

                            <!-- Libellé du niveau -->
                            <div class="w-full mb-5">

                                <label for="libelle_niveau" class="block text-[11px] sm:text-xs font-semibold text-gray-800 mb-2">
                                    Libellé du niveau <span class="text-red-600">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="libelle_niveau"
                                    name="libelle_niveau"
                                    placeholder="Ex : Première année, Deuxième année..."
                                    required
                                    class="w-full h-10 border border-gray-300 rounded-lg px-3 outline-none focus:border-red-700 focus:ring-1 focus:ring-red-100 text-[11px] sm:text-xs text-gray-700">

                            </div>

                            <!-- Message de vérification -->
                            <div class="flex items-start gap-3 mt-7 mb-5 px-3">

                                <i class="fa-solid fa-circle-exclamation text-red-700 text-sm mt-1 shrink-0"></i>

                                <p class="text-[10px] sm:text-[11px] text-gray-600 leading-relaxed">
                                    Vérifiez les informations saisies avant de créer le niveau.
                                    Les champs obligatoires doivent être renseignés.
                                </p>

                            </div>

                            <!-- Boutons -->
                            <div class="w-full flex flex-col-reverse sm:flex-row sm:justify-between gap-3 border-t border-gray-100 pt-4">

                                <a href="niveau.php" class="w-full sm:w-auto border border-gray-300 hover:bg-gray-100 transition rounded-lg px-5 h-10 flex items-center justify-center text-gray-700 text-[11px] font-semibold">
                                    <i class="fa-solid fa-xmark mr-2"></i>
                                    Annuler
                                </a>

                                <button
                                    type="submit"
                                    name="ajout"
                                    class="w-full sm:w-auto bg-red-800 hover:bg-red-700 transition rounded-lg px-5 h-10 flex items-center justify-center text-white text-[11px] font-semibold cursor-pointer">

                                    <i class="fa-solid fa-plus mr-2"></i>
                                    Ajouter un niveau

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- JavaScript menu mobile -->
    <script>

        const menuBurger = document.getElementById("menuBurger");
        const sidebar = document.getElementById("sidebar");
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
