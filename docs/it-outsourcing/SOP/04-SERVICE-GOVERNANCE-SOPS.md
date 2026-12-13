# SERVICE GOVERNANCE — Detailed Standard Operating Procedures

**Document ID:** MSTAR-ITOS-SOP-GOV-001 | **Version:** 1.0.0 | **Status:** Draft  
**Owner:** Service Manager | **Governance principle:** measure from authoritative data, disclose limitations and turn review findings into owned actions.

## GOV-01 — SLA & KPI Management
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

## GOV-02 — Service Reporting & Customer Review
**RACI:** Service Manager A/R; Account Manager C; technical/process owners R for content; customer service owner C/A for decisions.

**Monthly report minimum:** executive summary; service scope/volume changes; ticket trend and backlog aging; SLA/KPI with denominator; major/repeat incidents and RCA; changes and outcomes; maintenance; availability/monitoring/capacity; backup/restore where contracted; access/security exceptions; risks/suppliers; customer dependencies; satisfaction; improvement; decisions/actions.

**Procedure:** define reporting period and cut-off; extract source data; validate totals against ITSM; request tower-owner narratives; distinguish facts, analysis, assumptions and limitations; draft report; quality review by Service Manager; secure distribution to authorized recipients; conduct service review; record decisions, actions, owners, due dates and customer dependencies; track prior actions to closure.

**Controls:** report only authorized customer data; avoid unsupported claims; reconcile numbers to source. **KPIs:** report on-time, data correction rate, action closure, review attendance. **Records:** FRM-015/017, source extract, minutes, action register.

## GOV-03 — Risk, Compliance & Supplier Management
**RACI:** Service Manager A for service risk; Security/Privacy Owner A for specialist risks; supplier owner R; Account Manager C; customer owner A for customer risk acceptance.

**Procedure:** register risk with cause-event-impact, affected service/CI, likelihood, impact, inherent rating, existing controls, residual rating, treatment, owner, approver, due date, expiry and evidence; identify from assessment, incident, change, audit, capacity, access, backup, supplier and feedback; choose avoid/mitigate/transfer/accept; require authorized risk acceptance with expiry and compensating controls; review high risks at weekly/monthly governance; maintain supplier register with service, contract, owner, support contacts, escalation, SLA contribution, access/data exposure, renewal and continuity dependency; monitor supplier incidents and performance; track compliance obligations with qualified legal/security owners; verify treatment effectiveness.

**Controls:** no self-acceptance of material risk by the person responsible for creating it; risk acceptance is time-bound; supplier SLA does not remove provider accountability to customer. **KPIs:** overdue high risks, expired exceptions, supplier SLA misses, repeat control findings. **Records:** risk register, exception register, supplier register, obligation register, review minutes.

## GOV-04 — Continual Service Improvement
**RACI:** Service Manager A; improvement owner R; Technical Lead/Process Owner R; Finance C for cost/benefit; customer sponsor A for customer-funded/scope-changing work.

**Procedure:** register opportunity from SLA, incidents, feedback, audit, automation, lifecycle, risk or capacity; define problem/opportunity and baseline; quantify expected outcome, benefit, cost, effort, risk and dependency; identify whether included operational improvement or chargeable project/change; obtain sponsor and approval; assign owner, milestones and measures; implement through approved change/project; measure benefit and unintended effects against baseline; obtain customer acceptance where relevant; update SOP, knowledge, monitoring, training and service catalog; close only after evidence and lessons recorded.

**Controls:** do not silently convert chargeable project into BAU or change contracted scope without variation. **KPIs:** verified benefits, improvement aging, repeat incidents reduced, action closure. **Records:** FRM-018, business case, change/project, before/after evidence, acceptance.

## MONTHLY SERVICE GOVERNANCE CYCLE
1. Period close and raw data extraction.
2. Data quality and SLA/KPI validation.
3. Technical/process owner inputs.
4. Service Manager quality review.
5. Secure report distribution.
6. Customer service review and decisions.
7. Action owner/due date assignment.
8. Prior action follow-up and risk escalation.

## GOVERNANCE EXIT GATE
A reporting period is closed only when source data is preserved, calculations are reproducible, exclusions are disclosed, report is approved, customer review is recorded and actions have owners and due dates.