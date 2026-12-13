# OPS-03 — Service Request Management

**Document ID:** MSTAR-ITOS-OPS-03-SOP-001  
**Version:** 1.1.0 | **Status:** Draft for controlled review  
**Process owner:** Service Desk Lead | **Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [RACI](../06-PROCESS-RACI-MATRIX.md)

## 1. Purpose, scope and trigger
Fulfil pre-defined user/customer requests consistently, securely and within agreed service targets. Trigger: request submitted through an approved channel or generated through an approved catalog workflow. Requests that represent interruption/degradation are incidents; non-standard production changes follow Change Management.

## 2. Roles and authority
Service Desk Lead owns request process; analyst validates and routes; fulfiller executes; customer manager/system owner approves entitlement; Security approves sensitive access/data requests; Service Manager resolves scope and SLA disputes.

## 3. Inputs and prerequisites
Approved service catalog; requester identity and authority matrix; eligibility rules; standard fulfillment runbook; required approvals; license/asset/capacity availability; SLA/OLA; customer data handling rules.

## 4. Procedure
1. Create request record with requester, beneficiary, customer, catalog item, quantity, business need, required date and affected CI/service.
2. Verify requester identity and entitlement; validate that the requested item is available to that user/site/role.
3. Check scope, included volume, license, stock, capacity, prerequisites, dependency and delivery location.
4. Identify approval path from catalog: manager, data owner, system owner, budget owner, customer authority or Security.
5. If approval is missing/denied, place in pending approval or reject with reason; do not begin fulfillment.
6. If request is out of scope, non-standard, chargeable or changes production, route to commercial/change/project process and inform requester.
7. Assign one accountable fulfiller and confirm expected delivery date; manage dependencies and customer updates.
8. Execute only the approved standard procedure; record asset serial, account, configuration, license or transaction reference as relevant.
9. Validate functionality, access scope, security baseline and requester acceptance; update CMDB/identity/asset/license records.
10. Communicate completion and support instructions; close with fulfillment evidence and approval reference.
11. For rejected/cancelled/duplicate requests, record reason and any work already performed.
12. Review repeated requests for catalog automation, knowledge improvement or problem trend.

## 5. Controls and exceptions
No account creation, privilege elevation, software purchase, data export or production configuration change without required approval. Pre-approved catalog items must have a documented authorization rule, eligibility and audit trail. Urgent requests do not bypass approval unless a formal emergency path applies.

## 6. Evidence and records
Request record; identity/entitlement check; approval trail; fulfillment work notes; asset/access/license update; requester confirmation; rejection/cancellation reason.

## 7. Measures and review
Fulfillment time; on-time fulfilment; first-time fulfilment; approval defect rate; request backlog/aging; reopened requests; catalog automation rate. Review weekly and at monthly service review.

## 8. Exit gate
Close only when fulfillment or rejection outcome is documented, approvals and records are linked, customer/requester is informed and all resulting asset/access changes are recorded.


## Related forms and records
FRM-010 — Daily Operations & Shift Handover where shift transfer applies; ITSM request, entitlement and approval records.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Escalation and exception handling
Escalate requests that exceed catalog entitlement, volume, cost, risk, SLA or delegated authority to the Service Manager and appropriate customer approver. Security-sensitive access, data export and production changes must be routed to their dedicated approval process; never fulfil while approval is pending.
