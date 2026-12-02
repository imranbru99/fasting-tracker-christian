# Emberfast

Emberfast marks a fast day, the rule you kept, and the simple meal with which you broke the fast.

![List in Emberfast](docs/screenshots/list.svg)

![Form in Emberfast](docs/screenshots/form.svg)

![Pocket view of Emberfast](docs/screenshots/pocket.svg)

Emberfast is a Christianity desk for **Fasting Tracker Christian**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Fasts** and **Households**.

## The practice

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Emberfast, that week is not a banner. You open **Fasts** and write **Fast** while the date is still true. Emberfast marks a fast day, the rule you kept, and the simple meal with which you broke the fast.

## Visuals

The three pictures are this product. The list shows saved fasts rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Fast | `fast_name` | string | written by the steward |
| Day | `kept_on` | date | written by the steward |
| Rule | `rule_name` | select | ember, lent, friday, private |
| Kept | `kept` | bool | written by the steward |
| Broke with | `broke_with` | string | written by the steward |
| Hours | `hours` | int | written by the steward |
| Intention | `intention` | text | written by the steward |

**Fast.** On the Fasts form this is the string a steward fills for Emberfast. A saved example from the seeder looks like: Fast 1.

**Day.** On the Fasts form this is the date a steward fills for Emberfast. A saved example from the seeder looks like: 2026-12-02.

**Rule.** On the Fasts form this is the select a steward fills for Emberfast. A saved example from the seeder looks like: ember.

**Kept.** On the Fasts form this is the bool a steward fills for Emberfast. A saved example from the seeder looks like: yes.

**Broke with.** On the Fasts form this is the string a steward fills for Emberfast. A saved example from the seeder looks like: Broke with 1.

**Hours.** On the Fasts form this is the int a steward fills for Emberfast. A saved example from the seeder looks like: 3.

**Intention.** On the Fasts form this is the text a steward fills for Emberfast. A saved example from the seeder looks like: Notes for intention on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Fast | Day | Rule | Kept | Broke with | Hours | Intention |
| --- | --- | --- | --- | --- | --- | --- |
| Fast 1 | 2026-12-02 | ember | yes | Broke with 1 | 3 | Notes for intention on record 1. |
| Fast 2 | 2026-12-03 | lent | no | Broke with 2 | 7 | Notes for intention on record 2. |
| Fast 3 | 2026-12-04 | friday | yes | Broke with 3 | 11 | Notes for intention on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Fasts can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Admin walk

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts fasts rows and households.
3. Open **Fasts**. Edit a seeded row or create one.
4. Fill Fast, Day, Rule, Kept, Broke with, Hours, Intention.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Kept local

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Emberfast does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `ember_fasts` when a household asks for its own copy.
- Remind stewards the day before a dated **Day** falls due.
- Let two people edit the same Emberfast row without overwriting each other’s last note.
- Keep a weekly digest that lists open fasts rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

