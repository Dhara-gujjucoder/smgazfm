<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class Reach360Service
{
    protected $baseUrl = 'https://api.reach360.com';
    protected $token   = '1fe36114-934d-494a-86da-365de38345a1.ftJSwDM4BW2Uu8JnKnAixazcueDFgLzdseXjezRv77dOjw'; // Replace
    public function getAllCourses($after = null, $collected = [])
    {
        // Build query parameters
        $params = [
            'limit'       => 100,
            // 'contentType' => 'RISE',
        ];
        if ($after) {
            $params['after'] = $after;
        }
        // Call API
        $endPoint = $this->baseUrl . '/courses';
        $response = Http::withHeaders([
            'Content-Type'  => 'application/json',
            'Authorization' => 'Bearer ' . $this->token,
        ])->get($endPoint, $params);
        $data = $response->json();
        //dd($data);
        // Merge results
        $collected = array_merge($collected, $data['courses']);
        // If nextUrl exists → extract next `after` value
        if (!empty($data['nextUrl'])) {
            $nextUrl = $data['nextUrl'];
            // Extract query from nextUrl
            $parsed = parse_url($nextUrl);
            parse_str($parsed['query'], $query);
            $nextAfter = $query['after'] ?? null;
            // Recursive Call
            return $this->getAllCourses($nextAfter, $collected);
        }
        // If no nextUrl → return collected
        return $collected;
    }

    public function getAllLearnersApi(string $courseId, ?string $after = null, array $allCollected = [], array $totalCollectArr = [], array $importCollectArr = [], array $afterArr = [], array $nextUrlArr = []): array
    {
        $params = ['limit' => 50];
        // Determine current page key for storing collected learners
        $currentPageKey = $after ?? 'start';
        // Track after tokens
        if ($after === null && empty($afterArr)) {
            $afterArr[] = 'start';
        } elseif ($after) {
            $afterArr[] = $after;
        }

        if ($after) {
            $params['after'] = $after;
        }

        $endPoint = $this->baseUrl . "/reports/courses/{$courseId}";

        $response = Http::withHeaders([
            'Content-Type'  => 'application/json',
            'Authorization' => 'Bearer ' . $this->token,
        ])->get($endPoint, $params);

        // Handle API failure
        if (!$response->successful()) {
            return [
                'allCollected'     => $allCollected,
                'afterArr'         => $afterArr,
                'nextUrlArr'       => $nextUrlArr,
                'totalCollectArr'  => $totalCollectArr,
                'importCollectArr' => $importCollectArr,
                'error'            => $response->body(),
            ];
        }

        $data = $response->json();
        // Merge learners for this page
        if (!empty($data['learners']) && is_array($data['learners'])) {
            $pageLearners = $data['learners'];
            $allCollected[$currentPageKey] = [
                'collected' => $pageLearners
            ];
            $importCollectArr[] = count($pageLearners);              // per-page imported
            $totalCollectArr[]  = count(array_merge(...array_column($allCollected, 'collected'))); // cumulative
        }

        // Pagination
        if (!empty($data['nextUrl'])) {
            $nextUrlArr[] = $data['nextUrl'];

            $parsed = parse_url($data['nextUrl']);
            $query  = [];
            if (!empty($parsed['query'])) {
                parse_str($parsed['query'], $query);
            }

            $nextAfter = $query['after'] ?? null;

            if ($nextAfter) {
                return $this->getAllLearnersApi(
                    $courseId,
                    $nextAfter,
                    $allCollected,
                    $totalCollectArr,
                    $importCollectArr,
                    $afterArr,
                    $nextUrlArr
                );
            }
        }
        // Final return
        return [
            'allCollected'     => $allCollected,
            'afterArr'         => $afterArr,
            'nextUrlArr'       => $nextUrlArr,
            'totalCollectArr'  => $totalCollectArr,
            'importCollectArr' => $importCollectArr,
        ];
    }

    public function getAllLearners($courseId, $after = null, $collected = [])
    {
        // Query parameters
        $params = [
            'limit' => 1000,
        ];
        if ($after) {
            $params['after'] = $after;
        }
        // Build endpoint
        $endPoint = $this->baseUrl . "/reports/courses/{$courseId}";
        // API Request
        $response = Http::withHeaders([
            'Content-Type'  => 'application/json',
            'Authorization' => 'Bearer ' . $this->token,
        ])->get($endPoint, $params);
        $data = $response->json();
        // Merge results
        if (!empty($data['learners'])) {
            $collected = array_merge($collected, $data['learners']);
        }
        // Check for nextUrl (pagination)
        if (!empty($data['nextUrl'])) {
            $nextUrl = $data['nextUrl'];
            // Extract ?after=XYZ from nextUrl
            $parsed = parse_url($nextUrl);
            parse_str($parsed['query'], $query);
            $nextAfter = $query['after'] ?? null;
            // Recursive call
            return $this->getAllLearners($courseId, $nextAfter, $collected);
        }
        // End recursion — return all collected items
        return $collected;
    }
    public function getAllLearnerFromApiByUserId($userId, ?string $after = null, array $allCollected = [], array $totalCollectArr = [], array $importCollectArr = [], array $afterArr = [], array $nextUrlArr = []): array
    {
        // Query parameters
        $params = ['limit' => 3];
        // Determine current page key for storing collected learners
        $currentPageKey = $after ?? 'start';
        // Track after tokens
        if ($after === null && empty($afterArr)) {
            $afterArr[] = 'start';
        } elseif ($after) {
            $afterArr[] = $after;
        }
        if ($after) {
            $params['after'] = $after;
        }
        // Build endpoint
        $endPoint = $this->baseUrl . "/reports/learners/{$userId}";
        $response = Http::withHeaders([
            'Content-Type'  => 'application/json',
            'Authorization' => 'Bearer ' . $this->token,
        ])->get($endPoint, $params);
        // API Request
        // Handle API failure
        if (!$response->successful()) {
            return [
                'allCollected'     => $allCollected,
                'afterArr'         => $afterArr,
                'nextUrlArr'       => $nextUrlArr,
                'totalCollectArr'  => $totalCollectArr,
                'importCollectArr' => $importCollectArr,
                'error'            => $response->body(),
            ];
        }
        $data = $response->json();
        // Merge results
        // Merge learners for this page
        if (!empty($data['courses']) && is_array($data['courses'])) {
            $pageLearnersCourse = $data['courses'];
            $allCollected[$currentPageKey] = [
                'collected' => $pageLearnersCourse
            ];
            $importCollectArr[] = count($pageLearnersCourse);              // per-page imported
            $totalCollectArr[]  = count(array_merge(...array_column($allCollected, 'collected'))); // cumulative
        }
        // Pagination
        if (!empty($data['nextUrl'])) {
            $nextUrlArr[] = $data['nextUrl'];
            $parsed = parse_url($data['nextUrl']);
            $query  = [];
            if (!empty($parsed['query'])) {
                parse_str($parsed['query'], $query);
            }
            $nextAfter = $query['after'] ?? null;
            if ($nextAfter) {
                return $this->getAllLearnerFromApiByUserId(
                    $userId,
                    $nextAfter,
                    $allCollected,
                    $totalCollectArr,
                    $importCollectArr,
                    $afterArr,
                    $nextUrlArr
                );
            }
        }
        // Final return
        return [
            'allCollected'     => $allCollected,
            'afterArr'         => $afterArr,
            'nextUrlArr'       => $nextUrlArr,
            'totalCollectArr'  => $totalCollectArr,
            'importCollectArr' => $importCollectArr,
        ];
    }
    public function getAllLearnerByUserId($userId, $after = null, $collected = [])
    {
        // Query parameters
        $params = [
            'limit' => 1000,
        ];
        if ($after) {
            $params['after'] = $after;
        }
        // Build endpoint
        $endPoint = $this->baseUrl . "/reports/learners/{$userId}";
        // API Request
        $response = Http::withHeaders([
            'Content-Type'  => 'application/json',
            'Authorization' => 'Bearer ' . $this->token,
        ])->get($endPoint, $params);
        $data = $response->json();
        // Merge results
        if (!empty($data['courses'])) {
            $collected = array_merge($collected, $data['courses']);
        }
        // Check for nextUrl (pagination)
        if (!empty($data['nextUrl'])) {
            $nextUrl = $data['nextUrl'];
            // Extract ?after=XYZ from nextUrl
            $parsed = parse_url($nextUrl);
            parse_str($parsed['query'], $query);
            $nextAfter = $query['after'] ?? null;
            // Recursive call
            return $this->getAllLearnerByUserId($userId, $nextAfter, $collected);
        }
        // End recursion — return all collected items
        return $collected;
    }
    public function getAllActivityApi(
        $count = 1,
        ?string $after = null,
        array $allCollected = [],
        array $totalCollectArr = [],
        array $importCollectArr = [],
        array $afterArr = [],
        array $nextUrlArr = []
    ): array {
        // Request params
        $params = ['limit' => 2000];
        // Page key
        $pageKey = $after ?? 'start';
        // Track page markers
        if ($after === null && empty($afterArr)) {
            $afterArr[] = 'start';
        } elseif ($after) {
            $afterArr[] = $after;
            $params['after'] = $after; //  MUST be sent
            $count++;
        }

        // Endpoint
        $endPoint = $this->baseUrl . "/reports/activity";
        $response = Http::withHeaders([
            'Content-Type'  => 'application/json',
            'Authorization' => 'Bearer ' . $this->token,
        ])->get($endPoint, $params);
        //  API failure
        if (!$response->successful()) {
            return [
                'allCollected'     => $allCollected,
                'afterArr'         => $afterArr,
                'nextUrlArr'       => $nextUrlArr,
                'totalCollectArr'  => $totalCollectArr,
                'importCollectArr' => $importCollectArr,
                'error'            => $response->body(),
            ];
        }

        $data = $response->json();
        //  Collect sessions per page
        if (!empty($data['sessions']) && is_array($data['sessions'])) {
            $pageSessions = $data['sessions'];
            // Store page-wise
            $allCollected[$pageKey] = [
                'collected' => $pageSessions,
            ];
            // Imported count (per page)
            $importCollectArr[] = count($pageSessions);

            // Total count (cumulative)
            $total = 0;
            foreach ($allCollected as $page) {
                $total += count($page['collected']);
            }
            $totalCollectArr[] = $total;
        }
        // Pagination
        if (!empty($data['nextUrl'])) {
            $nextUrlArr[] = $data['nextUrl'];
            parse_str(parse_url($data['nextUrl'], PHP_URL_QUERY), $query);
             $nextAfter = $query['after'] ?? null;
            if ($nextAfter) {
                return $this->getAllActivityApi(
                    $count,
                    $nextAfter,
                    $allCollected,
                    $totalCollectArr,
                    $importCollectArr,
                    $afterArr,
                    $nextUrlArr
                );
            }
        }
        return [
            'allCollected'     => $allCollected,
            'afterArr'         => $afterArr,
            'nextUrlArr'       => $nextUrlArr,
            'totalCollectArr'  => $totalCollectArr,
            'importCollectArr' => $importCollectArr,
        ];
    }

    public function getAllActivity($after = null, $collected = [])
    {
        // Query parameters
        $params = [
            'limit' => 2000,
        ];
       
        if ($after) {
            $params['after'] = $after;
        }
        // Build endpoint
        $endPoint = $this->baseUrl . "/reports/activity";
        // API Request
        $response = Http::withHeaders([
            'Content-Type'  => 'application/json',
            'Authorization' => 'Bearer ' . $this->token,
        ])->get($endPoint, $params);
        $data = $response->json();
        // Merge results
        if (!empty($data['sessions'])) {
            $collected = array_merge($collected, $data['sessions']);
        }
        // Check for nextUrl (pagination)
        if (!empty($data['nextUrl'])) {
            $nextUrl = $data['nextUrl'];
            // Extract ?after=XYZ from nextUrl
            $parsed = parse_url($nextUrl);
            parse_str($parsed['query'], $query);
            $nextAfter = $query['after'] ?? null;
            // Recursive call
            return $this->getAllActivity($nextAfter, $collected);
        }
        // End recursion — return all collected items
        return $collected;
    }
}
