# Contract, SOW & Commercial Service Control

**Document ID:** MSTAR-ITOS-GOV-002 | **Version:** 1.0.0 | **Status:** Draft for controlled review  
**Owner:** Commercial / Service Management | **Approver:** Authorized Management

## 1. Purpose and mandatory rule
Translate every signed commercial commitment into an operationally measurable service baseline. No service may be activated from a proposal, email, purchase order or verbal instruction alone unless the authorized contract exception process explicitly permits a controlled interim start.

## 2. Contract hierarchy
Apply the precedence stated in the executed legal agreement. The service team must maintain a controlled register of: master services agreement (MSA), statement of work (SOW), service description, SLA, OLA, data-processing/security addendum, pricing schedule, change orders, purchase orders where applicable, and customer policies incorporated by reference. Resolve conflicts through Legal/Commercial; operators must not interpret conflicting terms independently.

## 3. Mandatory contract-to-service fields
Each customer service baseline must capture:
- legal entities, contract owner, effective/expiry/renewal dates and notice periods;
- service towers, locations, supported users/assets/apps, service units and explicit exclusions;
- hours, holidays, time zone, languages, channels and coverage model;
- severity definitions, response/restore/resolve targets, service availability and measurement calendar;
- customer prerequisites, dependencies, supplier interfaces and customer-owned tasks;
- access, privacy, data residency, retention, security incident notification and audit rights;
- staffing assumptions, named roles or skill profiles, onsite/remote requirements and substitution rules;
- pricing model, included volumes, overage rates, pass-through costs, taxes and invoice evidence;
- service credits, liability boundaries, acceptance criteria and dispute/escalation path;
- exit assistance, data return/deletion, transition support, asset ownership and survival obligations.

## 4. Contract-to-service transition procedure
1. Commercial uploads the executed agreement and amendments to the approved repository and records version, signature and effective date.
2. Account Manager completes the Contract Obligation Register and identifies ambiguity, missing schedules and dependencies.
3. Service Manager maps each obligation to a process, service catalog item, SLA/KPI, owner, system field and evidence source.
4. Technical Lead validates feasibility, architecture, security controls, capacity and supplier dependencies.
5. Workforce/Finance validate staffing assumptions, cost model, margin and billing units.
6. Security/Privacy review data, access, incident-notification and retention clauses.
7. Authorized approvers resolve exceptions and sign the Service Acceptance Baseline.
8. Operations verifies that ITSM queues, calendars, priorities, reports, escalation contacts and service catalog reflect the approved baseline before Go-live.
9. Material contract changes follow formal change control and trigger impact assessment, re-baselining and customer communication.

## 5. Contract obligation register
Required columns: obligation ID; clause/reference; obligation statement; type (scope/SLA/security/commercial/exit); provider owner; customer owner; due date/frequency; evidence; system of record; consequence; status; exception approval; last review.

## 6. Change, renewal and dispute controls
- No scope expansion through informal ticket instructions. Route recurring or material additional work through change request / SOW variation.
- Record volume thresholds and overage approval before chargeable work.
- Start renewal review at a management-defined lead time; verify performance, demand, risk, price and resource plan.
- Log disputes with disputed clause/metric, evidence snapshot, financial exposure, interim service position and authorized decision.
- Preserve the original baseline and every approved revision; never overwrite signed terms.

## 7. Required records and KPIs
Records: executed contract pack, obligation register, signed service baseline, approved change orders, renewal decision, dispute log and exit obligations. Measures: obligations mapped before Go-live; unapproved scope leakage; contract change lead time; renewal decision timeliness; billing disputes; SLA commitments with verified evidence source.

## 8. Control gates
**No-go:** unsigned/ineffective contract where signature is required; undefined service boundary; unapproved SLA; infeasible coverage; unresolved critical security/privacy gap; missing commercial authority.  
**Conditional go:** only with written, time-bound exception approved by authorized management, risk owner and customer where required, with compensating controls and expiry date.
