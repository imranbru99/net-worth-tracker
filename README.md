# Worthline

Worthline snapshots what you own and what you owe on one date.

![List of Net Worth Tracker records in Worthline](docs/screenshots/list.svg)

![New Worth form in Worthline](docs/screenshots/form.svg)

![Pocket view of Worthline](docs/screenshots/pocket.svg)

Worthline is the Net Worth Tracker for a person in Penang. The only working list in the admin is **Worth**. Records live in `worth_snaps`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Worthline when they need as of written down before the day moves on. Worthline snapshots what you own and what you owe on one date. The city on the home page is Penang because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Worth, and add a row. Each row is one net worth tracker entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Worthline screens, not a shared mock. The list shows saved rows. The form shows a new worth entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: As of, Own, Owe, Note.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| As of | `as_of` | date | free value |
| Own | `own` | decimal | free value |
| Owe | `owe` | decimal | free value |
| Note | `note` | text | free value |

- **As of** (`as_of`) is the date a person fills when they are working in Worthline. On the Worth screen it is not optional decoration. Example: 2026-12-02.
- **Own** (`own`) is the decimal a person fills when they are working in Worthline. On the Worth screen it is not optional decoration. Example: 18.50.
- **Owe** (`owe`) is the decimal a person fills when they are working in Worthline. On the Worth screen it is not optional decoration. Example: 18.50.
- **Note** (`note`) is the text a person fills when they are working in Worthline. On the Worth screen it is not optional decoration. Example: Notes for note on record 1..

## A worked week

| As of | Own | Owe | Note |
| --- | --- | --- | --- |
| 2026-12-02 | 18.50 | 18.50 | Notes for note on record 1. |
| 2026-12-03 | 36.50 | 36.50 | Notes for note on record 2. |
| 2026-12-04 | 54.50 | 54.50 | Notes for note on record 3. |

Read the first row as a real entry a person in Penang would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many worth rows exist.
3. Open **Worth**.
4. Create a row. Start with **As of**.
5. Fill Own, Owe, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Worthline does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on net worth tracker.

## Road ahead

- Export the `worth_snaps` table when a person asks for their own copy.
- Remind Penang users the day before a dated **Own** falls due.
- Let two people share one Worthline login without overwriting each other's last edit.
- Add a quiet weekly email that lists open worth rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

