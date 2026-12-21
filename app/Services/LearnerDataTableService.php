<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class LearnerDataTableService
{
    public function get(Request $request, $excludeNotEnrolled = false, $from_report = false)
    {
        $authUser = auth()->user();
        $managerGroupIds = $authUser->hasRole('manager')
            ? $authUser->group_managers->pluck('id')
            : collect();

        $query = User::query()->when($authUser->hasRole('manager'), function ($q) use ($managerGroupIds) {
            $q->where(function ($sub) use ($managerGroupIds) {
                $sub->whereHas('groups', function ($g) use ($managerGroupIds) {
                    $g->whereIn('groups.id', $managerGroupIds);
                })->orWhere('learner_type', 0);
            });
        });
        // ->role('learner');

        if ($from_report) {
            $query->where(function ($query) {
                $query
                    // Users who HAVE learner role → learner_type must be 1
                    ->whereHas('roles', function ($q) {
                        $q->where('name', 'learner');
                    }, '=', 1)
                    ->whereIn('learner_type', [0, 1, 3])

                    // OR users who do NOT have learner role → no learner_type condition
                    ->orWhereDoesntHave('roles', function ($q) {
                        $q->where('name', 'learner');
                    });
            });
        } else {
            $query->role('learner');
        }
        if ($request->group_ids) {
            $query->whereHas('groups', function ($q) use ($request) {
                $q->where('groups.id', $request->group_ids);
            });
        }

        if ($request->category_ids) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('categories_master.id', $request->category_ids);
            });
        }

        if ($request->filter_learner_type != null && $request->filter_learner_type != 'all') {
            $query->where('learner_type', $request->filter_learner_type);
        }

        if ($request->filter_company != null && $request->filter_company != 'all') {
            $query->where('company_id', $request->filter_company);
        }

        if ($request->filter_site != null && $request->filter_site != 'all') {
            $query->where('primary_location_id', $request->filter_site);
        }

        if ($request->filter_room != null && $request->filter_room != 'all') {
            $query->where('dept_id', $request->filter_room);
        }

        if ($request->filter_import != null && $request->filter_import != 'all') {
            $query->where('exist_user', 0);
        }
        if ($request->filter_status != null && $request->filter_status != 'all') {
            $query->where('status', $request->filter_status);
        }
        if ($request->filter_scheduling_role != null && $request->filter_scheduling_role != 'all') {
            $query->role($request->filter_scheduling_role);
        }

        if ($excludeNotEnrolled) {
            $query->where(function ($q) {
                $q->whereHas('courses')->orWhereHas('learning_paths');
            });
        }

        $filteredCount = (clone $query)->count();
        $isSearching = $this->datatableIsSearching($request);

        $query->with([
            'groups:id,name',
            'categories:id,title,type',
            'company:id,name',
            'parent_location:id,title,is_primary',
            'department:id,title',
            'task_training_certificates:id,user_id,status',
            'roles',
            'scheduleInstructors:id,instructor_id',
            'learner_deactive_history',
        ]);

        if (! $isSearching) {
            $query->withCount(['courses', 'learning_paths']);
        }

        $dataTable = DataTables::eloquent($query)
            ->addIndexColumn()
            ->setRowClass(function ($row) {
                return $row->certificate_status_color ?? '';
            })
            ->editColumn('name', function ($row) {
                return "<div class='brand-div'>
                            <div class='brand-icon'><img src=" . getProfileImage($row->profile_path, $row->name) . " alt=''></div>
                            <div class='brand-info table-hed-title'>
                                <h6><a href=" . route('learners.show', $row->id) . " class='text-link-unline d-inline'>" . htmlspecialchars($row->name, ENT_QUOTES, 'UTF-8') . "</a></h6>
                                " . ($row->payroll_id != null ? "<small style='margin-top:0px; margin-left: 14px;'><i class='ti ti-id'></i> " . htmlspecialchars($row->payroll_id, ENT_QUOTES, 'UTF-8') . "</small>" : '') . "
                            </div>
                        </div>";
            })
            ->addColumn('action', function ($row) {
                $view_report = '&nbsp;<a href="' . route('learners.show', $row->id) . '"
                    class="btn btn-outline-warning btn-sm table-sm-btn blackbg "
                    data-id="' . $row->id . '" data-name="' . $row->name . '"
                    data-status="' . $row->status . '">View Report</a>';

                $verify_button = '&nbsp;<a href="javascript:void(0)" data-id="' . $row->id . '"
                    class="btn btn-outline-warning btn-sm table-sm-btn verify-btn"> Verify Email</a>';

                $edit_btn = '&nbsp;<a href="javascript:void(0)" data-id="' . $row->id . '"
                    class="btn btn-outline-warning btn-sm edit-btn table-sm-btn orangebg"> Edit</a>';

                $delete_btn = '&nbsp;<form action="' . route('learners.destroy', $row->id) . '" method="post" class="delete-form" data-id="' . $row->id . '">'
                    . csrf_field() . method_field('DELETE') . '
                    <button type="button" class="btn btn-outline-danger btn-sm deleteUser table-sm-btn redbg" data-id="' . $row->id . '" data-courses_count="' . $this->enrollmentCourseCount($row) . '"> Delete </button>
                </form>';

                $send_credential = '&nbsp;<a href="javascript:void(0)" data-id="' . $row->id . '"
                    class="btn btn-outline-warning btn-sm send-credential-btn table-sm-btn bluebg" id="send-cred"> Send Credential</a>';

                $move_to_admin = '&nbsp;<a href="javascript:void(0)" data-id="' . $row->id . '"
                    data-name="' . htmlspecialchars($row->name, ENT_QUOTES, 'UTF-8') . '"
                    class="btn btn-outline-warning btn-sm table-sm-btn move-to-admin-btn">Move to Admin</a>';

                $login_as_learner = '&nbsp;<a href="' . route('login.as.learner', $row->id) . '"
                    class="btn btn-outline-warning btn-sm table-sm-btn skybg"
                    data-bs-toggle="tooltip"
                    data-bs-placement="top"
                    title="Act on behalf of this user">
                    <i class="ti ti-user-share"></i></a>';


                $action_btn = '<div class="action_btn">';
                (Auth::user()->can('view report') && $row->id != 1) ? $action_btn .= $view_report : '';

                if (Auth::id() == 1) {
                    (Auth::user()->can('edit learner')) ? $action_btn .= $edit_btn : '';
                } else {
                    if ($row->id != 1) {
                        (Auth::user()->can('edit learner')) ? $action_btn .= $edit_btn : '';
                    }
                }

                (Auth::user()->can('edit learner') && $row->email_verified_at == null) ? $action_btn .= $verify_button : '';
                (Auth::user()->can('delete learner') && $row->id != 1) ? $action_btn .= $delete_btn : '';

                (Auth::user()->can('send credential') && $row->id != 1) ? $action_btn .= $send_credential : '';

                (Auth::user()->hasRole('super_admin') && $row->status == 1) ? $action_btn .= $login_as_learner : '';
                (Auth::user()->hasRole('super_admin') && $row->id != 1) ? $action_btn .= $move_to_admin : '';
                return $action_btn . '</div>';
            })
            ->addColumn('certificate_status', function ($row) {
                $label = $row->certificate_status_badge ?? '';
                $count = $row->task_training_certificates->count();
                if ($count == 0) {
                    return '';
                }
                return '<a href="javascript:void(0)" class="certificate-popup" data-id="' . $row->id . '" data-name="' . $row->name . '" data-count="' . $count . '"><span class="typebtn badge-type table-sm-btn">' . $label . '</span></a>';
            })
            ->addColumn('groups', function ($row) {
                $groups = $row->groups?->pluck('name') ?? collect();
                if ($groups->count() > 2) {
                    $firstTwo = $groups->take(1)->implode(', ');
                    $allGroups = e($groups->implode(', ')); // escape for safety

                    return $firstTwo .
                        ' <button type="button"
                            class="btn btn-sm btn-outline-primary data-table-popup-button view-all-groups"
                            data-groups="' . $allGroups . '">
                        <i class="ti ti-info-circle"></i>
                        </button>';
                } else {
                    return $groups->implode(', ');
                }
            })
            ->addColumn('groups_export', function ($row) {
                return $row->groups?->pluck('name')->implode(', ') ?? '';
            })
            ->addColumn('categories', function ($row) {
                $categories = $row->categories?->map(fn($c) => $c->title . category_type_suffix($c->type)) ?? collect();
                if ($categories->count() > 2) {
                    $firstTwo = $categories->take(1)->implode(', ');
                    $allCategories = e($categories->implode(', ')); // escape for safety
                    return $firstTwo .
                        ' <button type="button"
                            class="btn btn-sm btn-outline-primary data-table-popup-button view-all-categories"
                            data-categories="' . $allCategories . '">
                           <i class="ti ti-info-circle"></i>
                        </button>';
                } else {
                    return $categories->implode(', ');
                }
            })
            ->addColumn('categories_export', function ($row) {
                return $row->categories?->pluck('title')->implode(', ') ?? '';
            })
            ->addColumn('courses_count', function ($row) {
                $this->ensureEnrollmentCounts($row);

                return $row->courses_count + $row->learning_paths_count;
            })
            ->editColumn('company', function ($row) {
                return $row->company->name ?? '';
            })
            ->editColumn('learner_type', function ($row) {
                return $row->learner_type_text;
            })
            ->editColumn('updated_at', function ($row) {
                return $row->updated_at->format('d M Y, h:i A');
            })
            ->editColumn('status', function ($row) {
                return $row->statusBadge();
            })
            ->filterColumn('groups', function ($query, $keyword) {
                $query->whereHas('groups', function ($q) use ($keyword) {
                    $q->where('name', 'LIKE', "%$keyword%");
                });
            })
            ->filterColumn('courses', function ($query, $keyword) {
                $query->whereHas('courses', function ($q) use ($keyword) {
                    $q->where('name', 'LIKE', "%$keyword%");
                });
            })
            // ->filterColumn('payroll_id', function ($query, $keyword) {
            //     $query->where('payroll_id', 'LIKE', "%$keyword%");
            // })
            ->orderColumn('courses_count', function ($query, $direction) {
                $query->orderByRaw('(courses_count + learning_paths_count) ' . $direction);
            })
            ->addcolumn('site', function ($row) {
                return $row->parent_location->title ?? '-';
            })
            // ->addcolumn('room', function ($row) {
            //     return $row->child_location->title ?? '-';
            // })
            ->addcolumn('department', function ($row) {
                return $row->department->title ?? '-';
            })
            ->addcolumn('job_title', function ($row) {
                return !empty($row->job_title) ? $row->job_title : '-';
            })
            ->addcolumn('imported', function ($row) {
                if ($row->exist_user == 0) {
                    return 'Imported';
                } else {
                    return '-';
                }
            })
            /*->filterColumn('job_title', function ($query, $keyword) {
                $query->where('job_title', 'like', "%{$keyword}%");
            })*/
            ->filterColumn('job_title', function ($query, $keyword) {
                $keywords = explode(' ', $keyword);
                foreach ($keywords as $word) {
                    $query->where('job_title', 'like', "%{$word}%");
                }
            })
            ->filterColumn('name', function ($query, $keyword) {
                $query->where('name', 'LIKE', "%$keyword%")
                    ->orWhere('payroll_id', 'LIKE', "%$keyword%");
            })
            ->with('filteredCount', $filteredCount)

            // ->setRowClass(fn($n->checkbox ? 'learner-selected-checkbox' : ''))
            ->rawColumns(['name', 'action', 'status', 'categories', 'groups', 'certificate_status'])
            ->setTotalRecords($filteredCount);

        if (! $isSearching) {
            $dataTable->setFilteredRecords($filteredCount);
        }

        return $dataTable->make(true);
    }

    protected function datatableIsSearching(Request $request): bool
    {
        if (filled($request->input('search.value'))) {
            return true;
        }

        foreach ((array) $request->input('columns', []) as $column) {
            if (filled(data_get($column, 'search.value'))) {
                return true;
            }
        }

        return false;
    }

    protected function enrollmentCourseCount(User $row): int
    {
        $this->ensureEnrollmentCounts($row);

        return (int) $row->courses_count;
    }

    protected function ensureEnrollmentCounts(User $row): void
    {
        if (! array_key_exists('courses_count', $row->getAttributes())) {
            $row->loadCount(['courses', 'learning_paths']);
        }
    }
}
