# ONB-02 — Infrastructure Discovery & Baseline

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-ONB-02-SOP-001 |
| Version | 1.1.0 |
| Status | DRAFT — NOT EFFECTIVE |
| Document owner | IT Service Management |
| Process owner | As assigned in the approved Process RACI / customer service pack |
| Prepared by | IT Service Management |
| Reviewer | Pending formal assignment |
| Approver | Pending delegated approval |
| Effective date | Pending approval |
| Next review date | Before effective date, then at least annually or after material change |
| Classification | Internal — apply customer classification where stricter |
| Controlled master | MSTAR_SOURCE repository, approved branch/release |
| Distribution | Authorized service personnel and designated customer stakeholders |

> This document is a controlled draft. It must not be used as an effective production instruction until ownership, review, approval, customer-specific scope/authority/SLA, training and effective date are completed.


**Document ID:** MSTAR-ITOS-ONB-02-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Process owner:** Refer to the process RACI and customer-specific service pack.  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

**Purpose/trigger:** create verified CMDB and dependency baseline before steady-state support.

**RACI:** Technical Lead A; Engineer R; Service Manager C; Configuration Owner R for CMDB quality; customer system owner C/approver for access.

**Inputs:** written authorization, scope, architecture, asset exports, approved discovery tools, customer contacts, maintenance windows, data handling rules.

**Flow:** `Authorize → collect records → discover → validate → reconcile → publish baseline`.

**Procedure:**
1. Confirm discovery scope, methods, source systems, allowed credentials, windows, prohibited activity and stop contact.
2. Collect customer inventory and diagrams before active discovery.
3. Discover in-scope devices/services using approved read-only methods; record tool, date and source.
4. Create CI records with unique ID, hostname, IP/FQDN, category, site, model/version, owner, criticality, lifecycle, warranty, support and service relationship.
5. Map relationships among business service, application, identity, network, compute, storage, backup and suppliers.
6. Compare discovered records to customer inventory; resolve duplicates and stale entries.
7. Mark unknown ownership, unsupported versions, EOL, capacity risk, single points of failure and missing monitoring as findings.
8. Obtain customer owner validation; publish baseline version and known limitations.
9. Assign CMDB owner and review frequency.

**Controls/evidence:** no unauthorized scans; no secret values in CMDB; access is least privilege. Evidence: FRM-006, authorization, discovery log, reconciliation, dependency map, customer validation. KPI: critical CI verification %, relationship completeness, stale CI rate.

---

## Document approval record
| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone process SOP extracted from lifecycle SOP pack | Pending | Pending | Pending | Draft |

**Operational use condition:** this SOP becomes effective only after the process owner approves it, customer-specific scope/authority/SLA are configured, the designated system of record is identified and affected staff are trained.

## Related forms and records
FRM-006 — Infrastructure Inventory; FRM-008 — Risk & Gap Register; CMDB baseline.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Trigger and entry criteria
An accepted onboarding handover and approved discovery scope/methods are available; customer owner and access authorization are confirmed.

## Exit gate
Discovery is complete when in-scope CIs, ownership, service relationships, dependencies, source confidence and gaps are recorded, customer owners validate the baseline, and unresolved risks have owners and due dates.


## Escalation and exception handling
Escalate inaccessible or out-of-scope assets, discovery method restrictions, material inventory conflicts, unsupported platforms, missing CI owners, critical dependency uncertainty or security findings to the Service Manager and customer system owner. Stop active discovery if authorization or safe method is unclear; record limitation and risk rather than bypassing controls.


## Process Flowchart

```mermaid
flowchart TD
 A[Authorize scope<br/>and methods] --> B[Collect<br/>customer<br/>inventory]
 B --> C[Discover and<br/>record CIs]
 C --> D[Map service<br/>dependencies]
 D --> E[Reconcile and<br/>validate with<br/>owners]
 E --> F[Publish CMDB<br/>baseline and<br/>gaps]
```


## Embedded Controlled Forms — Applicable to This SOP


**Common record metadata (complete for every form instance):** Record ID: ____ | Customer/Service: ____ | Process ID: ____ | Date/Time/Time zone: ____ | Prepared by: ____ | Reviewed by: ____ | Approved by: ____ | Status: ____ | Classification: ____ | Evidence reference: ____ | Version/Retention reference: ____.

**Information protection:** enter only approved reference IDs for credentials or secrets. Never record passwords, tokens, private keys, recovery codes or actual customer secrets in this form. Store evidence only in the designated approved system of record.


The following form templates are embedded here so the operator can complete the required record without navigating to a separate file. The central FRM library remains the master template register. Create a controlled record for each transaction and retain it in the designated system of record.

## FRM-006 — Infrastructure Inventory
CI ID / customer / site:  
Category / hostname / asset tag:  
IP / FQDN / VLAN / location:  
Manufacturer / model / version:  
Owner / support contact:  
Business service / criticality:  
Lifecycle / warranty / support end date:  
Dependencies / upstream / downstream:  
Monitoring / backup / security coverage:  
Source / last verified / verifier / confidence:

---

## FRM-008 — Risk & Gap Register
Risk ID / customer / service / CI:  
Cause:  
Uncertain event:  
Impact:  
Likelihood / inherent rating:  
Existing controls:  
Residual rating:  
Treatment: Avoid / Mitigate / Transfer / Accept  
Compensating controls:  
Owner / approver / due date / expiry:  
Status / evidence / closure verification:


## Documented Information, Records and Retention

For every execution, retain the source request, identity and scope validation, approvals, timestamped execution record, verification result, customer communication, exception/CAPA reference and closure evidence. Records must be attributable, legible, retrievable, protected against unauthorized alteration, classified and retained/disposed of under the approved records-retention schedule and customer contract. The designated system of record and record owner must be stated in the customer service pack. Do not store passwords, tokens, private keys, recovery codes or other secrets in this SOP, forms, Git, tickets, spreadsheets or chat.

## Nonconformity, Exception and Corrective Action (CAPA)

Record each deviation or control failure with a unique reference, requirement breached, facts/evidence, impact and risk, containment, root-cause analysis proportionate to severity, corrective action, accountable owner, due date, approver, effectiveness check and closure evidence. Exceptions must be risk-assessed, approved by the authorized role, time-bound, assigned compensating controls and reviewed before expiry. Critical security, privacy, safety or service-continuity events must be escalated immediately through the approved incident route.

## Competence, Communication and Operational Readiness

Personnel performing this SOP must have role-appropriate competence, access authorization and training. The Process Owner must communicate revisions, assess training impact, retain attendance/competence evidence and ensure staff use the current controlled version. No person may perform an activity solely on the basis of this document if required authorization or competence is absent.

## Review, Change Control and Approval

The Process Owner reviews this SOP at least annually and after material service, contract, technology, legal, security, audit or incident changes. Changes require version history, impact assessment, review, delegated approval, communication and training before the effective date. Obsolete copies must be withdrawn or clearly marked obsolete.

### Approval and Revision Record

| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone SOP | Pending | Pending | Pending | Superseded draft |
| 1.1.0 | 2026-12-13 | Added ISO-style document control, embedded process flowchart/forms where mapped, records, CAPA, competence and release controls | ITSM | Pending | Pending | Draft |

## Release Gate

This SOP may become effective only after: (1) named Process Owner, reviewer and approver are assigned; (2) RACI and approval authority are validated; (3) customer contract, scope, service hours and SLA/OLA are mapped; (4) applicable FRM fields and system of record are confirmed; (5) security/privacy/legal/finance reviews are completed where applicable; (6) pilot or walkthrough evidence is accepted; (7) affected personnel are trained; and (8) the approver records the effective date.
