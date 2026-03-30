<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
     <link href="https://fonts.bunny.net/css?family=Nunito:400,600,700" rel="stylesheet">

    <!-- Vite (Bootstrap included inside app.scss) -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])


    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .sidebar {
            height: 100vh;
            background-color: #212529;
            color: #fff;
            position: fixed;
            width: 180px;
            top: 0;
            left: 0;
            padding-top: 20px;
        }

        .sidebar a {
            display: block;
            color: #adb5bd;
            padding: 12px 20px;
            text-decoration: none;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #495057;
            color: #fff;
        }

        .content {
            margin-left: 180px;
            padding: 20px;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar {
            margin-left: 240px;
        }
    </style>
</head>
<div class="sidebar">
    <h4 class="text-center mb-4">Elax Store</h4>
    <a href="{{route('admin.index')}}" class="active"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
    <a href="{{route('product')}}"><i class="bi bi-box me-2"></i>Products</a>
    <a href="{{route('pos')}}"><i class="bi bi-bag me-2"></i>POS</a>
    <a href="{{route('category')}}"><i class="bi bi-tags me-2"></i>Categories</a>
    <a href="{{route('customer')}}"><i class="bi bi-people me-2"></i>User</a>
    
        <a class="dropdown-item" href="{{ route('logout') }}"
            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-right me-2"></i>Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    

    <!-- <a href="#" class="text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</a> -->
</div>