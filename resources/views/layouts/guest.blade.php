<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="favicon/png" href="/images/favicon.png"/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>Afsan Ideal</title>
</head>
<body class="antialiased">

    {{ $slot }}

    <!-- Feather Icons -->
    <script src="https://unpkg.com/feather-icons"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            feather.replace();
        });

        function togglePassword(inputId, el) {
            const input = document.getElementById(inputId);
            if (!input) return;

            if (input.type === 'password') {
                input.type = 'text';
                el.innerHTML = '<i data-feather="eye-off"></i>';
            } else {
                input.type = 'password';
                el.innerHTML = '<i data-feather="eye"></i>';
            }

            feather.replace();
        }
    </script>

</body>
</html>
