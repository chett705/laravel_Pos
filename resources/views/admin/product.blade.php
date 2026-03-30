@include('admin.body.sidebar')


<div class="content">
    <div class="row">

        <!-- ==================== Product Table ==================== -->
        <div class="col-md-8 pt-5">
            <table class="table">
                <thead class="">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Image</th>
                        
                        <th>Status</th>
                        <th width="160">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($products as $product)
                    <tr>
                        <th scope="row">{{$loop -> iteration}}</th>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category->name ?? 'N/A' }}</td>
                        
                        <td>${{ number_format($product->price, 2) }}</td>
                        <td>{{ $product->qty }}</td>
                        <td>
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     alt="{{ $product->name }}" width="50">
                            @endif
                        </td>
                        

                        <td>
                            <span class="badge bg-{{ $product->status == 1 ? 'success' : 'danger' }}">
                                {{ $product->status == 1 ? 'Active' : 'Inactive' }}
                            </span>
                        </td>

                        <td>

                            <!-- Edit button -->
                            <button type="button"
                                class="btn btn-sm btn-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#editProductModal{{ $product->id }}">
                                Edit
                            </button>

                            <!-- Delete button -->
                            <form action="{{ route('product.delete', $product->id) }}"
                                method="POST"
                                style="display:inline-block;">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    onclick="return confirm('Delete this product?')"
                                    class="btn btn-sm btn-danger">
                                    Delete
                                </button>
                            </form>

                        </td>
                    </tr>

                    <!-- ==================== Edit Product Modal ==================== -->
                    <div class="modal fade" id="editProductModal{{ $product->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">

                                <form action="{{ route('product.update', $product->id) }}"
                                    method="POST" enctype="multipart/form-data">

                                    @csrf
                                    @method('PUT')

                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Product</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">

                                        <div class="mb-3">
                                            <label>Name</label>
                                            <input type="text" name="name"
                                                value="{{ $product->name }}"
                                                class="form-control" required>
                                        </div>

                                        <div class="mb-3">
                                            <label>Category</label>
                                            <select name="category_id" class="form-select" required>
                                                @foreach($categories as $cat)
                                                    <option value="{{ $cat->id }}"
                                                        {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                                        {{ $cat->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        

                                        <div class="mb-3">
                                            <label>Price</label>
                                            <input type="number" step="0.01"
                                                name="price"
                                                value="{{ $product->price }}"
                                                class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                            <label>Qty</label>
                                            <input type="number" name="qty" value="{{ $product->qty }}" class="form-control" required>
                                        </div>

                                        <div class="mb-3">
                                            <label>Status</label>
                                            <select name="status" class="form-select">
                                                <option value="1" {{ $product->status == 1 ? 'selected' : '' }}>
                                                    Active
                                                </option>
                                                <option value="0" {{ $product->status == 0 ? 'selected' : '' }}>
                                                    Inactive
                                                </option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label>Current Image</label><br>
                                            <img src="{{ asset('storage/'.$product->image) }}" width="70" class="mb-2">

                                            <input type="file" name="image" class="form-control">
                                        </div>

                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-success">Update</button>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>
                    <!-- END EDIT MODAL -->

                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- ==================== Add Product Form ==================== -->
        <div class="col-md-4 p-3">
            <h4>Add Product</h4>

            <div class="card p-4">

                <form action="{{ route('product.store') }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Category</label>
                        <select name="category_id" class="form-select" required>
                            @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    

                    <div class="mb-3">
                        <label>Price ($)</label>
                        <input type="number" step="0.01"
                            name="price" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Qty</label>
                        <input type="number" name="qty" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-select" required>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Image</label>
                        <input type="file" name="image"
                            class="form-control" >
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Add Product
                    </button>

                </form>

            </div>
        </div>

    </div>
</div>
