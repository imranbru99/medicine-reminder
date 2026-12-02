# Doselog

Doselog names a medicine, the time it is due, the amount, and whether you took it.

![List of Medicine Reminder records in Doselog](docs/screenshots/list.svg)

![New Doses form in Doselog](docs/screenshots/form.svg)

![Pocket view of Doselog](docs/screenshots/pocket.svg)

Doselog is the Medicine Reminder for a person in Dhaka. The only working list in the admin is **Doses**. Records live in `doses`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Doselog when they need medicine written down before the day moves on. Doselog names a medicine, the time it is due, the amount, and whether you took it. The city on the home page is Dhaka because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Doses, and add a row. Each row is one medicine reminder entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Doselog screens, not a shared mock. The list shows saved rows. The form shows a new doses entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Medicine, Due, Amount, Taken.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Medicine | `medicine` | string | free value |
| Due | `due_at` | datetime | free value |
| Amount | `amount` | string | free value |
| Taken | `taken` | bool | free value |

- **Medicine** (`medicine`) is the string a person fills when they are working in Doselog. On the Doses screen it is not optional decoration. Example: Medicine 1.
- **Due** (`due_at`) is the datetime a person fills when they are working in Doselog. On the Doses screen it is not optional decoration. Example: 2026-12-02 07:30.
- **Amount** (`amount`) is the string a person fills when they are working in Doselog. On the Doses screen it is not optional decoration. Example: Amount 1.
- **Taken** (`taken`) is the bool a person fills when they are working in Doselog. On the Doses screen it is not optional decoration. Example: yes.

## A worked week

| Medicine | Due | Amount | Taken |
| --- | --- | --- | --- |
| Medicine 1 | 2026-12-02 07:30 | Amount 1 | yes |
| Medicine 2 | 2026-12-03 08:30 | Amount 2 | no |
| Medicine 3 | 2026-12-04 09:30 | Amount 3 | yes |

Read the first row as a real entry a person in Dhaka would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many doses rows exist.
3. Open **Doses**.
4. Create a row. Start with **Medicine**.
5. Fill Due, Amount, Taken.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Doselog does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on medicine reminder.

## Road ahead

- Export the `doses` table when a person asks for their own copy.
- Remind Dhaka users the day before a dated **Due** falls due.
- Let two people share one Doselog login without overwriting each other's last edit.
- Add a quiet weekly email that lists open doses rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

