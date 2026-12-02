# Sikhicast

Sikhicast queues a katha, the speaker, the ang or the sakhi they opened, and the minute where you paused.

![List in Sikhicast](docs/screenshots/list.svg)

![Form in Sikhicast](docs/screenshots/form.svg)

![Pocket view of Sikhicast](docs/screenshots/pocket.svg)

Sikhicast is a Sikhism desk for **Sikh Podcast**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Katha** and **Families**.

## December 2026

Guru Nanak Gurpurab was observed on 24 November 2026 in many Nanakshahi listings, with remembrance of Guru Tegh Bahadur beside it. December falls in Poh, after Gurpurab and before Maghi. Congregations that read the hukamnama from Sri Harmandir Sahib keep that reading with the date.

In Sikhicast, that week is not a banner. You open **Katha** and write **Katha** while the date is still true. Sikhicast queues a katha, the speaker, the ang or the sakhi they opened, and the minute where you paused.

## How it looks

The three pictures are this product. The list shows saved katha rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Katha | `katha_title` | string | written by the steward |
| Speaker | `speaker_name` | string | written by the steward |
| Ang or sakhi | `ang_or_sakhi` | string | written by the steward |
| Heard | `heard_on` | date | written by the steward |
| Minute | `paused_minute` | int | written by the steward |
| Finished | `finished` | bool | written by the steward |
| Takeaway | `takeaway` | text | written by the steward |

**Katha.** On the Katha form this is the string a steward fills for Sikhicast. A saved example from the seeder looks like: Katha 1.

**Speaker.** On the Katha form this is the string a steward fills for Sikhicast. A saved example from the seeder looks like: Speaker 1.

**Ang or sakhi.** On the Katha form this is the string a steward fills for Sikhicast. A saved example from the seeder looks like: Ang or sakhi 1.

**Heard.** On the Katha form this is the date a steward fills for Sikhicast. A saved example from the seeder looks like: 2026-12-02.

**Minute.** On the Katha form this is the int a steward fills for Sikhicast. A saved example from the seeder looks like: 3.

**Finished.** On the Katha form this is the bool a steward fills for Sikhicast. A saved example from the seeder looks like: yes.

**Takeaway.** On the Katha form this is the text a steward fills for Sikhicast. A saved example from the seeder looks like: Notes for takeaway on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Katha | Speaker | Ang or sakhi | Heard | Minute | Finished | Takeaway |
| --- | --- | --- | --- | --- | --- | --- |
| Katha 1 | Speaker 1 | Ang or sakhi 1 | 2026-12-02 | 3 | yes | Notes for takeaway on record 1. |
| Katha 2 | Speaker 2 | Ang or sakhi 2 | 2026-12-03 | 7 | no | Notes for takeaway on record 2. |
| Katha 3 | Speaker 3 | Ang or sakhi 3 | 2026-12-04 | 11 | yes | Notes for takeaway on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## Families

**Families** keeps the people around the practice: name, role, gurdwara, a way to reach them, whether they are active, and a short note. Roles for this faith are member, granthi, sevadar, student, guest. A record in Katha can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Daily use

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts katha rows and families.
3. Open **Katha**. Edit a seeded row or create one.
4. Fill Katha, Speaker, Ang or sakhi, Heard, Minute, Finished, Takeaway.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Boundaries

Nanakshahi civil dates and some lunar gurpurabs are published on different lists. Store the observance your gurdwara announced.

Sikhicast does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `katha_sikh_episodes` when a household asks for its own copy.
- Remind stewards the day before a dated **Speaker** falls due.
- Let two people edit the same Sikhicast row without overwriting each other’s last note.
- Keep a weekly digest that lists open katha rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

