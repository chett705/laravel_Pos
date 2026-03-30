@include('User.header.header')

@if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite('resources/css/frontend/style.css')
@else
    <link rel="stylesheet" href="{{ asset('css/frontend/style.css') }}">
@endif

<div class="container my-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-dark text-white text-center py-3">
            <h3 class="mb-0 fw-bold">🛒 Shopping Cart</h3>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success text-center">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger text-center">{{ session('error') }}</div>
            @endif

            @if(empty($cart))
                <div class="text-center py-5">
                    <h1 class="display-3">🛒</h1>
                    <p class="text-muted fs-5">Your cart is currently empty</p>
                    <a href="/user" class="btn btn-primary px-4 mt-3">Start Shopping</a>
                </div>
            @else

            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-light">
                        <tr class="text-uppercase small">
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>
                        @php $subtotal = 0; @endphp

                        @foreach($cart as $id => $item)
                            @php
                                $itemTotal = $item['price'] * $item['qty'];
                                $subtotal += $itemTotal;
                            @endphp

                            <tr>
                                <td class="fw-semibold">{{ $item['name'] }}</td>
                                <td>${{ number_format($item['price'], 2) }}</td>
                                <td>
                                    <span class="badge bg-secondary px-3 py-2">{{ $item['qty'] }}</span>
                                </td>
                                <td class="fw-bold text-success">
                                    ${{ number_format($itemTotal, 2) }}
                                </td>
                                <td>
                                    <a href="{{ route('user.removeFromCart', $id) }}"
                                        class="btn btn-sm btn-outline-danger rounded-circle">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

            <!-- TOTAL SUMMARY -->
            <div class="row justify-content-end mt-4">
                <div class="col-md-4">
                    <div class="border rounded p-4 shadow-sm bg-light">
                        <h6 class="d-flex justify-content-between">
                            <span>Subtotal</span>
                            <span>${{ number_format($subtotal, 2) }}</span>
                        </h6>
                        <hr>
                        <h4 class="d-flex justify-content-between fw-bold">
                            <span>Total</span>
                            <span class="text-success">${{ number_format($subtotal, 2) }}</span>
                        </h4>

                        <a href="{{ route('user.checkout') }}"
                           class="btn btn-success w-100 py-2 mt-3 fw-bold">
                            Proceed to Checkout
                        </a>
                    </div>
                </div>
            </div>

            @endif

        </div>
    </div>
</div>
