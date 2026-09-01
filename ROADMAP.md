# Manpower ERP — Development Roadmap

## Phase Overview

| Phase | Main Goal | Deliverable |
|---|---|---|
| 01 | Local Setup | Working Laravel/MySQL environment |
| 02 | Foundation | Project shell, Git, UI structure |
| 03 | Auth & Roles | Login + six-role access control |
| 04 | Master Data | Countries, jobs, document/expense types |
| 05 | Companies & Demands | Employer, lot and job management |
| 06 | Candidates | Candidate registration/search/profile |
| 07 | Documentation | Upload, versions, verification |
| 08 | Processing | Medical, MOL, Visa, Labour, Deployment |
| 09 | Accounts | Payments, receipts, expenses, approvals |
| 10 | Dashboard & Reports | Head dashboard and operational reports |
| 11 | Audit & Backup | Logs, soft delete, Drive backup, DB backup |
| 12 | Production | Tests, optimization and Nest deployment |

---

# Milestone A — Foundation

Complete Phases 01–03.

Expected result:

- App opens locally
- Login works
- Six roles exist
- Sidebar changes according to role
- Superuser can create/disable staff accounts

---

# Milestone B — Recruitment Core

Complete Phases 04–06.

Expected result:

- Countries/jobs configured
- Company created
- Demand created
- Candidate created
- Duplicate passport blocked
- Candidate searchable instantly
- Candidate profile opens

This is the first major usable milestone.

---

# Milestone C — Documentation Core

Complete Phases 07–08.

Expected result:

- Candidate documents uploaded
- Documentation can verify/reject
- Document versions retained
- Medical/MOL/Visa/Labour tracked
- Candidate timeline visible
- Deployment/ticket recorded

---

# Milestone D — Finance Core

Complete Phase 09.

Expected result:

- Candidate payments
- Receipts
- Expenses
- Expense approvals
- Candidate ledger
- PRO commission records
- Basic finance summaries

---

# Milestone E — Management System

Complete Phase 10.

Expected result:

- Head dashboard
- Demand summary
- PRO performance
- Candidate reports
- Finance reports
- Excel/PDF exports

---

# Milestone F — Safe Production ERP

Complete Phases 11–12.

Expected result:

- Audit logs
- Soft delete
- Google Drive independent backup
- Daily DB backup
- Backup failure notifications
- Permission tests
- Performance optimization
- Production deployment on Nest Nepal

---

# V2 — Only After V1 Is Stable

Do not start these until staff have used V1:

- Passport OCR / MRZ
- QR/barcode passport tracking
- Candidate portal
- WhatsApp notifications
- SMS notifications
- Excel bulk import
- Advanced report builder
- Automatic CV generation
- Country-specific smart checklists
- Object storage migration
- Redis
- Octane
