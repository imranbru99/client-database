# Clientbook

Clientbook is a client record with a city, a segment, and the year they started.

![List of Client Database records in Clientbook](docs/screenshots/list.svg)

![New Clients form in Clientbook](docs/screenshots/form.svg)

![Pocket view of Clientbook](docs/screenshots/pocket.svg)

Clientbook is the Client Database for a person in Taipei. The only working list in the admin is **Clients**. Records live in `client_rows`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Clientbook when they need client written down before the day moves on. Clientbook is a client record with a city, a segment, and the year they started. The city on the home page is Taipei because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Clients, and add a row. Each row is one client database entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Clientbook screens, not a shared mock. The list shows saved rows. The form shows a new clients entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Client, City, Segment, Started.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Client | `client` | string | free value |
| City | `city` | string | free value |
| Segment | `segment` | string | free value |
| Started | `started_year` | int | free value |

- **Client** (`client`) is the string a person fills when they are working in Clientbook. On the Clients screen it is not optional decoration. Example: Client 1.
- **City** (`city`) is the string a person fills when they are working in Clientbook. On the Clients screen it is not optional decoration. Example: City 1.
- **Segment** (`segment`) is the string a person fills when they are working in Clientbook. On the Clients screen it is not optional decoration. Example: Segment 1.
- **Started** (`started_year`) is the int a person fills when they are working in Clientbook. On the Clients screen it is not optional decoration. Example: 3.

## Sample entries

| Client | City | Segment | Started |
| --- | --- | --- | --- |
| Client 1 | City 1 | Segment 1 | 3 |
| Client 2 | City 2 | Segment 2 | 7 |
| Client 3 | City 3 | Segment 3 | 11 |

Read the first row as a real entry a person in Taipei would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many clients rows exist.
3. Open **Clients**.
4. Create a row. Start with **Client**.
5. Fill City, Segment, Started.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Clientbook does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on client database.

## Later

- Export the `client_rows` table when a person asks for their own copy.
- Remind Taipei users the day before a dated **City** falls due.
- Let two people share one Clientbook login without overwriting each other's last edit.
- Add a quiet weekly email that lists open clients rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

