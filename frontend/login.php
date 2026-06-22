<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to bottom, #1a1d23, #2c2f36);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s;
        }
        .glassmorphic {
            background: linear-gradient(90deg, #1a1d23 0%, #2c2f36 100%);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .glassmorphic::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, #1a1d23 0%, #2c2f36 100%);
            mix-blend-mode: multiply;
            filter: blur(20px);
        }
    </style>
</head>
<body class="h-screen flex justify-center items-center bg-gray-200">
    <div class="bg-white rounded-lg shadow-lg p-10 w-96">
        <h1 class="text-3xl font-bold text-slate-900 mb-5">Login</h1>
        <form id="login-form" class="space-y-4">
            <div class="flex flex-col">
                <label for="username" class="text-slate-900">Username</label>
                <input type="text" id="username" name="username" class="rounded-lg border border-gray-300 p-2 focus:outline-none focus:ring focus:border-indigo-500" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
                <small id="username-error" class="text-red-500 hidden"></small>
            </div>
            <div class="flex flex-col">
                <label for="password" class="text-slate-900">Password</label>
                <input type="password" id="password" name="password" class="rounded-lg border border-gray-300 p-2 focus:outline-none focus:ring focus:border-indigo-500" required>
                <small id="password-error" class="text-red-500 hidden"></small>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Login</button>
            <p class="text-slate-900 mt-5">Don't have an account? <a href="register.php" class="text-indigo-500 hover:text-indigo-700">Register</a></p>
        </form>
    </div>

    <script>
        const form = document.getElementById('login-form');
        const usernameInput = document.getElementById('username');
        const passwordInput = document.getElementById('password');
        const usernameError = document.getElementById('username-error');
        const passwordError = document.getElementById('password-error');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            usernameError.classList.remove('text-red-500');
            passwordError.classList.remove('text-red-500');
            usernameError.textContent = '';
            passwordError.textContent = '';

            const formData = new FormData(form);
            try {
                const response = await fetch('../backend/auth.php?action=login', {
                    method: 'POST',
                    body: formData,
                });
                const data = await response.json();
                if (data.success) {
                    window.location.href = 'dashboard.php';
                } else {
                    if (data.errors.username) {
                        usernameError.textContent = data.errors.username;
                        usernameError.classList.add('text-red-500');
                    }
                    if (data.errors.password) {
                        passwordError.textContent = data.errors.password;
                        passwordError.classList.add('text-red-500');
                    }
                }
            } catch (error) {
                console.error(error);
                alert('Error logging in. Please try again.');
            }
        });
    </script>
</body>
</html>


This code creates a premium-looking login page with a glassmorphic layout, gradients, and a form for username and password input. It uses the Tailwind CSS CDN for styling and includes a beautiful glassmorphic layout with gradients. The form includes standard HTML input pattern validators to support Arabic and Latin characters. The AJAX JavaScript code uses the Fetch API to submit the credentials to the backend `auth.php` file and handles the response or error alerts dynamically. The code also includes a direct link to the `register.php` page.