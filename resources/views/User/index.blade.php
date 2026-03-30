@include('User.header.header');
<!-- @vite(['resources/css/frontend/product-list.css', ]) -->

<!-- HERO -->
<section class="hero container">
    <div class="hero-content">
        <h1>The Future is Here. Discover the new X-Phone.</h1>
        <p>Experience next-gen mobile technology with exclusive preorder offers.</p>
        <a href="/products" class="cta-btn">Shop New Arrivals</a>
    </div>
</section>


@if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
@vite('resources/css/frontend/style.css')
@else
<link rel="stylesheet" href="{{ asset('css/frontend/style.css') }}">
@endif


<!-- FEATURES -->
<section class="products container grid-section">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <!-- Example Filters -->


        <div class="filter-section">
            <form action="">
                <h4 class="filter-title">Category</h4>
                <div class="filter-options">
                    @foreach($categories as $category)
                    <div class="filter-option">
                        <input type="checkbox" id="cat-{{ $category->id }}">
                        <label for="cat-{{ $category->id }}">{{ $category->name }}</label>
                    </div>
                    @endforeach


                </div>
            </form>

        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <h2 class="section-title text-center">Our Featured Picks</h2>

        <div class="row mt-4">

            @foreach ($products as $product)
            <div class="col-12 col-sm-6 col-lg-3 mb-4">

                <div class="card product-item h-100 shadow-sm" data-name="{{ strtolower($product->name) }}">

                    <!-- Image -->
                    <div class="ratio ratio-4x3 overflow-hidden">
                        @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                            class="card-img-top object-fit-cover hover-zoom"
                            alt="{{ $product->name }}">
                        @else
                        <img src="https://via.placeholder.com/400x300"
                            class="card-img-top object-fit-cover">
                        @endif
                    </div>

                    <!-- Card Body -->
                    <div class="card-body d-flex flex-column">

                        <h5 class="card-title ">{{ $product->name }}</h5>

                        <!-- <p class="card-text text-muted small desc">
                            {{ $product->description }}
                        </p> -->

                        <h4 class="text-success fw-mono mb-3">${{ $product->price }}</h4>

                        <a href="{{ route('user.addToCart', $product->id) }}" class="btn btn-primary w-100 mt-auto">
                            Add to Cart
                        </a>


                    </div>
                </div>

            </div>
            @endforeach

        </div>
    </div>

</section>



<!-- PRODUCTS -->
<!-- PRODUCTS -->


<style>
    /* Hover zoom for images */
    .hover-zoom {
        transition: 0.3s ease-in-out;
    }

    .hover-zoom:hover {
        transform: scale(1.07);
    }

    /* Add to cart button */
    .addtocart-btn {
        background-color: #f8f9fa;
        color: #000;
        border: 1px solid #ddd;
        transition: 0.3s ease-in-out;
    }

    .addtocart-btn:hover {
        background-color: aqua;
        color: green;
        border-color: green;
    }

    /* Uniform description height */
    .desc {
        min-height: 45px;
        max-height: 45px;
        overflow: hidden;
    }
</style>


<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

