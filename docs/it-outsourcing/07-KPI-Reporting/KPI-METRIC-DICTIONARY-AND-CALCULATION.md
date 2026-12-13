# KPI Metric Dictionary & Calculation Standard

**Document ID:** MSTAR-ITOS-KPI-001 | **Version:** 1.0.0 | **Status:** Draft; targets are customer-specific  
**Owner:** Service Management / Reporting | **Approver:** Service Delivery Management

## 1. Measurement principles
Every metric must have a unique ID, purpose, formula, unit, population, exclusions, source fields, time zone, calendar, owner, validation, target, reporting cadence and version. The signed contract determines contractual SLA. Internal KPI targets must be labelled internal and must not be represented as contractual commitments.

## 2. Standard metric specification
| Field | Required definition |
|---|---|
| Metric ID/name | Stable identifier and business-readable name |
| Objective | Outcome or control being measured |
| Formula | Numerator / denominator and aggregation |
| Population | Included service, customer, priority, channel and period |
| Exclusions | Approved exclusions and reason codes |
| Clock rules | Start, pause, resume, stop, business calendar and timezone |
| Source | ITSM, monitoring, CMDB, survey, finance or workforce fields |
| Owner | Data owner and accountable metric owner |
| Validation | Reconciliation, sample, missing-data and override checks |
| Target | Contractual or internal; approval and effective date |
| Reporting | Daily/weekly/monthly cadence and audience |

## 3. Core service desk and operations metrics
- First response compliance = eligible tickets with first meaningful response within target / eligible tickets × 100.
- Resolution compliance = eligible tickets resolved within target / eligible tickets × 100. Define whether target is resolve or restore and which priority clock applies.
- First contact resolution = eligible contacts resolved without transfer/reopen within defined window / eligible contacts × 100.
- Reopen rate = tickets reopened within defined window / tickets resolved in cohort × 100.
- Backlog ageing = open eligible tickets grouped by age bands at period end.
- Change success rate = changes completed without attributable incident/rollback within review window / implemented changes × 100.
- Availability = (agreed service minutes − unavailable minutes) / agreed service minutes × 100, using contract-defined exclusions and measurement point.
- Backup success = successful scheduled jobs / eligible scheduled jobs × 100; restore test success is reported separately.
- Customer satisfaction = valid survey score using documented response population and scale; disclose response rate.

## 4. Balanced internal KPI scorecard
A suggested internal weighting baseline (subject to management approval and role applicability):
| Dimension | Weight | Example measures |
|---|---:|---|
| Productivity | 25% | throughput adjusted for complexity, productive capacity, workload |
| SLA compliance | 35% | first response, restoration/resolution compliance |
| Quality / reopen | 15% | reopen, resolution quality, audit sample |
| Process compliance | 15% | categorization, evidence, approval and knowledge usage |
| Ticket responsiveness | 10% | acknowledgement, update cadence and customer communication |

Score each dimension using a published scale and verified source data. Missing or invalid data must be marked unavailable, not silently scored as zero or 100. Do not compare roles with materially different case mix or duties using one unadjusted productivity target. Security breaches, falsification or serious process violations require separate governance and must not be offset by high ticket volume.

## 5. SLA clock governance
Define business calendar, holidays, timezone, response event, restore/resolve event, pause codes, customer dependency, vendor dependency, major incident treatment, duplicate/linked ticket handling, pending status, reopened tickets, measurement cut-off and correction window. Every manual exclusion requires reason, evidence and approver.

## 6. Data quality and assurance
Before publishing: reconcile ticket counts to source; test timestamp order; detect duplicate IDs; inspect null priority/customer/service; verify pause reasons; sample exclusions; reproduce calculations; compare to prior period; obtain owner certification. Preserve raw snapshot, formula version, correction log and approved report.

## 7. Reporting and action
Report actual, target, trend, sample size, exclusions, confidence/data quality, breach root cause, customer impact, owner and corrective action. A red metric requires a documented action and due date; repeated breach triggers problem/RCA and governance escalation.
