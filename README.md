# StudySync

StudySync is a single-institution student planner built with Laravel 13, Blade, SQLite, Vite, Chart.js, Lucide and self-hosted Inter. This workspace was built with PHP 8.5.7, Composer 2.10 and Node 24.

## Start the configured workspace

Run these commands in separate terminals from the project root.

```sh
php artisan serve --port=8127
```

```sh
php artisan schedule:work
```

Visit http://127.0.0.1:8127. Register a new account or sign in to the seeded local account with the local email and random password printed by the first seed run. Keep this account local. The sample data is dated relative to the first seed run. Running the seeder again leaves an existing demo account alone.

For development, use npm run dev for live asset updates or npm run build after changing CSS or JS.

## Fresh checkout only

Use PHP with PDO SQLite enabled. On a new checkout without an environment file or database, run the following before starting the servers.

```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan db:seed
npm ci
npm run build
```

## Demo walkthrough

1. Add a color-coded course, then add an assignment due today and schedule a revision reminder. Edit progress from Task Matrix.
2. Filter the calendar by course, type or status. Switch to week view. Select a date to create a deadline or select an existing task to edit it.
3. Start a one-minute Custom session with zero break. Reload, pause, resume and let it finish. Check the task, course and analytics for logged time.
4. Set capacity below this week’s planned hours. Check the bottleneck and the bell. Enable browser notifications in Settings on localhost or HTTPS.

## Data and calculations

- users owns courses, tasks, study_sessions, workloads and alerts through user_id. It stores preferences and one active timer as JSON. Authenticated relations scope reads and mutations. Task validation also checks course ownership.
- courses has a unique code per student. Each task belongs to one course. Deleting a course cascades to its tasks. Deleting a task removes linked alerts, cancels its active timer and sets the study_sessions task_id to null. These historical minutes remain in overall and weekly totals. Course totals include only tasks still linked to the course.
- Task urgency is the rounded sum of max(0, 80 − 8 × days until due), min(35, 4 × estimated hours × unfinished fraction), and 5 if pending. Cap at 99. Overdue work scores 100 and completed work scores 0. Critical starts at 75, Upcoming at 40 and On Track below 40. Status and progress are synchronized. Study minutes do not automatically mark assignments complete.
- The timer stores an absolute millisecond deadline or paused remainder. Completion runs in a transaction on sync, page load or the minute scheduler. End time records the intended finish even when logged later. Only completed focus intervals count. Reset discards unfinished work. Every fourth daily Pomodoro uses the long break. The next focus session starts manually.
- workloads is unique per user and Monday. The chart covers three previous weeks, this week and four future weeks. Planned hours include all task estimates by due date. Completed hours are logged focus time by end date. Capacity is the current setting. Stress is Low below 50%, Moderate from 50%, High from 80% and Critical above 100%. A bottleneck means over capacity, five or more deadlines or two or more exams. Weeks and dates use Africa/Tripoli.
- alerts is unique per user and event key. Deadline lead time counts back from the end of the due day. Revision reminders fire at the chosen local time. Workload alerts start one week ahead. Delivery means available in the in-app inbox. Browser notifications require permission and an open app tab polling once per minute. Local storage suppresses repeat browser alerts. No background push service is configured.
- The monthly calendar scrolls horizontally on smaller screens. A day cell opens the task form when a course exists. After adding a first course, reopen Add task.

## Checks

```sh
php artisan test
php artisan schedule:run
node tests/browser.mjs  # Set DEMO_EMAIL and DEMO_PASSWORD in your shell first
```

PHPUnit uses an isolated in-memory database. Browser checks require local Chrome, the demo account with an idle timer, built assets and the server on port 8127. They exercise the demo timer and check page errors and horizontal overflow at 1440, 820 and 390 pixels. PHP formatting uses Pint. JavaScript and CSS use Prettier. Blade templates use blade-formatter.
