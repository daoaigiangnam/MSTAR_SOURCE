# 9. Roadmap and acceptance criteria

The following is an indicative planning baseline, not a delivery commitment. Re-estimate after discovery, team allocation and pilot scope.

## Phase 0 — Discovery and architecture (2–3 weeks)
Deliver: requirements/personas, glossary, module boundaries, tenant/deployment decisions, context diagrams, ERD/data dictionary, API standards/OpenAPI skeleton, threat model, data classification, wireframes, ADRs and pilot plan.

Exit: tenant boundary is unambiguous; Asset/Agent/Monitoring Host are distinct; deployment profiles and agent permissions are defined.

## Phase 1 — Core and ITSM (6–8 weeks)
Deliver: authentication, tenant/org/RBAC, customer/contract foundation, ticket lifecycle, assignment/comments/history, service catalogue, SLA, audit, notifications and customer portal foundation.

Acceptance: tenant isolation tests pass; transitions audited; SLA reproducible against test calendars; portal exposes only authorized records; restore demonstrated in staging.

## Phase 2 — ITAM and agents (8–10 weeks)
Deliver: asset register/lifecycle, assignment/transfer/warranty/maintenance, agent enrollment/identity/heartbeat/revocation, hardware/OS/network/software inventory, Windows/macOS/Linux packages, snapshots/change detection and update policy.

Acceptance: supported OS matrix documented; enrollment cannot be improperly reused; revocation works; uploads are idempotent and tenant-bound; offline buffering tested; update signature verified; collection matches approved minimization policy.

## Phase 3 — Monitoring and security integrations (6–8 weeks)
Deliver: Zabbix adapter, host mapping, event normalization/deduplication, alert-to-ticket workflow, website/domain/TLS monitoring and Wazuh findings integration.

Acceptance: replay does not duplicate incidents; unknown events are safely quarantined/routed; connector failure is visible and retryable; monitoring recovery does not bypass ticket workflow.

## Phase 4 — Governance and workflow (6–8 weeks)
Deliver: policy/procedure lifecycle, checklist/recurring maintenance, versioned workflows, approvals, risk, audit, evidence and corrective actions.

Acceptance: workflow instance retains definition version; approval records identity/reason; evidence is tenant-scoped/audited; findings link to corrective actions and closure evidence.

## Phase 5 — Analytics, billing and AI (6–8 weeks)
Deliver: KPI/formula versioning, SLA/customer reports, IT health summary, service packages/usage entitlements, AI knowledge retrieval and ticket assistance.

Acceptance: KPI reproducible from source records/formula version; usage auditable; AI retrieval respects permissions/tenant; AI cannot perform privileged action without authorized approval.

## Release 1.0 definition of done
- Shared and dedicated deployment profiles documented and tested.
- Tenant isolation security tests pass.
- ITSM/SLA, asset lifecycle and customer portal work end-to-end.
- Windows, macOS and Linux agents enroll, inventory and revoke.
- Monitoring alert correlates to asset and ticket.
- Audit covers privileged/material actions.
- Governance workflow preserves approval/evidence history.
- Backup restore and incident runbooks tested.
- OpenAPI and operator/customer docs published.
- Pilot acceptance and security review completed.

## Pilot
Use a small representative set: Windows endpoints, macOS endpoints, Linux servers, one network/NAS monitoring integration, a real SLA workflow and both customer admin/technician roles. Validate deployment, permission boundaries, data mapping, alert noise, agent resource use, portal usability and cost before broad rollout.
