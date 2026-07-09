<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">

</head>

<body>

@yield('content')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{ asset('assets/js/auth.js') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    
        const alerts = document.querySelectorAll('.alert');
    
        alerts.forEach(function(alert) {
    
            setTimeout(function () {
    
                alert.classList.remove('show');
    
                setTimeout(function () {
                    alert.remove();
                }, 300);
    
            }, 5000);
    
        });
    
    });
    </script>

</body>

</html>