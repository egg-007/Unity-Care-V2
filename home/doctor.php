<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unity Care Clinic Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-gray-900 text-white font-sans" cz-shortcut-listen="true">
    <div class="flex h-screen">
    <?php
    include "../config/config.php";
    include "sidebar.php";
        ?>

        <!-- Main Content -->
        <main class="flex-1 p-8 overflow-auto">

            <!-- Stats Cards -->
            <div class="grid grid-cols-3 gap-6 mb-8">
                <div class="bg-teal-700 p-6 rounded-lg">
                    <p class="text-sm text-teal-200 mb-2">TOTAL DOCTORS</p>
                    <p class="text-4xl font-bold">
                    <?php 
                    // TODO
                        echo " 3 "
                    ?>
                    </p>
                </div>
                <div class="bg-gray-700 p-6 rounded-lg">
                    <p class="text-sm text-gray-300 mb-2">TOTAL PATIENTS</p>
                    <p class="text-4xl font-bold">
                        <?php 
                        // TODO
                        echo  "TODO";
                        ?>
                    </p>
                    </p>
                </div>
                <div class="bg-gray-600 p-6 rounded-lg">
                    <p class="text-sm text-gray-300 mb-2">DEPARTMENTS</p>
                    <p class="text-4xl font-bold">
                         <?php 
                        // TODO
                        echo  "TODO";
                        ?>
                        </p>
                    </p>
                    </p>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-2 gap-6 mb-8">
                <!-- DOCTORS IN DEPARTMENT -->
                <div class="bg-gray-800 p-6 rounded-lg">
                    <h3 class="text-lg font-semibold mb-4">DOCTORS IN DEPARTMENT</h3>
                    <div class="flex items-end justify-around h-64" style="COLOR: coral;">
                        <canvas id="myChart"></canvas>

                        
                        <!-- <script>
                             <?php 
                            // TODO
                            echo  "TODO";
                                ?>
                            const ctx = document.getElementById('myChart');

                            const Cardiology = <?php $query = "select * from doctors where department_id='1'";
                            $stm = mysqli_query($mysql, $query);
                            echo $stm->num_rows;
                            ?>;
                            const Neurology = <?php $query = "select * from doctors where department_id='2'";
                            $stm = mysqli_query($mysql, $query);
                            echo $stm->num_rows;
                            ?>;
                            const Pediatrics = <?php $query = "select * from doctors where department_id='3'";
                            $stm = mysqli_query($mysql, $query);
                            echo $stm->num_rows;
                            ?>;
                            const Orthopedics = <?php $query = "select * from doctors where department_id='4'";
                            $stm = mysqli_query($mysql, $query);
                            echo $stm->num_rows;
                            ?>;
                            const Emergency = <?php $query = "select * from doctors where department_id='5'";
                            $stm = mysqli_query($mysql, $query);
                            echo $stm->num_rows;
                            ?>;
                            const Dermatology = <?php $query = "select * from doctors where department_id='6'";
                            $stm = mysqli_query($mysql, $query);
                            echo $stm->num_rows;
                            ?>;
                            const Radiology = <?php $query = "select * from doctors where department_id='7'";
                            $stm = mysqli_query($mysql, $query);
                            echo $stm->num_rows;
                            ?>;
                            new Chart(ctx, {
                                type: 'bar',
                                data: {
                                    labels: ['Cardiology', 'Neurology', 'Pediatrics', 'Orthopedics', 'Emergency', 'Dermatology', 'Radiology'],
                                    datasets: [{
                                        label: 'DOCTORS',
                                        data: [Cardiology, Neurology, Pediatrics, Orthopedics, Emergency, Dermatology, Radiology],
                                        borderWidth: 1
                                    }]
                                },
                                options: {
                                    scales: {
                                        y: {
                                            beginAtZero: true
                                        }
                                    }
                                }
                            });
                        </script> -->

                    </div>
                </div>

                <!-- Patient Distribution by Age Group -->
                <div class="bg-gray-800 p-6 rounded-lg">
                    <h3 class="text-lg font-semibold mb-4">PATIENT DISTRIBUTION BY AGE GROUP</h3>
                    <canvas id="myChart1"></canvas>
                    <!-- <script>
                        const ctx1 = document.getElementById('myChart1');
                        const Children = <?php $query = "select * from patients where timestampdiff(year, date_of_birth, CURRENT_DATE()) < 15";
                        $stm = mysqli_query($mysql, $query);
                        echo $stm->num_rows;
                        ?>;
                        const Youth = <?php $query = "select * from patients  where timestampdiff(year, date_of_birth, CURRENT_DATE()) between 15 and 24";
                        $stm = mysqli_query($mysql, $query);
                        echo $stm->num_rows;
                        ?>;
                        const Adults = <?php $query = "select * from patients WHERE timestampdiff(year, date_of_birth, CURRENT_DATE()) BETWEEN 25 and 60";
                        $stm = mysqli_query($mysql, $query);
                        echo $stm->num_rows;
                        ?>;
                        const Seniors = <?php $query = "select * from patients where timestampdiff(year, date_of_birth, CURRENT_DATE()) > 60";
                        $stms = mysqli_query($mysql, $query);
                        echo $stms->num_rows;
                        ?>;
                        new Chart(ctx1, {
                            type: 'doughnut',
                            data: {
                                labels: ['0-14', '15-24', '24-60', '60+'],
                                datasets: [{
                                    label: 'Patient Distribution',
                                    data: [Children, Youth, Adults, Seniors],
                                    backgroundColor: [
                                        'rgba(143, 178, 253, 1)',
                                        'rgba(80, 185, 255, 1)',
                                        'rgba(86, 117, 255, 1)',
                                        'rgba(60, 95, 250, 1)'
                                    ],
                                    hoverOffset: 4
                                }]
                            }
                        });
                    </script> -->
                </div>
            </div>

            <!-- Recent Activity & Features -->
            <div class="grid gap-6">
                <!-- Recent Activity -->
                <div class="bg-gray-800 p-6 rounded-lg">
                    <h3 class="text-lg font-semibold mb-4">RECENT ACTIVITY</h3>
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-700">
                                <th class="text-gray-400">User ID</th>
                                <th class="text-gray-400">full name</th>
                                <th class="text-gray-400">email</th>
                                <th class="text-gray-400">gender</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                        // TODO
                        echo  "TODO";
                            // $query = "select * from patients order by id desc limit 5";
                            // $stm = mysqli_query($mysql, $query);
                            // while ($row = mysqli_fetch_assoc($stm)) {
                            //     echo "
                            //             <tr>
                            //                 <td>$row[id]</td>
                            //                 <td>$row[full_name]</td>
                            //                 <td>$row[email]</td>
                            //                 <td>$row[gender]</td>
                            //              </tr>
                            //             ";
                            // }
                            ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </main>
    </div>
    
    <script>
        if ('WebSocket' in window) {
            (function () {
                function refreshCSS() {
                    var sheets = [].slice.call(document.getElementsByTagName("link"));
                    var head = document.getElementsByTagName("head")[0];
                    for (var i = 0; i < sheets.length; ++i) {
                        var elem = sheets[i];
                        var parent = elem.parentElement || head;
                        parent.removeChild(elem);
                        var rel = elem.rel;
                        if (elem.href && typeof rel != "string" || rel.length == 0 || rel.toLowerCase() == "stylesheet") {
                            var url = elem.href.replace(/(&|\?)_cacheOverride=\d+/, '');
                            elem.href = url + (url.indexOf('?') >= 0 ? '&' : '?') + '_cacheOverride=' + (new Date().valueOf());
                        }
                        parent.appendChild(elem);
                    }
                }
                var protocol = window.location.protocol === 'http:' ? 'ws://' : 'wss://';
                var address = protocol + window.location.host + window.location.pathname + '/ws';
                var socket = new WebSocket(address);
                socket.onmessage = function (msg) {
                    if (msg.data == 'reload') window.location.reload();
                    else if (msg.data == 'refreshcss') refreshCSS();
                };
                if (sessionStorage && !sessionStorage.getItem('IsThisFirstTime_Log_From_LiveServer')) {
                    console.log('Live reload enabled.');
                    sessionStorage.setItem('IsThisFirstTime_Log_From_LiveServer', true);
                }
            })();
        }
        else {
            console.error('Upgrade your browser. This Browser is NOT supported WebSocket for Live-Reloading.');
        }
    </script>

</body>

</html>