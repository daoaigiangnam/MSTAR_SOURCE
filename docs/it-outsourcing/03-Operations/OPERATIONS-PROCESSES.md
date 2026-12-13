# SERVICE OPERATIONS — Process Pack

**Status:** Draft | **Owner:** Service Manager

## OPS-01 Service Desk & Ticket Management
Log every activity in designated ITSM. Verify requester and authority; classify incident/request/problem/change/access/task; record customer, service, CI, category, impact, urgency and priority; assign one accountable owner; acknowledge per SLA; record actions/timestamps; escalate before breach; communicate; record resolution and validation; obtain confirmation or use approved auto-close rule; link repeat cases to problem/knowledge. Pending status requires reason, dependency owner and follow-up. Never request/store passwords. No closure without resolution and evidence.

## OPS-02 Incident Management
Detect/log and link service/CI; assess impact, urgency, scope and security; prioritize by customer matrix; assign Incident Owner. For Major Incident appoint Commander, technical workstreams and communication lead. Stabilize, protect data/users, invoke workaround/recovery; investigate safely and preserve evidence if needed; escalate to engineering/supplier/customer/security; update customer at agreed cadence; restore and validate; record timeline, cause confidence and residual risk; create Problem for recurring/unexplained events; conduct post-incident review for major/security/failed recovery cases.

## OPS-03 Service Request
Register request; match catalog and limits; verify identity/authority; obtain manager/system/security/budget approval; validate scope/license/capacity/dependencies; route out-of-scope work to change/project/commercial workflow; assign owner/date; fulfill approved procedure; record evidence/asset updates; validate and close. Catalog pre-approval must be explicit.

## OPS-04 Problem Management
Register recurring/major/unknown cause problem; link incidents/CIs; prioritize; appoint investigator; collect timeline, monitoring, logs and change history; test hypotheses safely; state cause only when supported; publish workaround/known error; propose corrective change with test/rollback; approve via Change; verify effectiveness; close with RCA, residual risk and lessons. RCA includes impact, detection, contributing factors, cause confidence, control gaps, recovery and actions, without blame.

## OPS-05 Change & Release
Standard = repeatable, low-risk, pre-authorized. Normal = individually assessed/approved. Emergency = urgent restore/protect, expedited approval and retrospective review. Record purpose, scope, CIs, impact, security/privacy, dependencies, outage, test, backup, rollback, window, communications, implementer, reviewer and approvers. Approve before production; notify; verify prerequisites; implement and record evidence; test; rollback when trigger met; update CMDB/runbook; post-review failed/emergency/high-risk changes. Separate approver and implementer where possible.

## OPS-06 Monitoring & Event
Define contracted coverage and authorized monitoring; configure least-privilege collection; define metrics, thresholds, windows, severities, deduplication and routing; test alert delivery/acknowledgement; correlate events; create incidents for actionable events; review unhandled/flapping/suppressed/false alerts and coverage. Suppression needs reason, owner, expiry and review; critical gaps are risks.

## OPS-07 Preventive Maintenance
Maintain risk/vendor/contract-based plan; define system/task/frequency/owner/window; assess impact/dependencies/backup/rollback/communications; obtain required change approval; perform pre-checks; validate health/capacity/logs/security/monitoring/user functions; record findings/evidence; update CMDB/docs; review overdue tasks. Frequency is customer/risk-specific.

## OPS-08 Backup, Restore & DR
Identify workloads/data/owner/criticality; agree RPO/RTO/retention/restore priority; design schedule, encryption, isolation/offsite/immutable copy where appropriate; monitor jobs; protect backup control plane; test representative restore to safe target; record restore point, timing, integrity and application validation; maintain DR runbook, contacts and invocation authority; exercise per risk/contract; track gaps and retest. Backup success is not proof of restore.

## OPS-09 Access, Security & Endpoint
Receive authorized joiner/mover/leaver/access request; verify identity/sponsor/scope; apply least privilege, MFA, customer segregation and expiry; obtain approval for privileged access; provision named identity and vault secret; validate/log; review entitlements; revoke on role/contract departure; invoke security incident and rotate/revoke on compromise. No shared personal credentials, secrets in Git/tickets/docs or unlogged admin actions.