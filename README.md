# Inspire ERP — Master Development Plan

## Project Goal

Build a fast, modern, shared-hosting-friendly ERP for an overseas recruitment & employment agency.

The ERP will manage the complete candidate lifecycle:

`Registration → Documents → Interview → Medical → MOL/Work Permit → Visa → Labour/FEIMS → Ticket → Deployment`

It will also manage:

- Overseas companies / employers
- Demands / lot numbers / jobs
- Candidate sourcing by PRO
- Candidate document verification
- Candidate payments
- Expenses
- Receipts
- PRO commissions
- Management approvals
- Reports
- Audit logs
- Backups

---

## Locked User Roles

Only these 6 roles will be used in V1:

1. **Reception**
2. **PRO**
3. **Documentation**
4. **Account**
5. **Head**
6. **Superuser**

### Role summary

| Role | Primary Responsibility |
|---|---|
| Reception | Register candidates and upload initial documents |
| PRO | Source/manage candidates and assign demand/job |
| Documentation | Verify documents and process Medical, MOL, Visa, Labour and Deployment |
| Account | Payments, receipts, expenses, commissions and finance reports |
| Head | MD/Chairperson/Director dashboard, reports and approvals |
| Superuser | Full system administration, users, settings, audit and backup management |

---

## Locked Technology Stack

See [`STACK.md`](STACK.md).

Core stack:

- Laravel 13
- PHP 8.4/8.5
- MySQL 8
- Blade
- Alpine.js
- Tailwind CSS
- Fetch/AJAX
- Vite
- Laravel Database Queue
- Laravel Scheduler + cPanel Cron
- Nest Nepal Cloud Babaal
- Private live document storage
- Google Drive independent backup

---

## Build Order

Follow the phase files in this exact order:

1. [`PHASE_01_LOCAL_SETUP.md`](PHASE_01_LOCAL_SETUP.md)
2. [`PHASE_02_PROJECT_FOUNDATION.md`](PHASE_02_PROJECT_FOUNDATION.md)
3. [`PHASE_03_AUTH_ROLES_SECURITY.md`](PHASE_03_AUTH_ROLES_SECURITY.md)
4. [`PHASE_04_MASTER_DATA.md`](PHASE_04_MASTER_DATA.md)
5. [`PHASE_05_COMPANIES_DEMANDS.md`](PHASE_05_COMPANIES_DEMANDS.md)
6. [`PHASE_06_CANDIDATES.md`](PHASE_06_CANDIDATES.md)
7. [`PHASE_07_DOCUMENTATION.md`](PHASE_07_DOCUMENTATION.md)
8. [`PHASE_08_PROCESSING_DEPLOYMENT.md`](PHASE_08_PROCESSING_DEPLOYMENT.md)
9. [`PHASE_09_ACCOUNTS.md`](PHASE_09_ACCOUNTS.md)
10. [`PHASE_10_DASHBOARDS_REPORTS.md`](PHASE_10_DASHBOARDS_REPORTS.md)
11. [`PHASE_11_AUDIT_BACKUP.md`](PHASE_11_AUDIT_BACKUP.md)
12. [`PHASE_12_TEST_OPTIMIZE_DEPLOY.md`](PHASE_12_TEST_OPTIMIZE_DEPLOY.md)

See [`ROADMAP.md`](ROADMAP.md) for the overall milestone view.

---

## V1 Completion Definition

V1 is complete when the agency can do the following without relying on Excel for the main candidate process:

1. Reception or PRO creates a candidate.
2. Candidate receives an automatic Candidate ID.
3. Candidate is assigned to a company, demand and job.
4. Documents are uploaded.
5. Documentation verifies/rejects documents.
6. Medical, MOL, Visa and Labour status are tracked.
7. Account records candidate payments and expenses.
8. Receipt is generated.
9. Ticket/deployment is recorded.
10. Head can view operational and finance dashboards.
11. Important actions are written to the audit log.
12. Candidate documents and database backups are protected.

---

## Development Rule

Do **not** build everything at once.

Finish each phase, test it, commit it to Git, then move to the next phase.

The first working milestone should be:

`Login → Add Candidate → Save to MySQL → Search Candidate → Open Candidate Profile`

That becomes the base of everything else.
