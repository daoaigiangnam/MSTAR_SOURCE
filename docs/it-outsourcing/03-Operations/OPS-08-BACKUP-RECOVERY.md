# OPS-08 — Backup, Restore & Disaster Recovery

**Owner:** Backup/DR Owner | **Approver:** Service Manager and Customer Service Owner for business objectives

## Workflow
1. Identify workloads/data, owner, criticality, classification and contractual responsibility.
2. Agree recovery objectives: RPO, RTO, retention, legal hold and restore priorities.
3. Design schedule, backup method, encryption, separation, offsite/immutable copy where appropriate and access model.
4. Configure jobs and alerts using dedicated least-privilege identities.
5. Monitor job outcomes and investigate failures within agreed targets.
6. Protect backup administration plane and separate backup credentials from production where possible.
7. Perform restore tests using representative data and isolated/safe target.
8. Record restore start/end, data point, integrity, application validation and achieved RPO/RTO.
9. Maintain DR runbook, dependency list, contact tree and invocation authority.
10. Exercise recovery plan at a risk-based, contractually agreed frequency.
11. Record gaps, remediation owner and retest date; report status to customer.

## Controls
- Backup success is not equivalent to restore success.
- Customer approval is required for production restore/overwrite and data export unless contract defines otherwise.
- Protect encryption keys and backup credentials in approved vault.
- Define responsibilities for SaaS/cloud backup explicitly.
- Security incidents may require preservation before restore; coordinate with Security Owner.

## KPI
Backup job success, protected workload coverage, restore-test success, achieved RPO/RTO and unresolved backup exceptions.