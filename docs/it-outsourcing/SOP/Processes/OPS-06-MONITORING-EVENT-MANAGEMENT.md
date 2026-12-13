# OPS-06 — Monitoring & Event Management

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-OPS-06-SOP-001 |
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


**Document ID:** MSTAR-ITOS-OPS-06-SOP-001  
**Version:** 1.1.0 | **Status:** Draft for controlled review  
**Process owner:** Monitoring Lead | **Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [RACI](../06-PROCESS-RACI-MATRIX.md)

## 1. Purpose, scope and trigger
Detect and qualify service events early, route actionable events to the correct owner and maintain trustworthy telemetry. Applies only to customer assets/services explicitly included in the approved monitoring scope. Trigger: onboarding, new CI, alert, threshold change, monitoring failure or service change.

## 2. Roles and authority
Monitoring Lead is accountable for coverage and event quality; NOC/Engineer operates and triages; Service Desk creates/updates incidents; Technical Lead owns remediation; Service Manager owns customer impact and SLA; Security owns security event response; customer system owner authorizes monitoring scope and material changes. Monitoring access does not imply authority to modify the monitored system.

## 3. Inputs and prerequisites
Approved monitoring scope and service map; CI owner and criticality; approved credentials/agent/API method; network/security approval; maintenance calendar; threshold/runbook; routing and on-call matrix; customer SLA and event severity model.

## 4. Procedure
1. Register each monitored CI/service, owner, environment, location, business criticality, data classification and support tower.
2. Confirm written authorization, monitoring method, permitted ports/protocols, account permissions, collection frequency and data destination.
3. Configure secure credentials, TLS where supported, tenant separation, least privilege, collector health and secret rotation.
4. Define metric/event, threshold, severity, duration, deduplication, correlation, suppression, maintenance window and notification route.
5. Test event generation, alert delivery, acknowledgement, ticket creation, escalation and recovery/clear event; retain test evidence.
6. Triage each event: validate source/time, affected CI, dependency, maintenance window, duplicate/flapping status and business impact.
7. For actionable impact, create/link incident, set priority using customer matrix, assign resolver and preserve event reference.
8. For security indicators, suspected compromise or data exposure, invoke security incident response immediately; do not treat as routine infrastructure alert.
9. Track acknowledgement and action; escalate missed acknowledgement, unowned critical event, collector failure or SLA risk.
10. Close event only after condition clears or documented disposition; link incident/change/problem and record root cause or false-positive reason.
11. Review noisy alerts, unmonitored critical assets, stale credentials, collector capacity and coverage gaps at least monthly.
12. Change thresholds, routing, suppression or monitoring scope through controlled change; every suppression has owner, reason, start, expiry and compensating detection.

## 5. Controls and exceptions
No monitoring outside approved scope. Never embed secrets in alert payloads. Suppression must expire automatically or be reviewed. Collector outage is itself an event. Any critical CI without monitoring requires documented risk acceptance and alternate detection. Customer-requested monitoring exclusions must be recorded with owner and impact.

## 6. Evidence and records
Monitoring coverage matrix; CI-to-service map; authorization; configuration baseline; alert test; event/alert history; suppression register; incident links; collector health; monthly coverage review; approved change.

## 7. Measures and review
Critical CI coverage; alert acknowledgement; actionable-alert ratio; false-positive/flapping rate; time in unmonitored state; collector availability; missed/late escalations. Targets and clock rules are customer-specific. Review operational exceptions daily and coverage/noise monthly.

## 8. Exit gate
Event is closed only when condition clears or disposition is approved, related incident/change is linked, owner and customer communication are recorded, and any monitoring gap has an accountable action.


## Related forms and records
FRM-025 — Monitoring Coverage & Alert Matrix; monitoring event history and linked incident records.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Process Flowchart

```mermaid
flowchart TD
 A[Define scope<br/>and metrics] --> B[Configure<br/>secure<br/>collection and<br/>thresholds]
 B --> C[Test alert and<br/>routing]
 C --> D[Detect and<br/>correlate event]
 D --> E{Actionable<br/>impact?}
 E -- No --> F[Tune / suppress<br/>with expiry]
 E -- Yes --> G[Create incident<br/>and assign]
 G --> H[Track<br/>acknowledgement<br/>and resolution]
```


## Embedded Controlled Forms — Applicable to This SOP


**Common record metadata (complete for every form instance):** Record ID: ____ | Customer/Service: ____ | Process ID: ____ | Date/Time/Time zone: ____ | Prepared by: ____ | Reviewed by: ____ | Approved by: ____ | Status: ____ | Classification: ____ | Evidence reference: ____ | Version/Retention reference: ____.

**Information protection:** enter only approved reference IDs for credentials or secrets. Never record passwords, tokens, private keys, recovery codes or actual customer secrets in this form. Store evidence only in the designated approved system of record.


Complete and retain the applicable controlled record in the designated system of record. The central FRM library remains the master template register.

## FRM-025 — Monitoring Coverage & Alert Matrix
Customer / service / CI / criticality / owner:  
Metric or event / collection method / frequency:  
Threshold / severity / duration / deduplication:  
Maintenance window / suppression reason / expiry:  
Collector / credential reference / least privilege / encryption:  
Alert route / resolver group / on-call owner:  
Incident creation rule / SLA relationship:  
Test case / delivery result / acknowledgement evidence:  
Coverage gap / risk / alternate detection / owner:  
Last validation / next review:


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
