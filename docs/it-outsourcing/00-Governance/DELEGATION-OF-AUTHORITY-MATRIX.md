# Delegation of Authority & Approval Matrix

**Document ID:** MSTAR-ITOS-GOV-004 | **Version:** 1.0.0 | **Status:** Draft for management approval  
**Owner:** Service Delivery / Governance | **Approver:** Executive Management

## 1. Purpose
Define minimum approval gates for IT Outsourcing work. This matrix is a role-based baseline only. Actual named approvers, monetary limits, customer-side authority and contractual delegation must be configured in each customer Authorization Matrix and corporate Delegation of Authority (DoA).

## 2. Authority principles
1. One internal accountable owner per process/activity; external customer approvals are separate authorization gates.
2. Approval must be obtained before execution, except a formally defined emergency path.
3. Approval authority follows documented delegation, not seniority inferred from job title.
4. Requester must not approve their own privileged access or high-risk change.
5. Implementer must not be sole approver of high-risk production change.
6. No approval may authorize work outside law, contract or security policy.
7. Approval evidence must identify approver, scope, decision, timestamp, conditions and expiry where relevant.

## 3. Minimum approval matrix

| Decision / activity | Internal process owner | Required internal approval | Customer approval gate | Evidence |
|---|---|---|---|---|
| Pursue opportunity | Account Manager | Service Manager for delivery feasibility; Management for strategic/commercial exception | Customer discovery access where needed | Qualification decision |
| Commit scope and service model | Service Manager | Service Director for capacity/risk exceptions | Authorized customer service/procurement owner | Signed scope baseline |
| Approve solution and pricing | Account Manager | Finance + delegated commercial approver; Management if outside margin/price authority | Customer procurement/signatory accepts offer | FRM-021, approved proposal |
| Execute contract/SOW | Account Manager | Authorized corporate signatory + Legal review | Authorized customer signatory | Executed agreement |
| Accept contract obligations | Service Manager | Service Director for material operational exceptions; Security/Privacy for relevant clauses | Customer service owner confirms responsibilities | FRM-022 |
| Grant provider workforce access | Security / IAM owner | System owner and line manager; Security for privileged access | Customer system/data owner | FRM-007, access log |
| Transfer or export customer data | Data owner / Security | Privacy/Security and contract owner as applicable | Authorized customer data owner | FRM-027 |
| Approve standard service request | Service Desk Lead | Catalog-defined entitlement approver | Customer manager/system owner where catalog requires | ITSM request |
| Approve normal production change | Change Manager | Technical risk owner / CAB per risk class | Customer change authority | FRM-012 |
| Approve emergency change | Incident/Change Manager | Designated emergency authority; retrospective CAB review | Customer emergency contact where reachable/required by contract | Emergency change record |
| Declare major incident | Incident Manager | Service Manager / designated incident authority | Notify customer; customer decision authority for business actions | Major incident timeline |
| Invoke disaster recovery | Backup/DR Owner | Service Director / designated DR authority | Customer business/service owner authorizes business recovery decision | DR invocation record |
| Accept residual risk | Risk Owner | Management within approved risk appetite; Security consultation | Customer risk owner if customer risk is affected | FRM-008 / exception register |
| Approve monthly KPI/SLA report | Service Manager | Independent data validation where feasible | Customer service owner accepts/disputes per contract | FRM-015/016/029 |
| Approve billing reconciliation | Service Manager | Finance validates and authorized commercial approver approves adjustment | Customer commercial contact per contract | FRM-028 |
| Approve workforce competency | Team Lead / Workforce Owner | Service Manager for customer assignment; Security for access eligibility | Customer approval where named personnel/security clearance is required | FRM-023 |
| Approve supplier/subprocessor | Supplier Owner | Procurement + Security/Privacy + Legal as applicable | Customer consent where contract requires | FRM-024 |
| Approve service Go-live | Service Manager | Service Director / delegated release authority | Authorized customer service owner | FRM-009 |
| Accept exit handover | Exit/Transition Lead | Service Manager + Security + Finance as relevant | Authorized receiving customer/next provider | FRM-019/020 |
| Certify access revocation | Security Owner | Independent reviewer / Service Manager | Customer system owner confirms customer-side access state | FRM-007, revocation logs |
| Approve framework release | Framework Owner | Head of IT / Service Director and relevant control owners | Not normally applicable; customer acceptance applies to customer-specific service pack | Release approval |

## 4. Risk-based approval classes
- **Class 1 — Routine / pre-approved:** only catalogued, repeatable, low-risk actions within explicit authorization.
- **Class 2 — Normal controlled:** requires documented owner approval and, where relevant, customer authorization before execution.
- **Class 3 — High impact / privileged / sensitive:** requires independent review, Security or technical risk review and authorized customer approval.
- **Class 4 — Emergency:** narrow action to protect or restore service; use designated emergency authority, record rationale and perform retrospective review within a management-defined period.

The risk classification and approval limits must be set in the corporate DoA and customer Authorization Matrix. This standard does not invent monetary thresholds or emergency review deadlines.

## 5. Required customer Authorization Matrix fields
Customer ID; legal entity; named approver; title/role; backup approver; contact and verified channel; system/service; action type; approval limit; after-hours authority; effective date; expiry; evidence source; last validation date; owner.

## 6. Substitution and absence
Each critical approver must have a named delegate and validity period. Delegation must be written, scoped and revocable. A service team must not treat an unanswered email or chat message as approval.

## 7. Exception handling
An exception must include decision required, reason, customer/service impact, risk, compensating controls, authorized approver, expiry, remediation owner and evidence. Exceptions cannot waive legal obligations or override signed customer terms without formal amendment.

## 8. Review and assurance
Review at onboarding, contract renewal, role change, major incident, audit finding and at least annually. Test samples for unauthorized approval, self-approval, expired delegation, missing customer authorization and post-event review.
