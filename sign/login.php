
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unity Care Clinic - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-800 via-slate-700 to-slate-900 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Logo and Title -->
        <div class="flex items-center justify-center mb-8">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-teal-500 rounded-full flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                </div>
                <div class="text-white">
                    <div class="text-2xl font-bold leading-tight">UNITY CARE</div>
                    <div class="text-2xl font-bold leading-tight">CLINIC</div>
                </div>
            </div>
        </div>

        <!-- Login Form -->
        <div class="bg-slate-800/50 backdrop-blur-sm rounded-lg p-8 shadow-xl">
            <h2 class="text-white text-2xl font-semibold text-center mb-6">LOGIN</h2>
            
            <form action="/login" method="POST" class="space-y-4">
                <!-- Username/Email Input -->
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <input 
                        type="text" 
                        name="username"
                        placeholder="Username/Email"
                        required
                        class="w-full bg-slate-700/50 text-white placeholder-gray-400 pl-12 pr-4 py-3 rounded-lg border border-slate-600 focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/20 transition"
                    >
                </div>

                <!-- Password Input -->
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <input 
                        type="password" 
                        name="password"
                        placeholder="Password"
                        required
                        class="w-full bg-slate-700/50 text-white placeholder-gray-400 pl-12 pr-4 py-3 rounded-lg border border-slate-600 focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/20 transition"
                    >
                </div>

                <!-- Login Button -->
                <button type="submit" class="w-full bg-teal-500 hover:bg-teal-600 text-white font-semibold py-3 rounded-lg transition duration-200 transform hover:scale-[1.02] active:scale-[0.98]">
                    LOGIN
                </button>

                <!-- Remember Me and Forgot Password -->
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 text-gray-300 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-600 bg-slate-700 text-teal-500 focus:ring-teal-500 focus:ring-offset-0">
                        <span>Remember Me</span>
                    </label>
                    <a href="#" class="text-gray-300 hover:text-teal-400 transition">Forgot Password?</a>
                </div>
            </form>
        </div>

        <!-- Footer -->
        <div class="text-center text-gray-400 text-sm mt-8">
            © 2025 Unity Care Clinic. All rights reserved.
        </div>
    </div>
</body>
</html>