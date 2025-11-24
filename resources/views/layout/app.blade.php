<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <nav>
            <div class="d-flex justify-content-end">
                <ul class="navbar nav">
                    <li class="nav-item"><a class="nav-link" href="{{route('registerform')}}">Register Form</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{route('loginform')}}"> Login Form</a></li>
                </ul>
            </div>
        </nav>

        <div>
            @yield('content')
        </div>
    </div>
</body>
</html>