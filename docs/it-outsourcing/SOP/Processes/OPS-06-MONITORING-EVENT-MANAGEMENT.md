# OPS-06 — Monitoring & Event Management

**Document ID:** MSTAR-ITOS-OPS-06-SOP-001  
**Version:** 1.1.0 | **Status:** Draft for controlled review  
**Process owner:** Monitoring Lead | **Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [RACI](../06-PROCESS-RACI-MATRIX.md)

## 1. Purpose, scope and trigger
Detect and qualify service events early, route actionable events to the correct owner and maintain trustworthy telemetry. Applies only to customer assets/services explicitly included in the approved monitoring scope. Trigger: onboarding, new CI, alert, threshold change, monitoring failure or service change.

## 2. Roles and authority
Monitoring Lead is accountable for coverage and event quality; NOC/Engineer operates and triages; Service Desk creates/updates incidents; Technical Lead owns remediation; Service Manager owns customer impact and SLA; Security owns security event response; customer system owner authorizes monitoring scope and material changes. Monitoring access does not imply authority to modify the monitored system.

## 3. Inputs and prerequisites
Approved monitoring scope and service map; CI owner and criticality; approved credentials/agent/API method; network/security approval; maintenance calendar; threshold/runbook; routing and on-call matrix; customer SLA and event severity model.

## 4. Procedure
1. Register each monitored CI/service, owner, environment, location, business criticality, data classification and support tower.
2. Confirm written authorization, monitoring method, permitted ports/protocols, account permissions, collection frequency and data destination.
3. Configure secure credentials, TLS where supported, tenant separation, least privilege, collector health and secret rotation.
4. Define metric/event, threshold, severity, duration, deduplication, correlation, suppression, maintenance window and notification route.
5. Test event generation, alert delivery, acknowledgement, ticket creation, escalation and recovery/clear event; retain test evidence.
6. Triage each event: validate source/time, affected CI, dependency, maintenance window, duplicate/flapping status and business impact.
7. For actionable impact, create/link incident, set priority using customer matrix, assign resolver and preserve event reference.
8. For security indicators, suspected compromise or data exposure, invoke security incident response immediately; do not treat as routine infrastructure alert.
9. Track acknowledgement and action; escalate missed acknowledgement, unowned critical event, collector failure or SLA risk.
10. Close event only after condition clears or documented disposition; link incident/change/problem and record root cause or false-positive reason.
11. Review noisy alerts, unmonitored critical assets, stale credentials, collector capacity and coverage gaps at least monthly.
12. Change thresholds, routing, suppression or monitoring scope through controlled change; every suppression has owner, reason, start, expiry and compensating detection.

## 5. Controls and exceptions
No monitoring outside approved scope. Never embed secrets in alert payloads. Suppression must expire automatically or be reviewed. Collector outage is itself an event. Any critical CI without monitoring requires documented risk acceptance and alternate detection. Customer-requested monitoring exclusions must be recorded with owner and impact.

## 6. Evidence and records
Monitoring coverage matrix; CI-to-service map; authorization; configuration baseline; alert test; event/alert history; suppression register; incident links; collector health; monthly coverage review; approved change.

## 7. Measures and review
Critical CI coverage; alert acknowledgement; actionable-alert ratio; false-positive/flapping rate; time in unmonitored state; collector availability; missed/late escalations. Targets and clock rules are customer-specific. Review operational exceptions daily and coverage/noise monthly.

## 8. Exit gate
Event is closed only when condition clears or disposition is approved, related incident/change is linked, owner and customer communication are recorded, and any monitoring gap has an accountable action.


## Related forms and records
FRM-025 — Monitoring Coverage & Alert Matrix; monitoring event history and linked incident records.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.