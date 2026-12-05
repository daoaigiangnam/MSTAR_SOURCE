# 03 – TICKET, SLA VÀ SERVICE DESK

## 1. Domain objects

Ticket, TicketType, Category, ServiceCatalogItem, Requester, AssignmentGroup, Assignment, ConversationMessage, Attachment, SLAInstance, SLAPause, StatusHistory, WorkLog, Resolution, Survey, RelatedCI, RelatedTicket.

## 2. Ticket fields

ticket_number (server-generated), tenant_id, type, source_channel, requester_id, affected_user_id, site_id, service_instance_id, contract_id snapshot/reference, category_id, subcategory_id, subject, description, impact, urgency, priority, status, assignment_group_id, assignee_id, first_response_due_at, resolution_due_at, resolved_at, closed_at, resolution_code, resolution_summary, reopened_count.

Không nhận ticket_number, tenant_id, priority final, SLA deadline từ client như giá trị tin cậy. Server xác định/gán theo rule và quyền.

## 3. Create Ticket flow

1. Authenticate requester.
2. Resolve Tenant membership / portal context.
3. Validate requester can create ticket for affected user/site.
4. Validate category/service and required custom fields.
5. Resolve contract/service entitlement effective at created time.
6. Determine default priority from impact/urgency matrix; allow override only by permission and reason.
7. Resolve SLA policy version/calendar.
8. Create Ticket + initial status history + SLA instance + audit in transaction.
9. Publish TicketCreated via outbox.
10. Notify requester and assignment queue.

If entitlement missing, configurable policy: create as Unverified/Commercial Review queue rather than reject, especially for emergency incident.

## 4. Ticket lifecycle

New → Triage → Assigned → In Progress → Pending Customer / Pending Vendor / Pending Approval → Resolved → Closed.

Transitions:
- New → Triage: service desk triage permission.
- Triage → Assigned: group/assignee set.
- Assigned → In Progress: assignee/team accepts.
- In Progress → Pending*: reason + expected next action required.
- Pending* → In Progress: response/event received.
- In Progress → Resolved: resolution code/summary required; all mandatory child tasks complete.
- Resolved → Closed: customer confirmation or auto-close policy after notification/wait period.
- Resolved/Closed → Reopened: within configured reopen window or authorized exception, reason required.

Do not let client set arbitrary status through generic PATCH.

## 5. Priority engine

Impact × Urgency → Priority via versioned matrix. Priority is not severity and not SLA itself. Store impact, urgency, matrix_version and calculated priority. Override records original priority, new value, actor, reason, timestamp.

## 6. SLA engine

SLA policy contains:
- policy_code/version/effective dates.
- target response/resolution per priority.
- business calendar/timezone.
- holidays and exception dates.
- pause statuses/reasons.
- escalation schedule.
- breach notification policy.

SLAInstance stores snapshot policy/version, start time, due times, consumed time, paused duration, breached flags and calculation metadata.

### Calculation requirements
- Use server-side UTC timestamps.
- Calculate elapsed time against calendar intervals.
- Daylight-saving/timezone handling must be tested for supported regions.
- Pause begins/ends as explicit records, not inferred only from current status.
- Changing priority may recalculate future target according to policy; preserve previous calculation audit.
- Reassignment does not reset SLA.
- Ticket transfer Tenant/service only through authorized migration process.

## 7. Assignment

Assignment can be manual, queue rule or round-robin/skill-based future option. Every assignment stores group, assignee, assigned_by, assigned_at, accepted_at, reason and previous assignment. Auto assignment must have fallback queue.

## 8. Conversation model

Message fields: ticket_id, author_id/system_actor, visibility (public/internal), body, created_at, edited_at policy, attachment references. Public and internal messages must use distinct permission checks and serializers. Internal note must never leak through portal API, email template or export.

## 9. Major Incident

Separate MajorIncident record or flag with commander, declared_at, impact scope, affected services/sites, communication cadence, timeline, status and post-incident review. Multiple Ticket can link to one Major Incident. Do not expose internal bridge notes to customers.

## 10. Screens

- Portal: My Requests, Create Request, Ticket Detail, conversation, attachment, rating.
- Service Desk Queue: filters, SLA timer, priority, customer/service, age, assignee.
- Ticket Detail: summary, customer context, SLA panel, assignment, timeline, messages, worklog, related assets/CI, related tickets.
- Admin: categories, forms, priority matrix, SLA policies, calendars, notification templates.

## 11. API contracts

- POST /api/v1/tickets
- GET /api/v1/tickets?status=&priority=&assignee=&cursor=
- GET /api/v1/tickets/{id}
- POST /api/v1/tickets/{id}/assign
- POST /api/v1/tickets/{id}/messages
- POST /api/v1/tickets/{id}/transitions
- POST /api/v1/tickets/{id}/worklogs
- POST /api/v1/tickets/{id}/resolve
- POST /api/v1/tickets/{id}/reopen
- POST /api/v1/tickets/{id}/surveys
- GET /api/v1/admin/sla-policies
- POST /api/v1/admin/sla-policies

## 12. Error cases

TICKET_NOT_FOUND, TENANT_SCOPE_DENIED, REQUESTER_NOT_ALLOWED, SERVICE_NOT_ENTITLED, REQUIRED_FIELD_MISSING, INVALID_TRANSITION, ASSIGNEE_NOT_IN_GROUP, SLA_POLICY_NOT_FOUND, TICKET_ALREADY_CLOSED, REOPEN_WINDOW_EXPIRED.

## 13. Notifications/jobs

- New ticket to queue and requester.
- Assignment/reassignment.
- First response and due soon/breach.
- Pending customer reminder.
- Resolution/closure/reopen.
- Major Incident update.
- Survey dispatch.
Scheduler must avoid duplicate notifications using event+recipient+template dedupe key.

## 14. Acceptance tests

- Portal requester sees only authorized Tenant tickets.
- Internal note never appears in customer API/email.
- Ticket number generated atomically and unique.
- SLA uses correct business calendar and pause periods.
- Reassignment does not reset SLA.
- Invalid transition returns 409/422 and no partial writes.
- Concurrent resolve/close produces deterministic result.
- Major Incident links multiple tickets and preserves timeline.
