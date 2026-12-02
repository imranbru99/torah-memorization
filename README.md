# Pasukmemory

Pasukmemory sets a pasuk to learn, the day you said it cleanly, and the teacher who heard you.

![List in Pasukmemory](docs/screenshots/list.svg)

![Form in Pasukmemory](docs/screenshots/form.svg)

![Pocket view of Pasukmemory](docs/screenshots/pocket.svg)

Pasukmemory is a Judaism desk for **Torah Memorization**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Memory** and **Households**.

## Why it exists now

Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.

In Pasukmemory, that week is not a banner. You open **Memory** and write **Pasuk** while the date is still true. Pasukmemory sets a pasuk to learn, the day you said it cleanly, and the teacher who heard you.

## Pictures

The three pictures are this product. The list shows saved memory rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Pasuk | `pasuk_ref` | string | written by the steward |
| Clean recitation | `clean_on` | date | written by the steward |
| Teacher | `teacher_name` | string | written by the steward |
| Attempts | `attempts` | int | written by the steward |
| Clean | `clean` | bool | written by the steward |
| Parasha | `parasha` | string | written by the steward |
| Where you stumbled | `stumble` | text | written by the steward |

**Pasuk.** On the Memory form this is the string a steward fills for Pasukmemory. A saved example from the seeder looks like: Pasuk 1.

**Clean recitation.** On the Memory form this is the date a steward fills for Pasukmemory. A saved example from the seeder looks like: 2026-12-02.

**Teacher.** On the Memory form this is the string a steward fills for Pasukmemory. A saved example from the seeder looks like: Teacher 1.

**Attempts.** On the Memory form this is the int a steward fills for Pasukmemory. A saved example from the seeder looks like: 3.

**Clean.** On the Memory form this is the bool a steward fills for Pasukmemory. A saved example from the seeder looks like: yes.

**Parasha.** On the Memory form this is the string a steward fills for Pasukmemory. A saved example from the seeder looks like: Parasha 1.

**Where you stumbled.** On the Memory form this is the text a steward fills for Pasukmemory. A saved example from the seeder looks like: Notes for where you stumbled on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Pasuk | Clean recitation | Teacher | Attempts | Clean | Parasha | Where you stumbled |
| --- | --- | --- | --- | --- | --- | --- |
| Pasuk 1 | 2026-12-02 | Teacher 1 | 3 | yes | Parasha 1 | Notes for where you stumbled on record 1. |
| Pasuk 2 | 2026-12-03 | Teacher 2 | 7 | no | Parasha 2 | Notes for where you stumbled on record 2. |
| Pasuk 3 | 2026-12-04 | Teacher 3 | 11 | yes | Parasha 3 | Notes for where you stumbled on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Households** keeps the people around the practice: name, role, shul, a way to reach them, whether they are active, and a short note. Roles for this faith are member, rabbi, gabbai, teacher, guest. A record in Memory can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Bring it up

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## After sign-in

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts memory rows and households.
3. Open **Memory**. Edit a seeded row or create one.
4. Fill Pasuk, Clean recitation, Teacher, Attempts, Clean, Parasha, Where you stumbled.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## What it will not decide

Candle lighting and Shabbat end times depend on the city. This desk stores the plan you made. It does not replace a local calendar or a rabbi.

Pasukmemory does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `pasuk_packs` when a household asks for its own copy.
- Remind stewards the day before a dated **Clean recitation** falls due.
- Let two people edit the same Pasukmemory row without overwriting each other’s last note.
- Keep a weekly digest that lists open memory rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

