# 04 – PROCESS LIBRARY VÀ WORKFLOW ENGINE

## 1. Domain boundary

Tách bạch Template toàn nền tảng, Process Definition riêng Tenant và Workflow Instance phát sinh khi chạy. Không lưu dữ liệu thực thi khách hàng trong template dùng chung.

## 2. Entities

### ProcessTemplate
template_code, category, title, description, owner, status, current_version_id, visibility, industry_tags.

### ProcessTemplateVersion
template_id, version, definition_json, form_schema, checklist_schema, roles_schema, effective_from, published_at, published_by, change_summary, checksum.

### TenantProcess
tenant_id, template_id nullable, source_template_version_id nullable, process_code, title, owner_id, status, current_version_id, customization_level.

### TenantProcessVersion
tenant_process_id, version, definition_json, form_schema, checklist_schema, approval_policy, effective_from, approved_by, published_at.

### WorkflowInstance
tenant_id, process_version_id, instance_number, title, initiated_by, current_state, current_step_key, started_at, due_at, completed_at, context_data.

### WorkflowTask
instance_id, step_key, assigned_user/group, status, due_at, completed_at, outcome, result_data.

### ApprovalRequest
instance_id/task_id, approver_rule, approver_id, decision, decision_note, decided_at, delegated_from.

### Evidence
tenant_id, instance_id, task_id, file/object reference, classification, uploaded_by, created_at, integrity_hash.

## 3. Template catalog behavior

- Template publisher creates Draft.
- Validate schema, graph and mandatory metadata.
- Review/approve.
- Publish immutable version.
- Retire template blocks new adoption but does not delete Tenant copies or old instances.
- Customer can view only templates included in plan/entitlement or public library.

Template version cannot be edited after publish. New content creates new version.

## 4. Apply template to Tenant

1. User with process.template.adopt views detail.
2. Server checks entitlement and Tenant scope.
3. User selects Apply.
4. Server clones definition/schema only; strips platform-only fields and sample data.
5. Creates TenantProcess Draft with source template version reference.
6. Customer maps template roles to Tenant users/groups.
7. Customer configures approvers, due dates, forms and checklists.
8. Validate all role mappings and workflow graph.
9. Test run in sandbox/draft mode.
10. Process Owner submits for approval; Approver publishes.
11. New instances use published TenantProcessVersion.

Clone must be idempotent if client retries; use idempotency key.

## 5. Workflow definition schema

Logical JSON structure:
- metadata: process_code, version, name, owner.
- trigger: manual/schedule/event/API.
- nodes: start, task, approval, condition, parallel, wait, notification, connector_action, evidence, end.
- edges: from, to, condition expression reference.
- roles: role key mapped to Tenant role/group.
- forms: field schema.
- policies: timeout, escalation, cancellation, retry.
- permissions: who can initiate/view/cancel.

Do not execute arbitrary code or user-provided scripts. Conditions use a restricted expression language/allowlisted operators. Connector actions use approved connector catalog only.

## 6. Workflow runtime

### Start
Validate Tenant Process Published, actor permission, required input schema, trigger condition and duplicate rules. Create WorkflowInstance and initial task in one transaction/outbox pattern.

### Task
Assign to mapped user/group. Task completion validates required fields/checklist/evidence and actor authorization. A task may be reassigned only by allowed role with reason.

### Approval
Approval decision: Approve, Reject, Request Changes, Delegate. Reject requires reason. Request Changes returns to configured step. Delegation requires valid delegate and expiry. Self-approval policy is enforced server-side.

### Condition
Evaluate only validated data from workflow context and permitted record references. Persist branch outcome for audit/replay.

### Wait/Timeout
Store due time and wakeup job. Retry jobs idempotently. Timeout triggers configured escalation or alternate branch; never interpret no response as approval unless an explicitly approved policy says so.

### Complete/Cancel
End state records result, completion time, actor/system reason and evidence completeness. Cancellation may require permission and reason. Running workflow version remains immutable.

## 7. Version upgrade and template update

- Platform releases new template version.
- Tenant admin sees update notification and diff.
- Customer may inspect, copy changes, test, adopt or ignore.
- Applying update creates new TenantProcessVersion; never overwrites existing version.
- Running WorkflowInstance continues on original process version.
- Migration of in-flight instance is separate advanced feature and requires explicit mapping/test.

## 8. Screens

- Template Library: category, search, industry, complexity, version, published date.
- Template Detail: purpose, scope, steps, roles, forms, evidence, prerequisites, version history.
- My Processes: process status, owner, review date.
- Process Designer: node canvas/list, properties panel, validation errors, preview.
- Workflow Inbox: tasks/approvals assigned to current user/group.
- Instance Detail: timeline, current step, tasks, approvals, evidence, audit.
- Process Analytics: volume, cycle time, overdue, rejection, completion.

## 9. API contracts

- GET /api/v1/process-templates
- GET /api/v1/process-templates/{id}/versions/{version}
- POST /api/v1/tenant-processes/from-template
- POST /api/v1/tenant-processes
- PATCH /api/v1/tenant-processes/{id}
- POST /api/v1/tenant-processes/{id}/validate
- POST /api/v1/tenant-processes/{id}/submit
- POST /api/v1/tenant-processes/{id}/publish
- POST /api/v1/workflow-instances
- GET /api/v1/workflow-instances/{id}
- POST /api/v1/workflow-tasks/{id}/complete
- POST /api/v1/approvals/{id}/decision
- POST /api/v1/workflow-instances/{id}/cancel
- GET /api/v1/workflow-inbox

## 10. Validation errors

PROCESS_TEMPLATE_NOT_AVAILABLE, TEMPLATE_VERSION_NOT_FOUND, PROCESS_ROLE_UNMAPPED, WORKFLOW_GRAPH_INVALID, CONDITION_NOT_ALLOWED, APPROVER_NOT_RESOLVED, INSTANCE_ALREADY_RUNNING, TASK_NOT_ASSIGNED, APPROVAL_SELF_CONFLICT, EVIDENCE_REQUIRED, PROCESS_VERSION_NOT_PUBLISHED.

## 11. Acceptance tests

- Tenant A clone template and cannot read Tenant B process.
- Updating template does not alter existing Tenant process.
- Published version immutable.
- Workflow instance retains version used at start.
- Missing role mapping prevents publish.
- Unauthorized user cannot complete task or approve.
- Rejected/request-changes path follows configured graph.
- Timeout job does not create duplicate escalation.
- Evidence access is tenant- and role-scoped.
