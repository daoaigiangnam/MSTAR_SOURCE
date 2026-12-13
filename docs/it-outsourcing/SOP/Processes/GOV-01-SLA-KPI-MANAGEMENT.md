# GOV-01 — SLA & KPI Management

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-GOV-01-SOP-001 |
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


**Document ID:** MSTAR-ITOS-GOV-01-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

**Purpose/trigger:** measure service performance against signed obligations and internal operational targets. **RACI:** Service Manager A; ITSM/Data Owner R; Process Owners R; Finance/Quality C; customer service owner C/A for contractual acceptance.

**Procedure:**
1. Maintain metric register with name, type (contractual SLA or internal KPI/OLA), definition, owner, formula, numerator, denominator, priority, scope, calendar, time zone, start/stop events, pauses, exclusions, source and target approval.
2. Transcribe contractual target and clock rules from signed agreement; never infer missing terms.
3. Configure ITSM clocks and test representative P1-P4, after-hours, pause, reopen and customer-dependency cases.
4. Close reporting period; extract immutable raw data from authoritative system; preserve query/version.
5. Validate duplicates, missing timestamps, incorrect priority, invalid pauses, reopened records, excluded tickets and source outages.
6. Calculate results by customer/service/priority; show sample size and data-quality exceptions.
7. Compare to target; identify breach, near miss, trend and root cause; distinguish supplier/customer dependency from provider-controlled cause without hiding total service impact.
8. Assign corrective actions with owner/due date; review with customer; retain approval and report version.

**Controls:** denominator/exclusions must be disclosed; no changing formula after period close without versioned restatement. **KPIs:** data completeness, scorecard on-time, metric disputes, SLA breaches and repeat breach. **Records:** KPI dictionary, raw extract, calculation workbook/query, validation sign-off, scorecard.

---
**Approval:** Process Owner [Pending] | Reviewer [Pending] | Approver [Pending] | Effective date [Pending].
**Use condition:** approve this SOP, configure customer-specific scope/authority/SLA, identify the system of record and train affected staff before operational use.

## Related forms and records
FRM-016 — SLA/KPI Scorecard; FRM-029 — KPI Data Quality & SLA Validation; raw source extract.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Exit gate
A reporting cycle is complete only when the metric definitions and contractual source clauses are confirmed, raw source data is preserved, calculations and exclusions are validated, the scorecard is independently reviewed where feasible, breaches/actions are assigned, disputes are logged and the approved report version is retained.


## Inputs and prerequisites
Executed contract/SLA schedule; approved metric dictionary and version; service calendar/timezone; ITSM/monitoring source data; priority and clock events; pause/exclusion rules; reporting cut-off; process-owner certification.


## Escalation and exception handling
Escalate suspected metric manipulation, missing or unreliable source data, disputed clock rules, unauthorized exclusions, repeated SLA breach, report delay or potential service credit to Service Manager, data owner, Account/Finance and customer governance. Do not certify a metric that cannot be reproduced; disclose the limitation and use a controlled restatement.


## Process Flowchart

```mermaid
flowchart TD
 A[Period close] --> B[Extract<br/>authoritative<br/>data]
 B --> C[Validate<br/>source, clock<br/>and exclusions]
 C --> D[Calculate<br/>metrics and<br/>sample sizes]
 D --> E[Review breach<br/>and data<br/>quality]
 E --> F[Approve<br/>scorecard and<br/>actions]
```


## Embedded Controlled Forms — Applicable to This SOP


**Common record metadata (complete for every form instance):** Record ID: ____ | Customer/Service: ____ | Process ID: ____ | Date/Time/Time zone: ____ | Prepared by: ____ | Reviewed by: ____ | Approved by: ____ | Status: ____ | Classification: ____ | Evidence reference: ____ | Version/Retention reference: ____.

**Information protection:** enter only approved reference IDs for credentials or secrets. Never record passwords, tokens, private keys, recovery codes or actual customer secrets in this form. Store evidence only in the designated approved system of record.


Complete and retain the applicable controlled record in the designated system of record. The central FRM library remains the master template register.

## FRM-016 — SLA/KPI Scorecard
Metric ID / definition / type SLA or internal KPI:  
Target / source / calendar / priority:  
Numerator / denominator / eligible sample:  
Compliant / non-compliant / excluded count:  
Result / rounding / reporting period:  
Exclusion reason / data quality issue:  
Trend / breach analysis / corrective action:  
Prepared by / independently validated by / approved by:

---

## FRM-029 — KPI Data Quality & SLA Validation
Customer / reporting period / metric ID / metric version:  
Contract clause / target / calendar / timezone:  
Source system / query / extraction timestamp:  
Population / numerator / denominator:  
Pause / exclusion / correction records:  
Duplicate / null / invalid timestamp checks:  
Sample validation / independent reviewer:  
Recalculated result / variance / explanation:  
Data quality limitation / impact on report:  
Certification / approval / restatement reference:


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
