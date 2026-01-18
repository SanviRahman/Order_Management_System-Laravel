@extends('layouts.app')

@section('title', $user->name . ' - প্রোফাইল')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">ব্যবহারকারী প্রোফাইল</h1>
        <div>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> তালিকায় ফিরুন
            </a>
            <button class="btn btn-primary" data-toggle="modal" data-target="#editUserModal">
                <i class="fas fa-edit"></i> সম্পাদনা
            </button>
        </div>
    </div>

    <div class="row">
        <!-- Left Column: User Info -->
        <div class="col-lg-4 mb-4">
            <!-- User Profile Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">ব্যক্তিগত তথ্য</h6>
                </div>
                <div class="card-body text-center">
                    <div class="avatar mb-3">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto"
                            style="width: 100px; height: 100px; font-size: 40px;">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                    </div>
                    <h4 class="font-weight-bold">{{ $user->name }}</h4>
                    <p class="text-muted">{{ $user->email }}</p>

                    <div class="row mt-4">
                        <div class="col-6">
                            <div class="border rounded p-3">
                                <h5 class="font-weight-bold text-primary">{{ $user->orders->count() ?? 0 }}</h5>
                                <small>অর্ডার</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-3">
                                <h5 class="font-weight-bold text-success">
                                    {{ $user->created_at->diffInDays(now()) }}
                                </h5>
                                <small>দিন</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <small class="text-muted">
                        নিবন্ধন: {{ $user->created_at->format('d F, Y h:i A') }}
                    </small>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">যোগাযোগ তথ্য</h6>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-phone mr-2 text-primary"></i>
                                <strong>ফোন</strong>
                            </div>
                            <span>{{ $user->phone ?? 'নাই' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-map-marker-alt mr-2 text-primary"></i>
                                <strong>ঠিকানা</strong>
                            </div>
                            <span>{{ $user->address ? 'আছে' : 'নাই' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-user-shield mr-2 text-primary"></i>
                                <strong>স্ট্যাটাস</strong>
                            </div>
                            <span>
                                @if($user->status)
                                <span class="badge badge-success">সক্রিয়</span>
                                @else
                                <span class="badge badge-danger">নিষ্ক্রিয়</span>
                                @endif
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-id-card mr-2 text-primary"></i>
                                <strong>ইউজার আইডি</strong>
                            </div>
                            <span>{{ $user->id }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-calendar-alt mr-2 text-primary"></i>
                                <strong>সর্বশেষ লগইন</strong>
                            </div>
                            <span>{{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'কখনও না' }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Right Column: Orders & Activity -->
        <div class="col-lg-8 mb-4">
            <!-- User Orders -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">অর্ডার ইতিহাস</h6>
                    <span class="badge badge-primary">{{ $orders->total() }} অর্ডার</span>
                </div>
                <div class="card-body">
                    @if($orders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>অর্ডার আইডি</th>
                                    <th>তারিখ</th>
                                    <th>মোট</th>
                                    <th>স্ট্যাটাস</th>
                                    <th>অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                <tr>
                                    <td>#{{ $order->id }}</td>
                                    <td>{{ $order->created_at->format('d/m/Y') }}</td>
                                    <td>৳{{ number_format($order->total_amount, 2) }}</td>
                                    <td>
                                        @php
                                        $statusColors = [
                                        'pending' => 'warning',
                                        'processing' => 'info',
                                        'completed' => 'success',
                                        'cancelled' => 'danger'
                                        ];
                                        $statusText = [
                                        'pending' => 'পেন্ডিং',
                                        'processing' => 'প্রসেসিং',
                                        'completed' => 'সম্পূর্ণ',
                                        'cancelled' => 'বাতিল'
                                        ];
                                        @endphp
                                        <span class="badge badge-{{ $statusColors[$order->status] ?? 'secondary' }}">
                                            {{ $statusText[$order->status] ?? $order->status }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-3">
                        {{ $orders->links() }}
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-shopping-cart fa-4x text-gray-300 mb-3"></i>
                        <h5 class="text-gray-500">কোনো অর্ডার নেই</h5>
                        <p class="text-gray-500">এই ব্যবহারকারীর এখনও কোনো অর্ডার নেই।</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Activity Timeline -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">সাম্প্রতিক কার্যক্রম</h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @for($i = 1; $i <= 5; $i++) <div class="timeline-item mb-3">
                            <div class="timeline-marker bg-{{ ['primary','success','info','warning','danger'][$i-1] }}">
                            </div>
                            <div class="timeline-content">
                                <div class="d-flex justify-content-between">
                                    <h6 class="font-weight-bold">
                                        @if($i == 1)
                                        নতুন অর্ডার দিয়েছেন
                                        @elseif($i == 2)
                                        প্রোফাইল আপডেট করেছেন
                                        @elseif($i == 3)
                                        পাসওয়ার্ড পরিবর্তন করেছেন
                                        @elseif($i == 4)
                                        পণ্য রিভিউ দিয়েছেন
                                        @else
                                        সাপোর্টে যোগাযোগ করেছেন
                                        @endif
                                    </h6>
                                    <small class="text-muted">{{ now()->subDays($i)->diffForHumans() }}</small>
                                </div>
                                <p class="mb-0 text-muted">
                                    @if($i == 1)
                                    অর্ডার #{{ rand(1000, 9999) }} - ৳{{ rand(500, 5000) }}
                                    @elseif($i == 2)
                                    প্রোফাইল তথ্য হালনাগাদ করেছেন
                                    @elseif($i == 3)
                                    পাসওয়ার্ড সফলভাবে পরিবর্তন করেছেন
                                    @elseif($i == 4)
                                    "প্রোডাক্ট নেম" পণ্যের রিভিউ দিয়েছেন
                                    @else
                                    সাপোর্ট টিকেট #{{ rand(100, 999) }} খুলেছেন
                                    @endif
                                </p>
                            </div>
                    </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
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
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>নাম *</label>
                                <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>ইমেইল *</label>
                                <input type="email" name="email" class="form-control" value="{{ $user->email }}"
                                    required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>ফোন নম্বর</label>
                                <input type="text" name="phone" class="form-control" value="{{ $user->phone }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>স্ট্যাটাস</label>
                                <select name="status" class="form-control">
                                    <option value="1" {{ $user->status ? 'selected' : '' }}>সক্রিয়</option>
                                    <option value="0" {{ !$user->status ? 'selected' : '' }}>নিষ্ক্রিয়</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>ঠিকানা</label>
                        <textarea name="address" class="form-control" rows="4">{{ $user->address }}</textarea>
                    </div>

                    <!-- Password Reset Section -->
                    <div class="card border-left-warning mb-3">
                        <div class="card-header">
                            <h6 class="m-0 font-weight-bold text-warning">
                                <i class="fas fa-key"></i> পাসওয়ার্ড রিসেট
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label>নতুন পাসওয়ার্ড (ঐচ্ছিক)</label>
                                <input type="password" name="password" class="form-control"
                                    placeholder="পাসওয়ার্ড পরিবর্তন করতে চাইলে লিখুন">
                                <small class="form-text text-muted">
                                    খালি রাখলে পাসওয়ার্ড পরিবর্তন হবে না।
                                </small>
                            </div>
                            <div class="form-group">
                                <label>পাসওয়ার্ড নিশ্চিত করুন</label>
                                <input type="password" name="password_confirmation" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">বাতিল</button>
                    <button type="submit" class="btn btn-primary">আপডেট করুন</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    padding-bottom: 10px;
}

.timeline-marker {
    position: absolute;
    left: -30px;
    top: 5px;
    width: 15px;
    height: 15px;
    border-radius: 50%;
}

.timeline-content {
    padding-left: 15px;
    border-left: 2px solid #e0e0e0;
}

.avatar {
    transition: transform 0.3s;
}

.avatar:hover {
    transform: scale(1.05);
}
</style>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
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

    @if($errors - > any())
    $('#editUserModal').modal('show');
    @endif

    // Show password fields only when checked
    $('#resetPassword').change(function() {
        if ($(this).is(':checked')) {
            $('#passwordFields').slideDown();
        } else {
            $('#passwordFields').slideUp();
        }
    });
});
</script>
@endsection