# Citizens

Citizens adalah aplikasi command center untuk manajemen proyek dan infrastruktur Minecraft: SMP, city build, mega base, redstone automation, railway system, sampai villager trading hall.

Aplikasi ini dibuat dengan arsitektur backend Laravel (MVC + Service Layer) dan frontend Inertia React **berbasis JSX (JavaScript)**.

## Stack Teknologi

- Backend: Laravel 12 (kompatibel konsep Laravel 11)
- Frontend: Inertia.js + React (JSX)
- Auth: Laravel Breeze
- Admin Panel: Filament
- RBAC: spatie/laravel-permission
- Styling: TailwindCSS + komponen gaya shadcn/ui
- API Auth: Laravel Sanctum
- Realtime backend event: Broadcasting (Pusher/Reverb ready)
- Testing: PHPUnit Feature + Unit Test

## Role & Akses

- Admin
  - Akses lewat Filament (`/admin`)
  - Kelola user, role, permission, project, task, infrastructure, resource, activity log, monitoring global
- Project Manager
  - Login via Breeze
  - Kelola project sendiri, assign worker, create/monitor task, kanban & timeline, export report
  - Team Command: pantau performa worker lintas proyek
  - Resource Command: monitor allocation vs usage resource
  - Reports Center: daftar report proyek + quick export PDF/HTML
  - Notification Center: inbox notifikasi manager + mark all read
- Worker
  - Login via Breeze
  - Lihat task assigned, update progress, komentar task, catat penggunaan resource, lihat notifikasi
  - Progress Hub: analisis performa pribadi + chart tren
  - Resource Logs: riwayat usage resource pribadi
  - Notification Center: inbox notifikasi worker + mark all read

## Fitur Inti

- Project management
  - Koordinat Minecraft (X, Y, Z)
  - Server name, estimated completion, status, risk indicator, difficulty, infrastructure tier
  - Progress agregat otomatis dari task
- Task management
  - Priority, deadline, status, progress percentage
  - Komentar task + upload bukti foto
  - Upload file laporan kerja (pdf/doc/docx/txt) per task
  - Monitoring resource usage per task
- Visual analytics dashboard (Chart.js)
  - Manager: Task status distribution + upcoming deadline progress
  - Worker: Completion ratio + progress trend
  - Admin (Filament): Global stats + project status chart
- Extended command pages
  - Manager: Team analytics, resource burn-rate, reports center, notification center
  - Worker: Progress hub, personal resource log analytics, notification center
- Resource management
  - Resource default: Diamond, Iron, Redstone, Netherite, Emerald, Wood, dll (plus custom)
  - Alokasi per proyek (`allocated`, `used`, `remaining`)
  - Sinkron otomatis stok global vs reservasi
- Gamifikasi worker
  - XP, skill level
  - Achievement badges (rookie_builder, architect_prime, diamond_engineer)
- API endpoint untuk integrasi mobile/Discord bot
- Soft delete, pagination, filtering, sorting, audit/activity log

## Struktur Database Utama

- `users`
- `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions`
- `projects`
- `project_user`
- `infrastructures`
- `resources`
- `project_resources`
- `tasks`
- `task_comments`
- `task_resource_usages`
- `notifications`
- `activity_logs`
- `achievements`
- `achievement_user`

## Arsitektur Backend

- Form Request Validation
  - `app/Http/Requests/*`
- Policy-based Authorization
  - `app/Policies/*`
- Service Layer
  - `app/Services/ProjectService.php`
  - `app/Services/TaskService.php`
  - `app/Services/ResourceTrackingService.php`
  - `app/Services/GamificationService.php`
  - `app/Services/ActivityLogService.php`
- API Resource
  - `app/Http/Resources/ProjectResource.php`
  - `app/Http/Resources/TaskResource.php`

## Arsitektur Frontend (JSX)

Entry point frontend:

- `resources/js/app.jsx`

Struktur folder standar industri:

- `resources/js/pages/*` untuk page-level route Inertia
- `resources/js/components/*` untuk reusable components
- `resources/js/layouts/*` untuk auth/profile layout
- `resources/js/features/*` untuk logic modular per fitur (contoh: realtime)
- `resources/js/lib/*` untuk utility/helper umum

Komponen shared:

- `resources/js/components/layout/AppShell.jsx`
- `resources/js/components/ui/*`

## Instalasi

Quick start (Windows PowerShell):

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
php artisan serve
npm run dev
```

Quick start (Linux/macOS):

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
php artisan serve
npm run dev
```

Langkah manual detail:

1. Install dependency backend

```bash
composer install
```

2. Install dependency frontend

```bash
npm install
```

3. Setup environment

```bash
cp .env.example .env
php artisan key:generate
```

Tambahan wajib untuk upload file:

```bash
php artisan storage:link
```

4. Jalankan migrasi + seeder

```bash
php artisan migrate:fresh --seed
```

5. Jalankan aplikasi

```bash
php artisan serve
npm run dev
```

## Akun Dummy Seeder

Password semua akun: `password`

- Admin: `admin@citizens.local`
- Project Manager: `manager@citizens.local`
- Worker:
  - `worker1@citizens.local`
  - `worker2@citizens.local`
  - `worker3@citizens.local`

## Cara Test Akun (Admin, Project Manager, Worker)

1. Jalankan server app

```bash
php artisan serve
npm run dev
```

2. Test akun Admin
- Login: `admin@citizens.local` / `password`
- URL: `http://127.0.0.1:8000/admin`
- Checklist uji:
  - Dashboard Filament menampilkan stats + chart
  - CRUD user/role/permission/proyek/task/resource berjalan
  - Activity log dan monitoring global tampil normal

3. Test akun Project Manager
- Login: `manager@citizens.local` / `password`
- URL setelah login: `http://127.0.0.1:8000/manager/dashboard`
- Checklist uji:
  - Bisa create/edit project miliknya
  - Bisa assign worker dan create task
  - Bisa buka task detail, komentar, dan lihat progress realtime
  - Bisa export report project (`/manager/reports/projects/{id}/pdf`)

4. Test akun Worker
- Login: `worker1@citizens.local` / `password`
- URL setelah login: `http://127.0.0.1:8000/worker/dashboard`
- Checklist uji:
  - Melihat task assigned
  - Update progress task
  - Tambah komentar task
  - Catat penggunaan resource (hanya resource yang dialokasikan ke project)
  - Melihat notifikasi terbaru di dashboard

## Endpoint API (Sanctum)

Semua endpoint berikut butuh token `auth:sanctum`.

- `GET /api/me`
- `GET /api/projects`
- `GET /api/projects/{project}`
- `GET /api/tasks`
- `GET /api/tasks/{task}`
- `PUT /api/tasks/{task}/progress`

## Realtime (Opsional)

Backend event dan notification broadcast sudah tersedia.

Frontend sudah terintegrasi listener Echo/Pusher pada halaman:

- Manager Dashboard
- Manager Tasks (index + show)
- Worker Dashboard
- Worker Tasks (index + show)

Untuk Pusher, isi `.env`:

- `BROADCAST_CONNECTION=pusher`
- `PUSHER_APP_ID`
- `PUSHER_APP_KEY`
- `PUSHER_APP_SECRET`
- `PUSHER_APP_CLUSTER`
- `VITE_PUSHER_APP_KEY`
- `VITE_PUSHER_APP_CLUSTER`
- `VITE_PUSHER_HOST` (opsional)
- `VITE_PUSHER_PORT` (opsional)
- `VITE_PUSHER_SCHEME` (opsional)

Lalu jalankan ulang:

```bash
npm run build
php artisan optimize:clear
```

Uji realtime cepat:

1. Login manager di browser/tab A.
2. Login worker di browser/tab B.
3. Worker update progress task.
4. Dashboard/task manager dan worker akan auto-refresh data via listener channel `projects.{id}`.

## Upload Bukti Foto & Laporan Kerja

Alur worker:

1. Buka `Worker > Tasks > Detail Task`.
2. Pada form `Update Progress`, upload:
   - Foto bukti kerja (`jpg/jpeg/png/webp`)
   - File laporan (`pdf/doc/docx/txt`)
3. Submit progress.
4. Bukti terbaru akan tampil di halaman task manager/worker dan ikut masuk ke dokumen report project.

Alur komentar task:

1. Isi komentar.
2. Opsional upload:
   - `proof_image` untuk foto komentar
   - `attachments[]` untuk multi lampiran
3. Submit, lampiran akan muncul sebagai link di task detail.

## Siap Pakai (Production Checklist)

1. `php artisan migrate --force`
2. `php artisan db:seed --force` (opsional hanya untuk demo)
3. `php artisan storage:link`
4. Atur `.env` produksi:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `BROADCAST_CONNECTION=pusher` (jika realtime aktif)
   - konfigurasi DB/Redis/Mail yang valid
5. Build asset:
   - `npm ci`
   - `npm run build`
6. Optimasi Laravel:
   - `php artisan optimize`
   - `php artisan config:cache`
   - `php artisan route:cache`
   - `php artisan view:cache`
7. Jalankan worker queue:
   - `php artisan queue:work --tries=3`

## Testing

```bash
php artisan test
```

Test mencakup:

- redirect dashboard berdasarkan role
- flow manager create project + assign worker
- kalkulasi progress project dari task
- upload bukti foto + file laporan oleh worker
- suite auth Breeze bawaan

## Catatan

- Frontend Citizens sekarang sudah **murni JSX/JavaScript** (tanpa TSX).
- Export PDF report akan memakai DomPDF jika package tersedia; jika belum, sistem fallback ke export HTML report.
