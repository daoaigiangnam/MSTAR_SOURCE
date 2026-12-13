# OPS-06 — Monitoring & Event Management

**Owner:** Monitoring Lead / Technical Lead

## Workflow
1. Define service and CI coverage against contract, criticality and customer authorization.
2. Configure approved monitoring methods, credentials and network paths securely.
3. Define metrics, thresholds, maintenance windows, severity, deduplication and routing.
4. Test alert generation, delivery, ownership and acknowledgement.
5. Correlate related events to reduce alert noise and identify service impact.
6. Create/link incident when alert meets actionable threshold.
7. Assign response owner and follow Incident Management.
8. Review unhandled, flapping, suppressed and false-positive alerts.
9. Review coverage, threshold adequacy, capacity trends and monitoring platform health.
10. Retain monitoring evidence according to policy/contract and update CMDB.

## Controls
- Monitoring access must be least-privilege and segmented by customer.
- Never expose monitoring secrets in configuration repositories.
- Suppression requires reason, owner, expiry and review.
- Monitoring gaps for critical services must be recorded as risks.

## KPI
Critical service coverage, alert acknowledgement, actionable alert ratio, alert-to-incident conversion, monitoring availability and false-positive rate.