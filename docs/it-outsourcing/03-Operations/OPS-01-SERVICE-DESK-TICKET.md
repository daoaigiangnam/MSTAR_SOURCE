# OPS-01 — Service Desk & Ticket Management

**Owner:** Service Desk Lead | **System:** Designated ITSM system

## Ticket lifecycle
1. **Log:** create unique ticket from approved channel; capture requester, customer, service, affected CI, location and contact.
2. **Validate:** confirm requester authorization and sufficient information; do not collect passwords or unnecessary sensitive data.
3. **Classify:** incident, service request, problem, change, access request, task or project; set category/subcategory.
4. **Assess:** determine impact, urgency, priority and SLA using customer-specific matrix.
5. **Assign:** route to correct queue and named owner; acknowledge receipt according to SLA.
6. **Work:** document diagnostic steps, timestamps, actions, workarounds, dependencies and meaningful status.
7. **Escalate:** escalate before breach or when impact, risk or authority threshold requires it.
8. **Communicate:** provide updates through approved channels at agreed frequency.
9. **Resolve:** record resolution, root cause/known error where known, affected CI and validation.
10. **Confirm and close:** obtain requester/customer confirmation where required; otherwise follow documented auto-close policy with notice.
11. **Learn:** link recurring cases to problem/knowledge records and capture reusable solution.

## Mandatory fields
Customer, ticket ID, type, requester, authorized status, service, category, impact, urgency, priority, owner, created/acknowledged/resolved/closed timestamps, SLA state, description, work log, resolution, evidence link and closure reason.

## Quality rules
- One accountable owner at a time.
- No ticket closure with blank resolution.
- Reassignment must include reason and handover notes.
- Pending status requires reason, dependency owner and next follow-up date.
- SLA pause only for contract-defined reasons and with evidence.
- Duplicate tickets must be linked, not silently deleted.

## KPI
First response compliance, resolution/restoration compliance, backlog aging, reopen rate, first contact resolution (where meaningful), ticket data completeness and customer satisfaction.