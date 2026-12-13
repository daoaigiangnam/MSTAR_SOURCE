# SLA / OLA / Service Catalog Configuration Template

**Document ID:** MSTAR-ITOS-SOP-GOV-007 | **Version:** 1.0.0 | **Status:** Draft template

> This is a configuration template, not a promise of service levels. Populate targets only from an executed contract or approved internal OLA. A blank field is a gap requiring resolution before SLA reporting.

## 1. Service definition
| Field | Value |
|---|---|
| Customer / Customer ID | [Populate] |
| Contract ID / version | [Populate] |
| Service / service tower | [Populate] |
| Provider service owner | [Populate] |
| Customer service owner | [Populate] |
| Service hours / time zone | [Populate] |
| Business / holiday calendar | [Populate] |
| Support channels | [Populate] |
| Covered sites / users / assets | [Populate] |
| Exclusions / volume limits | [Populate] |
| Effective / expiry date | [Populate] |

## 2. Priority definition
Define impact and urgency criteria with customer. Priority must be calculated from the agreed matrix, not requester seniority. Include business service criticality, users/sites affected, workaround, data/security/safety impact and time sensitivity.

| Priority | Impact criteria | Urgency criteria | Approver / override |
|---|---|---|---|
| P1 Critical | [Customer-defined] | [Customer-defined] | [Role] |
| P2 High | [Customer-defined] | [Customer-defined] | [Role] |
| P3 Medium | [Customer-defined] | [Customer-defined] | [Role] |
| P4 Low | [Customer-defined] | [Customer-defined] | [Role] |

## 3. Metric definition register
| Metric | Type SLA/OLA | Priority/service | Start event | Stop event | Target | Calendar | Pause/exclusions | Source | Owner |
|---|---|---|---|---|---|---|---|---|---|
| Response | [ ] | [ ] | [ ] | [ ] | [Contract] | [ ] | [ ] | ITSM | [ ] |
| Update cadence | [ ] | [ ] | [ ] | [ ] | [Contract] | [ ] | [ ] | ITSM | [ ] |
| Restoration | [ ] | [ ] | [ ] | [ ] | [Contract] | [ ] | [ ] | ITSM/Monitoring | [ ] |
| Resolution | [ ] | [ ] | [ ] | [ ] | [Contract] | [ ] | [ ] | ITSM | [ ] |
| Request fulfilment | [ ] | [ ] | [ ] | [ ] | [Catalog/Contract] | [ ] | [ ] | ITSM | [ ] |
| Availability | [ ] | [ ] | [ ] | [ ] | [Contract] | [ ] | [ ] | Monitoring | [ ] |

Response is not restoration; restoration is not necessarily permanent resolution. Define each separately. State whether the clock runs in business hours or elapsed hours and how time-zone rules apply.

## 4. Service catalog item template
Catalog ID; service name; description; eligible requester; prerequisites; approval path; fulfillment group; expected fulfillment target; included quantity; chargeable boundary; required fields; security/data classification; validation; closure evidence; standard change reference; owner; review date.

## 5. SLA clock test cases
Test: within service hours; outside service hours; weekend/holiday; priority change; customer-wait pause; supplier-wait rule; reopen; reassignment; duplicate; emergency; missing timestamp; time-zone boundary. Record expected vs actual and sign-off before activation.

## 6. Monthly SLA scorecard
Period; source extract timestamp; metric; target; eligible count; compliant count; non-compliant count; result; excluded count/reason; sample size; data quality exceptions; breach analysis; corrective action; owner; due date; approver.

## 7. Approval and change control
Customer contract owner approves contractual SLA. Service Director approves internal OLA and resource commitment. ITSM owner validates configuration. Any target, calendar, pause, exclusion or formula change requires version, effective date, impact assessment, approval and controlled communication.