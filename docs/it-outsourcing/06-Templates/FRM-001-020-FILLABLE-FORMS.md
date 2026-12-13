# FRM-001 to FRM-020 — Fillable Operational Forms

**Document ID:** MSTAR-ITOS-FRM-SET-001 | **Version:** 1.0.0 | **Status:** Draft templates  
**Instruction:** Create one controlled record per transaction. Attach evidence in the designated system of record. Never record passwords, tokens, private keys or recovery codes.

## Universal record header
Record ID:  
Customer ID / Service:  
Process ID:  
Created date/time/time zone:  
Owner / executor:  
Reviewer / approver:  
Status: Draft / In Progress / Pending / Approved / Rejected / Closed  
Classification:  
Evidence references:  
Version / retention class:  

## FRM-001 — Customer Qualification
Opportunity ID:  
Customer / industry / sites:  
Business outcomes:  
Decision maker / service owner / technical / procurement / legal contacts:  
Requested service towers and coverage:  
Users / endpoints / volumes / peak periods:  
Technology / supplier dependencies:  
Security / privacy / compliance constraints:  
Capability assessment:  
Capacity and continuity assessment:  
Commercial fit / estimated value:  
Key risks and unknowns:  
Decision: Proceed / Conditional / Decline  
Conditions / owners / due dates:  
Approver / date:  

## FRM-002 — Requirements & Scope Register
Requirement ID:  
Business outcome / description:  
Service tower / system / site:  
Quantity / volume / criticality:  
Coverage / service hours:  
Acceptance criteria / evidence:  
Classification: In Scope / Out of Scope / Conditional / Project / Customer / Third Party  
Provider owner / customer owner:  
Assumptions / dependencies / exclusions:  
Approval / version:  

## FRM-003 — Infrastructure Assessment
Authorization reference / scope / permitted methods:  
Assessment date / assessor / customer contact:  
Asset/service / CI:  
Current state / source / confidence:  
Finding / evidence:  
Impact / likelihood / risk rating:  
Security / lifecycle / capacity / resilience implications:  
Recommendation / mandatory remediation:  
Owner / due date / residual risk approver:  
Limitations / customer acknowledgement:  

## FRM-004 — Scope & SLA Matrix
Service / service unit:  
Included activities / excluded activities:  
Locations / users / assets / volume limits:  
Hours / time zone / calendar:  
Priority definitions:  
Response / update / restoration / resolution targets (copy from signed contract):  
Clock start/stop / pause / exclusions:  
Customer responsibilities / provider responsibilities / supplier responsibilities:  
Metric source / report frequency:  
Commercial change / overage route:  
Internal and customer approval:  

## FRM-005 — Sales-to-Operations Handover
Contract / proposal version:  
Scope / SLA / service catalog:  
Commitments / exclusions / assumptions:  
Transition milestones / deliverables:  
Customer contacts / authority / escalation:  
Sites / systems / suppliers / dependencies:  
Staffing / coverage / capacity:  
Known risks / remediation promises:  
Open questions / owner / due:  
Handover meeting date / attendees:  
Service Manager decision: Accept / Reject / Conditional  
Acceptance evidence / approver:  

## FRM-006 — Infrastructure Inventory
CI ID / customer / site:  
Category / hostname / asset tag:  
IP / FQDN / VLAN / location:  
Manufacturer / model / version:  
Owner / support contact:  
Business service / criticality:  
Lifecycle / warranty / support end date:  
Dependencies / upstream / downstream:  
Monitoring / backup / security coverage:  
Source / last verified / verifier / confidence:  

## FRM-007 — Access Register (metadata only)
Access request ID / customer:  
Named user / organization identity:  
System / environment / role / privilege:  
Purpose / sponsor / customer approver:  
MFA / source restriction / PAM required:  
Vault reference (never secret value):  
Provisioned by / date:  
Expiry / recertification date:  
Last review / reviewer:  
Revocation date / method / evidence:  

## FRM-008 — Risk & Gap Register
Risk ID / customer / service / CI:  
Cause:  
Uncertain event:  
Impact:  
Likelihood / inherent rating:  
Existing controls:  
Residual rating:  
Treatment: Avoid / Mitigate / Transfer / Accept  
Compensating controls:  
Owner / approver / due date / expiry:  
Status / evidence / closure verification:  

## FRM-009 — Go-live Readiness
Readiness item / requirement:  
Evidence reference:  
Owner / reviewer:  
Status: Pass / Fail / Conditional / N/A  
Blocker? / risk / impact:  
Remediation / owner / due date:  
Exception approver / expiry / compensating control:  
Internal readiness decision:  
Customer acceptance / authorized signatory:  
Activation date / hypercare exit decision:  

## FRM-010 — Daily Operations & Shift Handover
Date / shift / outgoing / incoming lead:  
Staffing and coverage:  
P1/P2 incidents / impact / owner / next update:  
SLA-at-risk / aged / unassigned tickets:  
Monitoring alerts / backup exceptions:  
Changes / maintenance / current status:  
Pending approvals / supplier dependencies:  
Customer communications:  
Next actions / owner / due time:  
Incoming shift acknowledgement:  

## FRM-011 — Preventive Maintenance Work Order
Work order / customer / CI:  
Task / rationale / frequency:  
Scope / authorization:  
Window / expected impact / communication:  
Risk / dependency / backup / rollback:  
Change reference / approval:  
Pre-check results:  
Execution steps / operator / timestamps:  
Post-check / monitoring / user validation:  
Outcome / incident / follow-up / evidence:  

## FRM-012 — Change Request
Change ID / type: Standard / Normal / Emergency  
Requester / implementer / approver:  
Purpose / business justification:  
Affected service / CI / customer impact:  
Risk / security / privacy / dependency assessment:  
Implementation plan / prerequisites:  
Test and acceptance criteria:  
Backup / rollback steps / trigger:  
Window / communication / supplier support:  
Customer / CAB approvals:  
Implementation evidence / result:  
Post-implementation review / CMDB update:  

## FRM-013 — Major Incident Report
Incident ID / severity / commander:  
Start / detection / acknowledgement / restore timestamps:  
Affected service / users / sites / business impact:  
Security/privacy/safety assessment:  
Timeline of events and decisions:  
Technical workstreams / supplier involvement:  
Customer updates / cadence / recipients:  
Containment / workaround / restoration:  
Customer validation:  
Cause confidence / known unknowns:  
Corrective actions / owners / due dates:  
Post-incident review approval:  

## FRM-014 — Backup & Restore Test
Workload / data owner / criticality:  
Backup policy / schedule / retention:  
Encryption / offsite / immutable controls:  
Job date / result / failure details:  
Restore authorization / test scope / safe target:  
Restore point / start / end / elapsed time:  
Integrity / application consistency / user validation:  
Achieved RPO / RTO vs target:  
Exceptions / corrective action / owner:  
Reviewer / customer acceptance / evidence:  

## FRM-015 — Monthly Service Report
Customer / service / reporting period:  
Executive summary / scope changes:  
Ticket volume / backlog / aging:  
SLA/KPI scorecard / denominator / exclusions:  
Major and repeat incidents / RCA:  
Changes / success / failures:  
Maintenance / monitoring / availability / capacity:  
Backup/restore and security/access exceptions (if in scope):  
Supplier performance / customer dependencies:  
Risks / improvement / decisions required:  
Prepared by / reviewed by / issued date:  

## FRM-016 — SLA/KPI Scorecard
Metric ID / definition / type SLA or internal KPI:  
Target / source / calendar / priority:  
Numerator / denominator / eligible sample:  
Compliant / non-compliant / excluded count:  
Result / rounding / reporting period:  
Exclusion reason / data quality issue:  
Trend / breach analysis / corrective action:  
Prepared by / independently validated by / approved by:  

## FRM-017 — Service Review Minutes
Customer / date / attendees / period:  
Agenda / scorecard reviewed:  
Major incidents / risks / supplier issues:  
Customer feedback / decisions:  
Action ID / action / owner / due date / priority:  
Customer dependency / approval required:  
Previous action status:  
Minutes approval / distribution list:  

## FRM-018 — Continual Improvement Register
Improvement ID / source:  
Problem/opportunity / baseline:  
Target outcome / measurable benefit:  
Cost / effort / risk / dependencies:  
BAU or chargeable project/change:  
Sponsor / owner / approver:  
Milestones / implementation reference:  
Before/after evidence / benefit validation:  
Customer acceptance / SOP or training update:  
Closure / lessons learned:  

## FRM-019 — Service Exit Checklist
Termination notice / contract clause / effective date:  
Exit Manager / receiving owner:  
Services / assets / configs / data / knowledge inventory:  
Transfer rights / classification / secure method:  
Open tickets / changes / risks / suppliers:  
Handover manifest / integrity evidence:  
Runbook walkthrough / receiver acceptance:  
Access inventory / revocation / secret rotation:  
Data return / retention / deletion authority:  
Asset / license / supplier / finance reconciliation:  
Exceptions / residual obligations / owners:  

## FRM-020 — Service Closure Certificate
Customer / service / contract ID:  
Service end date / receiving organization:  
Handover acceptance reference:  
Assets and licenses reconciled:  
Data disposition and evidence:  
Provider access revoked and verified:  
Agents / tunnels / remote tools / integrations removed:  
Open work and residual obligations transferred:  
Supplier / finance reconciliation:  
Security / Service Manager / Account approvals:  
Customer authorized sign-off / date:  
Post-exit owner / follow-up due date:  
Final status: Closed / Closed with approved residual obligations.