# 3. Modules and workflows

## Core platform
Tenant, organization, branch, department, location, employee, user, service identity, RBAC, MFA/SSO, settings, entitlements, audit and notifications. Roles are permission sets with explicit resource/tenant scope; avoid role-name checks embedded in business logic.

## ITSM
Tickets, service requests, incidents, problems, changes, comments, attachments, queues, assignment, categories, priorities, status history, service catalogue, SLA calendars, escalation, knowledge and customer feedback.

A ticket may relate to a customer, site, requester, asset, service, SLA, monitoring alert, incident or change. Every state transition captures actor, time, old/new state and reason.

## ITAM
Asset categories:
- Endpoint: Windows PC, laptop, workstation, Mac and Linux device.
- Infrastructure: physical/virtual server, NAS/storage, firewall, router, switch, AP, printer, camera and IP phone.
- Software: products, installations, licenses and entitlements.

Lifecycle: request → approval → procurement → receiving → registration → assignment → operation → maintenance/transfer → recovery → disposal.

Asset fields include asset code, type, manufacturer/model, serial and other identifiers, purchase/warranty, tenant/site/location, assigned employee, vendor, contract, status and maintenance history. Serial number alone is not a globally unique key.

## Agent management
Enrollment, device identity, version/channel, heartbeat, policy, inventory, job catalogue/result, revocation, quarantine and decommissioning.

## IT operations / monitoring
LAN/WAN, firewall, VPN, switch, Wi-Fi, server, virtualization, NAS, database, backup, website, domain and TLS monitoring. M-Tech Care manages customer/asset mapping, connector health, alert lifecycle, maintenance windows and event-to-ticket policy. The specialist engine owns raw polling and time-series storage.

## Security operations
Endpoint posture, patch/vulnerability findings, AV/EDR state, firewall review, privileged access review, security incidents, remediation and exceptions. An online agent alone does not mean a device is compliant; define evidence, freshness, severity and exception state.

## Governance / ISO support
Policy/procedure versioning, owner/approver, effective/review dates, risk register, assessment/treatment, control catalogue, Statement of Applicability mapping, audit plan, findings, corrective action, access reviews and management review. Applicability is determined by customer ISMS scope and risk.

## Workflow and checklist
Primitives: trigger, typed condition, task, due date, assignment, approval, evidence, escalation and completion. Definitions are versioned; running instances retain their original version.

### Example: employee offboarding
1. HR submits an authorized departure event.
2. Workflow creates IT tasks and validates effective date/scope.
3. Authorized identity integrations disable/revoke access.
4. Assigned equipment is recovered and custody updated.
5. Data/mailbox retention is reviewed by the responsible owner.
6. Evidence and task results are verified.
7. Workflow closes with audit trail.

High-impact account changes require authorized approval; an unverified webhook must never trigger them alone.

## KPI and service quality
Track first response, mean time to acknowledge/resolve, SLA achievement/breach, reopen rate, first-contact resolution, backlog aging, inventory coverage, agent health, availability, maintenance completion, customer feedback and security remediation. Version KPI formulas and preserve existing formulas until formally approved.

## Customer portal
Customer users can create/track requests, view permitted assets and service summaries, see SLA/report, approve designated changes, give feedback and read published documentation. Internal notes, credentials, raw telemetry and other tenant data are never exposed.

## AI assistant
Initial scope: classify/summarize tickets, retrieve approved knowledge, suggest troubleshooting, summarize incidents and draft reports. Retrieval must be permission- and tenant-aware, cite source records, avoid secrets and require human approval for privileged/disruptive actions.

## Example: NAS alert to resolution
Monitoring alert → adapter validation → tenant/host mapping → deduplication → incident/ticket policy → technician assignment → customer notification → diagnosis/evidence → alert recovery → ticket closure by workflow → SLA and asset history update.
