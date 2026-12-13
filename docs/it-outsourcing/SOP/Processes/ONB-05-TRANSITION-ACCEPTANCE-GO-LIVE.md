# ONB-05 — Transition Acceptance & Go-live

**Document ID:** MSTAR-ITOS-ONB-05-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Process owner:** Refer to the process RACI and customer-specific service pack.  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

**Purpose/trigger:** authorize start of steady-state service only when operational readiness is evidenced.

**RACI:** Service Manager A/R for readiness recommendation; Service Director A for internal exception; customer service owner A for customer acceptance; Technical Lead, Security, Service Desk Lead R/C.

**Inputs:** signed scope/contract, handover, CMDB, access register, runbooks, risk register, SLA configuration, monitoring, staffing plan, supplier contacts.

**Flow:**
```mermaid
flowchart TD
 A[Transition plan] --> B[Collect readiness evidence]
 B --> C[Operational and security tests]
 C --> D{Critical blockers?}
 D -- Yes --> E[Remediate / defer Go-live]
 E --> B
 D -- No --> F[Internal readiness approval]
 F --> G[Customer acceptance]
 G --> H{Both approved?}
 H -- No --> E
 H -- Yes --> I[Activate service and hypercare]
 I --> J[Hypercare exit review]
```

**Procedure:**
1. Build transition plan with milestones, owners, dependencies, communications and rollback/deferral plan.
2. Verify contract/scope/SLA effective or explicit authorization; service hours/calendar and authority matrix published.
3. Test ticket intake, routing, priority, SLA clock, escalation, customer notification and report extraction.
4. Verify critical CI and dependencies; validate secure access, MFA, vault, logs and revocation route.
5. Test monitoring alert delivery and ownership; verify backup responsibilities, recent job status and restore evidence where contracted.
6. Confirm runbooks, supplier escalation, primary/backup staffing, shift handover and customer contact channels.
7. Review risk/gap register. Critical security, privacy, safety, access, recovery or coverage gaps block Go-live unless authorized exception with compensating control is approved.
8. Obtain internal sign-off and explicit customer acceptance by authorized person.
9. Publish activation date, support channel, escalation and hypercare schedule.
10. Run hypercare; review ticket quality, alert noise, access issues, unresolved risks and staffing. Exit hypercare only with documented acceptance.

**Evidence:** FRM-005/009, test records, approvals, risk exceptions, activation notice, hypercare report. KPI: readiness pass rate, post-Go-live critical defects, transition action aging.

## ONBOARDING EXIT GATE
No steady-state ownership transfer without: accepted handover; customer authorization; minimum CI/dependency baseline; working secure access; service desk/SLA/monitoring tests; runbooks and supplier routes; staffed coverage; risk acceptance; internal and customer Go-live approval.

---

## Document approval record
| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone process SOP extracted from lifecycle SOP pack | Pending | Pending | Pending | Draft |

**Operational use condition:** this SOP becomes effective only after the process owner approves it, customer-specific scope/authority/SLA are configured, the designated system of record is identified and affected staff are trained.

## Related forms and records
FRM-009 — Go-live Readiness; FRM-005 — Customer Handover; test evidence and approval record.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.