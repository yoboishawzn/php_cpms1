<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citispace CPMS - Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0f4c5c',
                        accent: '#eb5c20',
                    },
                    fontFamily: {
                        mont: ['Montserrat', 'sans-serif'],
                        sans: ['Open Sans', 'sans-serif'],
                    },
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col items-center justify-center p-6 font-sans">
    <div class="text-center mb-10">
        <h1 class="text-4xl font-mont font-bold text-primary mb-2">CITISPACE PROPERTIES</h1>
        <p class="text-gray-600 text-lg">Property Management System</p>
    </div>
    <div class="flex flex-col md:flex-row gap-6">
        <a href="property_form.php" class="bg-accent text-white py-4 px-8 rounded-xl font-semibold text-lg hover:bg-accent/90 transition-all shadow-md text-center">
            Admin Form
        </a>
        <a href="view_entries.php" class="bg-primary text-white py-4 px-8 rounded-xl font-semibold text-lg hover:bg-primary/90 transition-all shadow-md text-center">
            View Properties
        </a>
    </div>
    <p class="text-gray-500 text-sm mt-10">&copy; 2026 Citispace Properties. All rights reserved.</p>
</body>
</html>