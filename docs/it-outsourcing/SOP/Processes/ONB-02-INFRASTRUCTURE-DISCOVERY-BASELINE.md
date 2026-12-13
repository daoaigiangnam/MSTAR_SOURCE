# ONB-02 — Infrastructure Discovery & Baseline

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
