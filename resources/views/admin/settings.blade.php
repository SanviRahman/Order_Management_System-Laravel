@extends('layouts.app')

@section('title', 'Admin Settings')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">সেটিংস</h1>
        <button type="submit" form="settingsForm" class="btn btn-primary">
            <i class="fas fa-save"></i> সেটিংস সেভ করুন
        </button>
    </div>

    <!-- Settings Tabs -->
    <div class="row">
        <div class="col-lg-3">
            <div class="nav flex-column nav-pills" id="settingsTab" role="tablist" aria-orientation="vertical">
                <a class="nav-link active" id="general-tab" data-toggle="pill" href="#general" role="tab">
                    <i class="fas fa-cog fa-fw"></i> সাধারণ সেটিংস
                </a>
                <a class="nav-link" id="email-tab" data-toggle="pill" href="#email" role="tab">
                    <i class="fas fa-envelope fa-fw"></i> ইমেইল সেটিংস
                </a>
                <a class="nav-link" id="security-tab" data-toggle="pill" href="#security" role="tab">
                    <i class="fas fa-shield-alt fa-fw"></i> নিরাপত্তা
                </a>
                <a class="nav-link" id="notification-tab" data-toggle="pill" href="#notification" role="tab">
                    <i class="fas fa-bell fa-fw"></i> নোটিফিকেশন
                </a>
                <a class="nav-link" id="appearance-tab" data-toggle="pill" href="#appearance" role="tab">
                    <i class="fas fa-palette fa-fw"></i> Appearance
                </a>
                <a class="nav-link" id="backup-tab" data-toggle="pill" href="#backup" role="tab">
                    <i class="fas fa-database fa-fw"></i> ব্যাকআপ
                </a>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="tab-content" id="settingsTabContent">
                <!-- General Settings -->
                <div class="tab-pane fade show active" id="general" role="tabpanel">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">সাধারণ সেটিংস</h6>
                        </div>
                        <div class="card-body">
                            <form id="settingsForm" action="{{ route('admin.settings.update') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="site_name">সাইটের নাম</label>
                                    <input type="text" class="form-control" id="site_name" name="site_name"
                                        value="{{ config('app.name') }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="site_description">সাইটের বিবরণ</label>
                                    <textarea class="form-control" id="site_description" name="site_description"
                                        rows="3">আমাদের ওয়েবসাইটে স্বাগতম</textarea>
                                </div>

                                <div class="form-group">
                                    <label for="timezone">টাইমজোন</label>
                                    <select class="form-control" id="timezone" name="timezone">
                                        <option value="Asia/Dhaka" selected>Asia/Dhaka (বাংলাদেশ)</option>
                                        <option value="UTC">UTC</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="date_format">তারিখ ফরম্যাট</label>
                                    <select class="form-control" id="date_format" name="date_format">
                                        <option value="d-m-Y">DD-MM-YYYY</option>
                                        <option value="Y-m-d">YYYY-MM-DD</option>
                                        <option value="m/d/Y">MM/DD/YYYY</option>
                                    </select>
                                </div>

                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="maintenance_mode"
                                        name="maintenance_mode">
                                    <label class="form-check-label" for="maintenance_mode">
                                        মেইনটেন্যান্স মোড সক্রিয় করুন
                                    </label>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Email Settings -->
                <div class="tab-pane fade" id="email" role="tabpanel">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">ইমেইল সেটিংস</h6>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="mail_driver">মেইল ড্রাইভার</label>
                                <select class="form-control" id="mail_driver" name="mail_driver">
                                    <option value="smtp">SMTP</option>
                                    <option value="mailgun">Mailgun</option>
                                    <option value="ses">Amazon SES</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="mail_host">SMTP হোস্ট</label>
                                <input type="text" class="form-control" id="mail_host" name="mail_host"
                                    value="smtp.gmail.com">
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="mail_port">পোর্ট</label>
                                        <input type="number" class="form-control" id="mail_port" name="mail_port"
                                            value="587">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="mail_encryption">এনক্রিপশন</label>
                                        <select class="form-control" id="mail_encryption" name="mail_encryption">
                                            <option value="tls">TLS</option>
                                            <option value="ssl">SSL</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <button class="btn btn-info" onclick="testEmail()">
                                <i class="fas fa-paper-plane"></i> টেস্ট ইমেইল পাঠান
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Security Settings -->
                <div class="tab-pane fade" id="security" role="tabpanel">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">নিরাপত্তা সেটিংস</h6>
                        </div>
                        <div class="card-body">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="two_factor_auth"
                                    name="two_factor_auth">
                                <label class="form-check-label" for="two_factor_auth">
                                    টু-ফ্যাক্টর অথেন্টিকেশন (2FA) সক্ষম করুন
                                </label>
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="password_policy"
                                    name="password_policy" checked>
                                <label class="form-check-label" for="password_policy">
                                    শক্তিশালী পাসওয়ার্ড পলিসি প্রয়োগ করুন
                                </label>
                            </div>

                            <div class="form-group">
                                <label for="session_timeout">সেশন টাইমআউট (মিনিট)</label>
                                <input type="number" class="form-control" id="session_timeout" name="session_timeout"
                                    value="120" min="5">
                            </div>

                            <div class="form-group">
                                <label for="max_login_attempts">সর্বোচ্চ লগইন চেষ্টা</label>
                                <input type="number" class="form-control" id="max_login_attempts"
                                    name="max_login_attempts" value="5" min="1">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notification Settings -->
                <div class="tab-pane fade" id="notification" role="tabpanel">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">নোটিফিকেশন সেটিংস</h6>
                        </div>
                        <div class="card-body">
                            <h6 class="font-weight-bold mb-3">ইমেইল নোটিফিকেশন</h6>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="notify_new_user"
                                    name="notify_new_user" checked>
                                <label class="form-check-label" for="notify_new_user">
                                    নতুন ব্যবহারকারী নিবন্ধনের নোটিফিকেশন
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="notify_error" name="notify_error"
                                    checked>
                                <label class="form-check-label" for="notify_error">
                                    সিস্টেম এরর নোটিফিকেশন
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="notify_login" name="notify_login">
                                <label class="form-check-label" for="notify_login">
                                    অ্যাডমিন লগইন নোটিফিকেশন
                                </label>
                            </div>

                            <hr class="my-4">

                            <h6 class="font-weight-bold mb-3">ড্যাশবোর্ড নোটিফিকেশন</h6>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="dashboard_stats"
                                    name="dashboard_stats" checked>
                                <label class="form-check-label" for="dashboard_stats">
                                    ডেইলি স্ট্যাটিসটিক্স দেখান
                                </label>
                            </div>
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
function testEmail() {
    Swal.fire({
        title: 'টেস্ট ইমেইল',
        text: 'একটি টেস্ট ইমেইল আপনার ইমেইল ঠিকানায় পাঠানো হবে।',
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'পাঠান',
        cancelButtonText: 'বাতিল'
    }).then((result) => {
        if (result.isConfirmed) {
            // AJAX request to send test email
            $.ajax({
                url: '/admin/settings/test-email',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    Swal.fire(
                        'সফল!',
                        'টেস্ট ইমেইল পাঠানো হয়েছে।',
                        'success'
                    );
                },
                error: function() {
                    Swal.fire(
                        'ত্রুটি!',
                        'ইমেইল পাঠানো সম্ভব হয়নি।',
                        'error'
                    );
                }
            });
        }
    });
}

// Switch tabs on page load if there's a hash in URL
$(document).ready(function() {
    if (window.location.hash) {
        var hash = window.location.hash.substring(1);
        $('#' + hash + '-tab').tab('show');
    }

    // Update URL hash when tab changes
    $('a[data-toggle="pill"]').on('shown.bs.tab', function(e) {
        window.location.hash = e.target.hash.substring(1);
    });
});
</script>
@endsection