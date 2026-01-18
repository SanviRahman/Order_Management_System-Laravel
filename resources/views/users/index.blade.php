@extends('layouts.app')

@section('title', 'ব্যবহারকারী ব্যবস্থাপনা')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">ব্যবহারকারী ব্যবস্থাপনা</h1>
        <div>
            <form class="d-inline" action="{{ route('users.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="অনুসন্ধান করুন..."
                        value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                মোট ব্যবহারকারী</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $users->total() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                সক্রিয় ব্যবহারকারী</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $users->where('status', 1)->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                নতুন (৭ দিন)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ \App\Models\User::where('created_at', '>=', now()->subDays(7))->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-plus fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                গড় অর্ডার</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">24</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">ব্যবহারকারী তালিকা</h6>
            <span class="badge badge-primary">পৃষ্ঠা {{ $users->currentPage() }}/{{ $users->lastPage() }}</span>
        </div>
        <div class="card-body">
            @if($users->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered" id="usersTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>নাম</th>
                            <th>ইমেইল</th>
                            <th>ফোন</th>
                            <th>নিবন্ধন</th>
                            <th>স্ট্যাটাস</th>
                            <th>অর্ডার</th>
                            <th>অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $key => $user)
                        <tr>
                            <td>{{ ($users->currentPage()-1) * $users->perPage() + $key + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar mr-2">
                                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                                            style="width: 40px; height: 40px;">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                    </div>
                                    <div>
                                        <strong>{{ $user->name }}</strong>
                                        <br>
                                        <small class="text-muted">ID: {{ $user->id }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone ?? 'নাই' }}</td>
                            <td>
                                {{ $user->created_at->format('d/m/Y') }}
                                <br>
                                <small class="text-muted">{{ $user->created_at->diffForHumans() }}</small>
                            </td>
                            <td>
                                @if($user->status)
                                <span class="badge badge-success">সক্রিয়</span>
                                @else
                                <span class="badge badge-danger">নিষ্ক্রিয়</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-info">{{ $user->orders->count() ?? 0 }}</span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('users.show', $user) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="#" class="btn btn-warning btn-sm" data-toggle="modal"
                                        data-target="#editUserModal{{ $user->id }}">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                        data-target="#deleteUserModal{{ $user->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Edit User Modal -->
                        <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" role="dialog">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">ব্যবহারকারী সম্পাদনা</h5>
                                        <button type="button" class="close" data-dismiss="modal">
                                            <span>&times;</span>
                                        </button>
                                    </div>
                                    <form action="{{ route('users.update', $user) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label>নাম *</label>
                                                <input type="text" name="name" class="form-control"
                                                    value="{{ $user->name }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label>ইমেইল *</label>
                                                <input type="email" name="email" class="form-control"
                                                    value="{{ $user->email }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label>ফোন নম্বর</label>
                                                <input type="text" name="phone" class="form-control"
                                                    value="{{ $user->phone }}">
                                            </div>
                                            <div class="form-group">
                                                <label>ঠিকানা</label>
                                                <textarea name="address" class="form-control"
                                                    rows="3">{{ $user->address }}</textarea>
                                            </div>
                                            <div class="form-group">
                                                <label>স্ট্যাটাস</label>
                                                <select name="status" class="form-control">
                                                    <option value="1" {{ $user->status ? 'selected' : '' }}>সক্রিয়
                                                    </option>
                                                    <option value="0" {{ !$user->status ? 'selected' : '' }}>নিষ্ক্রিয়
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-dismiss="modal">বাতিল</button>
                                            <button type="submit" class="btn btn-primary">আপডেট করুন</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Delete User Modal -->
                        <div class="modal fade" id="deleteUserModal{{ $user->id }}" tabindex="-1" role="dialog">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title text-danger">ব্যবহারকারী ডিলিট</h5>
                                        <button type="button" class="close" data-dismiss="modal">
                                            <span>&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <p>আপনি কি নিশ্চিত যে আপনি এই ব্যবহারকারী ডিলিট করতে চান?</p>
                                        <div class="alert alert-warning">
                                            <strong>সতর্কতা:</strong> এই ব্যবহারকারীর সমস্ত ডাটা চিরতরে মুছে যাবে।
                                        </div>
                                        <p><strong>ব্যবহারকারী:</strong> {{ $user->name }}</p>
                                        <p><strong>ইমেইল:</strong> {{ $user->email }}</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">না,
                                            বাতিল</button>
                                        <form action="{{ route('users.destroy', $user) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">হ্যাঁ, ডিলিট করুন</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $users->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-users fa-4x text-gray-300 mb-3"></i>
                <h4 class="text-gray-500">কোনো ব্যবহারকারী পাওয়া যায়নি</h4>
                <p class="text-gray-500">এখনও কোনো ব্যবহারকারী নিবন্ধন করেননি।</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Export Options -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">রিপোর্ট ও এক্সপোর্ট</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <button class="btn btn-success btn-block">
                        <i class="fas fa-file-excel"></i> এক্সেল এক্সপোর্ট
                    </button>
                </div>
                <div class="col-md-4 mb-3">
                    <button class="btn btn-info btn-block">
                        <i class="fas fa-file-pdf"></i> PDF রিপোর্ট
                    </button>
                </div>
                <div class="col-md-4 mb-3">
                    <button class="btn btn-warning btn-block">
                        <i class="fas fa-print"></i> প্রিন্ট তালিকা
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('#usersTable').DataTable({
        "paging": false,
        "searching": false,
        "info": false,
        "ordering": true,
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Bangla.json"
        }
    });

    // Auto-focus on search input
    $('input[name="search"]').focus();

    // SweetAlert for success messages
    @if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'সফল হয়েছে!',
        text: '{{ session('
        success ') }}',
        timer: 3000,
        showConfirmButton: false
    });
    @endif

    @if(session('error'))
    Swal.fire({
        icon: 'error',
        title: 'ত্রুটি!',
        text: '{{ session('
        error ') }}'
    });
    @endif
});
</script>
@endsection