# OPS-08 — Backup, Restore & Disaster Recovery

**Document ID:** MSTAR-ITOS-OPS-08-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

**RACI:** Backup/DR Owner A; technical backup operator R; Security C; Service Manager C; customer data/service owner A for recovery priority and acceptance.

**Procedure:** classify workloads/data and owner; agree RPO/RTO, retention, restore priority and exclusions; document backup design, encryption, access segregation, offsite/immutable copy where appropriate and failure alerting; monitor job outcomes and capacity; investigate failures; protect backup admin plane; define restore authorization and safe target; test representative restore; record restore point, start/end, integrity, application consistency, achieved RPO/RTO and business validation; maintain DR runbook, dependency map, contacts and invocation authority; exercise by risk/contract; track gaps and retest.

**Controls:** backup success is not proof of recoverability; no production overwrite during test without explicit approval; protect restored data to same classification. **KPIs:** backup success, restore test pass, workload coverage, achieved RPO/RTO, unresolved exceptions. **Records:** backup matrix, job reports, restore test, DR exercise, approvals.

---
**Approval:** Process Owner [Pending] | Reviewer [Pending] | Approver [Pending] | Effective date [Pending].
**Use condition:** approve this SOP, configure customer-specific scope/authority/SLA, identify the system of record and train affected staff before operational use.