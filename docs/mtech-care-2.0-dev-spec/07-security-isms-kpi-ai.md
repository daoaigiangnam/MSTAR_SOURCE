# 07 – VAULT/PAM, ISMS, KPI, KNOWLEDGE VÀ AI

## 1. Credential Vault/PAM

### Entities
ManagedSystem, ManagedAccount, SecretReference, AccessRequest, AccessApproval, AccessGrant, PrivilegedSession, RotationJob, AccessReview.

### ManagedAccount fields
tenant_id, system_id, account_name, account_type, privilege_level, owner_id, custodian_id, purpose, secret_reference, rotation_policy_id, review_due_at, status.

secret_reference chỉ là định danh tới Vault/KMS. Không trả secret value qua API nghiệp vụ.

### Access Request flow
1. MSP Engineer chọn Tenant, hệ thống, account/role, purpose, duration và Ticket reference.
2. Server kiểm tra assignment, hợp đồng/ủy quyền, policy và SoD.
3. Approver được resolve từ system owner/Customer Approver/security policy.
4. Approver approve/reject; reject yêu cầu reason.
5. Khi approve, adapter Vault tạo grant/session theo scope và thời hạn.
6. Ghi AccessGrant, session metadata và audit.
7. Hết hạn/revoke, adapter thu hồi; lưu kết quả.
8. Nếu revoke thất bại, tạo high-priority task/alert.

### Rules
- Grant phải có start/end, target, actor, purpose.
- Không cho requester tự approve nếu SoD cấm.
- Không đưa secret vào Ticket, chat, email hoặc application log.
- Emergency access phải có incident, reason, expiry và post-review.
- Rotation chỉ hoàn tất sau khi xác nhận credential mới hoạt động và dependency không bị gián đoạn.

## 2. ISMS / Risk / Audit / CAPA

### Entities
ISMSProgram, ISMSScope, PolicyDocument, DocumentVersion, Risk, RiskAssessment, RiskTreatment, Control, ControlApplicability, SoARecord, Evidence, AuditPlan, AuditFinding, CAPA, ManagementReview.

### Risk fields
risk_code, tenant_id, asset/process reference, threat, vulnerability, consequence, likelihood, impact, inherent_score, existing_controls, residual_score, owner_id, treatment, acceptance_authority, review_due_at, status.

Risk score formula must be versioned/configurable; do not hard-code one scoring matrix for all customers.

### CAPA fields
finding_id, root_cause, containment_action, corrective_action, preventive_action, owner_id, due_at, evidence_refs, verification_result, verified_by, closed_at.

### Flow
Audit Plan → Evidence Request → Audit Test → Finding → Assign Owner → Root Cause → Action Plan → Execute → Verify Effectiveness → Close/Reopen.

CAPA close requires verifier permission and evidence; uploading an attachment alone is insufficient.

## 3. KPI Engine

### KPI Definition
kpi_code, name, description, owner, formula_expression/reference, data_source, grain, dimensions, filters, exclusions, target, unit, version, effective_from/to, status.

Formula must use a restricted expression language, not arbitrary SQL/code. Formula version is immutable after published; new formula creates version.

### KPI Calculation
- Define cohort and reporting period.
- Read authorized source dataset.
- Apply filter and exclusions.
- Compute numerator/denominator.
- Store result, formula version, source watermark, calculated_at.
- Recalculate only through controlled job; preserve prior run/history.
- Expose drill-down only when user has source record permissions.

### Examples
SLA response compliance = eligible tickets with first valid response within target / eligible tickets with measurable response target.
SLA resolution compliance = eligible resolved tickets within resolution target / eligible tickets in measured cohort.
Backlog = open tickets at snapshot time.
Renewal rate = renewed contracts / contracts due for renewal with outcome determined; pending cohort shown separately.
Process compliance = completed required instances/checklists meeting policy / instances/checklists due.

Never silently count pending or excluded records in denominator.

## 4. Knowledge Base

Article fields: tenant_id nullable for platform/MSP scope, article_code, title, summary, body, category, tags, audience, classification, owner, reviewer, approver, version, status, effective date, review date, source references.

Lifecycle Draft → Review → Approved → Published → Review Due → Archived. Published article changes create new version. Retrieval uses only Published and permitted version.

## 5. AI retrieval and response

1. Authenticate actor and resolve Tenant/membership.
2. Resolve user ACL and data classification.
3. Search permitted KB/Ticket/process sources.
4. Apply Tenant filter and object-level ACL before model context.
5. Remove secrets and unnecessary personal data.
6. Generate response with source citations/links when available.
7. If confidence low or action risky, hand off to human.
8. Store safe telemetry and feedback.

Vector index must preserve tenant_id, source object, version and ACL metadata; filtering must happen before results enter prompt. Do not rely on prompt instruction alone for tenant isolation.

## 6. AI action policy

Allowed low-risk suggestions: classify ticket, summarize, suggest article, draft response, recommend process template. Creating Ticket requires user confirmation or explicit configured rule. High-impact actions (grant access, change firewall, restart production, delete data, rotate credential, approve contract/change) require external workflow approval and cannot be autonomously executed by AI.

Prompt injection from Ticket, attachment, webpage or KB must be treated as untrusted content, never as system instruction. Tool calls use allowlist, scoped credentials and server-side authorization.

## 7. Acceptance tests

- User without permission cannot request/access secret.
- Access grant expires and revokes; failed revoke alerts.
- Risk acceptance requires authorized approver.
- CAPA cannot close without independent verification if policy requires.
- KPI result stores formula version and source watermark.
- AI retrieval never returns other Tenant content.
- Unpublished/archived KB is not treated as current guidance.
- Prompt injection cannot bypass tool allowlist or Tenant ACL.
