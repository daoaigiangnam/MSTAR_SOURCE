# Process-Level RACI Matrix

**Document ID:** MSTAR-ITOS-SOP-GOV-006 | **Version:** 1.0.0 | **Status:** Draft

Legend: A = Accountable (exactly one per activity); R = Responsible; C = Consulted; I = Informed. Customer approval authority is defined in each customer Authorization Matrix and contract; this generic matrix does not override it.

| Process | Account | Service Mgr | Process/Team Lead | Technical Lead / Engineer | Security | Customer Owner | Supplier |
|---|---|---|---|---|---|---|---|
| PRE-01 Qualification | A/R | C | I | C | C | C | I |
| PRE-02 Scope | R | A | C | C | C | A* | I |
| PRE-03 Assessment | I | A | C | R | C | A* | C |
| PRE-04 Solution/Cost | R | A | C | R | C | I | C |
| PRE-05 Contract/SLA | A/R | R | I | C | C | A* | C |
| ONB-01 Handover | R | A | C | C | C | I | I |
| ONB-02 Discovery | I | A | C | R | C | A* | C |
| ONB-03 Access | I | C | I | R | A/R | A* | I |
| ONB-04 Knowledge/CMDB | I | A | R | R | C | C | C |
| ONB-05 Go-live | C | A/R | R | R | C | A* | C |
| OPS-01 Ticket | I | A | R | R | C | I | C |
| OPS-02 Incident | I | A | R | R | C/A* | C | R |
| OPS-03 Request | I | A | R | R | C | A* | C |
| OPS-04 Problem | I | A | R | R | C | C | C |
| OPS-05 Change | I | C | A | R | C | A* | C |
| OPS-06 Monitoring | I | A | R | R | C | C | C |
| OPS-07 Maintenance | I | A | C | R | C | A* | C |
| OPS-08 Backup/DR | I | A | C | R | C | A* | C |
| OPS-09 Access/Security | I | C | C | R | A/R | A* | C |
| GOV-01 SLA/KPI | C | A | R | C | C | C | C |
| GOV-02 Reporting | C | A/R | R | C | C | C | I |
| GOV-03 Risk/Supplier | C | A | R | C | A* | A* | R |
| GOV-04 Improvement | C | A | R | R | C | A* | C |
| EXT-01 Exit Plan | R | A | C | C | C | A* | C |
| EXT-02 Handover | I | A | R | R | C | A* | C |
| EXT-03 Closure | R | A | C | R | R | A* | C |

A* means an additional external customer authorization gate (or specialist sign-off explicitly required by contract); it is not a second internal process-accountability assignment. Each row must retain exactly one internal A. For each customer, replace generic role labels with named authorized roles and validate delegated authority. If one person performs multiple roles, use independent review for high-risk approvals.

## Segregation-of-duties minimum
- Access requester cannot approve their own privileged access.
- Change implementer should not be sole approver for high-risk production change.
- Risk owner cannot unilaterally accept material residual risk outside delegation.
- Person preparing monthly KPI should not be sole validator of source data when independent review is feasible.
- Exit operator cannot alone certify complete access revocation; require Security/customer evidence review.

## Customer authority matrix — required fields
Customer ID; authorized person; role; contact; systems; allowed action; approval limit; after-hours authority; effective date; expiry; evidence; last validation date. Review at onboarding, personnel changes and service review.

**RACI notation clarification:** A* is an external customer or specialist authorization gate, not a second internal process-accountability assignment. The single internal A remains accountable for coordinating the process; the required external sign-off is an additional approval condition and must be recorded separately in the customer authorization matrix.
