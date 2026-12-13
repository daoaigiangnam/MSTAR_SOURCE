# Operational Checklists — Daily, Weekly, Monthly and Lifecycle Gates

**Document ID:** MSTAR-ITOS-SOP-OPS-008 | **Version:** 1.0.0 | **Status:** Draft  
Use these as controlled records in ITSM or the designated operations system. Each item must be marked Pass / Fail / N/A with owner, timestamp and evidence reference. N/A requires reason.

## Daily shift-start checklist
- [ ] Review staffing, attendance, primary/backup coverage and shift handover.
- [ ] Review open P1/P2 incidents; confirm Incident Owner, next update and customer communication.
- [ ] Review tickets approaching SLA breach and aged/unassigned queue.
- [ ] Review monitoring alerts, collector health and unacknowledged critical events.
- [ ] Review failed backup jobs and unresolved restore/replication alerts where in scope.
- [ ] Review approved changes, maintenance windows, freezes and conflicts.
- [ ] Review pending customer approvals, supplier dependencies and blocked work.
- [ ] Confirm emergency contacts and escalation channel availability.

## Daily shift-end / handover checklist
- [ ] Every open priority ticket has one owner and next action.
- [ ] P1/P2 impact, workaround, timeline and next customer update are current.
- [ ] SLA risks and pending approvals are explicitly highlighted.
- [ ] Changes/maintenance in progress have status, validation and rollback state.
- [ ] Alerts and backup exceptions have owner and follow-up.
- [ ] Customer communications and supplier escalations are recorded.
- [ ] Next shift acknowledges handover.

## Weekly Service Manager checklist
- [ ] Review ticket volume, backlog aging, reassignment, reopen and SLA-at-risk.
- [ ] Review repeat incidents and open Problems/RCA actions.
- [ ] Review upcoming changes, maintenance, vendor work and customer blackout dates.
- [ ] Review monitoring coverage gaps, alert noise and critical unmonitored assets.
- [ ] Review backup failures, restore-test plan and overdue recovery actions.
- [ ] Review access joiner/mover/leaver, privileged access exceptions and overdue reviews.
- [ ] Review high risks, exceptions, supplier blockers and overdue customer actions.
- [ ] Review staffing capacity, leave, training and coverage gaps.
- [ ] Publish actions with owner, due date and evidence.

## Monthly service governance checklist
- [ ] Close reporting period and preserve source extracts.
- [ ] Validate SLA/KPI formulas, calendars, exclusions, denominator and data quality.
- [ ] Reconcile ticket counts with ITSM and monitoring data.
- [ ] Collect tower owner inputs: incidents, changes, maintenance, availability, capacity, backup and security.
- [ ] Review major incidents, repeat issues, RCA and corrective-action effectiveness.
- [ ] Review risk register, exceptions and supplier performance.
- [ ] Review customer feedback, service scope/volume changes and commercial boundary.
- [ ] Approve and distribute report to authorized recipients.
- [ ] Hold customer review; capture decisions, actions, owners and due dates.
- [ ] Track previous meeting actions to closure.

## Quarterly control assurance checklist
- [ ] Sample ticket quality and closure evidence.
- [ ] Sample changes for approval, test, rollback and post-review.
- [ ] Recertify privileged access and verify leaver revocation.
- [ ] Review critical CI ownership/dependencies and documentation freshness.
- [ ] Review restore test evidence and DR contacts/authority.
- [ ] Review supplier access and continuity dependencies.
- [ ] Review staff competency and runbook training.
- [ ] Audit expired exceptions and corrective-action effectiveness.

## Customer onboarding readiness checklist
- [ ] Signed contract/scope/SLA or explicit transition authorization.
- [ ] Service hours, calendar, priority matrix and customer authority matrix.
- [ ] Sales-to-Operations handover accepted.
- [ ] Critical inventory, service map and known gaps documented.
- [ ] Named access, MFA, vault and audit logging tested.
- [ ] ITSM queues, mandatory fields, SLA clocks and escalation tested.
- [ ] Monitoring, notification and on-call ownership tested.
- [ ] Backup responsibilities, RPO/RTO and restore evidence agreed.
- [ ] Runbooks, supplier contacts and escalation routes available.
- [ ] Primary/backup staffing and customer communication agreed.
- [ ] Risks have owners, due dates and approved exceptions.
- [ ] Internal readiness and customer Go-live approval recorded.

## Change pre-implementation checklist
- [ ] Scope, CI, customer impact and risk identified.
- [ ] Customer/system owner approval obtained.
- [ ] Implementation steps, prerequisites and resources ready.
- [ ] Backup/recovery and rollback tested/credible.
- [ ] Test/acceptance criteria and stop triggers defined.
- [ ] Maintenance window, communications and supplier support confirmed.
- [ ] Conflicts/freeze windows checked.
- [ ] Implementer and independent approver identified.

## Major incident checklist
- [ ] Incident record and impact established.
- [ ] Incident Commander, technical lead, communications lead and scribe assigned.
- [ ] Customer escalation and update cadence initiated.
- [ ] Security/privacy/safety implications assessed.
- [ ] Workaround/containment and decisions timestamped.
- [ ] Supplier and management escalations made.
- [ ] Restoration validated with customer/service owner.
- [ ] Timeline, evidence, RCA/problem and actions scheduled.

## Service exit checklist
- [ ] Contract notice, end date and exit assistance confirmed.
- [ ] Exit Manager and receiver appointed.
- [ ] Assets, data, configs, docs, open work and risks inventoried.
- [ ] Transfer rights, secure method and acceptance criteria approved.
- [ ] Handover manifest/integrity evidence completed.
- [ ] Runbook walkthrough and receiver acceptance recorded.
- [ ] Access revocation/secret rotation sequence approved and verified.
- [ ] Agents, tunnels, remote tools, APIs and supplier access removed.
- [ ] Data return/retention/deletion authorized and evidenced.
- [ ] Asset, license, supplier and financial reconciliation complete.
- [ ] Open work and residual obligations have receiving owner.
- [ ] Customer and internal closure approval recorded.

## Checklist record fields
Checklist ID; customer; service; period/window; executor; reviewer; item status; exception reason; evidence link; corrective action; owner; due date; completion timestamp; approval.