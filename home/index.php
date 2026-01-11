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
    
    // Initialize Config and get PDO connection
    $config = new Config();
    $mysql = $config->getPdo();
    ?>

        <!-- Main Content -->
        <main class="flex-1 p-8 overflow-auto">

            <!-- Stats Cards -->
            <div class="grid grid-cols-3 gap-6 mb-8">
                <div class="bg-teal-700 p-6 rounded-lg">
                    <p class="text-sm text-teal-200 mb-2">TOTAL DOCTORS</p>
                    <p class="text-4xl font-bold">
                    <?php 
                        include_once "../Repositories/DoctorRepository.php";
                        $doctorRepo = new DoctorRepository($mysql);
                        echo $doctorRepo->totalDoctors();
                    ?>
                    </p>
                </div>
                <div class="bg-gray-700 p-6 rounded-lg">
                    <p class="text-sm text-gray-300 mb-2">TOTAL PATIENTS</p>
                    <p class="text-4xl font-bold">
                        <?php 
                        include_once "../Repositories/PatientRepository.php";
                        $patientRepo = new PatientRepository($mysql);
                        echo $patientRepo->totalPatients();
                        ?>
                    </p>
                </div>
                <div class="bg-gray-600 p-6 rounded-lg">
                    <p class="text-sm text-gray-300 mb-2">TOTAL DEPARTMENTS</p>
                    <p class="text-4xl font-bold">
                         <?php 
                        include_once "../Repositories/DepartmentRepository.php";
                        $departmentRepo = new DepartmentRepository($mysql);
                        echo $departmentRepo->totalDepartments();
                        ?>
                    </p>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-2 gap-6 mb-8">
                <!-- DOCTORS IN DEPARTMENT -->
                <div class="bg-gray-800 p-6 rounded-lg">
                    <h3 class="text-lg font-semibold mb-4">DOCTORS IN DEPARTMENT</h3>
                    <div class="flex items-end justify-around h-64">
                        <canvas id="myChart"></canvas>
                        
                        <script>
                            <?php 

                            $departmentRepo = new DepartmentRepository($mysql);
                            $departmentsWithDoctors = $departmentRepo->getAllDepartmentsWithDoctorCount();
                            
                            $departmentNames = [];
                            $doctorCounts = [];
                            
                            foreach ($departmentsWithDoctors as $dept) {
                                $departmentNames[] = $dept['name'];
                                $doctorCounts[] = $dept['doctor_count'];
                            }
                            ?>
                            
                            const ctx = document.getElementById('myChart');
                            
                            new Chart(ctx, {
                                type: 'bar',
                                data: {
                                    labels: <?php echo json_encode($departmentNames); ?>,
                                    datasets: [{
                                        label: 'DOCTORS',
                                        data: <?php echo json_encode($doctorCounts); ?>,
                                        backgroundColor: 'rgba(20, 184, 166, 0.8)',
                                        borderColor: 'rgba(20, 184, 166, 1)',
                                        borderWidth: 1
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: true,
                                    scales: {
                                        y: {
                                            beginAtZero: true,
                                            ticks: {
                                                stepSize: 1,
                                                color: '#9CA3AF'
                                            },
                                            grid: {
                                                color: 'rgba(75, 85, 99, 0.3)'
                                            }
                                        },
                                        x: {
                                            ticks: {
                                                color: '#9CA3AF'
                                            },
                                            grid: {
                                                color: 'rgba(75, 85, 99, 0.3)'
                                            }
                                        }
                                    },
                                    plugins: {
                                        legend: {
                                            labels: {
                                                color: '#9CA3AF'
                                            }
                                        }
                                    }
                                }
                            });
                        </script>

                    </div>
                </div>

                <!-- Patient Distribution by Age Group -->
                <div class="bg-gray-800 p-6 rounded-lg">
                    <h3 class="text-lg font-semibold mb-4">PATIENT DISTRIBUTION BY AGE GROUP</h3>
                    <canvas id="myChart1"></canvas>
                    <script>
                        <?php
                        $patientRepo = new PatientRepository($mysql);
                        
                        // Get patient counts by age range
                        $children = count($patientRepo->getPatientsByAgeRange(0, 14));
                        $youth = count($patientRepo->getPatientsByAgeRange(15, 24));
                        $adults = count($patientRepo->getPatientsByAgeRange(25, 60));
                        $seniors = count($patientRepo->getPatientsByAgeRange(61, 120));
                        ?>
                        
                        const ctx1 = document.getElementById('myChart1');
                        
                        new Chart(ctx1, {
                            type: 'doughnut',
                            data: {
                                labels: ['0-14 (Children)', '15-24 (Youth)', '25-60 (Adults)', '60+ (Seniors)'],
                                datasets: [{
                                    label: 'Patient Distribution',
                                    data: [<?php echo $children; ?>, <?php echo $youth; ?>, <?php echo $adults; ?>, <?php echo $seniors; ?>],
                                    backgroundColor: [
                                        'rgba(143, 178, 253, 1)',
                                        'rgba(80, 185, 255, 1)',
                                        'rgba(86, 117, 255, 1)',
                                        'rgba(60, 95, 250, 1)'
                                    ],
                                    borderColor: [
                                        'rgba(143, 178, 253, 1)',
                                        'rgba(80, 185, 255, 1)',
                                        'rgba(86, 117, 255, 1)',
                                        'rgba(60, 95, 250, 1)'
                                    ],
                                    borderWidth: 2,
                                    hoverOffset: 4
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: true,
                                plugins: {
                                    legend: {
                                        position: 'bottom',
                                        labels: {
                                            color: '#9CA3AF',
                                            padding: 15
                                        }
                                    }
                                }
                            }
                        });
                    </script>
                </div>
            </div>

            <!-- Recent Activity & Features -->
            <div class="grid gap-6">
                <!-- Recent Activity -->
                <div class="bg-gray-800 p-6 rounded-lg">
                    <h3 class="text-lg font-semibold mb-4">RECENT ACTIVITY - Latest Registered Patients</h3>
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-700">
                                <th class="py-3 text-gray-400">User ID</th>
                                <th class="py-3 text-gray-400">Gender</th>
                                <th class="py-3 text-gray-400">Date of Birth</th>
                                <th class="py-3 text-gray-400">Age</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Get all patients and sort by ID descending to get latest
                            $allPatients = $patientRepo->showAllPatients();
                            
                            // Sort by ID descending and take first 5
                            usort($allPatients, function($a, $b) {
                                return $b->getId() - $a->getId();
                            });
                            
                            $recentPatients = array_slice($allPatients, 0, 5);
                            
                            foreach ($recentPatients as $patient) {
                                $dob = new DateTime($patient->getDateOfBirth());
                                $now = new DateTime();
                                $age = $now->diff($dob)->y;
                                
                                echo "<tr class='border-b border-gray-700 hover:bg-gray-700'>
                                        <td class='py-3'>" . htmlspecialchars($patient->getId()) . "</td>
                                        <td class='py-3'>" . htmlspecialchars($patient->getGender()) . "</td>
                                        <td class='py-3'>" . htmlspecialchars($patient->getDateOfBirth()) . "</td>
                                        <td class='py-3'>" . $age . " years</td>
                                      </tr>";
                            }
                            
                            // If no patients found
                            if (empty($recentPatients)) {
                                echo "<tr>
                                        <td colspan='4' class='py-3 text-center text-gray-400'>No recent patient activity</td>
                                      </tr>";
                            }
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