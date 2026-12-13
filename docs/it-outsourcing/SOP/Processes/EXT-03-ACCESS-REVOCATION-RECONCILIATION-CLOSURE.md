# EXT-03 — Access Revocation, Reconciliation & Closure

**Document ID:** MSTAR-ITOS-EXT-03-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

### RACI
Service Manager A for closure; Security Owner A/R for access assurance; Technical Lead R for platform removal; Account Manager R for commercial reconciliation; customer owner A for customer-side acceptance.

### Flow
```mermaid
flowchart TD
 A[Approved cutover] --> B[Confirm receiver and continuity]
 B --> C[Revoke provider access and rotate secrets]
 C --> D[Remove tools, agents and integrations]
 D --> E[Reconcile assets, data, suppliers and finance]
 E --> F[Transfer open work and residual risks]
 F --> G[Verify evidence and customer sign-off]
 G --> H[Close service and archive records]
```

### Procedure
1. Use approved access inventory: named users, privileged accounts, service accounts, VPN, remote support, APIs, certificates, keys, monitoring, agents, tunnels, supplier accounts and delegated OAuth/API grants.
2. Confirm cutover/receiver acceptance and customer-approved revocation sequence.
3. Disable/revoke identities, sessions, tokens, keys, certificates and remote access at agreed time; rotate shared/service secrets where exposure or shared use exists.
4. Remove provider agents, collectors, tunnels, remote tools, monitoring integrations and delegated access within scope; verify customer systems remain functional.
5. Review logs for successful revocation and unexpected residual access; escalate any unexplained account or session.
6. Reconcile hardware, licenses, cloud subscriptions, supplier obligations, purchase/lease assets, invoices, credits and deposits.
7. Transfer or close open incidents, problems, changes, requests, risks, actions and warranty claims with explicit receiving owner.
8. Execute data return/retention/deletion only under contract, legal hold and authorized written instruction; capture evidence/certificate where applicable.
9. Obtain Security, Service Manager, Account and customer sign-off; archive audit evidence under retention schedule.
10. Mark service Closed; keep outstanding obligations in a named post-exit register until resolved.

**Controls/evidence:** no closure with unknown privileged access, unowned critical open work, unapproved data disposition or unreconciled customer assets. Evidence: access revocation logs, secret rotation record, tool removal, data disposition, asset/finance reconciliation, customer closure certificate. KPI: residual access findings, outstanding obligations, closure completion time.

## SERVICE EXIT GATE
Close only when handover accepted, customer data disposition authorized/evidenced, provider access revoked and verified, assets/licenses/suppliers reconciled, open work transferred, audit evidence archived and authorized closure approvals recorded. Retain a post-exit owner for any residual obligation.

---
**Approval:** Process Owner [Pending] | Reviewer [Pending] | Approver [Pending] | Effective date [Pending].
**Use condition:** approve this SOP, configure customer-specific scope/authority/SLA, identify the system of record and train affected staff before operational use.

## Related forms and records
FRM-020 — Service Handover & Closure Certificate; FRM-007 — Access Register; FRM-027 — Data Transfer & Security Exception.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Trigger and entry criteria
Approved cutover, contract end date, customer instruction to decommission provider access or completion of transfer workstreams.

## Exit gate
Close only after provider and supplier access are revoked and independently verified, data disposition is authorized and evidenced, assets/licenses/finance are reconciled, open work is transferred, and closure approvals are recorded.


## Inputs and prerequisites
Approved cutover and exit plan; full identity/privilege/service-account/API/key/VPN/agent inventory; data disposition instruction; asset/license/finance register; open ticket/risk/supplier list; receiving owner; contract and retention obligations.
