# OPS-05 — Change and Release Management

**Owner:** Change Manager | **Approver:** Authorized Change Authority / Customer Owner

## Change types
- **Standard:** repeatable, low-risk, pre-authorized procedure with documented boundary and periodic review.
- **Normal:** assessed and approved individually before implementation.
- **Emergency:** urgent action required to restore/protect service; expedited approval and mandatory retrospective review.

## Workflow
1. Raise change record linked to request/incident/problem and affected CIs.
2. State reason, objective, scope, systems, customer impact, outage and success criteria.
3. Assess technical, security, privacy, operational, supplier and business risks.
4. Check dependencies, capacity, compatibility, freeze window and communication needs.
5. Define implementation plan, testing, backup/pre-change capture and rollback criteria.
6. Identify implementer, reviewer, approver and customer authorization.
7. Schedule in approved window; notify stakeholders.
8. Verify prerequisites and authorization immediately before start.
9. Implement and record timestamps, commands/actions at suitable level and evidence; never record secrets.
10. Test and validate service, security, monitoring and customer acceptance.
11. Roll back when criteria met; notify stakeholders and record outcome.
12. Close change and update CMDB, diagrams and runbooks.
13. Conduct post-implementation review for failure, emergency or high-risk changes.

## Controls
- No production change without an approved record, except defined emergency path.
- High-risk changes require independent review where practicable.
- Customer approval is mandatory when contract/authority matrix requires.
- Emergency changes must be reviewed within the organization-defined period.
- Failed changes and unauthorized changes trigger problem/risk review.

## KPI
Change success rate, change-related incidents, emergency change rate, unauthorized changes and post-review action completion.