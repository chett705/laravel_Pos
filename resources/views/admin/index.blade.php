@include('admin.body.sidebar')

<div class="content">
    <div class="container-fluid">
        <h3 class="mb-4">Dashboard Overview</h3>

        <div class="row g-3">
            <div class="col-md-3">
                <div class="card text-bg-primary text-center p-3">
                    <div class="card-body">
                        <i class="bi bi-box fs-1"></i>
                        <h5 class="mt-2">Products</h5>
                        <p class="mb-0">{{ $productCount }} items</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-bg-success text-center p-3">
                    <div class="card-body">
                        <i class="bi bi-people fs-1"></i>
                        <h5 class="mt-2">Users</h5>
                        <p class="mb-0">{{ $userCount }} registered</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-bg-warning text-center p-3">
                    <div class="card-body">
                        <i class="bi bi-tags fs-1"></i>
                        <h5 class="mt-2">Categories</h5>
                        <p class="mb-0">{{ $categoryCount }} total</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-bg-danger text-center p-3">
                    <div class="card-body">
                        <i class="bi bi-bar-chart fs-1"></i>
                        <h5 class="mt-2">Sales</h5>
                        <p class="mb-0">${{ $totalSales }}</p>
                    </div>
                </div>
            </div>
        </div>




        <div class="card mt-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Recent Products</h5>
            </div>
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->name }}</td>
                            <td>${{ number_format($product->price, 2) }}</td>
                            <td>{{ $product->qty }}</td>
                            <td>
                                <span class="badge bg-{{ $product->status == 1 ? 'success' : 'danger' }}">
                                    {{ $product->status == 1 ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>