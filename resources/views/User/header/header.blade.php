<header>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* Header Styles */
        header {
            background-color: #343a40;
            color: white;
            padding: 10px 0;
        }
    </style>
    <nav>
        <!-- logo -->
        <div class="logo">
            <a href="index.php" style="display: flex; align-items: center; gap: 0.5rem; text-decoration: none; color: inherit;">
                <i class="fas fa-store"></i>
                <span> Tx store</span>
            </a>
        </div>
        <!-- menu -->
        <ul class="nav-links">
            <li>
                <a href="{{ route('user.index') }}">
                    Home
                </a>
            </li>


            <li>
                <a href="">
                    Category

                </a>
            </li>
            <li>
                <a href="">
                    About

                </a>
            </li>
            <li>
                <a href="">
                    Contact

                </a>
            </li>



        </ul>

        <!-- right side -->
        <div class="nav-right">
            <form action="product-list.php" method="GET" style="display: contents;">
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" id="productSearch" placeholder="Search products..."
                        value="">
                </div>
            </form>

            <!-- Cart Icon -->
            <a href="{{ route('user.cart') }}" class="position-relative me-3" id="cart-link">
                <i class="fas fa-shopping-cart fa-lg"></i>
                <span class="badge bg-danger position-absolute top-0 start-100 translate-middle">
                    {{ count(session('cart', [])) }}
                </span>

            </a>


            <a class="dropdown-container" href="{{ route('logout') }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right me-2"></i>

            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </nav>

</header>