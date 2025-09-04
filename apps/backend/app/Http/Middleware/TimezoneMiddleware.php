<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\TimezoneService;
use Carbon\Carbon;

class TimezoneMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get timezone from request header or default to UTC
        $timezone = $request->header('X-Timezone', 'UTC');
        
        // Validate timezone
        if (!in_array($timezone, array_keys(TimezoneService::getAvailableTimezones()))) {
            $timezone = 'UTC';
        }

        // Set the application timezone for this request
        config(['app.timezone' => $timezone]);
        date_default_timezone_set($timezone);

        // Convert datetime fields in request if they exist
        // Temporarily disabled for testing
        // if ($request->has('start_time') || $request->has('end_time')) {
        //     $request->merge($this->convertDateTimeFields($request->all(), $timezone));
        // }

        $response = $next($request);

        // Convert response datetime fields to requested timezone
        if ($response->headers->get('content-type') === 'application/json') {
            $data = json_decode($response->getContent(), true);
            if (isset($data['data'])) {
                $data['data'] = $this->convertResponseData($data['data'], $timezone);
                $response->setContent(json_encode($data));
            }
        }

        return $response;
    }

    /**
     * Convert datetime fields in request data from client timezone to UTC.
     */
    private function convertDateTimeFields(array $data, string $timezone): array
    {
        $datetimeFields = ['start_time', 'end_time'];
        
        foreach ($datetimeFields as $field) {
            if (isset($data[$field])) {
                try {
                    $data[$field] = TimezoneService::convertTimezone(
                        $data[$field], 
                        $timezone, 
                        'UTC'
                    )->toDateTimeString();
                } catch (\Exception $e) {
                    // If conversion fails, keep original value
                }
            }
        }

        return $data;
    }

    /**
     * Convert response data datetime fields to requested timezone.
     */
    private function convertResponseData($data, string $timezone)
    {
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                if (is_array($value)) {
                    $data[$key] = $this->convertResponseData($value, $timezone);
                } elseif (in_array($key, ['start_time', 'end_time', 'created_at', 'updated_at']) && $value) {
                    try {
                        $data[$key] = TimezoneService::convertTimezone(
                            $value, 
                            'UTC', 
                            $timezone
                        )->toDateTimeString();
                    } catch (\Exception $e) {
                        // If conversion fails, keep original value
                    }
                }
            }
        }

        return $data;
    }
}
