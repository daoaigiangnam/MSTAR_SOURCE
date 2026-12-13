# SERVICE EXIT — Detailed Standard Operating Procedures

**Document ID:** MSTAR-ITOS-SOP-EXT-001 | **Version:** 1.0.0 | **Status:** Draft  
**Owner:** Service Manager + Account Manager | **Trigger:** expiry, termination, insourcing, provider transfer or customer decision.

## EXT-01 — Contract Termination & Exit Planning

### RACI
| Activity | Account Manager | Service Manager / Exit Manager | Technical Lead | Security/Privacy | Customer Owner |
|---|---|---|---|---|---|
| Validate notice/terms | A/R | C | I | C | C |
| Build exit plan | C | A/R | R | R | C |
| Approve transfer/cutover | C | R | C | C | A |
| Approve data disposition | C | R | I | A/R | A* |

### Inputs and flow
Contract, notice, service inventory, asset/data ownership, open tickets/changes/risks, supplier terms, retention obligations and receiver details. Flow: `Notice → validate terms → appoint exit owner → scope workstreams → agree cutover/transfer → approve exit plan`.

### Procedure
1. Register notice date, effective termination date, notice period, renewal/termination rights, fees and exit assistance.
2. Ask qualified Legal/Privacy/Finance owners to interpret obligations, data retention, deletion, IP, license and liability clauses.
3. Appoint Exit Manager, customer decision owner, receiving provider/insourcing lead and workstream owners.
4. Inventory services, sites, users, assets, configs, diagrams, data, licenses, accounts, suppliers, open incidents/problems/changes, risks and reports.
5. Define transfer scope, ownership, allowed destination, format, encryption, transfer method and acceptance evidence.
6. Plan parallel run, cutover window, change freeze, rollback/contingency, communications and decision authority.
7. Sequence access revocation to preserve safe continuity; do not revoke operational access before approved cutover except emergency/security need.
8. Define data return, retention, legal hold and deletion authorization; do not destroy data unilaterally.
9. Agree schedule, dependencies, costs, supplier coordination and exit assistance.
10. Review risks and obtain customer and internal approval of exit plan.

**Controls/evidence:** no unilateral deletion or premature access revocation; preserve audit trail and customer data segregation. Evidence: termination notice, contract review, exit plan, inventory, approvals and communications. KPI: exit milestones on time, unresolved obligations at end date.

## EXT-02 — Service, Asset, Data & Knowledge Handover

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

## EXT-03 — Access Revocation, Reconciliation & Closure

### RACI
Service Manager A for closure; Security Owner A/R for access assurance; Technical Lead R for platform removal; Account Manager R for commercial reconciliation; customer owner A for customer-side acceptance.

### Flow
```mermaid
flowchart TD
 A[Approved cutover] --> B[Confirm receiver and continuity]
 B --> C[Revoke provider access and rotate secrets]
 C --> D[Remove tools, agents and integrations]
 D --> E[Reconcile assets, data, suppliers and finance]
 E --> F[Transfer open work and residual risks]
 F --> G[Verify evidence and customer sign-off]
 G --> H[Close service and archive records]
```

### Procedure
1. Use approved access inventory: named users, privileged accounts, service accounts, VPN, remote support, APIs, certificates, keys, monitoring, agents, tunnels, supplier accounts and delegated OAuth/API grants.
2. Confirm cutover/receiver acceptance and customer-approved revocation sequence.
3. Disable/revoke identities, sessions, tokens, keys, certificates and remote access at agreed time; rotate shared/service secrets where exposure or shared use exists.
4. Remove provider agents, collectors, tunnels, remote tools, monitoring integrations and delegated access within scope; verify customer systems remain functional.
5. Review logs for successful revocation and unexpected residual access; escalate any unexplained account or session.
6. Reconcile hardware, licenses, cloud subscriptions, supplier obligations, purchase/lease assets, invoices, credits and deposits.
7. Transfer or close open incidents, problems, changes, requests, risks, actions and warranty claims with explicit receiving owner.
8. Execute data return/retention/deletion only under contract, legal hold and authorized written instruction; capture evidence/certificate where applicable.
9. Obtain Security, Service Manager, Account and customer sign-off; archive audit evidence under retention schedule.
10. Mark service Closed; keep outstanding obligations in a named post-exit register until resolved.

**Controls/evidence:** no closure with unknown privileged access, unowned critical open work, unapproved data disposition or unreconciled customer assets. Evidence: access revocation logs, secret rotation record, tool removal, data disposition, asset/finance reconciliation, customer closure certificate. KPI: residual access findings, outstanding obligations, closure completion time.

## SERVICE EXIT GATE
Close only when handover accepted, customer data disposition authorized/evidenced, provider access revoked and verified, assets/licenses/suppliers reconciled, open work transferred, audit evidence archived and authorized closure approvals recorded. Retain a post-exit owner for any residual obligation.