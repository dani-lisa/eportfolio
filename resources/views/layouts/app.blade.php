<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'E-Portfolio')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* PRINT STYLES */
        @media print {
            nav, .no-print {
                display: none !important;
            }

            body {
                font-size: 12pt;
                color: #000;
            }

            h1, h2, h3 {
                page-break-after: avoid;
            }

            .page-break {
                page-break-before: always;
            }
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark no-print">
    <div class="container">
        <a class="navbar-brand" href="/cv">My E-Portfolio</a>

        <div>
            <a href="/admin/login" class="btn btn-outline-light btn-sm">Admin</a>
        </div>
    </div>
</nav>

<div class="container my-4">
    @yield('content')
</div>

</body>
</html>
