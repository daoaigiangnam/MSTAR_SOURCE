# OPS-07 — Preventive Maintenance

**Document ID:** MSTAR-ITOS-OPS-07-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

**RACI:** Technical Lead A; assigned engineer R; Service Manager C; customer system owner A for window/impact approval.

**Procedure:** maintain risk/vendor/contract-based calendar; define CI, task, frequency, owner and expected duration; verify scope/authorization; assess impact/dependency/backup/rollback; raise change if production risk requires; obtain customer window approval; notify users; perform pre-check; execute checklist; perform post-check for health, capacity, logs, security, monitoring and user function; record results and anomalies; update CMDB/runbook; open incident/problem/change for findings; track overdue maintenance.

**Controls:** never reboot/patch/change production solely because a calendar says so without authorization and impact checks. **KPIs:** on-time completion, maintenance-caused incidents, repeat findings, overdue high-risk work. **Records:** work order, approvals, checklist, logs, post-check.

---
**Approval:** Process Owner [Pending] | Reviewer [Pending] | Approver [Pending] | Effective date [Pending].
**Use condition:** approve this SOP, configure customer-specific scope/authority/SLA, identify the system of record and train affected staff before operational use.