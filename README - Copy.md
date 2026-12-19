# IFM Campus Navigator

PHP 8 + MySQL/MariaDB campus search, map and indoor navigation. No Composer or
Node needed. Bootstrap is included locally, so it works without internet.
Profile pictures accept raster image formats supported by PHP GD and are
optimized to WebP; enable GD with WebP support in `php.ini`.

## 1. Install on Windows 11 with XAMPP

1. Extract the zip so this file is at `C:\xampp\htdocs\ifm_navigator\README.md`.
   If you extracted the Phase 1 zip earlier, replace that folder but keep your `.env`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. In Command Prompt (skip the copy if `.env` exists):

       cd C:\xampp\htdocs\ifm_navigator
       copy .env.example .env

## 2. Import the database

At http://localhost/phpmyadmin, with no database selected, choose **Import** and
import `database/schema.sql`, then `database/seed.sql`. The full `schema.sql`
creates tables for the campus navigator, trader marketplace and official
announcements. `seed.sql` adds the starting buildings, rooms and trader
categories. Import migrations `003_academic_zone.sql` and
`004_ifm_locations.sql` to enable Academic Zone and the supplied IFM room
directory. Import `005_ifm_master_timetable.sql` to enable the IFM Master
Timetable module.

For an existing database created before the trader marketplace, import
`database/migrations/001_traders.sql` followed by
`database/migrations/002_official_announcements.sql` and
`database/migrations/003_academic_zone.sql` and
`database/migrations/004_ifm_locations.sql` and
`database/migrations/005_ifm_master_timetable.sql`. If migrations 001 and 002 were
already imported, import 003, 004 and 005 as needed; if 003 and 004 are already
present, import only 005.

## 3. Test and create the administrator

    C:\xampp\php\php.exe database\test_connection.php

The first should end with `All checks passed.` There is no default password.
For the first administrator, generate a random key in Command Prompt with
`C:\xampp\php\php.exe -r "echo bin2hex(random_bytes(32));"`, add its output as
`ADMIN_SETUP_KEY` in `.env`, then open
`http://localhost/ifm_navigator/admin/setup.php`. The setup form closes
automatically once the first administrator is created; remove
`ADMIN_SETUP_KEY` from `.env` afterward. Alternatively, use the protected
command-line script `C:\xampp\php\php.exe database\create_admin.php`. That
script can reset only the same administrator account; it cannot add another.

To access the admin area, open
`http://localhost/ifm_navigator/login.php` and sign in with the administrator
email and password created above. The app sends administrator accounts to the
admin dashboard at `http://localhost/ifm_navigator/admin/dashboard.php`.
Opening any admin page while signed out sends you to sign-in and returns you to
that page after successful admin sign-in. Standard accounts are redirected to
their account page and cannot access admin tools.

## 4. Publish maps and routes

The user-supplied IFM campus map is installed as the published site plan.
Migration `004_ifm_locations.sql` adds the rooms/floors and timetable symbols
from the supplied directory; searching a room opens the campus map with its
building, floor and room directions. Searching an exact building name (for
example **Block C** or **Cafeteria**) opens that building on the campus map.

The supplied overview does not contain verified entrance coordinates, walking
paths, or indoor floor-plan images. The app deliberately does not invent a
turn-by-turn path from that artwork. Until an administrator checks and adds
those points and connections, search gives the building/floor instructions,
but the indoor route finder reports that no verified route is available.

**Site plan** (Admin > Site plan & settings)
1. The supplied map is already uploaded and published.
2. Choose a building, click two opposite corners. Repeat for each building.
3. Select **Verify and publish**.

**Floors** (Admin > Floor plans & routes)
1. Choose a floor, **Open**, upload its plan, then **Verify and publish**.
2. Click the plan, choose a point type (room door, corridor, stairs, elevator,
   entrance) and add it. Tick *Position verified* only if checked.
3. Connect points with the distance measured on site. Click two points to
   select them. Add a corridor point at each turn so routes do not cross walls.
4. Between floors: connect the two stairs (or two elevator) points. Pick the
   other floor's point in the **To** list.
5. Between buildings: choose "Outdoors (site plan)", add outdoor points, and
   connect them to building **entrance** points. To make that link, open the
   outdoor map, pick the outdoor point in **From** and the entrance in **To**.

A route is shown only if its plans, points and connections are all verified.
Step-free routes use only connections ticked *Step-free*.
Uploading a new plan does not move old points: add points on the new plan.
For accurate spoken-style directions, add and verify the outdoor entrances
and paths, then upload and map each relevant floor plan before marking room
doors and connecting the floors.

## 5. Data to confirm

| Item | State after seeding |
|---|---|
| Floors of 605, 504, 508, 515, 329, 203, 204, G21, D020 | Estimated from the room number |
| Room 402 | Fourth floor confirmed by supplied table; existing name kept and supplied Computer Services name searchable |
| Floors of HR, Dr-arc, 08b | Unknown |
| Rooms in Blocks E and F | None supplied |

Edit each room under Admin > Rooms and set *Floor assignment* to confirmed.

## 6. API (JSON)

| Request | Returns |
|---|---|
| `GET api/buildings.php[?id=]` | Buildings |
| `GET api/floors.php[?building_id=]` | Floors |
| `GET api/rooms.php[?id=\|building_id=&floor_id=]` | Rooms |
| `GET api/search.php?q=` | Matching rooms or campus buildings |
| `GET api/navigation.php[?from=&to=&step_free=1]` | Places, or a route (from/to are map point ids) |
| `GET api/map.php?type=site` or `type=floor&floor_id=` | Published map |
| `POST api/map.php` | Map editing (admin session + `X-CSRF-Token`) |

## IFM Broadcast, traders and official announcements

The trader application and approved-product marketplace are an extension of
this application. Their tables and official announcements are included in
`database/schema.sql` for fresh installations. For older databases, use the
upgrade migrations described in section 2; they add tables without replacing
existing campus data.

Open `/ifm_navigator/traders/register.php` to apply as a trader. Existing users
can apply while signed in. Administrators review applications under
**Trader applications** and product submissions under **Product reviews**.
Every product approved by an administrator appears in IFM Broadcast with the
seller's phone number. Stock and availability are shown on the listing but do
not hide an admin-approved product.

Administrators can create text announcements and attach one PNG, JPEG, WebP,
MP4 or WebM file under **Official announcements** in the admin dashboard.
Announcements remain hidden until published and appear in a separate section
on IFM Broadcast. Images are limited to 5 MB and videos to 20 MB.

Product requests, customer orders, notifications, and delivery-person
navigation are not part of this phase. No checkout or delivery request is
implied by the contact details on marketplace listings.

## GX Academic Zone (initial release)

Import `database/migrations/003_academic_zone.sql` and
`database/migrations/004_ifm_locations.sql` into the existing `ifm_navigator`
database. Student accounts can then open **Academic Zone** in
the top navigation. This release adds:

- A student academic profile linked to the existing `users` account.
- Private PDF/JPG/PNG timetable uploads (maximum 10 MB) stored under
  `storage/academic-timetables/`, which is denied by the existing
  `storage/.htaccess`.
- Manual activity entry and editing, schedule overlap checks, and student
  approval. Approving archives the previously active timetable; rejected and
  archived schedules are not used by the schedule or reminder queries.
- Daily, weekly and monthly timetable views, activity lists, group profile,
  calendar, personal in-app reminders and a rule-based assistant that queries
  only that student's active timetable.
- An administrator overview of profiles and timetable statuses; uploaded
  documents themselves are not exposed in the admin page.

**Important current limitations:** uploaded files are stored for reference but
are not parsed. OCR, AI extraction, push/email delivery, notification
preferences, course/programme catalog management and automated group changes
are not implemented or implied. Students must enter the timetable activities
from their document and review them before approval. Reminders are in-app and
are created by a scheduled PHP command; they are not delivered while no cron
or Windows Task Scheduler job is running.

If your database has a name other than `ifm_navigator`, remove the
`USE ifm_navigator;` line from migrations 003 and 004 before importing them
into the selected database.

### Schedule in-app reminders on Windows/XAMPP

After importing migration 003 and confirming `.env` database settings, create a
Windows Task Scheduler task that runs every minute:

- **Program/script:** `C:\xampp\php\php.exe`
- **Arguments:** `-f "C:\xampp\htdocs\ifm_navigator\academic-zone\cron\send-notifications.php"`
- **Start in:** `C:\xampp\htdocs\ifm_navigator`

The script is CLI-only, uses the configured database and timezone, and uses a
unique database key to avoid duplicate reminders. Confirm the task's run
history and check **Academic Zone > Vikumbusho** while signed in as a student.
Schedule and reminders are based on `Africa/Dar_es_Salaam`; supported intervals
are 60, 30, 15, 5 and 0 minutes before the activity.

### IFM Master Timetable

After applying migrations 003 and 004, import
`database/migrations/005_ifm_master_timetable.sql`. Administrators can open
**Admin > IFM Master Timetable** to create group-scoped draft schedules, add or
edit entries, import CSV rows, review the entries, check schedule conflicts,
publish, unpublish, archive, or create a new version of an existing schedule.
CSV headers should include `course_name`, `weekday` or `activity_date`,
`start_time`, `end_time`, and `venue`; optional columns include `course_code`,
`activity_type`, `lecturer`, `group_name`, and `tutorial_group`. Accepted day
values are ISO weekday numbers (1=Monday) or English weekday names.

PDF and Excel files may be uploaded as private source/preview attachments. The
built-in importer parses CSV only; convert spreadsheet records to CSV before
importing, or enter rows manually after attaching a PDF/Excel source. Uploaded
documents are stored under the private `storage/academic-timetables/` directory.
Students open **Academic Zone > My Timetable**, save their academic year,
programme, study year, semester and class/tutorial groups, and retrieve only
published schedules matching those details. Room links open the existing
indoor map when the venue matches a room in the campus directory. Schedule
replacements generate in-app notifications for affected saved student profiles.

## 7. Deploy to PHP/MySQL hosting

1. Requirements: PHP 8.0+, MySQL 8.0.16+ or MariaDB 10.4+, Apache with
   `.htaccess` enabled, extensions `pdo_mysql` and `fileinfo`. HTTPS.
2. Create a database and a user in the hosting panel. Grant that user only
   SELECT, INSERT, UPDATE and DELETE where the panel allows it (import with an
   account that can create tables).
3. Delete the `CREATE DATABASE` and `USE` lines from `schema.sql`, and the
   `USE` line from `seed.sql`, then import both into your database.
   The full schema includes all system tables; migrations are only needed
   when upgrading an existing database created before trader support.
4. Upload the project (not your local `.env`). Create `.env` on the server:

       APP_ENV=production
       APP_DEBUG=false
       DB_HOST=localhost
       DB_NAME=your_database
       DB_USER=your_user
       DB_PASS="your_strong_password"
       ADMIN_SETUP_KEY="your_private_random_secret_of_32_or_more_characters"

5. Make `storage/`, `storage/logs/`, `storage/throttle/` and `uploads/` (with
   subfolders) writable by PHP, usually permission 755 or 775.
6. Open `/admin/setup.php` once, enter the private setup key, and create the
   first administrator. Remove `ADMIN_SETUP_KEY` from `.env` immediately after.
   Alternatively, run `php database/create_admin.php` from the command line.
7. Set `upload_max_filesize=20M` and `post_max_size=22M` or higher for video
   announcements. Restart Apache after changing `php.ini`.
8. Confirm `/.env`, `/config/database.php` and `/storage/site_plan.json` return
   403. On Nginx, `.htaccess` is ignored: add equivalent deny rules first.
9. Back up the database, `uploads/` and `storage/site_plan.json`.

## Troubleshooting

| Problem | Fix |
|---|---|
| `Access denied for user` | Correct `DB_USER` / `DB_PASS` in `.env`. |
| `Unknown database` | Import `schema.sql`. |
| `.env file present` fails | Windows may have saved `.env.txt`. Rename it. |
| "Enable the fileinfo extension" | Uncomment `extension=fileinfo` in `php.ini`, restart Apache. |
| "Cannot write to the storage folder" | Make `storage/` writable. |
| Locked out after failed sign-ins | Wait 15 minutes or empty `storage/throttle/`. |

Errors are logged to `storage/logs/app.log`.

## Structure

`app/` logic (controllers, models, services, access checks) · `admin/` dashboard ·
`api/` JSON endpoints · `assets/` CSS, JS, Bootstrap · `config/` settings ·
`database/` SQL and command-line tools · `includes/` page layout ·
`storage/`, `uploads/` files written by the app.
mfu moo
