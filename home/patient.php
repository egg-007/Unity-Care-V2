<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unity Care Clinic - Patient Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-gray-900 text-white font-sans">
    <div class="flex h-screen">
        <?php
        // Assuming you want to use the same sidebar structure
        // You might want to create a separate 'sidebar_patient.php' later with patient-specific links
        include "sidebar.php"; 
        ?>

        <main class="flex-1 p-8 overflow-auto">
            
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-2xl font-bold">My Health Dashboard</h1>
                    <p class="text-gray-400 text-sm mt-1">Welcome back, <?php //TODO ADD FIRST NAME OF PATIENT?>.</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <div class="text-sm font-semibold"><?php //TODO ADD NAME OF PATIENT?></div>
                        <div class="text-xs text-gray-400">Patient ID: <?php //TODO ADD ID OF PATIENT?></div>
                    </div>
                    <div class="w-10 h-10 bg-teal-500 rounded-full flex items-center justify-center font-bold text-white">
                        <!--            TODO 
                            ADD IMAGE FOR MAN AND WOMAN -->
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-teal-700 p-6 rounded-lg shadow-lg relative overflow-hidden">
                    <div class="absolute right-0 top-0 p-4 opacity-10">
                        <svg class="w-20 h-20 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <p class="text-sm text-teal-200 mb-2 font-medium">UPCOMING APPOINTMENTS</p>
                    <p class="text-4xl font-bold"><?php //TODO ADD total APPOINTMENTS of PATIENT ?></p>
                    <p class="text-xs text-teal-200 mt-2">Next: <?php //TODO ADD date OF APPOINTMENTS PATIENT by fiter appoint and take last one?></p>
                </div>

                <div class="bg-gray-700 p-6 rounded-lg shadow-lg">
                    <p class="text-sm text-gray-300 mb-2 font-medium">ACTIVE PRESCRIPTIONS</p>
                    <p class="text-4xl font-bold"><?php //TODO ADD TOTAL OF MEDI?></p>
                </div>

                <div class="bg-gray-600 p-6 rounded-lg shadow-lg">
                    <p class="text-sm text-gray-300 mb-2 font-medium">MEDICAL REPORTS</p>
                    <p class="text-4xl font-bold"> <?php //TODO ADD TOTAL MEDICAL REPORTS?></p>
                    <p class="text-xs text-gray-400 mt-2">Latest: Test <?php //TODO ADD DATE OF LAST MEDICAL REPORTS?></p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                
                <div class="space-y-6">
                    <div class="bg-gray-800 p-6 rounded-lg shadow-lg border border-gray-700">
                        <h3 class="text-lg font-semibold text-teal-400 mb-4">MY PROFILE</h3>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between border-b border-gray-700 pb-2">
                                <span class="text-gray-400">Full Name</span>
                                <span>Alex Michael Johnson</span>
                            </div>
                            <div class="flex justify-between border-b border-gray-700 pb-2">
                                <span class="text-gray-400">DOB / Age</span>
                                <span>Jan 15, 1990 (35 yrs)</span>
                            </div>
                            <div class="flex justify-between border-b border-gray-700 pb-2">
                                <span class="text-gray-400">Blood Type</span>
                                <span class="font-bold text-red-400">O+</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Contact</span>
                                <span>+1 555-0199</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-800 p-6 rounded-lg shadow-lg border border-gray-700">
                        <h3 class="text-lg font-semibold text-teal-400 mb-4">LATEST VITALS</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-gray-700/50 p-3 rounded text-center">
                                <p class="text-gray-400 text-xs uppercase">Heart Rate</p>
                                <p class="text-xl font-bold mt-1">72 <span class="text-xs font-normal text-gray-400">bpm</span></p>
                            </div>
                            <div class="bg-gray-700/50 p-3 rounded text-center">
                                <p class="text-gray-400 text-xs uppercase">BP</p>
                                <p class="text-xl font-bold mt-1">120/80</p>
                            </div>
                            <div class="bg-gray-700/50 p-3 rounded text-center">
                                <p class="text-gray-400 text-xs uppercase">Weight</p>
                                <p class="text-xl font-bold mt-1">74.5 <span class="text-xs font-normal text-gray-400">kg</span></p>
                            </div>
                            <div class="bg-gray-700/50 p-3 rounded text-center">
                                <p class="text-gray-400 text-xs uppercase">Height</p>
                                <p class="text-xl font-bold mt-1">180 <span class="text-xs font-normal text-gray-400">cm</span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-800 rounded-lg shadow-lg border border-gray-700 h-full">
                    <div class="p-6 border-b border-gray-700 flex justify-between items-center">
                        <h3 class="text-lg font-semibold">APPOINTMENT HISTORY</h3>
                        <button class="text-teal-400 text-sm hover:underline">View All</button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-700/50 text-gray-400 text-xs uppercase">
                                    <th class="p-4 font-medium">Date</th>
                                    <th class="p-4 font-medium">Doctor</th>
                                    <th class="p-4 font-medium">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-700 text-sm">
                                <tr class="hover:bg-gray-700/30 transition">
                                    <td class="p-4">Dec 14, 10:00 AM</td>
                                    <td class="p-4 text-gray-300">Dr. Sarah Smith</td>
                                    <td class="p-4"><span class="text-green-400 bg-green-400/10 px-2 py-1 rounded text-xs">Confirmed</span></td>
                                </tr>
                                <tr class="hover:bg-gray-700/30 transition">
                                    <td class="p-4">Nov 28, 02:30 PM</td>
                                    <td class="p-4 text-gray-300">Dr. Mark Ross</td>
                                    <td class="p-4"><span class="text-blue-400 bg-blue-400/10 px-2 py-1 rounded text-xs">Completed</span></td>
                                </tr>
                                <tr class="hover:bg-gray-700/30 transition">
                                    <td class="p-4">Nov 10, 09:15 AM</td>
                                    <td class="p-4 text-gray-300">Dr. James Lee</td>
                                    <td class="p-4"><span class="text-yellow-400 bg-yellow-400/10 px-2 py-1 rounded text-xs">Pending</span></td>
                                </tr>
                                <tr class="hover:bg-gray-700/30 transition opacity-60">
                                    <td class="p-4">Oct 05, 11:00 AM</td>
                                    <td class="p-4 text-gray-300">Dr. Sarah Smith</td>
                                    <td class="p-4"><span class="text-red-400 bg-red-400/10 px-2 py-1 rounded text-xs">Cancelled</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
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