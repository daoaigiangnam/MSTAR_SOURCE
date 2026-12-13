# OPS-07 — Preventive Maintenance

**Document ID:** MSTAR-ITOS-OPS-07-SOP-001  
**Version:** 1.1.0 | **Status:** Draft for controlled review  
**Process owner:** Technical Lead | **Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [RACI](../06-PROCESS-RACI-MATRIX.md)

## 1. Purpose, scope and trigger
Reduce avoidable incidents and preserve supported, secure and reliable customer assets through planned inspection and maintenance. Applies to contracted CIs and only to tasks authorized by the customer. Trigger: maintenance calendar, vendor recommendation, risk finding, lifecycle milestone or approved service request.

## 2. Roles and authority
Technical Lead owns plan and technical quality; assigned engineer executes; Service Manager coordinates service impact and SLA; customer system owner approves window and business impact; Change Manager governs production change; Security reviews security-sensitive activity.

## 3. Inputs and prerequisites
CMDB/asset baseline; vendor guidance; maintenance history; known risks; dependency map; approved maintenance window; runbook; access approval; backup/rollback plan; customer contact and escalation matrix; change record where required.

## 4. Procedure
1. Maintain a rolling maintenance calendar by CI, criticality, contract, vendor recommendation, risk and warranty requirement.
2. Create work order with purpose, scope, exact assets, task list, expected duration, owner, dependencies, impact, prerequisites and success criteria.
3. Review lifecycle state, vendor support, known vulnerabilities, capacity, service dependencies and previous maintenance findings.
4. Determine whether work is standard pre-authorized or requires normal/emergency change; obtain customer approval for window and impact.
5. Confirm backup/restore readiness, rollback method, spare parts, licenses, supplier availability and named implementer/validator.
6. Notify affected users and stakeholders within agreed lead time; record acknowledgement for high-impact work.
7. At start, verify CI identity, access, environment, maintenance window and no conflicting change/incident. Stop if preconditions differ.
8. Execute approved checklist only; record timestamps, commands/actions at suitable level, versions, outputs and deviations.
9. Perform post-checks: service health, functionality, logs, capacity, security controls, monitoring, backup status and customer validation.
10. If failure or unexpected impact occurs, stop, invoke rollback/incident/change escalation and communicate promptly.
11. Update CMDB, patch/version baseline, warranty, runbook and next due date.
12. Review overdue and deferred high-risk maintenance; obtain explicit risk acceptance and expiry for deferrals.

## 5. Controls and exceptions
A calendar entry is not authorization to reboot, patch or alter production. Do not proceed without validated target, approvals, window and rollback. Emergency maintenance follows emergency-change controls and retrospective review. Unsupported or end-of-life assets require a risk record and remediation/retirement plan.

## 6. Evidence and records
Maintenance calendar; work order; change approval; customer notice; pre-check; execution log; post-check; rollback/incident record; CMDB update; customer acceptance; deferred-maintenance risk acceptance.

## 7. Measures and review
On-time completion; overdue critical maintenance; maintenance-caused incidents; rollback rate; repeat findings; unsupported asset count; evidence completeness. Review weekly schedule and monthly trend.

## 8. Exit gate
Close work only after post-check passes, service owner is informed, CMDB/runbook is updated, deviations are linked to incident/change/risk and customer acceptance is captured where required.


## Related forms and records
FRM-011 — Preventive Maintenance Work Order; approved change and pre/post-check evidence.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.