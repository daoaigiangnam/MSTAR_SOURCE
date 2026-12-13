# OPS-05 — Change & Release Management

**Document ID:** MSTAR-ITOS-OPS-05-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Process owner:** Refer to the process RACI and customer-specific service pack.  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

**Trigger:** any planned production modification or emergency action. **RACI:** Change Manager A for process; authorized customer owner A for customer change; Technical Lead R for plan; implementer R; Security C; CAB C/A per delegation.

**Change classes:** Standard (pre-authorized, repeatable, documented); Normal (risk-assessed and approved); Emergency (urgent to restore/protect, expedited authorization and retrospective review).

**Procedure:** submit change; identify service/CIs/customer impact; assess risk, security/privacy, outage, dependencies and supplier; attach implementation steps, pre-checks, test/acceptance, backup, rollback trigger/steps, window, communications and resource plan; obtain technical, customer and CAB approvals; check conflicts/freeze; notify stakeholders; verify preconditions; implement with timestamped evidence; test technical and business outcome; rollback if agreed trigger reached; communicate; update CMDB/runbook; review failed/emergency/high-risk change and close.

**Controls:** no implementer self-approval for high-risk changes where separation feasible; emergency route is not a shortcut for routine work; retrospective review deadline must be defined by policy. **KPIs:** change success, emergency change rate, failed change incidents, unauthorized changes. **Records:** change request, approvals, test/rollback evidence, post-implementation review.

---

## Document approval record
| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone process SOP extracted from lifecycle SOP pack | Pending | Pending | Pending | Draft |

**Operational use condition:** this SOP becomes effective only after the process owner approves it, customer-specific scope/authority/SLA are configured, the designated system of record is identified and affected staff are trained.

## Related forms and records
FRM-012 — Change Request; test, rollback, approval and post-implementation review evidence.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Trigger and entry criteria
A planned production modification, release, configuration change, maintenance requiring change control or urgent action to restore/protect service is proposed.

## Exit gate
Change closes only after implementation or rollback result is validated, customer communication is complete, CMDB/runbook is updated, incidents are linked, and required post-implementation review and emergency retrospective approval are recorded.


## Inputs and prerequisites
Change request and business justification; affected services/CIs; risk/security/privacy/dependency assessment; implementation and test plan; rollback trigger/steps; customer/CAB approvals; maintenance window; communication and supplier availability.


## Escalation and exception handling
Escalate failed implementation, rollback trigger, unplanned outage, security/privacy impact, conflicting freeze window, missing customer approval, high residual risk or supplier dependency to Change Manager, Incident Manager, Security and customer authority as applicable. Emergency classification is restricted to urgent protection/restoration and requires retrospective review.
