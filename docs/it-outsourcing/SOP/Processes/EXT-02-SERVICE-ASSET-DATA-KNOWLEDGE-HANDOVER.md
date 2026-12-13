# EXT-02 — Service, Asset, Data & Knowledge Handover

**Document ID:** MSTAR-ITOS-EXT-02-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

### RACI
Exit Manager A; Technical Lead R for technical pack; Configuration Owner R for asset reconciliation; Security/Privacy R for secure transfer; customer/receiver A for acceptance; Account Manager C.

### Procedure
1. Freeze and timestamp transfer inventory; identify source owner, classification and transfer permission for each item.
2. Prepare current scope/SLA history, service contacts, diagrams, CMDB export, asset ownership/warranty, configs, runbooks, known errors, maintenance history, monitoring thresholds, backup/recovery evidence, supplier contacts and open work.
3. Sanitize documents; remove provider-only secrets, unrelated customer data and personal information not required for transition.
4. Transfer credentials only through approved vault-to-vault or customer-approved secret handover; never embed secrets in files.
5. Transfer data through approved encrypted channel; create manifest with item, version, size/hash where appropriate, timestamp and recipient.
6. Demonstrate critical runbooks and explain dependencies, recovery, known limitations and pending risks.
7. Receiver validates integrity, completeness, access and usability; record defects and owner/due date.
8. Resolve defects or obtain explicit accepted exception; obtain signed handover acceptance.
9. Update CMDB/service record to show new owner and transfer date.

**Evidence:** FRM-019, transfer manifest, hash/integrity report, sanitized package, walkthrough attendance, receiver acceptance. KPI: first-pass acceptance, transfer defects, missing asset/document rate.

---
**Approval:** Process Owner [Pending] | Reviewer [Pending] | Approver [Pending] | Effective date [Pending].
**Use condition:** approve this SOP, configure customer-specific scope/authority/SLA, identify the system of record and train affected staff before operational use.

## Related forms and records
FRM-019 — Customer Exit Checklist; FRM-027 — Data Transfer & Security Exception; receiver handover acceptance.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.

## Trigger and entry criteria
An approved exit plan, named receiving party, agreed cutover milestone or request to transfer service, assets, data, knowledge or open work.

## Exit gate
Handover is complete only when the receiver confirms receipt, integrity and usability; defects and residual risks have owners; CMDB/service ownership is updated; and customer acceptance is recorded.


## Inputs and prerequisites
Approved exit plan; source and receiving owners; transfer inventory; data classification and permission; contract/retention restrictions; CMDB and asset baseline; runbooks/knowledge; open work and risk; approved transfer channel and acceptance criteria.


## Escalation and exception handling
Escalate incomplete inventory, failed integrity check, missing ownership, prohibited transfer, unapproved destination, secret exposure, receiver rejection or unresolved critical runbook gap to Exit Manager, Security/Privacy and customer owner. Pause affected transfer until a safe, authorized method is agreed.
