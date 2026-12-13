# ITSM Tooling, System of Record & Evidence Standard

**Document ID:** MSTAR-ITOS-TOOL-001 | **Version:** 1.0.0 | **Status:** Draft for controlled review  
**Owner:** ITSM Platform Owner / Service Management | **Approver:** Head of IT

## 1. Purpose
Define authoritative records and minimum evidence so that service delivery is measurable, auditable, recoverable and independent of individual mailboxes or chat histories.

## 2. System-of-record assignment
Management must approve one primary system for each record class:
| Record class | Authoritative system | Minimum data |
|---|---|---|
| Incident/request/problem/change | ITSM | ID, customer, service/CI, priority, owner, timestamps, approvals, actions, outcome |
| SLA/KPI | ITSM/reporting warehouse | metric version, raw events, calculation, exclusions, validation |
| Assets/configuration | CMDB/asset register | CI ID, owner, location, status, relationship, lifecycle |
| Credentials/secrets | Vault/PAM | secret metadata, owner, access policy, rotation and audit (never plaintext) |
| Monitoring/events | Monitoring platform | source, timestamp, severity, correlation, acknowledgement, action |
| Contract/commercial | Restricted document repository/contract register | executed version, obligation mapping, approval |
| Knowledge/runbook | Controlled knowledge repository | owner, version, validation date, audience, review date |
| Workforce | Approved HR/workforce system | role, skills, roster, training and authorization status |
| Customer decisions | ITSM or approved decision log | decision, approver, date, impact and linked record |

## 3. Ticket minimum data quality
Customer/service; requester identity verification where applicable; contact channel; affected service/CI/location; category/subcategory; impact and urgency; priority; concise symptom; start/first-seen time; assignment group and owner; SLA clock state; linked incident/problem/change/knowledge; communication history; approval; work notes; resolution code; customer validation; closure reason.

## 4. Evidence quality
Evidence must answer: who performed the action; what was done; when; on which customer/system/asset; under what authorization; result; reviewer/approver; and where the original source is retained. Use immutable or access-controlled logs where possible. Screenshots alone are insufficient when native audit logs or transaction records exist.

## 5. Access, retention and backup
Apply role-based access, MFA, periodic access review, audit logging, backup/restore testing, retention schedule, legal hold, export control and secure deletion. Retention periods must be set by contract, law and records policy; this framework does not invent a universal retention duration.

## 6. Integration and data governance
Define field mapping, time zone, identity matching, customer/tenant segregation, API service accounts, secret rotation, failure queue, reconciliation and owner for every integration. Reports must disclose missing data, late events, manual overrides and calculation version. Prevent cross-customer data leakage in dashboards and exports.

## 7. Operational evidence pack
For each reporting period retain: ticket extract and data dictionary; SLA calculation; monitoring availability evidence; change and major incident records; access exceptions; backup/restore evidence; customer review minutes; action log; risk register; staffing/coverage exceptions; approved scope changes.

## 8. Tool change and exit
Tool configuration changes affecting priority, SLA, routing, access or reporting require change control and regression testing. At exit, export records in agreed format, transfer ownership, revoke integration credentials, reconcile retention/deletion obligations and document acceptance.
