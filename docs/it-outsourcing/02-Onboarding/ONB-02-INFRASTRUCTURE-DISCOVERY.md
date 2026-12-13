# ONB-02 — Infrastructure Discovery & Baseline

**Owner:** Technical Lead | **Record:** FRM-006, CMDB

## Workflow
1. Confirm discovery scope, customer authorization, contacts and non-disruptive method.
2. Build asset register by site, service and owner: network, compute, storage, endpoint, cloud, application, identity, security and backup.
3. Record identifiers, model/version, IP/hostname, location, owner, criticality, warranty/support and lifecycle where relevant.
4. Map dependencies: service-to-application, application-to-server/database, server-to-storage/network/identity, WAN/provider and external supplier.
5. Collect approved diagrams, configurations and runbooks in controlled storage.
6. Validate critical assets with customer owners and technical checks.
7. Record unsupported systems, end-of-life, capacity constraints, single points of failure and missing monitoring.
8. Reconcile discovered data with customer-provided inventory; record discrepancy and source.
9. Establish baseline and update CMDB under configuration-management rules.
10. Obtain customer acknowledgement of known gaps and baseline limitations.

## Controls
- Discovery must be authorized and proportionate.
- Do not store secrets in CMDB.
- Restrict configuration exports and redact sensitive values.
- Unknown owner or dependency is an explicit data-quality issue.

## Output
Validated inventory, relationship/dependency map, lifecycle baseline, discovered-gap register and CMDB records.