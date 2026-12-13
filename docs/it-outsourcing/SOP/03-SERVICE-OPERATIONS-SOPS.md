# SERVICE OPERATIONS — Detailed Standard Operating Procedures

**Document ID:** MSTAR-ITOS-SOP-OPS-001 | **Version:** 1.0.0 | **Status:** Draft  
**Owner:** Service Manager | **Applies to:** contracted support services and authorized customer environments.

## OPS-01 — Service Desk & Ticket Management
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

## OPS-02 — Incident Management
**Purpose/trigger:** restore service and minimize business impact after unplanned interruption/degradation. **RACI:** Incident Manager A; resolver Technical Lead R; Service Desk R; Service Manager C; customer owner C/A for business decisions; Security Owner A/R for security incident.

**Flow:** `Detect/log → impact/urgency → prioritize → assign → diagnose/contain → restore → validate → communicate → review`.

**Procedure:**
1. Log incident and link affected service/CI; record detection time and impact.
2. Assess impact, urgency, users/sites, business criticality, security/privacy/safety indicators and workaround.
3. Assign priority using customer matrix; never derive priority solely from requester seniority.
4. For P1/Major Incident appoint Incident Commander, technical lead, communications lead and scribe; open incident bridge/channel.
5. Protect life/safety, data integrity and security; invoke security response if compromise suspected.
6. Stabilize service with approved workaround/containment; record every action and decision.
7. Escalate to L2/L3, vendor, customer authority or management as required; communicate at contract cadence.
8. Restore service; validate with monitoring and customer/service owner; distinguish restored from permanently resolved.
9. Record timeline, impact, affected CIs, actions, supplier involvement, cause confidence, workaround and residual risk.
10. Link Problem for major, recurring or unknown-cause incident; create corrective Change where required.
11. Conduct post-incident review for major/security/failed recovery events; track actions to closure.

**Controls:** preserve evidence for suspected security events; do not run destructive tests; only authorized person declares disaster/recovery invocation. **KPIs:** time to acknowledge, restore, customer updates, major incident recurrence, post-incident action closure. **Records:** incident timeline, comms, bridge notes, RCA link, customer validation.

## OPS-03 — Service Request Management
**Trigger:** catalog request or approved standard fulfillment. **RACI:** Service Desk Lead A; fulfiller R; system owner/customer manager A for entitlement; Security C for sensitive access.

**Procedure:** log against catalog item; verify requester and authority; validate eligibility, scope, quantity, license, capacity and dependencies; obtain required approvals; reject/clarify/route out-of-scope requests to change/project/commercial workflow; schedule and assign; fulfill using approved standard procedure; test result; update asset/access records; notify requester; close with evidence. Pre-approved requests must have an explicitly approved catalog authorization rule.

**Controls:** no account creation, privilege elevation, software purchase, data export or production config change without required approval. **KPIs:** fulfilment time, first-time fulfilment, approval defects, request backlog. **Records:** request, approvals, fulfillment evidence, asset/identity update.

## OPS-04 — Problem Management
**Trigger:** recurring incident, major incident, unknown cause, trend or risk. **RACI:** Problem Manager A; Technical Lead R; resolver engineers R; Incident Manager C; customer owner C.

**Flow:** `Register/link incidents → prioritize → investigate → known error/workaround → corrective change → verify → close`.

**Procedure:** create problem ID; link related incidents/CIs; define impact and scope; appoint investigator; collect logs, timeline, monitoring and change history; form/test hypotheses safely; record confidence and unknowns; publish workaround/known error; propose permanent fix through Change; define test/rollback; implement only after approval; verify recurrence reduction; document RCA and actions; obtain review and close.

**Controls:** no unsupported causal claims; no blame; protect forensic evidence. **KPIs:** repeat incident rate, time to workaround, problem aging, corrective action effectiveness. **Records:** problem record, RCA, known-error article, change, action log.

## OPS-05 — Change & Release Management
**Trigger:** any planned production modification or emergency action. **RACI:** Change Manager A for process; authorized customer owner A for customer change; Technical Lead R for plan; implementer R; Security C; CAB C/A per delegation.

**Change classes:** Standard (pre-authorized, repeatable, documented); Normal (risk-assessed and approved); Emergency (urgent to restore/protect, expedited authorization and retrospective review).

**Procedure:** submit change; identify service/CIs/customer impact; assess risk, security/privacy, outage, dependencies and supplier; attach implementation steps, pre-checks, test/acceptance, backup, rollback trigger/steps, window, communications and resource plan; obtain technical, customer and CAB approvals; check conflicts/freeze; notify stakeholders; verify preconditions; implement with timestamped evidence; test technical and business outcome; rollback if agreed trigger reached; communicate; update CMDB/runbook; review failed/emergency/high-risk change and close.

**Controls:** no implementer self-approval for high-risk changes where separation feasible; emergency route is not a shortcut for routine work; retrospective review deadline must be defined by policy. **KPIs:** change success, emergency change rate, failed change incidents, unauthorized changes. **Records:** change request, approvals, test/rollback evidence, post-implementation review.

## OPS-06 — Monitoring & Event Management
**RACI:** Monitoring Lead A; NOC/Engineer R; Service Manager C; customer system owner C; Security C.

**Procedure:** define in-scope CI/metrics/coverage and maintenance windows; authorize telemetry and credentials; configure least privilege, encryption and customer separation; define thresholds, severity, deduplication, suppression and routing; test alert creation/delivery/acknowledgement; triage and correlate events; create incident for actionable impact; document false positives/noise; review unmonitored critical assets, collector health and alert failure; maintain threshold changes through change control.

**Controls:** suppression has owner/reason/expiry; no monitoring beyond contract/authorization; protect telemetry and credentials. **KPIs:** critical asset coverage, alert acknowledgement, actionable alert ratio, false positive/flapping, unmonitored time. **Records:** monitoring matrix, event history, alert test, linked incidents and suppression register.

## OPS-07 — Preventive Maintenance
**RACI:** Technical Lead A; assigned engineer R; Service Manager C; customer system owner A for window/impact approval.

**Procedure:** maintain risk/vendor/contract-based calendar; define CI, task, frequency, owner and expected duration; verify scope/authorization; assess impact/dependency/backup/rollback; raise change if production risk requires; obtain customer window approval; notify users; perform pre-check; execute checklist; perform post-check for health, capacity, logs, security, monitoring and user function; record results and anomalies; update CMDB/runbook; open incident/problem/change for findings; track overdue maintenance.

**Controls:** never reboot/patch/change production solely because a calendar says so without authorization and impact checks. **KPIs:** on-time completion, maintenance-caused incidents, repeat findings, overdue high-risk work. **Records:** work order, approvals, checklist, logs, post-check.

## OPS-08 — Backup, Restore & Disaster Recovery
**RACI:** Backup/DR Owner A; technical backup operator R; Security C; Service Manager C; customer data/service owner A for recovery priority and acceptance.

**Procedure:** classify workloads/data and owner; agree RPO/RTO, retention, restore priority and exclusions; document backup design, encryption, access segregation, offsite/immutable copy where appropriate and failure alerting; monitor job outcomes and capacity; investigate failures; protect backup admin plane; define restore authorization and safe target; test representative restore; record restore point, start/end, integrity, application consistency, achieved RPO/RTO and business validation; maintain DR runbook, dependency map, contacts and invocation authority; exercise by risk/contract; track gaps and retest.

**Controls:** backup success is not proof of recoverability; no production overwrite during test without explicit approval; protect restored data to same classification. **KPIs:** backup success, restore test pass, workload coverage, achieved RPO/RTO, unresolved exceptions. **Records:** backup matrix, job reports, restore test, DR exercise, approvals.

## OPS-09 — Access, Security & Endpoint Administration
**RACI:** Security Owner A for security controls; customer system owner A for customer authorization; Technical Lead R; Engineer R; Service Manager C.

**Procedure:** classify joiner/mover/leaver/access/endpoint action; verify identity, sponsor, device/user ownership and scope; obtain system/security approval; use named identity, MFA, least privilege and time-bound access; provision through approved identity tooling; register asset and compliance state; configure endpoint security/encryption/patch/MDM per approved baseline; log privileged sessions; review entitlements and exceptions; revoke on departure/role/contract change; on suspected compromise isolate according to incident authority, preserve evidence and rotate/revoke credentials; verify closure.

**Controls:** no personal accounts as shared admin identities; no unlogged privileged action; do not wipe/disable customer device without authority except approved security containment. **KPIs:** access review completion, orphaned accounts, endpoint compliance, privileged exceptions, revocation time. **Records:** access register, endpoint inventory, approval, audit logs, security incident.

## OPERATIONS DAILY CONTROL LOOP
At shift start: review open P1/P2, SLA-at-risk, aged tickets, pending approvals, alerts, planned changes/maintenance, backup failures and staffing coverage. During shift: record all work, escalate before breach, maintain customer updates and peer-review high-risk changes. At shift end: hand over owner, status, impact, next action/time, dependency, SLA risk and communication status. Team Lead reviews exceptions and signs handover.

## OPERATIONS EXIT GATE
Every active ticket has an owner and next action; critical alerts have response ownership; planned changes are approved; access is controlled; backup failures are tracked; shift handover is accepted; customer-impacting work has evidence.