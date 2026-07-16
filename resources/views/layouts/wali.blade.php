<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>@yield('title')</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css','resources/js/app.js'])

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body class="bg-light">

    @include('partials.wali.navbar')

    <div class="container-fluid">

        <div class="row">

            @include('partials.wali.sidebar')

            <main class="col-md-10 p-4">

                @yield('content')

            </main>

        </div>

    </div>

</body>

</html>