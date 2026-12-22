# GigBoard KE

GigBoard KE is a plain-PHP freelance marketplace for local work in Kenya. **This `gigboard-app` directory contains the complete application and website.** It uses server-rendered MVC views, PDO and MySQL, with no framework or frontend build step.

## Run locally with XAMPP

1. Copy the `gigboard-app` folder into `C:\xampp\htdocs\gigboard-app`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. In phpMyAdmin, import `database/schema.sql`. It creates the `gigboard` database and its tables.
4. Review `config/config.php`, which uses the standard local XAMPP MySQL account (`root`, with an empty password). If you need a fresh local configuration, copy `config/config.example.php` to `config/config.php` and change the database values as needed. Do not commit credentials.
5. Visit `http://localhost/gigboard-app/public/` and create an account.

The app also reads `GB_DB_DSN`, `GB_DB_USER` and `GB_DB_PASS` environment variables, which the tests use with a temporary SQLite database. The usual XAMPP PHP upload limit is above GigBoard's 10 MB per-file limit.

## What works today

- Public landing page, registration, login and logout, with client and freelancer roles.
- Gig posting, editing and cancellation for the owning client; browsing, text search, category/location/budget filters, sorting and pagination.
- Freelancer applications with a proposed price and up to three private qualification files.
- Client hiring: one application is accepted, other pending applications are declined, the gig moves to in progress and an agreed-amount payment record is created.
- Private work delivery by the hired freelancer, private downloads for the client and uploader, and client approval or change requests.
- Account and freelancer profile editing, plus signed-in freelancer profile pages with skills and portfolio links.
- Payment tracking: the client records an external payment, then the freelancer confirms receipt or flags a dispute.
- Responsive marketplace styling for desktop and mobile.
- Bright light and dark-blue themes with a remembered user-selected mode.

**Payment records are tracking only. GigBoard does not collect, hold, verify or transfer funds.** Arrange payment directly with the other party. A client can mark an external payment as paid and optionally enter a reference; the freelancer can confirm receipt or dispute it. Disputes must be resolved directly between the parties. Email and phone remain private to the account owner; freelancer profiles expose work details and portfolio links to signed-in users.

### Existing database upgrade

Fresh installs can import `database/schema.sql`. For an existing installation, run `database/migrations/20261222_expand_payment_statuses.sql` in phpMyAdmin before using the payment status actions. The migration maps legacy `paid` records to `awaiting_confirmation`.

## Routes

| Route | Access | Purpose |
|---|---|---|
| `/` | Public | Welcome page; signed-in users go to their dashboard |
| `/register`, `/login` | Public | Create an account or sign in |
| `/dashboard`, `/account` | Signed-in users | Role-aware overview and account details |
| `/account/edit` | Signed-in users | Update name, phone and (for freelancers) work profile |
| `/freelancers/{id}` | Signed-in users | View a freelancer's skills, introduction and portfolio |
| `/payments` | Signed-in users | View their own records and permitted status actions |
| `/gigs` | Signed-in users | Browse, search and filter open gigs |
| `/gigs/create` | Clients | Post a gig |
| `/gigs/{id}` | Signed-in users, subject to gig status/permissions | View details, apply, review applicants or manage delivery |
| `/gigs/{id}/edit` | Owning client; open gigs only | Edit a gig |
| `/my-gigs` | Clients | View posted gigs and their statuses |
| `/my-applications` | Freelancers | View application statuses |

## Project map

| Path | Purpose |
|---|---|
| `public/index.php` | Front controller and route table |
| `public/css/app.css` | Responsive visual system |
| `app/Core/` | Router, database, session, CSRF, authentication, file storage and view helpers |
| `app/Controllers/` | Request handling and permission checks |
| `app/Models/` | Database queries |
| `app/Views/` | Server-rendered page templates and shared layouts |
| `config/config.php` | App and database defaults, with environment-variable overrides |
| `config/config.example.php` | Safe local configuration template |
| `database/schema.sql` | MySQL schema and initial gig categories |
| `database/migrations/` | SQL upgrades for existing databases |
| `storage/deliveries/` | Private uploaded work and qualification files |

Uploads are stored outside `public/` under random filenames. Download controllers enforce access, send files as attachments and set `nosniff`; the storage directory also contains an Apache access-denial rule.

## Tests

Run from this directory; these scripts need PHP with PDO SQLite and `curl`, and do not require MySQL:

```sh
bash tests/smoke.sh
bash tests/gigs_test.sh
bash tests/delivery_test.sh
bash tests/qualifications_test.sh
bash tests/profile_test.sh
bash tests/payments_test.sh
```

The tests cover authentication, gig validation/search/permissions, application and hiring flows, private delivery, qualification uploads, profile editing and payment status transitions.
