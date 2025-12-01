<?php

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\Cors;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\PerformanceMetrics;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseFilters
{
    public array $aliases = [
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'cors'          => Cors::class,
        'forcehttps'    => ForceHTTPS::class,
        'pagecache'     => PageCache::class,
        'performance'   => PerformanceMetrics::class,

        // Custom filters
        'authUser'      => \App\Filters\AuthUser::class,
        'authAdmin'     => \App\Filters\AuthAdmin::class,
        'systemstatus'  => \App\Filters\SystemStatusFilter::class,
    ];

    /**
     * Required filters (before & after).
     * These always run and shouldn’t block AJAX JSON requests.
     */
    public array $required = [
        'before' => [],
        'after' => [],
    ];

    /**
     * Filters applied globally.
     */
    public array $globals = [
        'before' => [
            // You can enable 'csrf' if you want, but for your AJAX route it’s better to disable for now
            // 'csrf',
        ],
        'after' => [
            'toolbar',
        ],
    ];

    /**
     * Filters by HTTP method.
     */
    public array $methods = [];

    /**
     * Filters for specific routes.
     */
    public array $filters = [
        // Apply maintenance filter to all user-facing routes
        'systemstatus' => ['before' => ['home', 'user/*', 'booking/*']],
    ];
}
