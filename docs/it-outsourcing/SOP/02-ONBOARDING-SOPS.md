# TRANSITION & ONBOARDING — Detailed SOPs

**Document ID:** MSTAR-ITOS-SOP-ONB-001 | **Version:** 1.0.0 | **Status:** Draft  
**Owner:** Service Manager | **Applies to:** every new customer, new service tower or material transition.

## ONB-01 — Sales-to-Operations Handover
**Purpose/trigger:** transfer complete and accurate commitments from Sales to Delivery after contract signature or approved transition authorization.

**RACI:** Account Manager A/R for completeness; Service Manager A for operational acceptance; Technical Lead R for technical review; Security/Finance/Legal C; customer service owner C/I.

**Inputs:** signed contract and schedules, approved proposal, scope/SLA, solution/capacity model, assessment, pricing boundaries, assumptions/exclusions, risk register, stakeholder and supplier list.

**Flow:** `Award/authorization → assemble pack → handover meeting → gap review → accept/reject → create service record`.

**Procedure:**
1. Account Manager opens handover record and links authoritative signed documents.
2. Transfer every customer promise, SLA, coverage, volume, exclusion, assumption, remediation commitment, transition milestone, chargeable boundary and exit obligation.
3. Review current-state findings, known risks, unsupported assets, dependencies, supplier contracts and customer actions.
4. Confirm customer service owner, authorized requesters/approvers, emergency contacts, escalation, communication channels and time zone.
5. Confirm staffing, skills, backup coverage, shift, onsite dispatch and supplier escalation.
6. Service Manager checks that SLA is measurable and deliverable; Technical Lead checks technical assumptions; Security checks access/data obligations.
7. Record gaps as blocker, conditional acceptance or accepted risk with approver, owner and due date.
8. Service Manager signs acceptance or returns handover with explicit missing items; Account Manager resolves and resubmits.
9. Create customer/service IDs and schedule transition kickoff.

**Controls/evidence:** no reliance on sales presentation alone; signed agreement is authoritative. Evidence: handover checklist, meeting minutes, contract links, risk/action list, acceptance record. KPI: handover completeness, gaps found after acceptance, time from award to accepted handover.

## ONB-02 — Infrastructure Discovery & Baseline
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

## ONB-03 — Access, Identity & Credential Onboarding
**Purpose/trigger:** grant controlled provider access to customer systems.

**RACI:** Customer System Owner A for customer authorization; Security Owner A/R for control design; Technical Lead R for implementation; Service Manager C; named engineer R for acknowledgement.

**Inputs:** approved access request, named user, system/role, business purpose, sponsor, duration, customer policy, MFA/PAM/Vault.

**Flow:** `Request → verify sponsor/scope → approve → provision → test/log → review → revoke`.

**Procedure:**
1. Request access per named person; shared accounts are prohibited unless unavoidable, explicitly approved and individually attributable through PAM.
2. Validate identity, employment/assignment, customer sponsor, system, role, purpose, privilege and expiry.
3. Obtain customer system owner approval and Security approval for privileged/sensitive access.
4. Provision unique identity, MFA and least privilege; segregate customer tenants and environments.
5. Store secrets only in approved vault/PAM; record vault reference, never the secret itself.
6. Test access, logging, session recording where required and approved source/network restriction.
7. Record issue date, approver, owner, expiry, review date and emergency revocation route.
8. Review access on role change, contract change, periodic recertification and suspected compromise.
9. Revoke promptly when assignment ends; verify removal in system logs.

**Controls/evidence:** no personal email/phone as sole organizational recovery channel for shared infrastructure; no secrets in source control, tickets, chat or spreadsheet. Evidence: FRM-007, approvals, vault audit reference, access test and revocation evidence. KPI: overdue access review, orphaned account, privileged access exception.

## ONB-04 — Documentation, CMDB & Knowledge Setup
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

## ONB-05 — Transition Acceptance & Go-live
**Purpose/trigger:** authorize start of steady-state service only when operational readiness is evidenced.

**RACI:** Service Manager A/R for readiness recommendation; Service Director A for internal exception; customer service owner A for customer acceptance; Technical Lead, Security, Service Desk Lead R/C.

**Inputs:** signed scope/contract, handover, CMDB, access register, runbooks, risk register, SLA configuration, monitoring, staffing plan, supplier contacts.

**Flow:**
```mermaid
flowchart TD
 A[Transition plan] --> B[Collect readiness evidence]
 B --> C[Operational and security tests]
 C --> D{Critical blockers?}
 D -- Yes --> E[Remediate / defer Go-live]
 E --> B
 D -- No --> F[Internal readiness approval]
 F --> G[Customer acceptance]
 G --> H{Both approved?}
 H -- No --> E
 H -- Yes --> I[Activate service and hypercare]
 I --> J[Hypercare exit review]
```

**Procedure:**
1. Build transition plan with milestones, owners, dependencies, communications and rollback/deferral plan.
2. Verify contract/scope/SLA effective or explicit authorization; service hours/calendar and authority matrix published.
3. Test ticket intake, routing, priority, SLA clock, escalation, customer notification and report extraction.
4. Verify critical CI and dependencies; validate secure access, MFA, vault, logs and revocation route.
5. Test monitoring alert delivery and ownership; verify backup responsibilities, recent job status and restore evidence where contracted.
6. Confirm runbooks, supplier escalation, primary/backup staffing, shift handover and customer contact channels.
7. Review risk/gap register. Critical security, privacy, safety, access, recovery or coverage gaps block Go-live unless authorized exception with compensating control is approved.
8. Obtain internal sign-off and explicit customer acceptance by authorized person.
9. Publish activation date, support channel, escalation and hypercare schedule.
10. Run hypercare; review ticket quality, alert noise, access issues, unresolved risks and staffing. Exit hypercare only with documented acceptance.

**Evidence:** FRM-005/009, test records, approvals, risk exceptions, activation notice, hypercare report. KPI: readiness pass rate, post-Go-live critical defects, transition action aging.

## ONBOARDING EXIT GATE
No steady-state ownership transfer without: accepted handover; customer authorization; minimum CI/dependency baseline; working secure access; service desk/SLA/monitoring tests; runbooks and supplier routes; staffed coverage; risk acceptance; internal and customer Go-live approval.