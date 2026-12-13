# SOP Governance Standard — MSTAR IT Outsourcing

## 0. Document Control

| Field | Controlled value |
|---|---|
| Document ID | MSTAR-ITOS-SOP-STD-001 |
| Version | 1.1.0 |
| Status | DRAFT — NOT EFFECTIVE |
| Document owner | IT Service Management |
| Reviewer | Pending formal assignment |
| Approver | Service Director / delegated authority, pending approval |
| Effective date | Pending approval |
| Review cycle | Annual and upon material change |
| Classification | Internal |
| Controlled master | MSTAR_SOURCE repository, approved release |

> Internal controlled-document standard referencing relevant ISO 9001:2015, ISO/IEC 20000-1:2018 and ISO/IEC 27001:2022 practices where applicable. This does not constitute certification or a claim of conformity.


**Document ID:** MSTAR-ITOS-SOP-STD-001 | **Version:** 1.0.0 | **Status:** Draft  
**Owner:** IT Service Management | **Approver:** Service Director

## 1. Mandatory SOP structure
Every process SOP must contain: document control; purpose; scope; definitions; trigger/entry criteria; roles and RACI; inputs and authoritative sources; workflow; numbered work instructions; decision gates and controls; SLA/OLA and escalation; outputs and evidence; exceptions; KPIs; related records; training and review.

## 2. RACI and authority
Exactly one Accountable (A) per activity. Customer approvals remain with the customer role named in the customer authorization matrix. Internal approval never substitutes for customer authorization. Separate requester, approver and implementer for privileged/high-risk changes where practical. If separation is not possible, require independent post-review and record the compensating control.

## 3. Standard work-record lifecycle
**Request → Validate → Authorize → Assign → Execute → Verify → Communicate → Close → Review.**
No production action without a traceable work record and required authorization, except emergency action needed to protect life, safety, data or service; emergency work must be recorded and reviewed retrospectively under the approved emergency procedure.

## 4. Standard control requirements
- Verify customer, requester identity, authorization, service scope and affected CI.
- Apply least privilege, MFA, customer segregation and approved vault/PAM.
- Never store passwords, tokens, private keys or recovery codes in Git, ticket comments, chat, spreadsheets or SOPs.
- Record timestamp, operator identity, approvals, actions, result, validation and customer communication.
- Use approved maintenance windows and change controls for production-impacting work.
- Protect personal/customer data; collect minimum necessary evidence and redact secrets.
- Escalate suspected security/privacy events immediately through the designated channel.
- Keep evidence in the authoritative system with access and retention controls.

## 5. SLA/OLA configuration rule
For every metric define start/stop events, service calendar, time zone, priority, target, pause conditions, exclusions, data source, owner and reporting method. Contractual targets must be copied from the signed agreement and customer-specific SLA schedule. Internal targets are explicitly labeled OLA/internal and approved by management. Never infer or invent customer SLA.

## 6. Evidence acceptance criteria
Evidence is accepted only when it is attributable, timestamped, linked to customer/service/work ID, sufficient to demonstrate authorization and outcome, stored in approved location, and sanitized. A ticket marked “done” without test/result evidence does not satisfy closure control.

## 7. Exception handling
Record exception ID, customer, process, requirement bypassed, reason, risk/impact, compensating control, approver, owner, opened date, expiry, remediation date and closure evidence. Critical security, privacy, safety or continuity risks require escalation to authorized management/customer owner. No indefinite exception.

## 8. Process performance
Each process owner reviews compliance, aging exceptions, repeat failures, SLA/OLA performance and audit findings at least quarterly or more frequently according to risk. Changes to approved SOPs follow document control and training/communication before effective date.

## 9. Standard Mermaid lifecycle
```mermaid
flowchart TD
 A[Trigger / Request] --> B[Validate identity, scope and record]
 B --> C{Authorized and in scope?}
 C -- No --> D[Reject, clarify or route to change/commercial]
 C -- Yes --> E[Assess risk and assign owner]
 E --> F{Approval required?}
 F -- Yes --> G[Obtain approval]
 G --> H[Execute under approved procedure]
 F -- No --> H
 H --> I[Verify outcome and capture evidence]
 I --> J[Communicate and update records]
 J --> K[Close / review / improve]
```

## 10. Approval history
| Version | Date | Change | Author | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial SOP governance standard | ITSM | Pending | Pending | Draft |

## 11. Documented Information and Records Control
Each SOP must define record owner, authoritative system, classification, access, retrieval, retention and disposition. Evidence must be attributable, timestamped, linked to the customer/service/work item and protected from unauthorized alteration. Obsolete documents must be withdrawn or clearly marked.

## 12. Nonconformity and Corrective Action (CAPA)
Deviations and control failures require containment, impact/risk assessment, root-cause analysis proportionate to severity, corrective action, accountable owner, due date, effectiveness verification and closure evidence. Exceptions are authorized, time-bound and subject to compensating controls.

## 13. Competence and Communication
Process Owners define competence prerequisites, communicate approved changes, assess training impact and retain training/competence evidence before a revised SOP becomes effective.

## 14. Document Review and Release
Each SOP must contain controlled metadata, revision history, named author/reviewer/approver, effective date, next review date and release gate. Release requires validated RACI/authority, customer-specific scope and SLA mapping, approved FRM/system-of-record mapping, applicable specialist reviews, pilot acceptance, staff training and management approval.

## 15. Reference Standards
This internal framework uses relevant concepts from ISO 9001:2015 (documented information, competence, operational control, nonconformity and improvement), ISO/IEC 20000-1:2018 (service management system and service lifecycle controls) and ISO/IEC 27001:2022 (information security management controls). Applicability must be assessed against the organization's scope and obligations. No certification or conformity claim is made.
