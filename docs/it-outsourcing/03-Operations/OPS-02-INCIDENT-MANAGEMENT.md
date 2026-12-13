# OPS-02 — Incident Management

**Owner:** Incident Manager / Service Manager | **Record:** incident ticket and post-incident review

## Trigger
Unplanned interruption, degradation, security event affecting service, monitoring alert requiring response or user-reported disruption.

## Workflow
1. Detect and log incident; link alerts and affected services/CIs.
2. Assess impact, urgency, scope, safety/security and business criticality.
3. Assign priority under customer-specific matrix and appoint incident owner.
4. For Major Incident, appoint Incident Commander; establish technical workstreams and communication lead.
5. Stabilize: protect people/data, contain impact, invoke workaround or recovery plan.
6. Investigate using approved diagnostics; preserve relevant logs/evidence for security or forensic cases.
7. Escalate to senior engineering, supplier, customer owner or security/privacy team as needed.
8. Provide customer updates at contract-defined cadence, including impact, actions, workaround and next update.
9. Restore service and validate with monitoring and customer/service owner.
10. Record timeline, affected users/services, actions, cause (known/unknown), restoration and residual risk.
11. Close incident when closure criteria met; create Problem record for recurring, high-impact or unexplained events.
12. Conduct post-incident review for Major Incident, failed recovery, security incident or trend; assign corrective actions.

## Major Incident controls
- Declare using documented threshold and authority.
- Maintain a single timeline and decision log.
- Separate technical recovery from customer communications.
- Preserve evidence and avoid unapproved changes during investigation.
- Do not publish speculative root cause or blame.
- Track actions to verified closure.

## KPI
Time to acknowledge, time to restore, incident recurrence, major incident action closure and customer update compliance. Restoration and resolution are distinct measures.