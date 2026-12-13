# OPS-09 — Access, Security & Endpoint Administration

**Document ID:** MSTAR-ITOS-OPS-09-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

**RACI:** Security Owner A for security controls; customer system owner A for customer authorization; Technical Lead R; Engineer R; Service Manager C.

**Procedure:** classify joiner/mover/leaver/access/endpoint action; verify identity, sponsor, device/user ownership and scope; obtain system/security approval; use named identity, MFA, least privilege and time-bound access; provision through approved identity tooling; register asset and compliance state; configure endpoint security/encryption/patch/MDM per approved baseline; log privileged sessions; review entitlements and exceptions; revoke on departure/role/contract change; on suspected compromise isolate according to incident authority, preserve evidence and rotate/revoke credentials; verify closure.

**Controls:** no personal accounts as shared admin identities; no unlogged privileged action; do not wipe/disable customer device without authority except approved security containment. **KPIs:** access review completion, orphaned accounts, endpoint compliance, privileged exceptions, revocation time. **Records:** access register, endpoint inventory, approval, audit logs, security incident.

## OPERATIONS DAILY CONTROL LOOP
At shift start: review open P1/P2, SLA-at-risk, aged tickets, pending approvals, alerts, planned changes/maintenance, backup failures and staffing coverage. During shift: record all work, escalate before breach, maintain customer updates and peer-review high-risk changes. At shift end: hand over owner, status, impact, next action/time, dependency, SLA risk and communication status. Team Lead reviews exceptions and signs handover.

## OPERATIONS EXIT GATE
Every active ticket has an owner and next action; critical alerts have response ownership; planned changes are approved; access is controlled; backup failures are tracked; shift handover is accepted; customer-impacting work has evidence.

---
**Approval:** Process Owner [Pending] | Reviewer [Pending] | Approver [Pending] | Effective date [Pending].
**Use condition:** approve this SOP, configure customer-specific scope/authority/SLA, identify the system of record and train affected staff before operational use.

## Related forms and records
FRM-007 — Access Register; FRM-027 — Data Transfer & Security Exception; endpoint compliance and access audit evidence.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Trigger and entry criteria
A joiner/mover/leaver event, access or privilege request, endpoint provisioning/change, periodic access review, endpoint compliance alert or customer/contract change.

## Exit gate
Close only when identity and authority are verified, required approvals are recorded, access/device action is tested, inventory and access metadata are updated, audit evidence is retained and exceptions have an owner and expiry.


## Inputs and prerequisites
Named identity and employment/engagement status; customer/system owner; access request and purpose; role and least-privilege profile; endpoint asset record; security baseline; MFA/PAM requirements; approval and expiry; incident/exception route.
