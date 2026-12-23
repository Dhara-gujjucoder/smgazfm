<?php

use Carbon\Carbon;
use App\Models\User;
use App\Models\Media;
use App\Models\Course;
use App\Jobs\GeneralCronJob;
use App\Models\LearningPath;
use App\Models\NoticeSetting;
use App\Models\GeneralSetting;
use App\Models\UserNotification;
use App\Models\EmailCredSettings;
use App\Models\EmailNotification;
use App\Services\SendGridService;
use Illuminate\Http\UploadedFile;
use App\Models\LearnerCertificate;
use App\Models\MaintenanceSetting;
use App\Models\ManagerSplashSetting;
use App\Models\SplashHelpSigningIn;
use App\Models\SplashQuickLink;
use App\Models\NotificationMaster;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;


if (!function_exists('learner_profile_box_color')) {
    function learner_profile_box_color($certificate_status, $is_learner = false)
    {
        if ($is_learner) {
            return match ((int) $certificate_status) {
                1, 5 => 'profile-green-box',
                2    => 'profile-orange-box',
                3    => 'profile-yellow-box',
                4    => 'profile-red-box',
                default => 'profile-default-box',
            };
        } else {
            return 'profile-green-box';
        }
    }
}

if (!function_exists('convertSecondsToHuman')) {
    function convertSecondsToHuman($seconds)
    {
        return gmdate("H:i:s", $seconds);
    }
}

if (!function_exists('convertSecondsToHour')) {
    function convertSecondsToHour($seconds)
    {
        return round($seconds / 3600, 2);
    }
}

if (!function_exists('getProfileImage')) {
    function getProfileImage($path, $name = 'User')
    {
        if ($path && file_exists(public_path('storage/' . $path))) {
            return asset("storage/{$path}");
        }

        return learnerInitialsAvatarUrl($name);
    }
}

if (!function_exists('learnerInitialsAvatarUrl')) {
    function learnerInitialsAvatarUrl($name = 'User')
    {
        $name = trim((string) $name) ?: 'User';
        $parts = preg_split('/\s+/', $name) ?: [];
        $initials = strtoupper(substr($parts[0] ?? 'U', 0, 1));
        if (isset($parts[1]) && $parts[1] !== '') {
            $initials .= strtoupper(substr($parts[1], 0, 1));
        }

        $palette = ['#4F46E5', '#0F766E', '#B45309', '#BE123C', '#1D4ED8', '#047857', '#7C3AED'];
        $color = $palette[abs(crc32($name)) % count($palette)];
        $safeInitials = htmlspecialchars($initials, ENT_QUOTES, 'UTF-8');

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 64 64">'
            . '<rect width="64" height="64" rx="32" fill="' . $color . '"/>'
            . '<text x="32" y="38" text-anchor="middle" fill="#fff" font-family="Arial,sans-serif" font-size="24" font-weight="600">'
            . $safeInitials
            . '</text></svg>';

        return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode($svg);
    }
}

if (!function_exists('getlogo')) {
    function getlogo($path)
    {
        if ($path) {
            // return (string)asset($path);
            return asset("storage/{$path}");
        } else {
            return asset(Config::get('custom.no_data_image')); //asset("images/logo.svg");
        }
    }
}

/**
 * Store uploaded image into Media Library
 */
function storeImageToLibrary(UploadedFile $file, ?string $title = null, ?string $alt = null): Media
{
    // Generate file content hash
    $fileHash = hash_file('sha256', $file->getRealPath());

    // Check if same file already exists
    $existing = Media::where('file_hash', $fileHash)->first();
    if ($existing) {
        return $existing; // No need to upload again
    }

    // Upload file
    $path = $file->store('media', 'public');

    // Create new media entry
    return Media::create([
        'title' => $title ?? pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
        'alt_text' => $alt ?? '',
        'image_path' => $path,
        'mime_type' => $file->getClientMimeType(),
        'file_size' => $file->getSize(),
        'file_hash' => $fileHash,
    ]);
}

if (!function_exists('storeImage')) {
    function storeImage($file, $folder, $customName = null)
    {
        if (!$file || !$file->isValid()) {
            return null;
        }

        Storage::disk('public')->makeDirectory($folder);

        $filename = $customName
            ? $customName . '.' . $file->getClientOriginalExtension()
            : time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

        $path = Storage::disk('public')->putFileAs($folder, $file, $filename);

        return $folder . '/' . $filename;
    }
}

if (!function_exists('unlinkFile')) {
    function unlinkFile($filePath, $folder)
    {
        $fullPath = storage_path('app/public/' . $folder . '/' . $filePath);
        if (file_exists($fullPath)) {
            unlink($fullPath);
            return true;
        }
        return false;
    }
}

if (!function_exists('get_general_settings')) {
    function get_general_settings()
    {
        return GeneralSetting::first();
    }
}

if (!function_exists('get_maintenance_settings')) {
    function get_maintenance_settings()
    {
        return MaintenanceSetting::first();
    }
}

if (!function_exists('get_splash_welcome_settings')) {
    function get_splash_welcome_settings()
    {
        return ManagerSplashSetting::getSettings();
    }
}

if (!function_exists('get_splash_welcome_feature_points')) {
    function get_splash_welcome_feature_points()
    {
        return get_splash_welcome_settings()
            ->featurePoints()
            ->where('status', 1)
            ->get();
    }
}

if (!function_exists('get_splash_help_signing_in_items')) {
    function get_splash_help_signing_in_items()
    {
        return SplashHelpSigningIn::where('status', 1)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }
}

if (!function_exists('get_splash_quick_links')) {
    function get_splash_quick_links()
    {
        return SplashQuickLink::where('status', 1)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }
}

if (!function_exists('getCompanylogo')) {
    function getCompanylogo($path)
    {
        // if ($path) {
        //     return asset("storage/{$path}");
        // } else {
        //     return asset(Config::get('custom.no_data_image')); //asset('images/logo.svg');
        // }
        if ($path) {
            // Use url() helper which respects APP_URL config, or use a more reliable method
            $baseUrl = config('app.url');
            // Ensure the URL doesn't have a trailing slash
            $baseUrl = rtrim($baseUrl, '/');
            return $baseUrl . '/storage/' . $path;
        } else {
            return asset(Config::get('custom.no_data_image')); //asset('images/logo.svg');
        }
    }
}

if (!function_exists('getFavicon')) {
    function getFavicon($path)
    {
        if ($path) {
            return asset("storage/{$path}");
        } else {
            return asset(Config::get('custom.no_data_image'));
        }
    }
}


if (!function_exists('getemailnotification')) {
    function getemailnotification($id)
    {
        $emailNotification = \App\Models\EmailNotification::where('id', $id)->first();
        return $emailNotification;
    }
}

if (!function_exists('generate_classes_in_series')) {
    /**
     * Generate the "Classes in Series" HTML block for email templates.
     *
     * @param  int|null  $scheduleId        The schedule the learner enrolled in.
     * @param  int|null  $currentScheduleId The schedule that is "Current" (highlighted).
     * @return string  HTML block, or empty string if not a recurring series.
     */
    function generate_classes_in_series($scheduleId, $currentScheduleId = null)
    {
        if (!$scheduleId) {
            return '';
        }

        $schedule = \App\Models\TrainingSchedule::find($scheduleId);

        if (!$schedule || !$schedule->belongsToRecurringSeries()) {
            return '';
        }

        $series = $schedule->seriesSchedules();

        if ($series->isEmpty()) {
            return '';
        }

        $total       = $series->count();
        $currentId   = $currentScheduleId ?? $scheduleId;
        $lastId      = $series->last()->id;

        // Status label map
        $statusLabels = [
            1 => 'Scheduled',
            2 => 'Ongoing',
            3 => 'Overdue',
            4 => 'Cancelled',
            5 => 'Completed',
        ];

        // Build card HTML for each day
        $cards = '';
        foreach ($series as $index => $s) {
            $dayNumber  = $index + 1;
            $isCurrent  = (int) $s->id === (int) $currentId;
            $isLast     = (int) $s->id === (int) $lastId && $total > 1;
            $date       = date('M d, Y', strtotime($s->scheduled_on));
            $statusText = $statusLabels[$s->status] ?? 'Scheduled';

            // Card border/background (uniform for all cards)
            $cardStyle = 'border:1px solid #dee2e6;background:#ffffff;border-radius:10px;padding:14px 16px;min-width:140px;display:inline-block;vertical-align:top;margin:0 6px 10px 0;';

            // Day label + badge row
            $dayLabel = '<span style="font-size:13px;font-weight:600;color:#333333;">Day ' . $dayNumber . '</span>';

            $badges = '';
            if ($isLast) {
                $badges .= '&nbsp;<span style="background:#007bff;color:#fff;font-size:11px;font-weight:600;padding:2px 9px;border-radius:20px;vertical-align:middle;">Last</span>';
            }

            // Date
            $dateHtml = '<div style="font-size:14px;font-weight:700;color:#111111;margin:10px 0 10px;">' . $date . '</div>';

            // Status pill (orange border, orange text)
            $statusHtml = '<span style="border:1.5px solid #fd7e14;color:#fd7e14;font-size:12px;font-weight:600;padding:3px 12px;border-radius:20px;display:inline-block;">' . htmlspecialchars($statusText) . '</span>';

            $cards .= '
            <td style="vertical-align:top;padding:0 8px 12px 0;">
              <div style="' . $cardStyle . '">
                <div style="margin-bottom:2px;">' . $dayLabel . $badges . '</div>
                ' . $dateHtml . '
                ' . $statusHtml . '
              </div>
            </td>';
        }

        // Wrap in a table row, 3 cards per row
        $rows = '';
        $allCards = $series->values();
        for ($i = 0; $i < $total; $i += 3) {
            $rowCells = '';
            for ($j = $i; $j < min($i + 3, $total); $j++) {
                $s          = $allCards[$j];
                $dayNumber  = $j + 1;
                $isCurrent  = (int) $s->id === (int) $currentId;
                $isLast     = (int) $s->id === (int) $lastId && $total > 1;
                $date       = date('M d, Y', strtotime($s->scheduled_on));
                $statusText = $statusLabels[$s->status] ?? 'Scheduled';

                $cardStyle = 'border:1px solid #dee2e6;background:#ffffff;border-radius:10px;padding:14px 16px;';

                $dayLabel = '<span style="font-size:13px;font-weight:600;color:#333333;">Day ' . $dayNumber . '</span>';

                $badges = '';
                if ($isLast) {
                    $badges .= '&nbsp;<span style="background:#007bff;color:#fff;font-size:11px;font-weight:600;padding:2px 9px;border-radius:20px;vertical-align:middle;">Last</span>';
                }

                $dateHtml   = '<div style="font-size:14px;font-weight:700;color:#111111;margin:10px 0 10px;">' . $date . '</div>';
                $statusHtml = '<span style="border:1.5px solid #fd7e14;color:#fd7e14;font-size:12px;font-weight:600;padding:3px 12px;border-radius:20px;display:inline-block;">' . htmlspecialchars($statusText) . '</span>';

                $rowCells .= '<td style="vertical-align:top;padding:0 10px 12px 0;width:33%;">
                  <div style="' . $cardStyle . '">
                    <div style="margin-bottom:2px;">' . $dayLabel . $badges . '</div>
                    ' . $dateHtml . '
                    ' . $statusHtml . '
                  </div>
                </td>';
            }
            $rows .= '<tr>' . $rowCells . '</tr>';
        }

        return '
        <div style="margin:24px 0 8px;padding:20px;background:#f8f9fa;border-radius:12px;">
          <div style="margin-bottom:14px;">
            <span style="font-size:16px;font-weight:700;color:#111111;">Classes in Series</span>
            &nbsp;<span style="background:#6c757d;color:#fff;font-size:12px;font-weight:700;padding:2px 9px;border-radius:20px;vertical-align:middle;">' . $total . '</span>
          </div>
          <table width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse;">
            ' . $rows . '
          </table>
        </div>';
    }
}

if (!function_exists('preview_classes_in_series_html')) {
    /**
     * Sample "Classes in Series" HTML for email notification previews.
     */
    function preview_classes_in_series_html(): string
    {
        $card = function (string $day, string $date, bool $isLast = false): string {
            $badge = $isLast
                ? '&nbsp;<span style="background:#007bff;color:#fff;font-size:11px;font-weight:600;padding:2px 9px;border-radius:20px;vertical-align:middle;">Last</span>'
                : '';

            return '<td style="vertical-align:top;padding:0 10px 12px 0;width:33%;">
              <div style="border:1px solid #dee2e6;background:#ffffff;border-radius:10px;padding:14px 16px;">
                <div style="margin-bottom:2px;"><span style="font-size:13px;font-weight:600;color:#333333;">' . $day . '</span>' . $badge . '</div>
                <div style="font-size:14px;font-weight:700;color:#111111;margin:10px 0 10px;">' . $date . '</div>
                <span style="border:1.5px solid #fd7e14;color:#fd7e14;font-size:12px;font-weight:600;padding:3px 12px;border-radius:20px;display:inline-block;">Scheduled</span>
              </div>
            </td>';
        };

        return '
        <div style="margin:24px 0 8px;padding:20px;background:#f8f9fa;border-radius:12px;">
          <div style="margin-bottom:14px;">
            <span style="font-size:16px;font-weight:700;color:#111111;">Classes in Series</span>
            &nbsp;<span style="background:#6c757d;color:#fff;font-size:12px;font-weight:700;padding:2px 9px;border-radius:20px;vertical-align:middle;">2</span>
          </div>
          <table width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse;">
            <tr>
              ' . $card('Day 1', date('M d, Y')) . '
              ' . $card('Day 2', date('M d, Y', strtotime('+1 day')), true) . '
            </tr>
          </table>
        </div>';
    }
}

if (!function_exists('dispatch_waitlist_placed_email')) {
    /**
     * Queue "When learner is placed on waitlist" email (notification 33).
     */
    function dispatch_waitlist_placed_email($schedule, $user, $waitingListId = null): void
    {
        \App\Jobs\SendTrainingAcceptRejectMailJob::dispatch([
            'status' => '2',
            'is_self_enrolled' => 1,
            'is_waiting_list' => 1,
            'waiting_list_id' => $waitingListId,
            'learner_name' => $user->name ?? '-',
            'learner_id' => '-',
            'route' => 'class_schedule.show:' . $schedule->id,
            'current_user_email' => $user->email,
            'training_name' => $schedule->title ?? '',
            'class_detail' => ($schedule->template?->title ?? '') . ' -> ' . ($schedule->template?->training_types?->title ?? ''),
            'location_detail' => $schedule->training_type == 1
                ? ($schedule->meeting_url ?? '')
                : (($schedule->location?->parentLocation?->title ?? '') . ' -> ' . ($schedule->location?->title ?? '')),
            'date' => $schedule->scheduled_on ? date('M d, Y', strtotime($schedule->scheduled_on)) : '',
            'start_time' => $schedule->scheduled_from ? date('h:i A', strtotime($schedule->scheduled_from)) : '',
            'end_time' => $schedule->scheduled_to ? date('h:i A', strtotime($schedule->scheduled_to)) : '',
            'host_name' => $schedule->creator?->name ?? '',
            'meeting_detail' => $schedule->description ?? '',
            'instructor_emails' => [],
            'classes_in_series' => generate_classes_in_series($schedule->id, $schedule->id),
        ]);
    }
}

if (!function_exists('downloadQR')) {
    function downloadQR($qr_string)
    {
        // $image = QrCode::format('png')->size(170)->generate($qr_string);
        $qr_string = urldecode($qr_string);
        $qr_url = route('short.redirect', ['hash' => $qr_string]);
        $image = QrCode::format('svg')->size(170)->generate($qr_url);
        return response($image)
            ->header('Content-Type', 'image/svg+xml')
            ->header('Content-Disposition', 'attachment; filename="qr-code.svg"');
    }
}


if (!function_exists('renderNotificationItems')) {
    function renderNotificationItems()
    {
        $cur_user_id = auth()->user()->id;
        $notifications = UserNotification::where('created_for', $cur_user_id)->where('status', 0)
                ->latest() // orders by created_at DESC
                ->take(10)
                ->get();
        if ($notifications->isNotEmpty()) {
            $html = '';
            foreach ($notifications as $notification) {
                $userImage = getProfileImage($notification->created_by_user->profile_path ?? '', $notification->created_by_user->name ?? '');
                // $messageTemplate = $notification->notification_master->message;
                $finalMessage = $notification->message;
                $parts = explode('<br>', $finalMessage, 2);
                $firstPart = $parts[0];
                $secondPart = isset($parts[1]) ? $parts[1] : '';
                $timeAgo = Carbon::parse($notification->created_at)->diffForHumans();
                if (strpos($notification->route, ':') !== false) {
                    list($routeName, $routeId) = explode(':', $notification->route);
                    $link1 = route($routeName, $routeId);
                } else {
                    $link1 = route($notification->route);
                }
                $link2 = '#';
                $cancelLink = '#';
                $html .= <<<HTML
                <li>
                    <div class="notifi-flex">
                        <div class="noti-u-img">
                            <a href="#"><img src="{$userImage}" alt=""></a>
                        </div>
                        <div class="noti-sm-list">
                            <div class="noti-list-det">
                                <h6>{$firstPart}</h6>
                                <div class="viewprofile-link">{$secondPart}</div>

                            </div>
                            <div class="noti-head-flex">
                                <div class="noti-tile">{$timeAgo}</div>
                                <div class="noti-clickhere"><a href="{$link1}" class="text-link-unline markasreadspecific" data-id="{$notification->id}">Click Here</a></div>

                            </div>
                            <div class="noti-cancle-icon"><a href="{$cancelLink}"><i class="ti ti-x markasreadspecific" data-id="{$notification->id}"></i></a></div>
                        </div>
                    </div>
                </li>
                HTML;
            }
        } else {
            return '<li><div class="text-center w-100 p-2"><img src="' . asset(Config::get('custom.no_data_image')) . '"/></div><div class="text-center w-100 p-2 message-text">No Notification Found.</div></li>';
        }
        return $html;
    }
}

// Just for count!!!!!!
if (!function_exists('getUserNotifications')) {
    function getUserNotifications()
    {
        $cur_user_id = auth()->user()->id;
        return UserNotification::where('created_for', $cur_user_id)
            ->where('status', 0)
            ->get();
    }
}

if (!function_exists('markasread')) {
    function markasread()
    {
        $cur_user_id = auth()->user()->id;
        $notifications = UserNotification::where('created_for', $cur_user_id)->where('status', 0)->get();
        foreach ($notifications as $notification) {
            $notification->status = 1;
            $notification->save();
        }
    }
}

if (!function_exists('sendRoleBasedNotification')) {
    /**
     * Send notification to users with a specific role, excluding the current user and any extra IDs.
     *
     * @param int $roleId
     * @param int $notificationMasterId
     * @param array $replacePairs ['[placeholder]' => 'value']
     * @param string $route
     * @param array $extraExcludeIds (optional)
     */
    function sendRoleBasedNotification($roleId, $notificationMasterId, $replacePairs, $route, $extraExcludeIds = [], $users = [],  $extraIncludeIds = [], $createdByUserId = null)
    {
        $currentUserId = $createdByUserId ?? auth()->user()?->id;
        // $excludeIds = array_merge([auth()->user()->id], $extraExcludeIds);
        $excludeIds = $currentUserId  ? array_merge([$currentUserId], $extraExcludeIds) : $extraExcludeIds;
        if ($roleId == 1) {
            $role = 'admin';
        } else if ($roleId == 2) {
            $role = 'learner';
        }

        // if ($role = 'admin') {
        //     $roles = ['admin', 'super_admin'];
        // }else{
        //     $roles = [$role];
        // }

        if ($users) {
            $notify_users = collect($users)->pluck('user_id');
        } else {
            $notify_users = User::role($role)->whereNotIn('id', $excludeIds)->pluck('id');
            if ($extraIncludeIds) {
                $notify_users = $notify_users->merge($extraIncludeIds)->diff($excludeIds)->unique();
            }
        }
        $notification = NotificationMaster::find($notificationMasterId);
        // dd($replacePairs);
        $finalMessage = $notification->message;
        foreach ($replacePairs as $placeholder => $value) {
            $finalMessage = str_replace("<strong>[$placeholder]</strong>", "<strong>$value</strong>", $finalMessage);
        }
        foreach ($notify_users as $notify_user) {
            $notification_data = [
                'notification_master_id' => $notificationMasterId,
                'message' => $finalMessage,
                'created_for' => $notify_user,
                'created_by' => $currentUserId,
                'route' => $route
            ];
            UserNotification::create($notification_data);
        }
    }
}


if (!function_exists('sendMultiRoleNotification')) {

    function sendMultiRoleNotification($roleIds, $notificationMasterId, $replacePairs, $route, $extraExcludeIds = [], $users = [], $extraIncludeIds = [], $createdByUserId = null)
    {
        // $excludeIds = array_merge([auth()->user()->id], $extraExcludeIds);
        $currentUserId = $createdByUserId ?? auth()->user()?->id;
        // $excludeIds = array_merge([auth()->user()->id], $extraExcludeIds);
        $excludeIds = $currentUserId  ? array_merge([$currentUserId], $extraExcludeIds) : $extraExcludeIds;

        // Role mapping
        $roleMap = [
            1 => 'super_admin',
            2 => 'admin',
            3 => 'scheduling_admin',
            4 => 'scheduling_manager',
            5 => 'scheduling_clerk',
            6 => 'manager',
            7 => 'learner',
        ];
        // Get all roles from IDs
        $roles = array_values(array_intersect_key($roleMap, array_flip($roleIds)));
        if ($users) {
            $notify_users = collect($users)->pluck('user_id');
        } else {
            $notify_users = User::role($roles)
                ->whereNotIn('id', $excludeIds)
                ->pluck('id');

            if ($extraIncludeIds) {
                $notify_users = $notify_users->merge($extraIncludeIds)->diff($excludeIds)->unique();
            }
        }
        $notify_users = User::whereIn('id', $notify_users)->where('status', 1)->pluck('id');
        $notification = NotificationMaster::find($notificationMasterId);
        // dd($replacePairs);
        $finalMessage = $notification->message;
        foreach ($replacePairs as $placeholder => $value) {
            $finalMessage = str_replace("<strong>[$placeholder]</strong>", "<strong>$value</strong>", $finalMessage);
        }
        foreach ($notify_users as $notify_user) {
            $notification_data = [
                'notification_master_id' => $notificationMasterId,
                'message' => $finalMessage,
                'created_for' => $notify_user,
                'created_by' => $currentUserId,
                'route' => $route
            ];
            UserNotification::create($notification_data);
        }
    }
}


if (!function_exists('sendCourseCompletionEmail')) {
    function sendCourseCompletionEmail($userId, $courseId, $certificateId)
    {
        $user = User::withTrashed()->find($userId);
        $course = Course::withTrashed()->find($courseId);
        if (!$user || !$course) {
            return;
        }
        try {
            $data = [
                'learner_name' => $user->name,
                'course_name' => $course->title, // Assuming course name is passed as ID
                'certificate_id' => $certificateId,
            ];
            // Mail::to($user->email)->send(new LearnerRegistrationMail($data));
            $to = $user->email;
            $subject = str_replace('[course_name]', $course->title, getemailnotification(8)->email_subject); //Get Specific email subject from Helper function
            $htmlContent = view('emails.training_complete_email', ['data' => $data])->render();
            $sendGrid = app(SendGridService::class);
            $attachment = getemailnotification(8)->attachment;
            $certificate = LearnerCertificate::find($certificateId);
            $filename = basename($certificate->certificate_path);
            if ($attachment) {
                $attachmentPath = storage_path('app/public/certificates/' . $filename);
            } else {
                $attachmentPath = null;
            }
            if (getemailnotification(8)->email_status == 1) {
                $response = GeneralCronJob::dispatch($to, $subject, $htmlContent, $attachmentPath);
            }
            Log::Info('Email sent to ' . $user->email);
        } catch (\Exception $e) {
            Log::error('Error sending email to ' . $user->email . ': ' . $e->getMessage());
            return 'Failed to send test email: ' . $e->getMessage();
        }
    }
}

if (!function_exists('sendLearningPathCompletionEmail')) {
    function sendLearningPathCompletionEmail($userId, $learningPathId, $certificateId)
    {
        $user = User::withTrashed()->find($userId);
        $learningPath = LearningPath::withTrashed()->find($learningPathId);
        if (!$user || !$learningPath) {
            return;
        }
        try {
            $data = [
                'learner_name' => $user->name,
                'learning_path_name' => $learningPath->title,
                'certificate_id' => $certificateId,
            ];
            // Mail::to($user->email)->send(new LearnerRegistrationMail($data));
            $to = $user->email;
            $subject = str_replace('[learning_path_name]', $learningPath->title, getemailnotification(9)->email_subject);
            $htmlContent = view('emails.learning_path_complete_email', ['data' => $data])->render();
            $sendGrid = app(SendGridService::class);
            $attachment = getemailnotification(9)->attachment;
            $certificate = LearnerCertificate::find($certificateId);
            $filename = basename($certificate->certificate_path);
            if ($attachment) {
                $attachmentPath = storage_path('app/public/certificates/' . $filename);
            } else {
                $attachmentPath = null;
            }
            if (getemailnotification(8)->email_status == 1) {
                $response = GeneralCronJob::dispatch($to, $subject, $htmlContent, $attachmentPath);
            }
            Log::Info('Email sent to ' . $user->email);
        } catch (\Exception $e) {
            Log::error('Error sending email to ' . $user->email . ': ' . $e->getMessage());
            return 'Failed to send test email: ' . $e->getMessage();
        }
    }
}

//For Email Footer Messages
if (!function_exists('get_email_cred_settings')) {
    function get_email_cred_settings()
    {
        return EmailCredSettings::first();
    }
}


if (!function_exists('get_email_status')) {
    function get_email_status($id)
    {
        return EmailNotification::where('id', $id)->first()?->email_status ? 1 : 0;
    }
}

if (!function_exists('get_type_from_extension')) {
    function get_type_from_extension($mime, $ext)
    {
        $type = null;

        if (str_starts_with($mime, 'image/')) {
            $type = 'image';
        } elseif (str_starts_with($mime, 'video/')) {
            $type = 'video';
        } elseif ($mime === 'application/zip' || in_array($ext, ['zip'])) {
            $type = 'zip';
        } elseif (in_array($ext, ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'])) {
            $type = 'document';
        } else {
            $type = 'other'; // or 'unknown'
        }

        return $type;
    }
}

/* File Size from Bytes to MB converter */
if (!function_exists('format_file_size')) {
    /**
     * Format file size in bytes to human readable format (KB, MB, GB)
     *
     * @param int $bytes File size in bytes
     * @param int $precision Number of decimal places
     * @return string Formatted file size
     */
    function format_file_size($bytes, $precision = 2)
    {
        $bytes = (int) $bytes;

        if ($bytes >= 1073741824) {
            return round($bytes / 1073741824, $precision) . ' GB';
        } elseif ($bytes >= 1048576) {
            return round($bytes / 1048576, $precision) . ' MB';
        } elseif ($bytes >= 1024) {
            return round($bytes / 1024, $precision) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
}

/* Learner Type */
if (!function_exists('learnerTypeGet')) {
    function learnerTypeGet($type)
    {
        $data = [
            0 => 'External Contractor',
            1 => 'Salaried Employee',
            2 => 'Hourly Employee',
            3 => 'Internal Contractor',
        ];
        if (array_key_exists($type, $data)) {
            return $data[$type];
        } else {
            return 'Not Found';
        }
    }
}

// Notice
if (!function_exists('notice')) {
    function notice()
    {
        return  NoticeSetting::where('id', 1)->first();
    }
}

function training_box_class($training)
{
    $classes = [];

    if ($training->required_to_attend == 1) {
        $classes[] = 'required_training';
    }

    if ($training->status == 5) {
        $classes[] = 'common-multi-color-bg black-cont-ft box-border-green';
    } elseif ($training->status == 4) {
        $classes[] = 'common-multi-color-bg black-cont-ft box-border-red';
    } elseif ($training->status == 1 && $training->is_draft == 0) {
        if ($training->is_due) {
            $classes[] = 'common-multi-color-bg black-cont-ft box-border-skyblue';
        } else {
            $classes[] = 'common-multi-color-bg black-cont-ft box-border-orange';
        }
    } elseif ($training->is_draft == 1) {
        $classes[] = 'common-multi-color-bg black-cont-ft box-border-black';
    }

    return implode(' ', $classes);
}

if (!function_exists('training_location_icon_class')) {
    function training_location_icon_class($trainingOrType): string
    {
        $type = is_object($trainingOrType)
            ? (int) ($trainingOrType->training_type ?? 0)
            : (int) $trainingOrType;

        return $type === 2 ? 'ti ti-map-pin' : 'ti ti-device-imac';
    }
}

function fixImageRotation($path)
{
    // EXIF works only for JPEG images
    if (!file_exists($path) || !function_exists('exif_read_data')) {
        return;
    }

    $exif = @exif_read_data($path);
    if (!$exif || empty($exif['Orientation'])) {
        return;
    }

    $image = imagecreatefromjpeg($path);

    switch ($exif['Orientation']) {
        case 3:
            $image = imagerotate($image, 180, 0);
            break;
        case 6:
            $image = imagerotate($image, -90, 0); // most mobile photos
            break;
        case 8:
            $image = imagerotate($image, 90, 0);
            break;
        default:
            return;
    }

    imagejpeg($image, $path, 90);
}

if (!function_exists('redirect_unauthorized_schedule')) {
    /**
     * Redirect users who cannot view a private schedule (direct URL access).
     * Learners go to learner dashboard; staff go to home dashboard.
     */
    function redirect_unauthorized_schedule()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        $isOnlyLearner = $user->roles()->count() === 1 && $user->hasRole('learner');

        if ($isOnlyLearner) {
            return redirect()->route('learner.dashboard');
        }

        return redirect()->route('home');
    }
}

if (!function_exists('category_type_name')) {
    function category_type_name($type)
    {
        return match ((int) $type) {
            1 => 'Professional Development',
            2 => 'Janitorial',
            default => 'Security',
        };
    }
}

if (!function_exists('category_type_label')) {
    function category_type_label($type)
    {
        return match ((int) $type) {
            1 => 'CPD',
            2 => 'Janitorial',
            default => 'Security',
        };
    }
}

if (!function_exists('category_type_default_icon')) {
    function category_type_default_icon($type)
    {
        return match ((int) $type) {
            1 => 'ti-certificate',
            2 => 'ti-spray',
            default => 'ti-shield-lock',
        };
    }
}

if (!function_exists('category_type_icon')) {
    function category_type_icon($type)
    {
        try {
            if (\Illuminate\Support\Facades\Schema::hasColumn('categories_master', 'icon')) {
                $icon = \App\Models\Category::where('type', (int) $type)
                    ->whereNotNull('icon')
                    ->where('icon', '!=', '')
                    ->value('icon');

                if ($icon) {
                    return $icon;
                }
            }
        } catch (\Throwable $e) {
            // Use the default type icon when category master is unavailable.
        }

        return category_type_default_icon($type);
    }
}

if (!function_exists('category_type_suffix')) {
    function category_type_suffix($type)
    {
        return ' (' . category_type_label($type) . ')';
    }
}

if (!function_exists('apply_learner_category_access')) {
    function apply_learner_category_access($query, $learnerId)
    {
        return $query
            ->leftJoin('group_users as lgm', function ($join) {
                $join->on('cc.ref_id', '=', 'lgm.group_id')
                    ->where('cc.ref_type', '=', 2);
            })
            ->leftJoin('group_managers as lgmgr', function ($join) {
                $join->on('cc.ref_id', '=', 'lgmgr.group_id')
                    ->where('cc.ref_type', '=', 2);
            })
            ->where(function ($inner) use ($learnerId) {
                $inner->where(function ($q) use ($learnerId) {
                    $q->where('cc.ref_type', 3)
                        ->where('cc.ref_id', $learnerId);
                })->orWhere('lgm.user_id', $learnerId)
                    ->orWhere('lgmgr.user_id', $learnerId);
            });
    }
}

if (!function_exists('learner_has_category_type')) {
    function learner_has_category_type($learnerId, $type)
    {
        $query = \App\Models\Category::from('categories_master as cm')
            ->join('category_connection as cc', 'cm.id', '=', 'cc.category_id')
            ->where('cm.type', (int) $type);

        return apply_learner_category_access($query, $learnerId)->exists();
    }
}
