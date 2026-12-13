# GOV-01 — SLA & KPI Management

**Document ID:** MSTAR-ITOS-GOV-01-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

**Purpose/trigger:** measure service performance against signed obligations and internal operational targets. **RACI:** Service Manager A; ITSM/Data Owner R; Process Owners R; Finance/Quality C; customer service owner C/A for contractual acceptance.

**Procedure:**
1. Maintain metric register with name, type (contractual SLA or internal KPI/OLA), definition, owner, formula, numerator, denominator, priority, scope, calendar, time zone, start/stop events, pauses, exclusions, source and target approval.
2. Transcribe contractual target and clock rules from signed agreement; never infer missing terms.
3. Configure ITSM clocks and test representative P1-P4, after-hours, pause, reopen and customer-dependency cases.
4. Close reporting period; extract immutable raw data from authoritative system; preserve query/version.
5. Validate duplicates, missing timestamps, incorrect priority, invalid pauses, reopened records, excluded tickets and source outages.
6. Calculate results by customer/service/priority; show sample size and data-quality exceptions.
7. Compare to target; identify breach, near miss, trend and root cause; distinguish supplier/customer dependency from provider-controlled cause without hiding total service impact.
8. Assign corrective actions with owner/due date; review with customer; retain approval and report version.

**Controls:** denominator/exclusions must be disclosed; no changing formula after period close without versioned restatement. **KPIs:** data completeness, scorecard on-time, metric disputes, SLA breaches and repeat breach. **Records:** KPI dictionary, raw extract, calculation workbook/query, validation sign-off, scorecard.

---
**Approval:** Process Owner [Pending] | Reviewer [Pending] | Approver [Pending] | Effective date [Pending].
**Use condition:** approve this SOP, configure customer-specific scope/authority/SLA, identify the system of record and train affected staff before operational use.

## Related forms and records
FRM-016 — SLA/KPI Scorecard; FRM-029 — KPI Data Quality & SLA Validation; raw source extract.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Exit gate
A reporting cycle is complete only when the metric definitions and contractual source clauses are confirmed, raw source data is preserved, calculations and exclusions are validated, the scorecard is independently reviewed where feasible, breaches/actions are assigned, disputes are logged and the approved report version is retained.


## Inputs and prerequisites
Executed contract/SLA schedule; approved metric dictionary and version; service calendar/timezone; ITSM/monitoring source data; priority and clock events; pause/exclusion rules; reporting cut-off; process-owner certification.


## Escalation and exception handling
Escalate suspected metric manipulation, missing or unreliable source data, disputed clock rules, unauthorized exclusions, repeated SLA breach, report delay or potential service credit to Service Manager, data owner, Account/Finance and customer governance. Do not certify a metric that cannot be reproduced; disclose the limitation and use a controlled restatement.
