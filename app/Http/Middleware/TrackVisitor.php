<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Visitor;
use Illuminate\Http\Request;
use DeviceDetector\DeviceDetector;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $ip = $request->ip();
        $userAgent = $request->header('User-Agent');
        $url = $request->fullUrl();

        // Parse OS using DeviceDetector (composer package)
        $dd = new DeviceDetector($userAgent);
        $dd->parse();
        $os = $dd->getOs('name') . ' ' . $dd->getOs('version');

        // Save only once per day per IP + page (unique visitor)
        Visitor::updateOrCreate(
            [
                'ip_address' => $ip,
                'page_url'   => $url,
                'visited_at' => now()->format('Y-m-d')
            ],
            [
                'user_agent' => $userAgent,
                'os'         => $os ?? 'Unknown'
            ] );

        return $next($request); 
    }
}
