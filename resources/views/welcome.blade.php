@include('hader')
<!-- END NAVBAR -->


<!-- HERO -->
<section class="hero text-center p-5 shadow-sm container">
    <h6>Experience the Future</h6>
    <h2 class="fw-bold">Discover the New X-Phone</h2>
    <p class="mt-2">Experience next-gen mobile technology with unbeatable speed, performance & design.</p>
    <a href="/products" class="btn btn-primary btn-lg mt-3">Shop New Arrivals</a>
</section>


<!-- FEATURES SECTION -->
<section class="features container py-5 text-center">
    <div class="row">

        <div class="col-md-4 mb-4">
            <i class="bi bi-truck fs-1"></i>
            <h4 class="fw-bold mt-2">Free Shipping</h4>
            <p>On all orders over $50</p>
        </div>

        <div class="col-md-4 mb-4">
            <i class="bi bi-shield-check fs-1"></i>
            <h4 class="fw-bold mt-2">2-Year Warranty</h4>
            <p>Full device protection</p>
        </div>

        <div class="col-md-4 mb-4">
            <i class="bi bi-headset fs-1"></i>
            <h4 class="fw-bold mt-2">24/7 Support</h4>
            <p>We're here to help anytime</p>
        </div>

    </div>
</section>


<!-- MAIN CONTENT -->
<main class="py-4">
    <div class="container">
        @yield('content')
    </div>
</main>


<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-3">
    <small>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</small>
</footer>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
<script>
    window.addEventListener('load', function() {
        Swal.fire({
            icon: 'info',
            title: 'Oops!',
            text: 'Please login or register',
            confirmButtonText: 'OK',
        });
    });
</script>

</body>
</html>
