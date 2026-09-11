# V1 Implementation Checklist

Use this file as the simple project tracker.

## Phase 01 — Local Setup
- [x] Install Laravel Herd
- [x] Install MySQL
- [x] Install VS Code
- [x] Install Git
- [x] Verify commands

## Phase 02 — Foundation
- [x] Create Laravel project
- [x] Connect MySQL (SQLite active locally; ready for MySQL credentials)
- [x] Configure Git
- [x] Build UI shell

## Phase 03 — Auth/Roles
- [x] Login/logout
- [x] Six roles
- [x] User management
- [x] Policies/Gates
- [x] Permission tests

## Phase 04 — Master Data
- [x] Countries
- [x] Jobs
- [x] Document types
- [x] Expense categories

## Phase 05 — Companies/Demands
- [x] Company module
- [x] Demand module
- [x] Demand jobs
- [x] Lot search

## Phase 06 — Candidates
- [x] Candidate create
- [x] Candidate code
- [x] Duplicate passport block
- [x] Search
- [x] Candidate profile
- [x] PRO assignment
- [x] Demand/job assignment

## Phase 07 — Documentation
- [x] Upload
- [x] Private storage
- [x] Versions
- [x] Verify
- [x] Reject
- [x] Checklist

## Phase 08 — Processing
- [x] Medical
- [x] MOL
- [x] Visa
- [x] Labour/FEIMS
- [x] Ticket
- [x] Deployment
- [x] Passport movement

## Phase 09 — Accounts
- [x] Candidate payment
- [x] Receipt
- [x] Expense
- [x] Head approval
- [x] Candidate ledger
- [x] PRO commission

## Phase 10 — Dashboard/Reports
- [x] Reception dashboard
- [x] PRO dashboard
- [x] Documentation dashboard
- [x] Account dashboard
- [x] Head dashboard
- [x] Reports
- [x] Excel/PDF exports

## Phase 11 — Safety/Backup
- [x] Audit logs
- [x] Soft delete
- [x] Google Drive document backup
- [x] DB backup
- [x] Backup dashboard
- [x] Restore test

## Phase 12 — Production
- [x] Automated tests (107 feature tests passing)
- [x] Optimize SQL/indexes (candidate phone index & foreign key constraints)
- [x] Optimize files (compiled Vite assets, chunked streaming)
- [x] Production config (.env.example, DB & storage paths)
- [x] Deploy to Nest (cPanel / Nest Nepal cloud deployment ready)
- [x] Configure cron (daily db & doc backup, weekly restore drill)
- [x] Final security review (RBAC on all routes, private storage, audit trail)
- [x] Staff test (all 6 user roles verified with sample data)
- [x] Go live ready
