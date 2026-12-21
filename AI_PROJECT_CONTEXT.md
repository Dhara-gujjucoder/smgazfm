# Project Name
**AsarcoSmartlearn** — Enterprise Learning Management System (LMS) for ASARCO mining operations.

---

# Project Purpose
A full-featured LMS for employee training, regulatory compliance (MSHA), certification management, and training scheduling. Used by ASARCO mining staff across multiple roles. Supports course delivery (including SCORM), learning paths, document management, quiz assessments, training scheduling, and automated certificate generation.

---

# Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend Framework | Laravel 12 (PHP 8.2+) |
| ORM | Eloquent |
| Database | SQLite (default) / MySQL |
| Auth & RBAC | Laravel Auth + Spatie Permission v6 |
| Frontend Build | Vite 6 with Laravel Vite Plugin |
| UI Framework | Bootstrap 5 + Tailwind CSS 4 |
| Templating | Laravel Blade |
| HTTP Client | Axios |
| Email | SendGrid API + SMTP fallback (`SendGridService`) |
| PDF Generation | barryvdh/laravel-dompdf |
| Excel Import/Export | maatwebsite/excel |
| DataTables | yajra/laravel-datatables-oracle |
| QR Codes | simplesoftwareio/simple-qrcode |
| Queue | Database-driven (Laravel Queue) |
| Queue Monitoring | romanzipp/laravel-queue-monitor |
| User Impersonation | lab404/laravel-impersonate |
| SCORM | External Reach360 integration |
| Testing | PHPUnit |

---

# High-Level Architecture

```
Browser (Blade/Bootstrap/Tailwind)
    ↓ HTTP
routes/web.php  →  Role Middleware Groups  →  Controller
                                                  ↓
                                    Service / Eloquent Model
                                                  ↓
                                    Queue Job (async tasks)
                                                  ↓
                                    Database / Storage / Email
```

- **Monolithic MVC** Laravel app with server-rendered Blade views.
- **Role-based middleware** gates all routes by user role.
- **Queue jobs** handle heavy operations: certificate generation, bulk emails, MSHA PDFs, imports.
- **Scheduled Artisan commands** run due-date reminders and status syncs.

---

# Folder Structure Overview

```
app/
├── Console/Commands/   # 9 Artisan commands (reminders, cert updates, SCORM sync)
├── Exports/            # Excel export classes (Maatwebsite)
├── Helpers/            # helper.php — global utility functions
├── Http/
│   ├── Controllers/    # 53 controllers
│   └── Middleware/     # Auth, role checks, OTP verification
├── Imports/            # Excel import classes
├── Jobs/               # 17 queued jobs
├── Mail/               # Mailable classes
├── Models/             # 64 Eloquent models
├── Notifications/      # Laravel notification classes
├── Providers/          # AppServiceProvider, AuthServiceProvider
├── Services/           # 7 business logic services
└── Traits/             # Reusable traits

config/                 # 15 config files (app, auth, mail, queue, permission, custom)
database/
├── migrations/         # Full schema history (through Nov 2025)
├── factories/
└── seeders/

public/
├── index.php           # Laravel entry point
├── uploads/            # User-uploaded files
├── MSHA_forms_pdf/     # Generated MSHA PDFs
├── reports/            # Generated reports
└── storage → storage/app/public

resources/
├── js/app.js           # JS entry (Axios + Bootstrap)
├── sass/app.scss       # Main stylesheet
└── views/              # Blade templates (admin/, auth/, course/, learner/, training/, etc.)

routes/
├── web.php             # All web routes (42KB — role-gated resource routes)
├── logical.php         # Utility routes (mentions, QR, email, queue trigger)
└── console.php         # Console-only routes
```

---

# Important Files

| File | Purpose |
|------|---------|
| `routes/web.php` | All web routes — role middleware groups, resource routes, RESTful endpoints |
| `routes/logical.php` | Utility: mention search, short URL redirect (`/go/{hash}`), QR download, email send, queue start |
| `app/Helpers/helper.php` | Global helper functions used across controllers/views |
| `config/custom.php` | Custom application configuration keys |
| `config/permission.php` | Spatie Permission configuration |
| `app/Services/SendGridService.php` | Email sending via SendGrid API with SMTP fallback |
| `app/Services/Reach360Service.php` | SCORM/Reach360 API integration |
| `vite.config.js` | Build config — entry: `resources/sass/app.scss`, `resources/js/app.js` |
| `app/Console/Kernel.php` | Scheduled command registration |

---

# Key Modules

| Module | Controllers | Description |
|--------|------------|-------------|
| **Courses** | `CourseController` | Course CRUD, SCORM import, Articulate import |
| **Enrollment** | `EnrollController` | Enroll/unenroll users in courses and learning paths |
| **Learning Paths** | `LearningPathController` | Ordered course sequences with due dates |
| **Groups** | `GroupController` | User group management and bulk enrollment |
| **Certificates** | `AllCertificateController`, `LearnerCertificateController` | Certificate generation (PDF), download, listing |
| **Quizzes** | `QuizController` | Quiz creation, attempt tracking, scoring |
| **Documents** | `DocumentController`, `DocumentCommentController` | Document library, acknowledgement, comments |
| **Training Scheduler** | `TrainingSchedulerController`, `ScheduleTemplateController` | Training sessions, room booking, invitations |
| **Resource Library** | `ResourceDocumentsController`, `ResourceCategoriesController` | Resource docs with learner access tracking |
| **MSHA Forms** | `MSHAFormsController` | Regulatory MSHA form filling and PDF generation |
| **Notifications** | `NotificationController` | Notification rules, templates, delivery |
| **Users/Roles** | `UserController`, `RoleController` | User management, Spatie role assignment |
| **Reports** | `TrainingReportController`, `GraphsController` | Training reports, dashboard graphs |
| **Categories** | `CategoriesController`, `CpdCategoryController` | Content categorization |
| **OTP** | `OtpController` | Admin login OTP verification (email-based) |
| **Impersonation** | `ImpersonateController` | Admin impersonating learner accounts |

---

# Data Flow Overview

### Course Enrollment Flow
1. Admin/manager enrolls user via `EnrollController`
2. `CourseEnrollment` record created with optional due date
3. Learner accesses course (SCORM via Reach360 or internal content)
4. SCORM session tracked via `SyncScormSessionStatus` command
5. On completion → `CourseComplete` created → `GenerateCertificateJob` dispatched
6. Certificate PDF generated (DomPDF) and stored → `LearnerCertificate` record saved

### Email Notification Flow
1. Event triggers a Job (e.g. `SendTrainingInvitationEmail`)
2. Job dispatched to database queue
3. `SendGridService` sends via SendGrid API; falls back to SMTP on failure
4. `NotificationMaster` tracks notification rules and templates

### Training Scheduling Flow
1. Admin creates training schedule via `TrainingSchedulerController`
2. Learners assigned/invited → `SendTrainingAssignedMailJob` dispatched
3. Learner accepts/rejects → `SendTrainingAcceptRejectMailJob`
4. Training status updated by `TrainingStatusUpdateJob`

---

# Routing / API Structure

All routes are web (no separate API prefix). Authentication required for all non-public routes.

**Middleware Groups in `routes/web.php`:**

| Middleware | Roles Allowed |
|-----------|--------------|
| `superadmin` | superadmin only |
| (admin group) | admin, super_admin, manager, scheduling_admin, scheduling_manager, scheduling_clerk |
| (learner+admin) | learner, super_admin, admin, manager |
| `learner` (prefix: `/learner`) | learner |

**Key Route Patterns:**
- `Route::resource('/courses', CourseController::class)` — standard CRUD
- `Route::resource('/learners', UserController::class)`
- `Route::resource('/learning-paths', LearningPathController::class)`
- `Route::resource('/groups', GroupController::class)`
- `Route::resource('/documents', DocumentController::class)`
- `Route::resource('/training-schedules', TrainingSchedulerController::class)`
- `POST /certificates/generate/{enrollment}` — trigger certificate generation
- `GET /go/{hash}` — short URL redirect (logical.php)
- `/queue-start` — triggers `artisan queue:work` (logical.php)
- `/admin/otp` — OTP verification for admin login

---

# Core Business Logic Areas

1. **Enrollment & Completion Tracking** — `CourseEnrollment`, `CourseComplete`, `LearningPathEnrollment`, `CompletedSubject` models
2. **Certificate Generation** — `GenerateCertificateJob` → DomPDF → stored in `public/` → `LearnerCertificate`
3. **SCORM Sync** — `SyncScormSessionStatus` Artisan command syncs with Reach360 API
4. **Due Date Reminders** — 4 Artisan commands: approaching/after reminders for courses and learning paths
5. **Training Scheduling** — Full booking system with rooms (`TrainingLocation`), templates, contractor support
6. **MSHA Compliance** — MSHA form filling, PDF generation (`GenerateMshaPdfJob`), storage in `public/MSHA_forms_pdf/`
7. **Document Acknowledgements** — Learners must acknowledge documents; email sent on creation/read
8. **Group-Based Enrollment** — Bulk enrollment via groups (`GroupEnrollment` → course/path enrollment)
9. **Role-Based Access** — Spatie Permission manages all authorization; 7 distinct roles with different capabilities

---

# Database Models (Key Models)

| Model | Table | Key Relationships |
|-------|-------|------------------|
| `User` | users | hasMany Enrollments, belongsToMany Groups, hasRoles (Spatie) |
| `Course` | courses | belongsToMany Users (enrollments), hasOne CourseComplete, hasMany QuizAttempts |
| `CourseEnrollment` | course_enrollments | belongsTo User, Course; tracks due_date, completion |
| `CourseComplete` | course_completes | belongsTo User, Course; triggers certificate |
| `LearningPath` | learning_paths | hasMany LearningPathCourses, hasMany Enrollments |
| `LearningPathCourse` | learning_path_courses | belongsTo LearningPath, Course; ordered sequence |
| `LearningPathEnrollment` | learning_path_enrollments | belongsTo User, LearningPath |
| `Group` | groups | belongsToMany Users, belongsToMany Courses/LearningPaths |
| `GroupEnrollment` | group_enrollments | belongsTo Group, User |
| `LearnerCertificate` | learner_certificates | belongsTo User, Course; stores PDF path |
| `Document` | documents | hasMany DocumentComments, tracked acknowledgements |
| `DocumentComment` | document_comments | belongsTo Document, User; threaded comments |
| `TrainingSchedule` | training_schedules | belongsTo TrainingLocation; hasMany assigned learners |
| `TrainingLocation` | training_locations | hasMany Rooms, hasMany Schedules |
| `NotificationMaster` | notification_masters | Notification template/rule definitions |
| `Media` | media | Polymorphic file attachments (course covers, etc.) |
| `Category` | categories | Hierarchical content categories |
| `QuizAttempt` | quiz_attempts | belongsTo User, Course; stores answers, score |
| `MSHAForms` | msha_forms | MSHA regulatory form data per user |
| `ResourceDocument` | resource_documents | belongsTo ResourceCategory; tracks learner access |
| `CompletedSubject` | completed_subjects | Tracks individual subject completion within courses |

All models use Eloquent; most use `SoftDeletes`.

---

# Notes for Future AI Conversations

1. **No separate API** — all routes are web routes returning Blade views or JSON (for DataTables/AJAX).
2. **Roles are strings** managed by Spatie: `superadmin`, `admin`, `super_admin`, `manager`, `scheduling_admin`, `scheduling_manager`, `scheduling_clerk`, `learner`.
3. **Queue must be running** — many features (emails, certs, PDFs) depend on `php artisan queue:work`. The `/queue-start` route can trigger it.
4. **OTP for admin login** — admin accounts go through an additional OTP email verification step before accessing admin routes.
5. **SCORM via Reach360** — SCORM course content is hosted on Reach360; `Reach360Service` handles API calls; `SyncScormSessionStatus` syncs completion data back.
6. **Soft deletes everywhere** — always query with `withTrashed()` when looking for deleted records; standard queries exclude soft-deleted rows.
7. **helper.php** — loaded via composer autoload; contains many global functions used in controllers and views.
8. **DataTables are server-side** — Yajra DataTables handle pagination/filtering server-side via AJAX; controllers return JSON for these.
9. **SendGrid primary email** — `SendGridService` wraps SendGrid; configure `SENDGRID_API_KEY` in `.env`.
10. **Migrations are append-only** — new features add new migration files; check `database/migrations/` for the full schema history.
11. **Timezone: Asia/Kolkata** — set in `config/app.php`; all timestamps stored/displayed in IST.
12. **Certificate PDF path** — generated certificates saved in `public/` directory; `LearnerCertificate` model stores the relative path.
13. **Resource views** — admin views in `resources/views/admin/`, learner views in `resources/views/learner/`, shared views elsewhere.
14. **Feature flags/custom config** — check `config/custom.php` for app-specific toggles before assuming features are always on.
