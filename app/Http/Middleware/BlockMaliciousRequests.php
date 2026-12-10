<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Lightweight application firewall: method allow-list, size limits, attack-pattern
 * and scanner detection, and automatic temporary IP bans after repeated offences.
 */
class BlockMaliciousRequests
{
    private const ATTACK = '#(\.\./|\.\.\\\\|%00|\x00|<\s*script|<\s*/\s*script|javascript:|vbscript:|on(error|load|mouseover)\s*=|union(\s|\+|/\*)+(all\s+)?select|information_schema|sleep\s*\(|benchmark\s*\(|waitfor\s+delay|base64_decode|eval\s*\(|\bexec\s*\(|\bsystem\s*\(|passthru|shell_exec|php://|data:text|expect://|file://|\$\{jndi|\{\{.*\}\}|(^|/)(etc/passwd|proc/self|boot\.ini)|(^|/)(\.env|\.git|\.svn|\.htaccess|\.ds_store|wp-(admin|login|content|includes)|wp-config|xmlrpc\.php|phpmyadmin|pma|adminer|cgi-bin|vendor/phpunit|composer\.(json|lock)|artisan|storage/logs|telescope|horizon|_ignition|debugbar))#i';

    private const SCANNERS = '#(sqlmap|nikto|nmap|masscan|acunetix|nessus|openvas|havij|dirbuster|gobuster|wfuzz|ffuf|feroxbuster|wpscan|zgrab|hydra|metasploit|w3af|netsparker|appscan|arachni|nuclei|libwww-perl|python-requests|go-http-client|curl/|wget/)#i';

    public function handle(Request $request, Closure $next): Response
    {
        $ip = (string) $request->ip();

        if ($this->banned($ip)) {
            return $this->deny(403);
        }

        if (! in_array($request->getMethod(), ['GET', 'HEAD'], true)) {
            return $this->strike($ip, $request, 'method', 405);
        }

        if (strlen($request->getRequestUri()) > 512 || strlen((string) $request->server('QUERY_STRING')) > 512) {
            return $this->strike($ip, $request, 'length', 414);
        }

        $ua = (string) $request->userAgent();
        if ($ua === '' || preg_match(self::SCANNERS, $ua)) {
            return $this->strike($ip, $request, 'scanner-ua', 403);
        }

        $raw = $request->getRequestUri();
        $subject = $raw . ' ' . rawurldecode($raw) . ' ' . rawurldecode(rawurldecode($raw));
        if (preg_match(self::ATTACK, $subject)) {
            return $this->strike($ip, $request, 'attack-pattern', 403);
        }

        return $next($request);
    }

    private function banned(string $ip): bool
    {
        try {
            return Cache::has("fw:ban:$ip");
        } catch (\Throwable) {
            return false;
        }
    }

    private function strike(string $ip, Request $request, string $why, int $status): Response
    {
        Log::warning('Blocked request', ['why' => $why, 'ip' => $ip, 'uri' => substr($request->getRequestUri(), 0, 200), 'ua' => substr((string) $request->userAgent(), 0, 120)]);

        try {
            Cache::add("fw:strike:$ip", 0, 3600);
            if (Cache::increment("fw:strike:$ip") >= 3 && ! app()->isLocal()) {
                Cache::put("fw:ban:$ip", 1, 86400); // 24-hour ban
            }
        } catch (\Throwable) {
            // cache unavailable: still block the request itself
        }

        return $this->deny($status);
    }

    private function deny(int $status): Response
    {
        return response('Forbidden', $status, ['Content-Type' => 'text/plain', 'Allow' => 'GET, HEAD']);
    }
}
