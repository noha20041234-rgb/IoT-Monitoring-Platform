
<?php
include "connection.php";

$Query = "SELECT
            Devices.id,
            Devices.name,
            Devices.number_serie,
            Devices.status,
            location.NAME AS location_name
        FROM Devices
        INNER JOIN location
        ON Devices.location_id = location.ID";
$result = mysqli_query($con, $Query);
$queryTotal="SELECT COUNT(*) AS total FROM Devices";
$rstTotal=mysqli_query($con,$queryTotal);
$total=mysqli_fetch_assoc($rstTotal)['total'];
$queryStatus="SELECT status, COUNT(*) AS nombre
          FROM Devices
          GROUP BY status";
$ress=mysqli_query($con, $queryStatus);
$numStatus=mysqli_fetch_all($ress, MYSQLI_ASSOC);
var_dump($numStatus);
$active = 0;
$inactive = 0;
$maintenance = 0;
foreach($numStatus as $row){
    if($row['status']='Active'){
        $active=$row['nombre'];
    }if($row['status']='Inactive'){
        $inactive=$row['nombre'];
    }if($row['status']='Maintenance'){
        $maintenance=$row['nombre'];
    }
}
?>





<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IoT Monitoring - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    
    <div class="w-64 bg-green-950 text-white p-6 hidden md:block">

        <h1 class="text-2xl font-bold text-lime-400 mb-12">
            IoT Monitoring
        </h1>

        <p class="text-xs uppercase text-gray-400 mb-4 tracking-wider">
            Menu principal
        </p>

        <nav class="space-y-3">

            <a href="index.php"
               class="flex items-center gap-3 bg-lime-400 text-green-950 p-3 rounded-xl font-semibold">
               
                Dashboard
            </a>

            <a href="#" class="block p-3 rounded-xl text-gray-300 hover:bg-green-900">
                 Devices
            </a>

            
        </nav>

        <div class="mt-16 border-t border-green-800 pt-5">
            <p class="text-xs text-gray-400">IoT Monitoring Platform</p>
            
        </div>

</div>


    <!-- MAIN CONTENT -->
    <main class="flex-1 p-6 md:p-8">

        <!-- HEADER -->
        <header class="flex justify-between items-center mb-8">

            <div>

                <h2 class="text-3xl font-bold text-gray-800">
                    Tableau de bord
                </h2>

                <p class="text-gray-500 mt-2">
                    Bienvenue dans votre plateforme IoT.
                </p>
            </div>

        </header>


        
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-10">

           
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-center">
                    <p class="text-gray-500 font-medium">Total Devices</p>
                
                </div>

                <h3 class="text-3xl font-bold text-green-950 mt-5"><?= $total ?></h3>

                <p class="text-sm text-gray-400 mt-2">
                    Tous les équipements
                </p>
            </div>


            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-center">
                    <p class="text-gray-500 font-medium">En ligne</p>
                    
                </div>

                <h3 class="text-3xl font-bold text-green-600 mt-5"><?= $active?></h3>

                <p class="text-sm text-gray-400 mt-2">
                    Équipements actifs
                </p>
            </div>


            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-center">
                    <p class="text-gray-500 font-medium">Hors ligne</p>
                    
                </div>

                <h3 class="text-3xl font-bold text-red-500 mt-5"><?= $inactive?></h3>

                <p class="text-sm text-gray-400 mt-2">
                    Équipements inactifs
                </p>
            </div>


            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-center">
                    <p class="text-gray-500 font-medium">Maintenance</p>
                    
                </div>

                <h3 class="text-3xl font-bold text-yellow-500 mt-5"><?= $maintenance?></h3>

                <p class="text-sm text-gray-400 mt-2">
                    En maintenance
                </p>
            </div>

        </section>


        
        <section class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="p-6 flex justify-between items-center border-b border-gray-100">

                <div>
                    <h3 class="text-xl font-bold text-gray-800">
                        Liste des équipements
                    </h3>

                    <p class="text-sm text-gray-400 mt-1">
                        Gestion et suivi de vos appareils IoT
                    </p>
                </div>
                

                
                    <a href="create.php"
                   class="bg-green-950 text-white px-5 py-3 rounded-lg hover:bg-green-800">
                    + Ajouter un équipement
                </a>
                

            </div>


            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-green-950 text-white">

                        <tr>
                            <th class="p-4 text-sm font-semibold">Nom</th>
                            <th class="p-4 text-sm font-semibold">Numéro de série</th>
                            <th class="p-4 text-sm font-semibold">État</th>
                            <th class="p-4 text-sm font-semibold">Lieu</th>
                            <th class="p-4 text-sm font-semibold">Actions</th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                             
                        ?>

                        <tr class="hover:bg-green-50 transition">

                            <td class="p-4 font-semibold text-gray-800">
                                <?= $row["name"] ?>
                            </td>

                            <td class="p-4 text-gray-500">
                                <?= $row["number_serie"] ?>
                            </td>

                            <td class="p-4">

                                <?php if ($row["status"] == "Active") { ?>

                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                                        Active
                                    </span>

                                <?php } elseif ($row["status"] == "Inactive") { ?>

                                    <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-xs font-semibold">
                                        Inactive
                                    </span>

                                <?php } else { ?>

                                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-semibold">
                                        Maintenance
                                    </span>

                                <?php } ?>

                            </td>

                            <td class="p-4 text-gray-500">
                                <?= $row["location_name"] ?>
                            </td>
                            <td class="p-4 flex gap-2">

    
    <form action="edit.php" method="GET">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <button type="submit"
            class="bg-blue-600 text-white px-3 py-2 rounded-lg">
            Modifier
        </button>
    </form>

    
    <form action="delete.php" method="POST">
        <input type="hidden" name="id" value="<?= $row['id']?>">
        <button type="submit"
            class="bg-red-600 text-white px-3 py-2 rounded-lg">
            Supprimer
        </button>
    </form>

</td>

                        </tr>

                        <?php
                        }
                        ?>

                    </tbody>

                </table>

            </div>

        </section>


        
    </main>

</div>

</body>
</html>