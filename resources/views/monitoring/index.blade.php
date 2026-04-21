@extends('layouts.app')

@section('title', 'Server Monitoring - Pemilik')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">
                        <i class="fas fa-tachometer-alt me-2"></i>
                        Server Resource Monitoring
                    </h3>
                    <div class="btn-group">
                        <button class="btn btn-sm btn-primary" onclick="location.reload()">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="info-box bg-info">
                                <span class="info-box-icon">
                                    <i class="fas fa-microchip"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">OS</span>
                                    <span class="info-box-number">{{ $metrics['os'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box bg-success">
                                <span class="info-box-icon">
                                    <i class="fas fa-memory"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">RAM</span>
                                    <span class="info-box-number">{{ $metrics['memory']['used_percent'] }}%</span>
                                    <small class="text-muted">{{ $metrics['memory']['current'] }} / {{ $metrics['memory']['limit'] }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box bg-warning">
                                <span class="info-box-icon">
                                    <i class="fas fa-hdd"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Disk</span>
                                    <span class="info-box-number">{{ $metrics['disk']['used_percent'] }}%</span>
                                    <small class="text-muted">{{ $metrics['disk']['used'] }} / {{ $metrics['disk']['total'] }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box bg-primary">
                                <span class="info-box-icon">
                                    <i class="fas fa-clock"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Updated</span>
                                    <span class="info-box-number">{{ $metrics['timestamp']->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h5 class="mt-4 mb-3">CPU Load (Linux Only)</h5>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="small-box bg-danger">
                                <div class="inner">
                                    <h3>{{ $metrics['cpu']['load_1min'] ?? 'N/A' }}</h3>
                                    <p>1 Minute Average</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h3>{{ $metrics['cpu']['load_5min'] ?? 'N/A' }}</h3>
                                    <p>5 Minutes Average</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3>{{ $metrics['cpu']['load_15min'] ?? 'N/A' }}</h3>
                                    <p>15 Minutes Average</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h5 class="mt-5 mb-3">Application Metrics</h5>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-secondary">
                                    <i class="fas fa-server"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Laravel Env</span>
                                    <span class="info-box-number">{{ $appMetrics['laravel_env'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-info">
                                    <i class="fas fa-users"></i>
                                </span>
                                <div class="info-box-content">

                                    <span class="info-box-text">Requests (1h)</span>
                                    <span class="info-box-number">{{ $appMetrics['network']['requests_1h'] ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-success">
                                    <i class="fas fa-tasks"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Queue Jobs</span>
                                    <span class="info-box-number">{{ $appMetrics['queue_jobs'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-primary">
                                    <i class="fas fa-code"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">PHP</span>
                                    <span class="info-box-number">{{ $appMetrics['php_version'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Notes</h5>
                                </div>
                                <div class="card-body">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <strong>Windows/XAMPP:</strong> CPU load N/A, use Task Manager
                                        </li>
                                        <li class="list-group-item">
                                            <strong>Linux Production:</strong> Full sys_getloadavg(), /proc stats
                                        </li>
                                        <li class="list-group-item">
                                            <strong>Network:</strong> App-level request count (log-based)
                                        </li>
                                        <li class="list-group-item">
                                            <strong>Refresh:</strong> Manual button or add JS auto-refresh
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

