# EXT-01 — Contract Termination & Exit Planning

**Document ID:** MSTAR-ITOS-EXT-01-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

### RACI
| Activity | Account Manager | Service Manager / Exit Manager | Technical Lead | Security/Privacy | Customer Owner |
|---|---|---|---|---|---|
| Validate notice/terms | A/R | C | I | C | C |
| Build exit plan | C | A/R | R | R | C |
| Approve transfer/cutover | C | R | C | C | A |
| Approve data disposition | C | R | I | A/R | A* |

### Inputs and flow
Contract, notice, service inventory, asset/data ownership, open tickets/changes/risks, supplier terms, retention obligations and receiver details. Flow: `Notice → validate terms → appoint exit owner → scope workstreams → agree cutover/transfer → approve exit plan`.

### Procedure
1. Register notice date, effective termination date, notice period, renewal/termination rights, fees and exit assistance.
2. Ask qualified Legal/Privacy/Finance owners to interpret obligations, data retention, deletion, IP, license and liability clauses.
3. Appoint Exit Manager, customer decision owner, receiving provider/insourcing lead and workstream owners.
4. Inventory services, sites, users, assets, configs, diagrams, data, licenses, accounts, suppliers, open incidents/problems/changes, risks and reports.
5. Define transfer scope, ownership, allowed destination, format, encryption, transfer method and acceptance evidence.
6. Plan parallel run, cutover window, change freeze, rollback/contingency, communications and decision authority.
7. Sequence access revocation to preserve safe continuity; do not revoke operational access before approved cutover except emergency/security need.
8. Define data return, retention, legal hold and deletion authorization; do not destroy data unilaterally.
9. Agree schedule, dependencies, costs, supplier coordination and exit assistance.
10. Review risks and obtain customer and internal approval of exit plan.

**Controls/evidence:** no unilateral deletion or premature access revocation; preserve audit trail and customer data segregation. Evidence: termination notice, contract review, exit plan, inventory, approvals and communications. KPI: exit milestones on time, unresolved obligations at end date.

---
**Approval:** Process Owner [Pending] | Reviewer [Pending] | Approver [Pending] | Effective date [Pending].
**Use condition:** approve this SOP, configure customer-specific scope/authority/SLA, identify the system of record and train affected staff before operational use.

## Related forms and records
FRM-019 — Customer Exit Checklist; FRM-022 — Contract Obligation Register; approved exit plan.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Trigger and entry criteria
Customer termination/non-renewal notice, contract expiry, material service reduction, provider/customer exit decision or an approved transition to another provider.

## Exit gate
Exit planning is complete only when contractual notice and obligations are validated, named workstream owners and receiver are confirmed, data/asset/access workstreams are planned, cutover and rollback are defined, and customer/internal approvals are recorded.


## Escalation and exception handling
Escalate disputed notice/termination rights, unclear data ownership, legal hold, missing receiving party, material exit cost, unsafe cutover, supplier refusal or continuity risk to Account Manager, Legal/Privacy, Service Director and customer contract authority. Do not delete data or revoke critical access outside the approved exit sequence.
