<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Thoth Learning</title>
    <link rel="stylesheet" href="/css/main.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col justify-center items-center p-6">
    <div class="w-full max-w-md bg-white rounded-lg shadow-xl overflow-hidden">
        <div class="bg-indigo-600 py-6 px-8 text-center">
            <h1 class="text-3xl font-bold text-white">Thoth</h1>
            <p class="text-indigo-200 mt-1">Student Portal</p>
        </div>

        <div class="p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Welcome Back</h2>

            <form action="/login" method="POST">
                <div class="mb-5">
                    <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email Address</label>
                    <input type="email" id="email" name="email"
                        class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-300 focus:border-indigo-500 focus:bg-white focus:outline-none transition-colors"
                        placeholder="student@example.com" required>
                </div>

                <div class="mb-6">
                    <div class="flex justify-between items-center mb-2">
                        <label for="password" class="block text-gray-700 text-sm font-bold">Password</label>
                        <a href="#" class="text-xs text-indigo-500 hover:text-indigo-700">Forgot Password?</a>
                    </div>
                    <input type="password" id="password" name="password"
                        class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-300 focus:border-indigo-500 focus:bg-white focus:outline-none transition-colors"
                        placeholder="••••••••" required>
                </div>

                <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-lg focus:outline-none focus:shadow-outline transition duration-300 transform hover:-translate-y-0.5 mb-4">
                    Sign In
                </button>
            </form>

            <div class="border-t border-gray-200 pt-6 mt-2 text-center">
                <p class="text-gray-600 text-sm">
                    Don't have an account?
                    <a href="/register" class="text-indigo-600 hover:text-indigo-800 font-semibold">Register here</a>
                </p>
            </div>
        </div>
    </div>

    <footer class="mt-8 text-center text-gray-500 text-xs">
        &copy;
        <?= date('Y') ?> Thoth Learning Platform. All rights reserved.
    </footer>
</body>

</html>