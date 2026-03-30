

<body>
 @include('admin.body.sidebar')

    
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container-fluid"></div>
    </nav>

    <!-- Main Content -->
    <div class="content">
        <div class="container">
            <div class="row">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <!-- Table -->
                <div class="col-md-8 pt-5">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>created_at</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                            <tr>
                                <th scope="row">{{$loop -> iteration}}</th>
                                <td>{{$category->name}}</td>
                                <td>
                                    @if($category->status==1)
                                    <span class="badge bg-success">Active</span>
                                    @else
                                    <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>{{$category->created_at->format('d-m-Y')}}</td>
                                <td>

                                    <!-- Button trigger modal -->
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal-{{ $category->id }}">
                                        Edit
                                    </button>

                                    <!-- Modal -->
                                    <div class="modal fade" id="exampleModal-{{ $category->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form method="POST" action="{{ route('category.update', $category->id) }}">
                                                        @csrf

                                                        <div class="mb-3">
                                                            <label for="exampleInputEmail1" class="form-label">Name</label>
                                                            <input type="text" name="name" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" value="{{ $category->name }}">

                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="categoryStatus" class="form-label">Status</label>
                                                            <select name="status" id="categoryStatus" class="form-select" required>
                                                                <option value="1" selected>Active</option>
                                                                <option value="0">Inactive</option>
                                                            </select>
                                                        </div>
                                                        <button type="submit" class="btn btn-primary">Update</button>


                                                    </form>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                    <a href="{{route('category.deleted', $category->id)}}" class="btn btn-sm btn-danger">Delete</a>


                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Add Category Form -->
                <div class="col-md-4 p-3">
                    <h4>Add Category</h4>

                    <div class="card p-4">
                        <form action="{{route('category.store')}}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Name</label>
                                <input type="text" name="name" class="form-control">

                            </div>
                            <div class="mb-3">
                                <label for="categoryStatus" class="form-label">Status</label>
                                <select name="status" id="categoryStatus" class="form-select" required>
                                    <option value="1" selected>Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">Insert</button>
                        </form>

                    </div>

                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>