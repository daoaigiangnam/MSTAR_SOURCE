# KPI Dictionary and Measurement Rules

**Owner:** Service Manager | **Status:** Draft baseline

| KPI | Definition / formula | Notes |
|---|---|---|
| SLA Response Compliance | Eligible tickets responded within target / eligible tickets × 100 | Contract calendar/exclusions |
| SLA Restoration Compliance | Eligible incidents restored within target / eligible incidents × 100 | Distinct from resolution |
| Resolution Compliance | Eligible tickets resolved within target / eligible tickets × 100 | Contract rules apply |
| First Contact Resolution | Eligible cases resolved at first contact / eligible cases × 100 | Define exclusions |
| Backlog Aging | Open tickets by age bucket | Segment by priority/owner |
| Reopen Rate | Resolved tickets reopened in defined window / resolved tickets × 100 | Define window |
| MTTR | Total restoration duration / restored incidents | State business/calendar hours |
| Change Success | Changes without rollback/attributable incident / implemented changes × 100 | Define observation window |
| Maintenance Completion | Planned jobs completed by due date / due jobs × 100 | Explain cancellations |
| Backup Job Success | Successful jobs / scheduled jobs × 100 | Not proof of recoverability |
| Restore Test Success | Tests meeting validation criteria / completed tests × 100 | Report coverage too |
| Access Review Completion | Reviews completed by due date / reviews due × 100 | Track privileged overdue |
| Documentation Compliance | Current approved records / records sampled × 100 | Define required set |
| Customer Satisfaction | Positive valid responses / valid responses × 100 | Include sample size |
| Productivity | Role-adjusted output measure | Never reward volume over quality |

## Internal staff KPI weighting example
Productivity 25%; SLA Compliance 35%; Quality/Reopen 15%; Process Compliance 15%; Ticket Responsiveness 10%. These are internal performance weights, not customer contractual SLA. Approve, role-adjust and calibrate against baseline.

For each KPI define owner, formula, numerator, denominator, scope, calendar, exclusions, data source, frequency, rounding, missing-data treatment, target approver and version. Preserve raw source records; avoid unfair comparison across materially different service scopes.