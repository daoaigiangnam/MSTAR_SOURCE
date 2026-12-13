# Control Test & Internal Audit Matrix

**Document ID:** MSTAR-ITOS-SOP-AUD-010 | **Version:** 1.0.0 | **Status:** Draft  
**Owner:** Quality / Process Owner | **Review cadence:** risk-based; minimum quarterly sampling for critical controls.

## 1. Control objectives and test procedures

| Control ID | Objective / risk | Required control | Sample test | Evidence expected | Severity if failed |
|---|---|---|---|---|---|
| CTL-01 | Unauthorized customer work | Every activity has valid work record and requester authorization | Sample tickets and compare requester to authority matrix | Ticket, identity and approval | High |
| CTL-02 | Scope leakage | Work is checked against signed scope/catalog | Sample out-of-scope and chargeable work | Contract, catalog, change/quote approval | High |
| CTL-03 | SLA misreporting | SLA clocks match signed definitions | Recalculate sample records independently | Contract SLA, ITSM config, raw data | High |
| CTL-04 | Unowned ticket | Every active ticket has one accountable owner | Sample open and pending queues | Assignment and next action | Medium |
| CTL-05 | False closure | Closure requires validation and evidence | Sample closed incidents/requests | Resolution, test, customer update | High |
| CTL-06 | Poor major incident control | Major incidents have command, timeline and communication | Review each P1 or sample major events | Incident timeline, bridge notes, PIR | High |
| CTL-07 | Unauthorized production change | Production changes approved before implementation | Sample normal/emergency changes | Risk, approval, window, implementation log | Critical |
| CTL-08 | Inadequate rollback | Changes have credible test and rollback plan | Inspect high-risk change records | Test evidence, rollback trigger and steps | High |
| CTL-09 | Privilege misuse | Named, least-privilege, time-bound access | Sample privileged accounts and sessions | Approval, MFA, PAM log, expiry | Critical |
| CTL-10 | Orphaned access | Leaver/role-change access is revoked | Trace leavers to identity systems | HR/assignment event, revocation logs | Critical |
| CTL-11 | Secret leakage | Secrets absent from tickets, Git and documents | Search approved repositories/ticket samples using safe patterns | Scan result and remediation record | Critical |
| CTL-12 | Inaccurate CMDB | Critical CI ownership and relationships are verified | Sample critical service dependencies | CI record, source, verifier, owner | Medium |
| CTL-13 | Blind monitoring | Critical services have tested alert routes | Trigger controlled alert and inspect delivery | Monitoring matrix, alert test, ticket | High |
| CTL-14 | Backup false assurance | Restore capability is tested | Inspect restore tests and business validation | Restore log, integrity and RPO/RTO | Critical |
| CTL-15 | Uncontrolled maintenance | Maintenance is authorized and validated | Sample patch/reboot/maintenance orders | Approval, window, pre/post checks | High |
| CTL-16 | Supplier dependency failure | Supplier escalation and service commitments are known | Sample supplier incidents | Supplier contacts, SLA, escalation | Medium |
| CTL-17 | Unaccepted onboarding risk | Go-live has readiness evidence and approval | Sample recently activated customers | FRM-009, risk acceptance, customer signoff | High |
| CTL-18 | Data leakage at exit | Transfer and disposition are authorized | Sample closed customer exits | Manifest, approval, deletion/retention evidence | Critical |
| CTL-19 | Residual provider access | Exit access revocation is verified | Reconcile access inventory to system logs | Revocation log, account inventory | Critical |
| CTL-20 | Governance actions not completed | Review actions have owners and due dates | Sample monthly review action register | Minutes, action status, closure evidence | Medium |

## 2. Audit execution method
1. Define audit objective, period, customer sample, process sample and auditor.
2. Obtain read-only evidence from authoritative systems; record source, query and extraction timestamp.
3. Select sample based on risk: P1/P2, privileged access, emergency changes, failed backups, repeated incidents, customer exits and exceptions receive priority.
4. Test design and operating effectiveness separately. A documented procedure does not prove it was followed.
5. Record criterion, evidence, condition, cause, impact, risk rating and recommendation.
6. Discuss factual accuracy with process owner; do not let owner suppress or rewrite evidence.
7. Assign corrective action owner, due date and interim compensating control.
8. Independently retest effectiveness before closure.
9. Escalate critical findings immediately to Service Director and Security/Customer authority as appropriate.

## 3. Finding severity and escalation
- **Critical:** active unauthorized access, secret exposure, material data loss, unapproved destructive change or unverified exit access. Contain immediately; notify designated security/customer authority; management review.
- **High:** material SLA/control failure, repeated major incident, unapproved production change, failed restore capability or critical readiness gap. Corrective plan and management tracking required.
- **Medium:** process inconsistency with bounded impact; assign corrective action and due date.
- **Low:** documentation or efficiency improvement with no material control failure.

Severity must consider actual exposure, likelihood, impact, scope and compensating controls. Contractual/customer notification obligations take precedence.

## 4. Audit report template
Audit ID; scope; period; auditor; process owner; sample method; sample size; evidence sources; control tested; pass/fail; finding; severity; risk; cause; corrective action; owner; due date; management response; retest date; effectiveness result; closure approval.

## 5. Assurance KPIs
Critical/high findings overdue; repeat finding rate; corrective action effectiveness; privileged access review completion; unauthorized change count; restore test coverage; ticket evidence compliance.