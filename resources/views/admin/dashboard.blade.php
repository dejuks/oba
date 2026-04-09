@extends('layouts.admin')

@section('content')

<h3 class="mb-4">Admin Dashboard</h3>

<div class="row g-4">
    <!-- Total Admins/Users -->
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title">Total Users</h6>
                    <h2 class="mb-0">{{ $stats['users'] ?? 0 }}</h2>
                </div>
                <div class="fs-1">
                    👤
                </div>
            </div>
        </div>
    </div>

    <!-- Total Employees -->
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title">Total Employees</h6>
                    <h2 class="mb-0">{{ $stats['employees'] ?? 0 }}</h2>
                </div>
                <div class="fs-1">
                    🧑‍💼
                </div>
            </div>
        </div>
    </div>

    <!-- Total Vacancies -->
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title">Total Vacancies</h6>
                    <h2 class="mb-0">{{ $stats['vacancies'] ?? 0 }}</h2>
                </div>
                <div class="fs-1">
                    📄
                </div>
            </div>
        </div>
    </div>

    <!-- Published Vacancies -->
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title">Published Vacancies</h6>
                    <h2 class="mb-0">{{ $stats['published_vacancies'] ?? 0 }}</h2>
                </div>
                <div class="fs-1">
                    ✅
                </div>
            </div>
        </div>
    </div>

    <!-- Total News -->
    <div class="col-md-3">
        <div class="card text-white bg-danger">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title">News Articles</h6>
                    <h2 class="mb-0">{{ $stats['news'] ?? 0 }}</h2>
                </div>
                <div class="fs-1">
                    📰
                </div>
            </div>
        </div>
    </div>

    <!-- Total Bills -->
    <div class="col-md-3">
        <div class="card text-white bg-secondary">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title">Bill Announcements</h6>
                    <h2 class="mb-0">{{ $stats['bills'] ?? 0 }}</h2>
                </div>
                <div class="fs-1">
                    📋
                </div>
            </div>
        </div>
    </div>

    <!-- Total Media Files -->
    <div class="col-md-3">
        <div class="card text-white bg-dark">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title">Media Files</h6>
                    <h2 class="mb-0">{{ $stats['media'] ?? 0 }}</h2>
                </div>
                <div class="fs-1">
                    🖼️
                </div>
            </div>
        </div>
    </div>

    <!-- Total Views -->
    <div class="col-md-3">
        <div class="card text-white bg-primary" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title">Total Views</h6>
                    <h2 class="mb-0">{{ $stats['total_views'] ?? 0 }}</h2>
                </div>
                <div class="fs-1">
                    👁️
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activities & Vacancies -->
<div class="row mt-5">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Recent Activities</h5>
            </div>
            <div class="card-body">
                @if(isset($recentActivities) && $recentActivities->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentActivities as $activity)
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $activity->user->name ?? 'System' }}</strong>
                                        <span class="text-muted">{{ $activity->action }}</span>
                                    </div>
                                    <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0">No recent activities found.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Recent Vacancies</h5>
            </div>
            <div class="card-body">
                @if(isset($recentVacancies) && $recentVacancies->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentVacancies as $vacancy)
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong>{{ $vacancy->title }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            By: {{ $vacancy->creator->name ?? 'Unknown' }}
                                        </small>
                                    </div>
                                    <div>
                                        <span class="badge bg-{{ $vacancy->status == 'published' ? 'success' : ($vacancy->status == 'draft' ? 'warning' : 'secondary') }}">
                                            {{ ucfirst($vacancy->status ?? 'Unknown') }}
                                        </span>
                                        <br>
                                        <small class="text-muted">{{ $vacancy->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0">No recent vacancies found.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Recent News & Bills -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Recent News</h5>
            </div>
            <div class="card-body">
                @if(isset($recentNews) && $recentNews->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentNews as $news)
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong>{{ $news->title }}</strong>
                                        <br>
                                        <small class="text-muted">{{ Str::limit($news->summary ?? $news->content, 100) }}</small>
                                    </div>
                                    <small class="text-muted">{{ $news->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0">No recent news found.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Recent Bill Announcements</h5>
            </div>
            <div class="card-body">
                @if(isset($recentBills) && $recentBills->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentBills as $bill)
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong>{{ $bill->title }}</strong>
                                        <br>
                                        <small class="text-muted">Bill #: {{ $bill->bill_number ?? 'N/A' }}</small>
                                    </div>
                                    <small class="text-muted">{{ $bill->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0">No recent bill announcements found.</p>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection