<?php

namespace App\Http\Controllers\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\ResourceDocument;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class ResourceReportsController extends Controller
{
    public function __construct()
    {
        
    }

    public function index(){
        $data['page_title'] = 'Reports';

        $learnerType = null;
        if (request()->has('learner_type') && request('learner_type') != 'all') {
            $learnerType = request('learner_type');
        }

        $hasUnread = false;
        $hasRead = false;
        $hasAcknowledged = false;
        $hasStatusFilter = request()->has('document_status_search') && request('document_status_search') != 'all';

        if ($hasStatusFilter) {
            $statusArray = explode(',', request('document_status_search'));
            $hasUnread = in_array('0', $statusArray);
            $hasRead = in_array('1', $statusArray);
            $hasAcknowledged = in_array('2', $statusArray);
        }

        /* Always union users with read/ack history so converted admins remain on the default list */
        $includeHistorical = true;
        $audienceIds = $this->getReportAudienceUserIds($learnerType, $includeHistorical);

        $data['user'] = User::role('learner')->active();

        $query = User::active()
            ->when(empty($audienceIds), function ($q) {
                return $q->whereRaw('1 = 0');
            }, function ($q) use ($audienceIds) {
                return $q->whereIn('id', $audienceIds);
            })
            ->orderBy('name', 'ASC')
            ->select('id', 'name', 'email', 'learner_type', 'profile_path');

        // Search filter
        if (request('search')) {
            $query->where('name', 'like', '%' . request('search') . '%');
        }

        // Learner type filter
        if ($learnerType !== null) {
            $query->where('learner_type', $learnerType);
        }

        // Document status filter
        if ($hasStatusFilter) {
            $userIds = $this->getUserIdsByDocumentStatusOptimized(
                $hasUnread,
                $hasRead,
                $hasAcknowledged,
                $learnerType
            );

            if (!empty($userIds)) {
                $query->whereIn('id', $userIds);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        $data['users'] = $query->paginate(12);

        // Add document status to each user
        $data['users']->setCollection(
            $this->addDocumentStatusToUsers($data['users']->getCollection())
        );

        $data['allCounts'] = $this->getLearnerDocumentStatusCounts();

        if (request()->ajax()) {
            return view('resources.reports.all_user', $data)->render();
        }

        return view('resources.reports.index', $data);
    }

    /**
     * Current learners, optionally unioned with users who have document read/ack history
     * (covers learner → admin conversions).
     */
    private function getReportAudienceUserIds($learnerType = null, bool $includeHistorical = false): array
    {
        $learnerQuery = User::role('learner')->active();
        if ($learnerType !== null) {
            $learnerQuery->where('learner_type', $learnerType);
        }
        $ids = $learnerQuery->pluck('id')->toArray();

        if ($includeHistorical) {
            $historicalQuery = User::active()
                ->whereHas('resource_document_learner', function ($q) {
                    $q->whereIn('status', [1, 2]);
                });
            if ($learnerType !== null) {
                $historicalQuery->where('learner_type', $learnerType);
            }
            $ids = array_values(array_unique(array_merge(
                $ids,
                $historicalQuery->pluck('id')->toArray()
            )));
        }

        return $ids;
    }

    /* Apply filter of Unread, Read Acknowledged user in user listing */
    private function getUserIdsByDocumentStatusOptimized($hasUnread, $hasRead, $hasAcknowledged, $learnerType = null)
    {
        $includeHistorical = $hasRead || $hasAcknowledged;
        $userIds = $this->getReportAudienceUserIds($learnerType, $includeHistorical);

        if (empty($userIds)) {
            return [];
        }

        $userIdsString = implode(',', array_map('intval', $userIds));

        // Build conditions
        $conditions = [];

        if ($hasUnread) {
            $conditions[] = "has_unread = 1";
        }

        if ($hasRead) {
            $conditions[] = "(has_unread = 0 AND has_read = 1 AND all_acknowledged = 0)";
        }

        if ($hasAcknowledged) {
            $conditions[] = "all_acknowledged = 1";
        }

        if (empty($conditions)) {
            return [];
        }

        $conditionsSql = implode(' OR ', $conditions);

        $results = DB::select("
            SELECT user_id
            FROM (
                SELECT 
                    u.id as user_id,
                    MAX(CASE 
                        WHEN rd.id IS NOT NULL AND rdl.id IS NULL THEN 1 
                        ELSE 0 
                    END) as has_unread,
                    MAX(CASE 
                        WHEN rdl.status = 1 THEN 1 
                        ELSE 0 
                    END) as has_read,
                    CASE 
                        WHEN COUNT(rd.id) > 0 
                             AND COUNT(rd.id) = SUM(CASE WHEN rdl.status = 2 THEN 1 ELSE 0 END)
                        THEN 1 
                        ELSE 0 
                    END as all_acknowledged
                FROM users u
                LEFT JOIN resource_documents rd 
                    ON FIND_IN_SET(u.learner_type, rd.learner_type) > 0 
                    AND rd.status = 1
                LEFT JOIN resource_document_learners rdl 
                    ON rdl.user_id = u.id 
                    AND rdl.resource_document_id = rd.id
                WHERE u.id IN ({$userIdsString})
                  AND rd.id IS NOT NULL
                GROUP BY u.id
            ) as user_stats
            WHERE {$conditionsSql}
        ");

        $matchedIds = array_column($results, 'user_id');

        /* Unread applies only to current learners; read/ack may include converted admins */
        if ($hasUnread && !$hasRead && !$hasAcknowledged) {
            $learnerIds = $this->getReportAudienceUserIds($learnerType, false);
            $matchedIds = array_values(array_intersect($matchedIds, $learnerIds));
        }

        return $matchedIds;
    }

    /* Particular user status based on all documents unread, read, acknowledged */
    private function addDocumentStatusToUsers($users)
    {
        $userIds = $users->pluck('id')->toArray();
        
        if (empty($userIds)) {
            return $users;
        }
        
        $userIdsString = implode(',', $userIds);
        
        $results = DB::select("
            SELECT 
                u.id as user_id,
                MAX(CASE 
                    WHEN rd.id IS NOT NULL AND rdl.id IS NULL THEN 1 
                    ELSE 0 
                END) as has_unread,
                MAX(CASE 
                    WHEN rdl.status = 1 THEN 1 
                    ELSE 0 
                END) as has_read,
                CASE 
                    WHEN COUNT(rd.id) > 0 
                         AND COUNT(rd.id) = SUM(CASE WHEN rdl.status = 2 THEN 1 ELSE 0 END)
                    THEN 1 
                    ELSE 0 
                END as all_acknowledged,
                COUNT(rd.id) as total_docs
            FROM users u
            LEFT JOIN resource_documents rd 
                ON FIND_IN_SET(u.learner_type, rd.learner_type) > 0 
                AND rd.status = 1
            LEFT JOIN resource_document_learners rdl 
                ON rdl.user_id = u.id 
                AND rdl.resource_document_id = rd.id
            WHERE u.id IN ({$userIdsString})
            GROUP BY u.id
        ");
        
        // Create a map of user_id => status
        $statusMap = [];
        foreach ($results as $result) {
            if ($result->total_docs == 0) {
                $statusMap[$result->user_id] = null; // No documents
            } elseif ($result->has_unread == 1) {
                $statusMap[$result->user_id] = 0; // Has at least one unread document
            } elseif ($result->all_acknowledged == 1) {
                $statusMap[$result->user_id] = 2; // All documents acknowledged
            } elseif ($result->has_read == 1) {
                $statusMap[$result->user_id] = 1; // All read, but not all acknowledged
            } else {
                $statusMap[$result->user_id] = null; // No documents
            }
        }
        
        // Add status to each user
        return $users->map(function ($user) use ($statusMap) {
            $user->document_status = $statusMap[$user->id] ?? null;
            return $user;
        });
    }

    /* Get All Type Of Counts like Active Learners (Users) Total, Unread, Read, Acknowledged */
    public function getLearnerDocumentStatusCounts($learnerType = null)
    {
        // Current learners (unread + total)
        $learnerIds = $this->getReportAudienceUserIds($learnerType, false);
        // Include historical actors for read/ack buckets (converted admins with document activity)
        $allIds = $this->getReportAudienceUserIds($learnerType, true);

        if (empty($allIds)) {
            return [
                'total_learners' => 0,
                'unread_users_count' => 0,
                'read_users_count' => 0,
                'acknowledged_users_count' => 0,
            ];
        }

        $allIdsString = implode(',', array_map('intval', $allIds));
        $learnerIdsLookup = array_flip($learnerIds);

        // Per-user categorization, then split unread (learners only) vs read/ack (all)
        $results = DB::select("
            SELECT 
                u.id as user_id,
                MAX(CASE 
                    WHEN rd.id IS NOT NULL AND rdl.id IS NULL THEN 1 
                    ELSE 0 
                END) as has_unread,
                MAX(CASE 
                    WHEN rdl.status = 1 THEN 1 
                    ELSE 0 
                END) as has_read,
                CASE 
                    WHEN COUNT(rd.id) > 0 
                         AND COUNT(rd.id) = SUM(CASE WHEN rdl.status = 2 THEN 1 ELSE 0 END)
                    THEN 1 
                    ELSE 0 
                END as all_acknowledged
            FROM users u
            LEFT JOIN resource_documents rd 
                ON FIND_IN_SET(u.learner_type, rd.learner_type) > 0 
                AND rd.status = 1
            LEFT JOIN resource_document_learners rdl 
                ON rdl.user_id = u.id 
                AND rdl.resource_document_id = rd.id
            WHERE u.id IN ({$allIdsString})
              AND rd.id IS NOT NULL
            GROUP BY u.id
        ");

        $unread = 0;
        $read = 0;
        $acknowledged = 0;

        foreach ($results as $row) {
            $isLearner = isset($learnerIdsLookup[$row->user_id]);

            if ((int) $row->has_unread === 1) {
                if ($isLearner) {
                    $unread++;
                }
                continue;
            }

            if ((int) $row->all_acknowledged === 1) {
                $acknowledged++;
                continue;
            }

            if ((int) $row->has_read === 1) {
                $read++;
            }
        }

        return [
            'total_learners' => count($learnerIds),
            'unread_users_count' => $unread,
            'read_users_count' => $read,
            'acknowledged_users_count' => $acknowledged,
        ];
    }
}