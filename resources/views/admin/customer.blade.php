<body class="bg-light">

    @include('admin.body.sidebar')

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container-fluid">
            <h5 class="mb-0 fw-bold">Customer Management</h5>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="content py-4">
        <div class="container">

            {{-- Success Alert --}}
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                ✅ {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <div class="row justify-content-center">

                <div class="col-lg-10">

                    <!-- Card -->
                    <div class="card border-0 shadow rounded-4">
                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center rounded-top-4">
                            <h5 class="mb-0"> Customer List</h5>
                            <span class="badge bg-light text-dark">
                                Total: {{ count($users) }}
                            </span>
                        </div>

                        <div class="card-body">

                            <!-- Table -->
                            <div class="table-responsive">
                                <table class="table table-hover align-middle ">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($users as $user)
                                        <tr>
                                            <th scope="row">{{$loop -> iteration}}</th>
                                            <td class="fw-semibold">{{ $user->name }}</td>
                                            <td>{{ $user->email }}</td>
                                            <td>{{$user->userType}}</td>

                                            <td>
                                                <span class="badge bg-success">Active</span>
                                            </td>
                                            <td>

                                                <!-- EDIT BUTTON -->
                                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal-{{ $user->id }}">
                                                    Edit
                                                </button>

                                                <!-- EDIT MODAL -->
                                                <div class="modal fade" id="editModal-{{ $user->id }}" tabindex="-1" aria-labelledby="editModalLabel-{{ $user->id }}" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="editModalLabel-{{ $user->id }}"> {{ $user->name }}</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>

                                                            <div class="modal-body">
                                                                <form method="POST" action="">
                                                                    @csrf
                                                                    @method('PUT')

                                                                    <div class="mb-3">
                                                                        <label for="name-{{ $user->id }}" class="form-label">Name</label>
                                                                        <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                                                                    </div>

                                                                    <div class="mb-3">
                                                                        <label for="email-{{ $user->id }}" class="form-label">Email</label>
                                                                        <input type="email" name="email" class="form-control"  value="{{ $user->email }}" required>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label for="email-{{ $user->id }}" class="form-label">Password</label>
                                                                        <input type="email" name="email" class="form-control"  value="{{ $user->password }}" required>
                                                                    </div>

                                                                    <div class="mb-3">
                                                                        <label for="role-{{ $user->id }}" class="form-label">Role</label>
                                                                        <select name="userType" class="form-select" id="role-{{ $user->id }}" required>
                                                                            <option value="admin" {{ $user->userType === 'admin' ? 'selected' : '' }}>Admin</option>
                                                                            <option value="user" {{ $user->userType === 'user' ? 'selected' : '' }}>User</option>
                                                                        </select>
                                                                    </div>

                                                                    <button type="submit" class="btn btn-primary">Update</button>
                                                                </form>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>



                                                <!-- delete for user only -->
                                                @if($user->userType === 'user')
                                                <form action="" method="" class="d-inline delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                                </form>
                                                @endif
                                            </td>



                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-muted py-4">
                                                No customers found.
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                    <!-- End Card -->

                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>