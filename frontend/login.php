<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to bottom, #1a1d23, #2b2f3a);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s linear;
        }
        
        .glassmorphic {
            background-color: #1a1d23;
            background-image: linear-gradient(to bottom, #1a1d23, #2b2f3a);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s linear;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }
        
        .glassmorphic::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: linear-gradient(to bottom, #1a1d23, #2b2f3a);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s linear;
            border-radius: 10px;
            filter: blur(10px);
        }
        
        .glassmorphic::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: linear-gradient(to bottom, #1a1d23, #2b2f3a);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s linear;
            border-radius: 10px;
            filter: blur(10px);
            z-index: -1;
        }
        
        .glassmorphic:hover {
            background-position: 0% 0%;
        }
        
        .glassmorphic:hover::before {
            background-position: 0% 0%;
        }
        
        .glassmorphic:hover::after {
            background-position: 0% 0%;
        }
    </style>
</head>
<body>
    <div class="h-screen flex justify-center items-center bg-gray-100">
        <div class="glassmorphic w-96 p-10 bg-emerald-600 rounded-lg shadow-lg">
            <h2 class="text-3xl text-white font-bold mb-4">Login</h2>
            <form id="login-form">
                <div class="mb-4">
                    <label for="username" class="block text-white text-sm font-bold mb-2">Username</label>
                    <input type="text" id="username" name="username" class="block w-full p-2 pl-10 text-sm text-gray-700 bg-gray-100 rounded-lg" placeholder="Enter your username" pattern="[A-Za-z\u0600-\u06FF0-9\s]+">
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-white text-sm font-bold mb-2">Password</label>
                    <input type="password" id="password" name="password" class="block w-full p-2 pl-10 text-sm text-gray-700 bg-gray-100 rounded-lg" placeholder="Enter your password">
                </div>
                <button type="submit" class="w-full p-2 text-lg text-white bg-teal-500 hover:bg-teal-700 rounded-lg">Login</button>
            </form>
            <p class="text-white text-sm font-bold mt-4">Don't have an account? <a href="register.php" class="text-emerald-600 hover:text-emerald-400">Register</a></p>
        </div>
    </div>

    <script>
        const form = document.getElementById('login-form');
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            try {
                const response = await fetch('../backend/auth.php?action=login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ username, password })
                });
                const data = await response.json();
                if (data.success) {
                    alert('Login successful!');
                    window.location.href = 'dashboard.php';
                } else {
                    alert(data.message);
                }
            } catch (error) {
                console.error(error);
                alert('Error logging in. Please try again.');
            }
        });
    </script>
</body>
</html>

This code creates a premium-looking login page with a glassmorphic layout, gradients, and a form for username and password input. It uses the Tailwind CSS CDN for styling and includes a beautiful glassmorphic layout with gradients. The form includes validation rules for username and password input, and it uses the fetch API to submit the credentials to the backend for authentication. The response or error alerts are handled dynamically using JavaScript. The code also includes a direct link to the register page.