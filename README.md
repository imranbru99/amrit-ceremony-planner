# Amritday

Amritday follows a candidate preparing for amrit: the gurdwara, the panj pyare date, and the nitnem they can already recite.

![List in Amritday](docs/screenshots/list.svg)

![Form in Amritday](docs/screenshots/form.svg)

![Pocket view of Amritday](docs/screenshots/pocket.svg)

Amritday is a Sikhism desk for **Amrit Ceremony Planner**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Amrit** and **Families**.

## Why it exists now

Guru Nanak Gurpurab was observed on 24 November 2026 in many Nanakshahi listings, with remembrance of Guru Tegh Bahadur beside it. December falls in Poh, after Gurpurab and before Maghi. Congregations that read the hukamnama from Sri Harmandir Sahib keep that reading with the date.

In Amritday, that week is not a banner. You open **Amrit** and write **Candidate** while the date is still true. Amritday follows a candidate preparing for amrit: the gurdwara, the panj pyare date, and the nitnem they can already recite.

## Pictures

The three pictures are this product. The list shows saved amrit rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Candidate | `candidate_name` | string | written by the steward |
| Date | `ceremony_on` | date | written by the steward |
| Gurdwara | `gurdwara_name` | string | written by the steward |
| Nitnem ready | `nitnem_ready` | bool | written by the steward |
| Guide | `guide_name` | string | written by the steward |
| Family told | `family_told` | bool | written by the steward |
| Preparation | `prep` | text | written by the steward |

**Candidate.** On the Amrit form this is the string a steward fills for Amritday. A saved example from the seeder looks like: Candidate 1.

**Date.** On the Amrit form this is the date a steward fills for Amritday. A saved example from the seeder looks like: 2026-12-02.

**Gurdwara.** On the Amrit form this is the string a steward fills for Amritday. A saved example from the seeder looks like: Gurdwara 1.

**Nitnem ready.** On the Amrit form this is the bool a steward fills for Amritday. A saved example from the seeder looks like: yes.

**Guide.** On the Amrit form this is the string a steward fills for Amritday. A saved example from the seeder looks like: Guide 1.

**Family told.** On the Amrit form this is the bool a steward fills for Amritday. A saved example from the seeder looks like: yes.

**Preparation.** On the Amrit form this is the text a steward fills for Amritday. A saved example from the seeder looks like: Notes for preparation on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Candidate | Date | Gurdwara | Nitnem ready | Guide | Family told | Preparation |
| --- | --- | --- | --- | --- | --- | --- |
| Candidate 1 | 2026-12-02 | Gurdwara 1 | yes | Guide 1 | yes | Notes for preparation on record 1. |
| Candidate 2 | 2026-12-03 | Gurdwara 2 | no | Guide 2 | no | Notes for preparation on record 2. |
| Candidate 3 | 2026-12-04 | Gurdwara 3 | yes | Guide 3 | yes | Notes for preparation on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Families** keeps the people around the practice: name, role, gurdwara, a way to reach them, whether they are active, and a short note. Roles for this faith are member, granthi, sevadar, student, guest. A record in Amrit can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts amrit rows and families.
3. Open **Amrit**. Edit a seeded row or create one.
4. Fill Candidate, Date, Gurdwara, Nitnem ready, Guide, Family told, Preparation.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## What it will not decide

Nanakshahi civil dates and some lunar gurpurabs are published on different lists. Store the observance your gurdwara announced.

Amritday does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `amrit_plans` when a household asks for its own copy.
- Remind stewards the day before a dated **Date** falls due.
- Let two people edit the same Amritday row without overwriting each other’s last note.
- Keep a weekly digest that lists open amrit rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

