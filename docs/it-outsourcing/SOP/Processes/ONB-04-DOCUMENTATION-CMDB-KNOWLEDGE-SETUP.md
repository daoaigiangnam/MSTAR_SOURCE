# ONB-04 — Documentation, CMDB & Knowledge Setup

**Document ID:** MSTAR-ITOS-ONB-04-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Process owner:** Refer to the process RACI and customer-specific service pack.  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

**Purpose/trigger:** establish trusted, current operational knowledge.

**RACI:** Configuration/Knowledge Owner A; Technical Lead R for technical validation; Service Manager C; customer system owner C; Security C.

**Procedure:**
1. Create customer-scoped repository with role-based permissions and classification.
2. Index contract/SLA, scope, contacts, authorization matrix, inventory, diagrams, IP/VLAN/DNS, identity, applications, suppliers, backup/DR, monitoring, runbooks, known errors and risks.
3. Assign document ID, owner, version, source, classification, approval, effective and review date.
4. Link CIs to services, dependencies, incidents, changes and maintenance records.
5. Draft runbooks with prerequisites, authorization, steps, validation, rollback, escalation and evidence.
6. Peer-review technical accuracy; test critical procedures in safe environment or walkthrough.
7. Mark unknown/unverified data; track missing/stale docs with owner and due date.
8. Obtain customer review for customer-owned facts and sensitive distribution.
9. Publish baseline and review calendar.

**Controls/evidence:** restrict network/security diagrams; no credentials or private keys in documents. Evidence: document index, CMDB sample, review record, knowledge articles. KPI: required-document completeness, stale-document rate, runbook review compliance.

---

## Document approval record
| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone process SOP extracted from lifecycle SOP pack | Pending | Pending | Pending | Draft |

**Operational use condition:** this SOP becomes effective only after the process owner approves it, customer-specific scope/authority/SLA are configured, the designated system of record is identified and affected staff are trained.

## Related forms and records
FRM-006 — Infrastructure Inventory; CMDB reconciliation record; knowledge/runbook review log.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Trigger and entry criteria
Customer handover and discovery outputs are available, or a material CI, dependency, runbook or service ownership change occurs.

## Exit gate
Documentation baseline is accepted when required records have owner, source, version, classification and review date; critical service dependencies and runbooks are peer-reviewed; and gaps are linked to risk/action records.
