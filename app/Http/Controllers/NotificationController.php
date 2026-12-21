<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserNotification;
use Yajra\DataTables\DataTables;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $data['page_title'] = "Notifications";
        $data['learner'] = auth()->user();
        if ($request->ajax()) {
            $notifications = UserNotification::where('created_for', auth()->user()->id)->orderBy('status', 'asc');

            return DataTables::of($notifications)
                ->addColumn('name', function ($notification) {

                    if (strpos($notification->route, ':') !== false) {
                        [$routeName, $routeId] = explode(':', $notification->route);
                        $link = route($routeName, [$routeId]);
                    } else {
                        $link = route($notification->route);
                    }

                    return '<div class="brand-div">
                                    <div class="brand-icon">
                                        <img src="' . getProfileImage($notification->created_by_user->profile_path ?? '', $notification->created_by_user->name  ?? '-') . '"/>
                                    </div>
                                    <div class="brand-info table-hed-title">
                                        <h6><a href="' . $link . '" class="text-link-unline">' . $notification->created_by_user->name  ?? '-' . '</a>
                                        </h6>
                                    </div>
                                </div>';
                })

                ->addColumn('email', fn($n) => $n->created_by_user->email ?? '-')

                ->addColumn('message', fn($n) => $n->message)

                ->addColumn('redirect', function ($notification) {

                    if (strpos($notification->route, ':') !== false) {
                        [$routeName, $routeId] = explode(':', $notification->route);
                        $link = route($routeName, [$routeId]);
                    } else {
                        $link = route($notification->route);
                    }

                    return '<a href="' . $link . '" class="text-link-unline">Click Here</a>';
                })

                ->addColumn('created_at', fn($n) => $n->created_at->format('d-m-Y'))

                ->addColumn('action', function ($notification) {
                    $delete_btn = '<form action="' . route('notification.delete', $notification->id) . '" method="POST" style="display:inline;" class="delete-form">
                                        '. csrf_field() . '
                                        <button type="submit" class="deletenotification btn btn-outline-danger btn-sm deleteUser table-sm-btn redbg">
                                            Delete
                                        </button>
                                    </form>';
                    $read_btn = ($notification->status == 0) ? '<button class="btn btn-outline-warning btn-sm table-sm-btn orangebg markasreadspecific1" data-id="' . $notification->id . '">Mark as Read</button>' : '';
                    return $delete_btn . $read_btn;
                })

                ->setRowClass(fn($n) => $n->status == 1 ? 'read' : 'unread')

                ->rawColumns(['name', 'message', 'redirect', 'action'])
                ->make(true);
        }
        return view('notification.index', $data);
    }

    public function notificationdelete($id)
    {
        $notification = UserNotification::find($id);
        $notification->delete();
        return redirect()->back()->with('success', 'Notification deleted successfully');
    }

    public function notificationdeleteall()
    {
        $notification = UserNotification::where('created_for', auth()->user()->id)->delete();
        return redirect()->back()->with('success', 'Notifications deleted successfully');
    }
}
