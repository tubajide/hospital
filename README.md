# Hospital Management System

A web-based hospital management system built for **Maryam Abacha Women & Children Hospital, Sokoto**, as a school project. It brings appointments, medical records, prescriptions, laboratory orders, ward beds, pharmacy stock and billing into one application, with a separate portal for administrators, doctors and patients.

## Live preview

See the application running at **[https://bank.fidgidglobalventures.online/](https://bank.fidgidglobalventures.online/)**.

## Features

### Public website
- Landing page with the hospital's doctors, announcements and location map
- Patient self-registration, with a hospital number (MRN) assigned automatically

### Administrator portal
- Dashboard with totals for doctors, patients, appointments, prescriptions and records
- Create and update doctor accounts, register patients, and manage user accounts
- Reassign appointments and change their status
- View recent medical records and prescriptions
- Manage wards and beds (available, occupied, cleaning)
- Issue invoices and record them as paid, unpaid or waived (cash, transfer, SOCHEMA, NHIA or waiver)
- Track pharmacy stock, with low-stock filtering
- Publish, hide and delete announcements
- Export appointments, patients and billing to CSV

### Doctor portal
- Dashboard with today's appointments and refill requests
- Update appointment status and notes
- Search patient charts
- Record diagnoses, treatment plans and vital signs
- Issue prescriptions and approve refills
- Order lab tests and imaging, and enter results
- Track antenatal visits and child immunizations
- Admit patients to ward beds
- Update profile and duty status

### Patient portal
- Book and cancel appointments
- View medical records and prescriptions, and request refills
- See antenatal and immunization milestones and lab orders on a care timeline
- View bills
- Browse doctors by department
- Update personal, emergency contact and insurance details

### Shared
- In-app notifications
- Printable prescriptions, appointment slips and invoices
- Role-based access, so each user can only open their own portal

## Built with

| Part | Technology |
| --- | --- |
| Backend | PHP 8.3+, Laravel 13 |
| Frontend | Blade templates, Tailwind CSS 4, Font Awesome |
| Build tool | Vite 8 |
| Database | SQLite (default) or MySQL |
| Testing | PHPUnit 12 |

## Installation

You need [PHP 8.3 or newer](https://www.php.net/downloads), [Composer](https://getcomposer.org/download/), [Node.js](https://nodejs.org/) and [Git](https://git-scm.com/downloads). The default setup also needs PHP's `pdo_sqlite` extension.

**1. Download the project**

```sh
git clone https://github.com/tubajide/hospital.git
cd hospital
```

**2. Install and set up**

```sh
composer run setup
```

This installs the dependencies, creates `.env`, generates the app key, creates the database tables and builds the frontend. It can take several minutes on a slow connection.

**3. Add the sample data**

```sh
php artisan db:seed
```

Run this once, on an empty database.

**4. Start the application**

```sh
php artisan serve
```

Open <http://localhost:8000> in your browser.

### Using MySQL instead of SQLite

After step 2, create an empty MySQL database (for example `hospital`), then edit these lines in `.env`:

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hospital
DB_USERNAME=root
DB_PASSWORD=
```

Create the tables and add the sample data, then continue from step 4:

```sh
php artisan migrate --seed
```

## Demo accounts

These are created by the sample data. All of them use the password `password`.

| Portal | Email |
| --- | --- |
| Administrator | `admin@mawch-sokoto.org` |
| Doctor | `doctor@mawch-sokoto.org` |
| Patient | `patient@mawch-sokoto.org` |

Choose the matching portal tab on the login page.

> These accounts are for demonstration only. Change or remove them before putting the application online.

## Running the tests

The tests use a separate MySQL database. Create an empty one named `hospital_hms_test`, check the MySQL login in `.env`, then run:

```sh
php artisan test
```

The tests cover login, registration and the main features of each portal.

> `ExampleTest` opens the homepage without creating the tables first, so it fails if the test database is still empty.

## Project structure

| Path | Contents |
| --- | --- |
| `app/Http/Controllers` | Logic for each portal |
| `app/Http/Middleware/EnsureUserRole.php` | Role-based access check |
| `app/Models` | Database models |
| `database/migrations` | Database tables |
| `database/seeders` | Sample data |
| `resources/views` | Page templates, grouped by portal |
| `routes/web.php` | Application routes |
| `tests/Feature` | Feature tests |

## Current limitations

- Invoices are recorded by staff; there is no online payment.
- Telehealth can be chosen as a visit type, but there is no built-in video call.
- Notifications appear inside the application only, not by email or SMS.
