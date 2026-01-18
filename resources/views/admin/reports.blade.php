@extends('layouts.app')

@section('title', 'Admin Reports')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">রিপোর্টস</h1>
        <div class="d-flex">
            <button class="btn btn-primary mr-2" onclick="window.print()">
                <i class="fas fa-print fa-sm"></i> প্রিন্ট
            </button>
            <a href="#" class="btn btn-success">
                <i class="fas fa-download fa-sm"></i> এক্সপোর্ট
            </a>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">ফিল্টার অপশন</h6>
        </div>
        <div class="card-body">
            <form action="" method="GET" class="row">
                <div class="form-group col-md-3">
                    <label for="report_type">রিপোর্ট টাইপ</label>
                    <select class="form-control" id="report_type" name="report_type">
                        <option value="">সব রিপোর্ট</option>
                        <option value="user">ব্যবহারকারী রিপোর্ট</option>
                        <option value="sales">সেলস রিপোর্ট</option>
                        <option value="activity">একটিভিটি রিপোর্ট</option>
                        <option value="system">সিস্টেম লগ</option>
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label for="date_from">তারিখ থেকে</label>
                    <input type="date" class="form-control" id="date_from" name="date_from">
                </div>
                <div class="form-group col-md-3">
                    <label for="date_to">তারিখ পর্যন্ত</label>
                    <input type="date" class="form-control" id="date_to" name="date_to">
                </div>
                <div class="form-group col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter"></i> ফিল্টার করুন
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Reports Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">সিস্টেম রিপোর্টস</h6>
            <span class="badge badge-primary">{{ now()->format('d F, Y') }}</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="reportsTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>রিপোর্ট নাম</th>
                            <th>টাইপ</th>
                            <th>তৈরির তারিখ</th>
                            <th>আকার</th>
                            <th>অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for($i = 1; $i <= 5; $i++) <tr>
                            <td>{{ $i }}</td>
                            <td>মাসিক রিপোর্ট - {{ date('F Y') }}</td>
                            <td><span class="badge badge-info">সাপ্তাহিক</span></td>
                            <td>{{ now()->subDays($i)->format('d-m-Y') }}</td>
                            <td>2.{{ $i }} MB</td>
                            <td>
                                <a href="#" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="#" class="btn btn-sm btn-success">
                                    <i class="fas fa-download"></i>
                                </a>
                                <a href="#" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                            </tr>
                            @endfor
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                মোট রিপোর্ট</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">24</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-alt fa-2x text-gray-300"></i>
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
                                এই মাসে তৈরি</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">5</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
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
                                ডাউনলোড</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">156</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-download fa-2x text-gray-300"></i>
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
                                স্টোরেজ ব্যবহৃত</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">48.2 MB</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-hdd fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// DataTable initialization
$(document).ready(function() {
    $('#reportsTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Bangla.json"
        }
    });
});
</script>
@endsection