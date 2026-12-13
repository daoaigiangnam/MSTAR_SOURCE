# OPS-02 — Incident Management

**Document ID:** MSTAR-ITOS-OPS-02-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Process owner:** Refer to the process RACI and customer-specific service pack.  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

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

---

## Document approval record
| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone process SOP extracted from lifecycle SOP pack | Pending | Pending | Pending | Draft |

**Operational use condition:** this SOP becomes effective only after the process owner approves it, customer-specific scope/authority/SLA are configured, the designated system of record is identified and affected staff are trained.

## Related forms and records
FRM-013 — Major Incident Report for major incidents; ITSM incident timeline and customer communications.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Inputs and prerequisites
Incident/event report; affected service and CI map; customer impact/urgency; priority matrix; SLA clock rules; known errors/runbooks; escalation contacts; monitoring/log evidence; security/privacy indicators; customer communications requirements.

## Exit gate
Incident closes only when service restoration or disposition is validated, impact and timeline are recorded, customer is informed, residual risk is owned, related Problem/Change/Security records are linked and required post-incident review is assigned.
