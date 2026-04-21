<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Queue;

class MonitoringController extends Controller
{
    public function index(Request $request)
    {
        if (! Auth::check() || ! Auth::user()->isPemilik()) {
            abort(403);
        }

        $metrics = $this->getSystemMetrics();
        $appMetrics = $this->getAppMetrics($request);

        return view('monitoring.index', compact('metrics', 'appMetrics'));
    }

    private function getSystemMetrics(): array
    {
        $os = PHP_OS_FAMILY;
        $isLinux = $os === 'Linux';
        $isWindows = $os === 'Windows';

        $metrics = [];

        // CPU
        if ($isLinux) {
            $load = sys_getloadavg();
            $metrics['cpu']['load_1min'] = number_format($load[0], 2);
            $metrics['cpu']['load_5min'] = number_format($load[1], 2);
            $metrics['cpu']['load_15min'] = number_format($load[2], 2);
            $metrics['cpu']['cores'] = count(glob('/proc/[0-9]*/stat'));
        } else {
            // Windows fallback
            $metrics['cpu']['load_1min'] = 'N/A (Windows)';
            $metrics['cpu']['cores'] = 'N/A';
        }

        // Memory
        $totalMem = memory_get_usage(true);
        $peakMem = memory_get_peak_usage(true);
        $limitMem = ini_get('memory_limit');
        
        $metrics['memory'] = [
            'current' => $this->formatBytes($totalMem),
            'peak' => $this->formatBytes($peakMem),
            'limit' => $limitMem,
            'used_percent' => $this->getMemoryPercent()
        ];

        // Disk
        $disk = disk_free_space('.');
        $diskTotal = disk_total_space('.');
        $diskUsed = $diskTotal - $disk;

        $metrics['disk'] = [
            'free' => $this->formatBytes($disk),
            'used' => $this->formatBytes($diskUsed),
            'total' => $this->formatBytes($diskTotal),
            'used_percent' => round(($diskUsed / $diskTotal) * 100, 1)
        ];

        // Network (app level fallback)
        $metrics['network'] = $this->getNetworkMetrics();

        $metrics['os'] = $os;
        $metrics['timestamp'] = now();

        return $metrics;
    }

    private function getAppMetrics(Request $request): array
    {
        return [
            'uptime' => $this->formatUptime(),
            'requests_today' => Cache::remember('requests_today', 300, fn() => 0),
            'queue_jobs' => Cache::remember('queue_jobs_pending', 60, fn() => Queue::size() ?? 0),
            'db_connections' => [],
            'laravel_env' => app()->environment(),
            'php_version' => PHP_VERSION
        ];
    }

    private function getNetworkMetrics(): array
    {
        // App-level fallback (request count from log)
        $requests = Cache::remember('request_count_1h', 60, function () {
            return 0; // Requires proper request logging setup
        });

        return [
            'requests_1h' => $requests,
            'avg_response_time' => 'N/A (requires APM)'
        ];
    }

    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        return round($bytes / pow(1024, $pow), 2) . ' ' . $units[$pow];
    }

    private function getMemoryPercent(): float
    {
        $limit = ini_get('memory_limit');
        if ($limit === '-1') return 0;

        $limitBytes = $this->parseBytes($limit);
        $used = memory_get_usage(true);
        
        return $limitBytes > 0 ? min(round(($used / $limitBytes) * 100, 1), 100) : 0;
    }

    private function parseBytes(string $val): int
    {
        $val = trim($val);
        $last = strtolower($val[strlen($val)-1]);
        $val = (int) $val;
        
        switch($last) {
            case 'g': $val *= 1024;
            case 'm': $val *= 1024;
            case 'k': $val *= 1024;
        }

        return $val;
    }

    private function formatUptime(): string
    {
        $uptime = Cache::remember('server_uptime', 60, function () {
            $uptimeFile = '/proc/uptime';
            if (file_exists($uptimeFile)) {
                $data = file($uptimeFile);
                $uptime = (int) explode(' ', $data[0])[0];
                return $uptime;
            }
            return 0; // Fallback for non-Linux systems
        });
        return gmdate('H:i:s', is_int($uptime) ? $uptime : 0);
    }
}

