# Aplikasi Les

Aplikasi manajemen les kampus berbasis Laravel 12 (starter kit Livewire). Struktur kodenya mengikuti proyek `app-perpustakaan`: Model, Controller, Form Request, View Blade, Seeder, dan Factory.

## Fitur (dikerjakan per tahap)

| Tahap | Peran | Fitur |
|---|---|---|
| 1 | Admin | Tambah, ubah, hapus **mahasiswa** dan **dosen** (akun login dibuat bersamaan). Buat **kelas les** (dosen pengampu + mahasiswa peserta). Buat **jadwal** pertemuan, **online** (wajib link meeting) atau **tatap muka** (wajib lokasi). |
| 2 | Dosen | **Membuka dan menutup presensi** pada jadwal kelas yang diampu, melihat rekap kehadiran, dan mengubah status mahasiswa (hadir / izin / sakit / alpa). Saat presensi ditutup, mahasiswa yang belum absen otomatis dicatat alpa. |
| 3 | Mahasiswa | Melihat jadwal kelas yang diikuti (beserta link meeting atau lokasi) dan **absen hadir** selama presensi dibuka. |

Alur lengkap: admin membuat jadwal, dosen membuka presensi, mahasiswa absen, dosen menutup presensi.

## Cara menjalankan secara lokal

Butuh PHP 8.2 atau lebih baru, Composer, dan Node.js.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Atur database di `.env` (contoh PostgreSQL), lalu buat database kosongnya terlebih dahulu:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=db_les
DB_USERNAME=postgres
DB_PASSWORD=
```

```bash
php artisan migrate --seed      # atau: php artisan migrate:fresh --seed (ulang dari nol)
npm install
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000/login`. Zona waktu aplikasi adalah `Asia/Jakarta` (ubah lewat `APP_TIMEZONE` di `.env`).

## Akun contoh (password semuanya `password`)

| Peran | Email |
|---|---|
| Admin | admin@les.test |
| Dosen | dosen1@les.test, dosen2@les.test, dosen3@les.test |
| Mahasiswa | mahasiswa1@les.test sampai mahasiswa5@les.test |

Seeder membuat 3 dosen, 10 mahasiswa, 4 kelas, dan 12 jadwal. Jadwal hari ini sengaja berstatus presensi **belum dibuka** supaya alur bisa dicoba langsung.

## Mencoba tiap tahap

1. **Tahap 1:** login sebagai admin. Menu **Data Les** berisi Mahasiswa, Dosen, Kelas Les, dan Jadwal. Coba buat jadwal online (isi link) dan tatap muka (isi lokasi).
2. **Tahap 2:** login sebagai `dosen1@les.test`, buka menu **Presensi**, pilih jadwal hari ini, lalu **Buka Presensi**.
3. **Tahap 3:** login sebagai `mahasiswa1@les.test`, buka **Jadwal & Absensi**, lalu klik **Absen Hadir**. Kembali ke dosen untuk melihat rekap dan menutup presensi.

## Struktur kode

| Bagian | Lokasi |
|---|---|
| Model | `app/Models` (`Student`, `Teacher`, `Course`, `Schedule`, `Attendance`, `User`) |
| Controller | `app/Http/Controllers` (`StudentController`, `TeacherController`, `CourseController`, `ScheduleController`, `PresenceController`, `AttendanceController`, `DashboardController`) |
| Form Request | `app/Http/Requests` |
| Middleware role | `app/Http/Middleware/CheckRole.php` (alias `role:admin`, `role:dosen`, `role:mahasiswa`) |
| View | `resources/views/{students,teachers,courses,schedules,presence,attendance}` |
| Route | `routes/web.php` |
| Seeder dan Factory | `database/seeders`, `database/factories` |
| Test | `tests/Feature/Les` |

Relasi: `User` punya satu `Teacher` atau satu `Student` (sesuai `role`). `Teacher` punya banyak `Course`. `Course` punya banyak `Schedule` dan banyak `Student` (tabel pivot `course_student`). `Schedule` punya banyak `Attendance`.

## File per tahap (untuk commit bertahap)

**Tahap 1:** migration `2026_11_25_10000*`, model `User` `Teacher` `Student` `Course` `Schedule`, factory (user, teacher, student, course, schedule), `CheckRole`, `bootstrap/app.php`, request (`Student` `Teacher` `Course` `Schedule`), controller (`Student` `Teacher` `Course` `Schedule` `Dashboard`), view `students` `teachers` `courses` `schedules` `partials/alert` `dashboard`, sidebar, seeder, test `RoleAccess` `StudentManagement` `TeacherManagement` `CourseAndSchedule`.

**Tahap 2:** migration `2026_11_25_20000*`, model `Attendance`, `AttendanceFactory`, `PresenceController`, view `presence`, rekap di `schedules/show`, test `PresenceTest`, pembaruan `ScheduleSeeder`.

**Tahap 3:** `AttendanceController`, view `attendance`, test `AttendanceTest`.

## Testing

```bash
php artisan test
```

## Perubahan pada starter kit bawaan

- Halaman Settings (profil, password, tampilan) diberi `#[Layout('components.layouts.app')]` karena sebelumnya error 500 ("No hint path defined for [layouts]") pada Livewire 4.
- Zona waktu menjadi `Asia/Jakarta`, nama aplikasi menjadi "Aplikasi Les", dan tautan Repository/Documentation di sidebar dihapus.
- Pendaftaran publik (`/register`) tetap ada. Akun yang mendaftar sendiri berperan `mahasiswa` tetapi tidak punya data mahasiswa, jadi tidak bisa absen. Mahasiswa sebaiknya ditambahkan admin lewat menu Mahasiswa (email yang sudah dipakai untuk mendaftar sendiri tidak bisa dipakai lagi di sana).
