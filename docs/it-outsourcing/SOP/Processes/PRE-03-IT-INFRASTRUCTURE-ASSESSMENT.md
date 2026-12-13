# PRE-03 — IT Infrastructure Assessment

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-PRE-03-SOP-001 |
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


**Document ID:** MSTAR-ITOS-PRE-03-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Process owner:** Refer to the process RACI and customer-specific service pack.  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

### Purpose, scope and trigger
Establish a factual current-state baseline, operational risks and transition effort. Trigger: before proposal where access is authorized, or before onboarding baseline.

### RACI
| Activity | Service Manager | Technical Lead | Engineer | Security Owner | Customer System Owner |
|---|---|---|---|---|---|
| Approve assessment scope | A | R | I | C | A* |
| Perform discovery | I | A | R | C | C |
| Assess security/control gaps | C | R | C | A | C |
| Validate findings | A | R | C | C | A* |

### Inputs and prerequisites
Written authorization; scope/ROE; customer contacts; architecture/inventory; maintenance windows; safe discovery method; data-handling instructions; NDA/contract where applicable.

### Workflow
```mermaid
flowchart TD
 A[Authorization<br/>and scope] --> B[Collect<br/>existing<br/>documentation]
 B --> C[Approved<br/>discovery and<br/>interviews]
 C --> D[Validate assets<br/>and<br/>dependencies]
 D --> E[Assess<br/>lifecycle,<br/>capacity,<br/>resilience and<br/>security]
 E --> F[Rate findings<br/>and remediation]
 F --> G[Customer<br/>fact-check]
 G --> H[Issue baseline<br/>and risk<br/>register]
```

### Work instructions
1. Confirm written authorization, permitted systems, source IPs/tools, methods, time windows, prohibited tests, data handling and emergency stop contact.
2. Collect existing network diagrams, asset lists, contracts, warranties, cloud subscriptions, backup reports, monitoring and known issue logs.
3. Inventory WAN/ISP, routers/firewalls, switches, Wi-Fi, VLAN/IP, DNS/DHCP, servers, virtualization, storage, endpoints, MDM, cloud/SaaS, identity, applications, databases and security tools.
4. Record CI ID, hostname, IP/FQDN, site, owner, model/version, lifecycle, warranty/support, criticality, business service and source/date/confidence.
5. Map dependencies: user → endpoint → network → identity → application → database/compute/storage → provider/supplier.
6. Review capacity, EOL/EOS, patch posture, configuration backup, redundancy, single points of failure, privileged access, logging, endpoint protection and monitoring.
7. Review backup scope, retention, offsite/immutable design where applicable, restore test evidence, RPO/RTO and DR dependencies.
8. Classify findings by impact, likelihood, exposure, evidence confidence and remediation urgency; separate fact from assumption.
9. Estimate transition effort, unsupported components, supplier dependencies and mandatory remediation before service acceptance.
10. Review factual accuracy and limitations with customer system owner; record disagreements without silently changing evidence.
11. Issue baseline report, diagrams, inventory, risk/gap register and recommended actions.

### Controls and evidence
No scanning, penetration testing, exploit validation, password testing, configuration changes or disruptive discovery without explicit authorization. Use read-only methods where possible. Do not export secrets or unnecessary personal data. Evidence: FRM-003/006, authorization, discovery log, sanitized outputs, diagrams, risk register and customer review record.

### SLA/OLA, escalation and closure
Assessment schedule is agreed per engagement. Stop and escalate if scope/authorization is unclear, service stability is threatened or sensitive data is encountered. Closure requires findings review and limitations acknowledgement.

### KPIs and records
Asset verification coverage; critical dependency coverage; high-risk findings with owners; assessment rework due to inaccurate baseline. Records: inventory, topology, assessment report, risk register.

---

---

## Document approval record
| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone process SOP extracted from lifecycle SOP pack | Pending | Pending | Pending | Draft |

**Operational use condition:** this SOP becomes effective only after the process owner approves it, customer-specific scope/authority/SLA are configured, the designated system of record is identified and affected staff are trained.

## Related forms and records
FRM-003 — Infrastructure Assessment; FRM-008 — Risk & Gap Register.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.
## Exit gate
Assessment closes when findings are fact-checked with the customer, evidence and limitations are recorded, critical risks have owners/treatment, and the baseline report is delivered and acknowledged.


## Embedded Controlled Forms — Applicable to This SOP


**Common record metadata (complete for every form instance):** Record ID: ____ | Customer/Service: ____ | Process ID: ____ | Date/Time/Time zone: ____ | Prepared by: ____ | Reviewed by: ____ | Approved by: ____ | Status: ____ | Classification: ____ | Evidence reference: ____ | Version/Retention reference: ____.

**Information protection:** enter only approved reference IDs for credentials or secrets. Never record passwords, tokens, private keys, recovery codes or actual customer secrets in this form. Store evidence only in the designated approved system of record.


The following form templates are embedded here so the operator can complete the required record without navigating to a separate file. The central FRM library remains the master template register. Create a controlled record for each transaction and retain it in the designated system of record.

## FRM-003 — Infrastructure Assessment
Authorization reference / scope / permitted methods:  
Assessment date / assessor / customer contact:  
Asset/service / CI:  
Current state / source / confidence:  
Finding / evidence:  
Impact / likelihood / risk rating:  
Security / lifecycle / capacity / resilience implications:  
Recommendation / mandatory remediation:  
Owner / due date / residual risk approver:  
Limitations / customer acknowledgement:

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
