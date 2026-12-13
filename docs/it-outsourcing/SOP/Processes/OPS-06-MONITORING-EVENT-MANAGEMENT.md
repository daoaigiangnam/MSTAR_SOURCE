# OPS-06 — Monitoring & Event Management

**Document ID:** MSTAR-ITOS-OPS-06-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

**RACI:** Monitoring Lead A; NOC/Engineer R; Service Manager C; customer system owner C; Security C.

**Procedure:** define in-scope CI/metrics/coverage and maintenance windows; authorize telemetry and credentials; configure least privilege, encryption and customer separation; define thresholds, severity, deduplication, suppression and routing; test alert creation/delivery/acknowledgement; triage and correlate events; create incident for actionable impact; document false positives/noise; review unmonitored critical assets, collector health and alert failure; maintain threshold changes through change control.

**Controls:** suppression has owner/reason/expiry; no monitoring beyond contract/authorization; protect telemetry and credentials. **KPIs:** critical asset coverage, alert acknowledgement, actionable alert ratio, false positive/flapping, unmonitored time. **Records:** monitoring matrix, event history, alert test, linked incidents and suppression register.

---
**Approval:** Process Owner [Pending] | Reviewer [Pending] | Approver [Pending] | Effective date [Pending].
**Use condition:** approve this SOP, configure customer-specific scope/authority/SLA, identify the system of record and train affected staff before operational use.