# Operational Control, Escalation & Evidence Standard

**Document ID:** MSTAR-ITOS-GOV-003 | **Version:** 1.0.0

## 1. Control gates

| Gate | Mandatory condition | Evidence |
|---|---|---|
| Opportunity acceptance | Customer fit, need and capability assessed | Qualification record |
| Scope approval | In-scope, exclusions, volumes, locations and assumptions clear | Signed scope matrix |
| Contract activation | Contract, SLA, contacts and authority matrix effective | Executed contract and service record |
| Transition acceptance | Assets, access, gaps, risks and dependencies recorded | Transition checklist |
| Go-live | Readiness criteria met or exceptions formally accepted | Go-live approval |
| Work authorization | Valid ticket/request/change/work order and approval | ITSM record |
| Change implementation | Risk, plan, test, rollback and approval complete | Change record |
| Ticket closure | Resolution, evidence, customer update and category complete | Ticket audit trail |
| Monthly governance | Data validated, service reviewed and actions assigned | Service report/minutes |
| Exit completion | Handover accepted, access revoked, obligations reconciled | Exit certificate |

## 2. Priority and escalation

Priority must derive from **impact and urgency**, not from the requester's seniority alone.

Illustrative model (contract must define actual targets):

| Priority | Typical condition | Internal handling |
|---|---|---|
| P1 Critical | Broad outage, critical business service unavailable, severe security event | Immediate incident command, senior technical escalation and customer communications |
| P2 High | Major function degraded, significant users affected, no acceptable workaround | Expedited assignment and regular status updates |
| P3 Medium | Limited impact, workaround available, standard business function affected | Normal prioritized queue |
| P4 Low | Minor issue, information or low-impact request | Planned queue / service request workflow |

The contract/SLA must separately define:
- service hours and holiday calendar;
- response, update, restoration and resolution targets;
- pause rules and customer-dependency rules;
- measurement start/stop events;
- exclusions and evidence;
- escalation contacts and time thresholds.

Do not assume response time equals resolution time. Do not publish example targets as contractual commitments.

## 3. Escalation triggers

Escalate when:
- a ticket is forecast to breach SLA;
- impact increases or workaround fails;
- a security, privacy or safety event is suspected;
- action exceeds engineer authority or approved scope;
- change fails or rollback is invoked;
- a supplier dependency blocks recovery;
- customer approval is delayed and risk is increasing;
- repeated incidents indicate a systemic problem.

Escalation record must include current impact, actions taken, decision required, owner, next update time and customer communication status.

## 4. Evidence quality

Evidence should be:
- attributable to an operator or system identity;
- timestamped and linked to the customer and work record;
- sufficient to demonstrate approval, execution and validation;
- stored in an approved location with appropriate access;
- free of passwords, tokens, recovery codes and unnecessary sensitive data.

Use sanitized logs and screenshots. Redact personal data and secrets. Do not upload customer production dumps or credentials into source control.

## 5. Operational review cadence

| Cadence | Review | Owner |
|---|---|---|
| Daily | P1/P2, aging tickets, SLA risk, monitoring alerts, staffing coverage | Service Desk Lead / IT Lead |
| Weekly | Backlog, repeat incidents, planned changes, maintenance, risks | Service Manager |
| Monthly | SLA/KPI, service report, security/access exceptions, backup evidence, customer actions | Service Manager |
| Quarterly | Service value, capacity, risk trends, supplier performance, improvement portfolio | Service Director + Customer |
| Annual / contract review | Scope, SLA, price, asset and contact baseline, continuity and renewal | Account + Service Manager |

## 6. Exception register minimum fields

ID, customer, service/system, exception, reason, risk, impact, compensating control, approver, owner, opened date, expiry, remediation due date, status and closure evidence.
