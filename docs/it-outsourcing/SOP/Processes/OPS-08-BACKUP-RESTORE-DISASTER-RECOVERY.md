# OPS-08 — Backup, Restore & Disaster Recovery

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-OPS-08-SOP-001 |
| Version | 1.1.0 |
| Status | DRAFT — NOT EFFECTIVE |
| Document owner | IT Service Management |
| Process owner | As assigned in approved Process RACI / customer service pack |
| Reviewer / Approver | Pending formal assignment / delegated approval |
| Effective date | Pending approval |
| Review cycle | At least annually and after material change |
| Classification | Internal — apply stricter customer classification |
| Controlled master | MSTAR_SOURCE repository, approved release |

> Controlled draft only; not effective until ownership, review, approval, customer-specific scope/authority/SLA, training and effective date are completed.


**Document ID:** MSTAR-ITOS-OPS-08-SOP-001  
**Version:** 1.1.0 | **Status:** Draft for controlled review  
**Process owner:** Backup/DR Owner | **Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [RACI](../06-PROCESS-RACI-MATRIX.md)

## 1. Purpose, scope and trigger
Protect recoverability of contracted workloads and data, and demonstrate recovery against customer-approved objectives. Trigger: onboarding, backup job failure, restore request, material workload change, disaster declaration or scheduled recovery exercise.

## 2. Roles and authority
Backup/DR Owner is accountable for design and evidence; backup operator executes; Security governs backup-plane access and data protection; Service Manager coordinates service/SLA; customer data/service owner approves recovery priority, restore target and business acceptance; only designated authority may declare DR invocation.

## 3. Inputs and prerequisites
Workload/CI inventory; data owner/classification; agreed RPO/RTO; retention and legal hold; backup scope/exclusions; architecture and dependencies; encryption/key ownership; recovery runbook; restore authorization; test schedule; supplier responsibilities.

## 4. Procedure
1. Classify each workload and dataset; identify owner, criticality, dependencies, data location and contractual scope.
2. Agree RPO, RTO, retention, backup frequency, restore priority, application consistency, exclusions and responsibility boundaries with customer.
3. Document backup topology, copy locations, encryption, immutable/offline protection where appropriate, access segregation, key recovery and monitoring.
4. Protect backup administration plane with named identities, MFA, least privilege, separate credentials and audit logs.
5. Configure job schedules, capacity thresholds, failure notifications, retention and deletion controls; test alert routing.
6. Monitor job outcomes and storage/capacity daily or at contract-defined cadence; investigate failures, missed windows, suspicious deletion and replication lag.
7. For restore, verify requester authority, dataset, point-in-time, target, purpose, data classification, overwrite risk and approval.
8. Restore first to an isolated or approved target where feasible; prevent accidental overwrite of production.
9. Validate integrity, malware/security status where applicable, application consistency, permissions, sample records and business function with data owner.
10. Record actual restore point, request/approval, start/end, elapsed time, data loss window, achieved RPO/RTO and validation result.
11. Maintain DR runbook with decision authority, communications, dependencies, alternate access, supplier contacts, recovery order and return-to-normal plan.
12. Exercise restore and DR scenarios at risk/contract-defined intervals; capture observations, gaps, owners and retest evidence.

## 5. Controls and exceptions
Successful backup jobs do not prove recoverability. No production overwrite without explicit authorization and rollback plan. Restored data retains original classification and access controls. Backup failure affecting an agreed objective is escalated as service risk/incident. RPO/RTO targets must not be invented where contract is silent; obtain customer decision.

## 6. Evidence and records
Backup matrix; job history; failure tickets; access audit; restore request and approval; restore logs; integrity/business validation; RPO/RTO result; DR exercise report; corrective action and risk acceptance.

## 7. Measures and review
Backup success by workload; coverage; restore-test pass rate; achieved RPO/RTO; failed-job age; capacity headroom; unresolved recovery exceptions. Report backup and restore success separately.

## 8. Exit gate
Close restore only after data owner validates result and evidence is stored. Close DR exercise only after findings have owners and retest criteria. Any failed critical restore remains an open risk until formally treated.


## Related forms and records
FRM-014 — Backup/Restore Report; DR exercise record and RPO/RTO validation.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Process Flowchart

```mermaid
flowchart TD
 A[Define<br/>workload,<br/>RPO/RTO and<br/>retention] --> B[Configure and<br/>monitor backup]
 B --> C{Job successful?}
 C -- No --> D[Investigate and<br/>remediate]
 D --> B
 C -- Yes --> E[Schedule<br/>representative<br/>restore test]
 E --> F[Validate<br/>integrity and<br/>application]
 F --> G[Record achieved<br/>RPO/RTO and<br/>gaps]
 G --> H[DR exercise and<br/>improvement]
```


## Embedded Controlled Forms — Applicable to This SOP


**Common record metadata (complete for every form instance):** Record ID: ____ | Customer/Service: ____ | Process ID: ____ | Date/Time/Time zone: ____ | Prepared by: ____ | Reviewed by: ____ | Approved by: ____ | Status: ____ | Classification: ____ | Evidence reference: ____ | Version/Retention reference: ____.

**Information protection:** enter only approved reference IDs for credentials or secrets. Never record passwords, tokens, private keys, recovery codes or actual customer secrets in this form. Store evidence only in the designated approved system of record.


Complete and retain the applicable controlled record in the designated system of record. The central FRM library remains the master template register.

## FRM-014 — Backup & Restore Test
Workload / data owner / criticality:  
Backup policy / schedule / retention:  
Encryption / offsite / immutable controls:  
Job date / result / failure details:  
Restore authorization / test scope / safe target:  
Restore point / start / end / elapsed time:  
Integrity / application consistency / user validation:  
Achieved RPO / RTO vs target:  
Exceptions / corrective action / owner:  
Reviewer / customer acceptance / evidence:


## Documented Information, Records and Retention
Retain source request, identity/scope validation, approvals, timestamped execution, verification, customer communication, exception/CAPA and closure evidence. Records must be attributable, retrievable, protected, classified and retained under the approved schedule and contract. State system of record and record owner in the customer service pack. Never store passwords, tokens, private keys or recovery codes in SOPs, forms, Git, tickets, spreadsheets or chat.

## Nonconformity, Exception and Corrective Action (CAPA)
Record deviation/control failure, requirement, evidence, impact/risk, containment, root cause, corrective action, owner, due date, approver, effectiveness check and closure evidence. Exceptions require authorized approval, expiry and compensating controls. Escalate critical security, privacy, safety or continuity events immediately.

## Competence, Communication and Review
Personnel require role-appropriate competence, authorization and training. Review at least annually and after material service, contract, technology, legal, security, audit or incident changes. Changes require impact assessment, version history, review, delegated approval, communication and training before effective date. Withdraw obsolete copies.

### Approval and Revision Record
| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone SOP | Pending | Pending | Pending | Superseded draft |
| 1.1.0 | 2026-12-13 | ISO-style controls, embedded flow/forms and release controls | ITSM | Pending | Pending | Draft |

## Release Gate
Effective use requires named owner/reviewer/approver; validated RACI/authority; customer scope, contract and SLA/OLA mapping; approved FRM/system of record; applicable specialist review; accepted pilot evidence; staff training; and recorded effective date. Until then this SOP remains Draft.
