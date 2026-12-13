# OPS-08 — Backup, Restore & Disaster Recovery

**Document ID:** MSTAR-ITOS-OPS-08-SOP-001  
**Version:** 1.1.0 | **Status:** Draft for controlled review  
**Process owner:** Backup/DR Owner | **Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [RACI](../06-PROCESS-RACI-MATRIX.md)

## 1. Purpose, scope and trigger
Protect recoverability of contracted workloads and data, and demonstrate recovery against customer-approved objectives. Trigger: onboarding, backup job failure, restore request, material workload change, disaster declaration or scheduled recovery exercise.

## 2. Roles and authority
Backup/DR Owner is accountable for design and evidence; backup operator executes; Security governs backup-plane access and data protection; Service Manager coordinates service/SLA; customer data/service owner approves recovery priority, restore target and business acceptance; only designated authority may declare DR invocation.

## 3. Inputs and prerequisites
Workload/CI inventory; data owner/classification; agreed RPO/RTO; retention and legal hold; backup scope/exclusions; architecture and dependencies; encryption/key ownership; recovery runbook; restore authorization; test schedule; supplier responsibilities.

## 4. Procedure
1. Classify each workload and dataset; identify owner, criticality, dependencies, data location and contractual scope.
2. Agree RPO, RTO, retention, backup frequency, restore priority, application consistency, exclusions and responsibility boundaries with customer.
3. Document backup topology, copy locations, encryption, immutable/offline protection where appropriate, access segregation, key recovery and monitoring.
4. Protect backup administration plane with named identities, MFA, least privilege, separate credentials and audit logs.
5. Configure job schedules, capacity thresholds, failure notifications, retention and deletion controls; test alert routing.
6. Monitor job outcomes and storage/capacity daily or at contract-defined cadence; investigate failures, missed windows, suspicious deletion and replication lag.
7. For restore, verify requester authority, dataset, point-in-time, target, purpose, data classification, overwrite risk and approval.
8. Restore first to an isolated or approved target where feasible; prevent accidental overwrite of production.
9. Validate integrity, malware/security status where applicable, application consistency, permissions, sample records and business function with data owner.
10. Record actual restore point, request/approval, start/end, elapsed time, data loss window, achieved RPO/RTO and validation result.
11. Maintain DR runbook with decision authority, communications, dependencies, alternate access, supplier contacts, recovery order and return-to-normal plan.
12. Exercise restore and DR scenarios at risk/contract-defined intervals; capture observations, gaps, owners and retest evidence.

## 5. Controls and exceptions
Successful backup jobs do not prove recoverability. No production overwrite without explicit authorization and rollback plan. Restored data retains original classification and access controls. Backup failure affecting an agreed objective is escalated as service risk/incident. RPO/RTO targets must not be invented where contract is silent; obtain customer decision.

## 6. Evidence and records
Backup matrix; job history; failure tickets; access audit; restore request and approval; restore logs; integrity/business validation; RPO/RTO result; DR exercise report; corrective action and risk acceptance.

## 7. Measures and review
Backup success by workload; coverage; restore-test pass rate; achieved RPO/RTO; failed-job age; capacity headroom; unresolved recovery exceptions. Report backup and restore success separately.

## 8. Exit gate
Close restore only after data owner validates result and evidence is stored. Close DR exercise only after findings have owners and retest criteria. Any failed critical restore remains an open risk until formally treated.


## Related forms and records
FRM-014 — Backup/Restore Report; DR exercise record and RPO/RTO validation.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.