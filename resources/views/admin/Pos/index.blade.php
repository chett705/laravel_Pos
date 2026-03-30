
@include('admin.body.sidebar')

<style>
    /* --- POS Layout Styling --- */
    .search-bar input {
        border-radius: 10px;
        padding: 12px 16px;
    }

    .category-tabs .nav-link {
        color: #555;
        font-weight: 500;
        border-radius: 8px;
    }

    .category-tabs .nav-link.active {
        background: #e8f0ff;
        color: #0d6efd;
    }

    .product-card {
        border-radius: 14px;
        overflow: hidden;
        transition: .2s;
        cursor: pointer;
        border: 1px solid #eee;
    }

    .product-card:hover {
        transform: scale(1.02);
        box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.08);
    }

    .product-card img {
        height: 150px;
        object-fit: cover;
        width: 100%;
    }

    .product-card .price {
        color: #0d6efd;
        font-weight: bold;
    }

    .stock-badge {
        background: #d4f7d4;
        color: #1a8c1a;
        font-size: 12px;
        font-weight: 600;
        padding: 3px 7px;
        border-radius: 6px;
    }

    #cart-panel {
        border-radius: 16px;
        background: #fff;
        border: 1px solid #eaeaea;
    }

    .empty-cart-icon {
        font-size: 60px;
        color: #d1d1d1;
    }
</style>


<div class="content p-4">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <h2 class="fw-bold">Point of Sale</h2>
    <!-- <p class="text-muted">Select products to add to cart</p> -->


    <div class="search-bar mb-3">
        <input type="text" id="productSearch" class="form-control-plaintext border border-b-2" placeholder="Search products...">
    </div>


    <ul class="nav nav-pills category-tabs mb-3 ">

        <li class="nav-item">
            <a class="nav-link active" href="#" data-category="all">All</a>
        </li>


        @foreach($categories as $category)
        <li class="nav-item">
            <a class="nav-link" href="#" data-category="{{ $category->id }}">
                {{ $category->name }}
            </a>
        </li>
        @endforeach


    </ul>


    <div class="row">

        <div class="col-md-8">

            <div class="row">
                @foreach($products as $product)
                <div class="col-md-4 mb-3 product-item"
                    data-name="{{ strtolower($product->name) }}"
                    data-category="{{ $product->category_id }}">

                    <div class="product-card p-2">

                        <img src="{{ asset('storage/'.$product->image) }}" alt="product">

                        <div class="p-2">
                            <h6 class="fw-bold m-0">{{ $product->name }}</h6>
                            <div class="price mt-1">${{ number_format($product->price,2) }}</div>
                            <span>{{ $product-> qty }}</span>
                            <span class="badge mt-2 {{ $product->qty > 4 ? 'bg-success' : 'bg-danger' }}">
                                {{ $product->qty > 4 ? 'In Stock' : 'Low Stock' }}
                            </span>

                        </div>

                        <a href="{{ route('pos.addToCart', $product->id) }}" class="btn btn-primary w-100 mt-2">
                            Add to Cart
                        </a>
                    </div>

                </div>
                @endforeach

            </div>
        </div>


        <div class="col-md-4">

            <div id="cart-panel" class="p-3">

                <h5 class="fw-bold">
                    🛒 Shopping Cart
                    <span class="text-muted" style="font-size: 14px;">
                        {{ array_sum(array_column($cart, 'qty') ?? []) }} items in cart
                    </span>
                </h5>
                <hr>

                @if(empty($cart))
                <div class="text-center py-5">
                    <div class="empty-cart-icon">🛒</div>
                    <small class="text-secondary">Add products by clicking on them</small>
                </div>
                @else
                <ul class="list-group">
                    @php $subtotal = 0; @endphp
                    @foreach($cart as $id => $item)
                    @php $subtotal += $item['price'] * $item['qty']; @endphp
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $item['name'] }}</strong>
                            <div class="text-muted" style="font-size:12px;">
                                ${{ number_format($item['price'],2) }} x {{ $item['qty'] }}
                            </div>
                        </div>
                        <a href="{{ route('pos.removeFromCart', $id) }}" class="btn btn-sm btn-outline-danger">X</a>
                    </li>
                    @endforeach
                </ul>

                @php
                $tax = $subtotal;
                $total = $subtotal ;
                @endphp

                <div class="mt-4">
                    <div class="d-flex justify-content-between">
                        <span>Subtotal</span>
                        <span>${{ number_format($subtotal,2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <!-- <span>Tax (8%)</span> -->
                        <span>${{ number_format($tax,2) }}</span>
                    </div>
                    <h5 class="mt-3 d-flex justify-content-between">
                        <span>Total</span>
                        <span>${{ number_format($total,2) }}</span>
                    </h5>
                    <a href="{{ route('pos.checkout') }}" class="btn btn-primary w-100 mt-3">
                        Checkout
                    </a>

                </div>
                @endif
            </div>

        </div>

    </div>
</div>
<script>
    document.getElementById('productSearch').addEventListener('keyup', function() {
        let text = this.value.toLowerCase();

        document.querySelectorAll('.product-item').forEach(item => {
            let name = item.getAttribute('data-name');
            item.style.display = name.includes(text) ? "block" : "none";
        });
    });

    document.querySelectorAll('.category-tabs .nav-link').forEach(tab => {
        tab.addEventListener('click', function(e) {
            e.preventDefault();

            // Active tab switch
            document.querySelectorAll('.category-tabs .nav-link')
                .forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            let cat = this.getAttribute('data-category');

            document.querySelectorAll('.product-item').forEach(item => {
                let productCat = item.getAttribute('data-category');

                if (cat === "all" || cat == productCat) {
                    item.style.display = "block";
                } else {
                    item.style.display = "none";
                }
            });
        });
    });
    // ----------------------------------------
</script>