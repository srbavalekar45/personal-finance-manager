# Task 2: Personal Finance Manager

A budgeting system with expense tracking, categories and reporting dashboards, in two parts:

| Folder | What it is |
|---|---|
| `laravel-app/` | Web app: database, dashboard, transaction entry, REST API, tests |
| `excel/` | Cash flow statement, ratios, budget vs actual, SIP projection |
| `screenshots/` | The running app |

All data is **illustrative sample data** (July to 26 December 2026), not real bank records.

## Research and approach
- **50/30/20 rule** (Warren and Tyagi, *All Your Worth*, 2005): about 50% of take-home income on needs, 30% on wants, 20% saved. Used as the benchmark.
- **Emergency fund:** 3 to 6 months of essential expenses is a common rule of thumb; 6 months is used here.
- Each expense category is tagged need, want or saving, so SIPs are not counted as spending.
- Savings rate = (income - needs - wants) / income.
- Unallocated cash = income - needs - wants - SIP and emergency fund transfers.

## Database design
- `categories`: name, type (income/expense), bucket (need/want/saving)
- `transactions`: category, date, description, amount, payment method
- `budgets`: category, month, amount (unique per category and month)

One category has many transactions and many budgets. MVC: models in `app/Models`, controllers in `app/Http/Controllers`, Blade views in `resources/views`, report logic in `app/Services/ReportService.php`.

## Results (6-month average)
| Measure | Value | Guide |
|---|---|---|
| Income | ₹47,333 | |
| Spending | ₹32,058 | |
| Needs | 47.8% of income | up to 50% |
| Wants | 19.9% of income | up to 30% |
| Savings rate | 32.3% | at least 20% |

## Recommendations
1. **Cap dining out.** It averaged ₹4,225 against a ₹3,500 budget, a ₹725 monthly overrun.
2. **Prepare for festive shopping.** Shopping peaked at about twice its ₹3,000 budget. Set money aside monthly in a sinking fund.
3. **Sweep unallocated cash into the emergency fund.** The ₹1,35,700 target takes 40 more months at ₹3,000, or 15 months if the average ₹5,275 surplus is added.
4. **Look past the average.** October's savings rate fell to 23.8%, close to the 20% floor.

## Run the web app
Needs PHP 8.3+ and Composer.

```bash
composer create-project laravel/laravel pfm
cd pfm
php artisan install:api
cp -r ../laravel-app/. .
php artisan migrate:fresh --seed
php artisan serve
```
Open http://127.0.0.1:8000. Run tests with `php artisan test`. `migrate:fresh` erases the database, so use it only for first setup.
SQLite is the default; for MySQL or PostgreSQL, change the `DB_` settings in `.env`.

## REST API
| Method | Endpoint |
|---|---|
| GET | `/api/categories` |
| GET, POST | `/api/transactions` |
| GET, PUT, PATCH, DELETE | `/api/transactions/{id}` |
| GET | `/api/reports/monthly?month=2026-11` |

PUT needs all fields; PATCH accepts any subset.

## Testing
5 feature tests (19 checks) passed on the Laravel 10.x source with PHP 8.3. A fresh Composer install of a newer Laravel version has not been tested.

## Limitations
- No login or API authentication: run it locally only.
- Single user, rupees only, no bank import.
- The workbook uses one budget per category; the app stores budgets per month.

## Screenshots
![Dashboard](screenshots/dashboard-november.png)
![Transactions](screenshots/transactions.png)
![API report](screenshots/api-monthly-report.png)
