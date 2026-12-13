# OPS-01 — Service Desk & Ticket Management

**Document ID:** MSTAR-ITOS-OPS-01-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Process owner:** Refer to the process RACI and customer-specific service pack.  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

**Purpose/trigger:** create one traceable record for every support interaction, event or request. **RACI:** Service Desk Lead A; Service Desk Analyst R; resolver group R; Service Manager C; requester/customer I/C.

**Inputs:** approved channels, customer identity/authority matrix, service catalog, priority matrix, CI/service catalog, SLA calendar and knowledge base.

**Flow:** `Receive → identify/authorize → classify → prioritize → assign → acknowledge → work/escalate → validate → close`.

**Procedure:**
1. Receive through approved channel; create ticket immediately and capture source/time.
2. Verify customer, requester identity, authorization and affected user/site.
3. Classify Incident, Service Request, Problem, Change, Access, Security Event or Task; do not misclassify work to bypass approval.
4. Link customer, service, CI, location, category, impact, urgency, priority and parent/related record.
5. Set owner/queue; acknowledge according to signed SLA; record next update due.
6. Record symptoms, error, business impact, start time, scope, recent changes and safe diagnostic evidence.
7. Apply approved knowledge/runbook; record actions and results as work notes.
8. Monitor SLA and aging; escalate before breach, on impact increase or when authority/skill is exceeded.
9. For pending status, record reason, dependency owner, customer notification and next follow-up. Pause SLA only under signed rules.
10. Record resolution, workaround, validation, affected CI, time spent and evidence; communicate outcome.
11. Obtain customer confirmation or apply only the documented auto-close rule; retain reopen path.
12. Link repeat incidents to Problem and production work to approved Change.

**Controls/evidence:** no ticket closure without resolution and evidence; no credentials in tickets; all work traceable. **KPIs:** ticket completeness, first response compliance, backlog aging, reassignment, reopen rate. **Records:** ITSM ticket, communication, work log, linked CI/change/problem.

---

## Document approval record
| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone process SOP extracted from lifecycle SOP pack | Pending | Pending | Pending | Draft |

**Operational use condition:** this SOP becomes effective only after the process owner approves it, customer-specific scope/authority/SLA are configured, the designated system of record is identified and affected staff are trained.

## Related forms and records
FRM-010 — Daily Operations & Shift Handover; authoritative ITSM ticket and communication records.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Inputs and prerequisites
Approved support channels; customer/requester identity and authority matrix; service catalog; priority matrix; service/CI register; SLA calendar and clock rules; resolver groups; knowledge base; escalation contacts.

## Exit gate
Ticket work closes only when classification, owner, action history, resolution/fulfillment, validation, customer communication and required evidence are complete; unresolved work remains open or is transferred with explicit ownership.
