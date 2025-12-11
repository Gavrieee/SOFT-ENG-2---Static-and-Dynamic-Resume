<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Login</title>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "green-600": "#3d8036",
                        heading: "#ffffff",
                    },
                },
            },
        };
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white shadow-lg rounded-lg m-4 space-y-4 p-6">
        <div class="space-y-1 text-center">
            <h1 class="text-2xl font-bold text-gray-900 text-center">Admin Login</h1>
            <p class="text-sm text-gray-600">Access to edit the resume</p>
        </div>
        <form id="login-form" class="space-y-3">
            <label class="flex flex-col gap-1 text-sm text-gray-700">
                <span>Username</span>
                <input type="text" name="username" required
                    class="border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-600">
            </label>
            <label class="flex flex-col gap-1 text-sm text-gray-700">
                <span>Password</span>
                <input type="password" name="password" required
                    class="border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-600">
            </label>
            <button type="submit"
                class="w-full bg-green-600 text-white py-2 rounded text-sm font-semibold hover:opacity-90 transition">Login</button>
            <p id="error" class="text-sm text-red-600"></p>
        </form>
        <div class="text-sm text-gray-600">
            <a href="dynamic_resume.php" class="text-green-600 hover:underline">Back to resume</a>
        </div>
    </div>

    <script>
        const apiUrl = 'api.php';
        const form = document.getElementById('login-form');
        const errorEl = document.getElementById('error');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            errorEl.textContent = '';
            const formData = new FormData(form);
            formData.append('action', 'login');
            const res = await fetch(apiUrl, {
                method: 'POST',
                credentials: 'same-origin',
                body: formData
            });
            const json = await res.json();
            if (res.ok) {
                window.location.href = 'dynamic_resume.php';
            } else {
                errorEl.textContent = json.error || 'Login failed';
            }
        });
    </script>
</body>

</html>