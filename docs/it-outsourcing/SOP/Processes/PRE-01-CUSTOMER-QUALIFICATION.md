# PRE-01 — Customer Qualification

**Document ID:** MSTAR-ITOS-PRE-01-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Process owner:** Refer to the process RACI and customer-specific service pack.  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

### Purpose, scope and trigger
Determine whether an opportunity is strategically, technically, operationally, legally and commercially suitable before committing proposal resources. Trigger: new lead, RFP/RFQ, renewal, scope expansion or material change in customer demand.

### RACI
| Activity | Account Manager | Service Manager | Technical Lead | Security/Legal/Finance | Customer |
|---|---|---|---|---|---|
| Register and qualify lead | A/R | C | I | I | C |
| Validate service capability | C | A | R | C | C |
| Review risk/compliance | R | A | C | R | C |
| Proceed/decline decision | R | C | C | C | I |

### Inputs and prerequisites
Opportunity/RFP; customer profile; business outcomes; known scope/sites/users/volumes; requested coverage; technology landscape; procurement timeline; preliminary budget; known legal/security constraints.

### Workflow
```mermaid
flowchart TD
 A[Lead / RFP / Renewal] --> B[Register opportunity and owner]
 B --> C[Discovery and stakeholder map]
 C --> D[Capability, capacity and risk review]
 D --> E{Feasible and commercially viable?}
 E -- No --> F[Decline or document conditions]
 E -- Yes --> G[Approve pursuit and discovery]
 F --> H[Record decision and notify]
 G --> H
```

### Work instructions
1. Create unique opportunity ID; record source, date, customer, deadline and accountable Account Manager.
2. Identify decision maker, service owner, technical owner, procurement, finance, legal and security contacts; mark unverified contacts.
3. Capture outcomes, service towers, sites, users/endpoints, hours, languages, onsite needs, critical periods, ticket volumes and expected growth.
4. Ask for known technology, incumbent providers, suppliers, integrations, data sensitivity, regulatory obligations and transition deadline.
5. Service Manager validates operating model, staffing, skills, shift/backup coverage, geographic reach, tools and continuity.
6. Technical Lead reviews technology fit, unsupported platforms, supplier dependencies and material unknowns.
7. Security/Legal/Finance review material data, access, liability, privacy, contract and commercial concerns.
8. Score strategic fit, capability, capacity, delivery risk, dependency and commercial viability using the organization's approved scoring model.
9. Decide Proceed / Proceed with Conditions / Decline. Conditions require named owner, due date and approval.
10. Record rationale and notify stakeholders; no proposal or SLA promise beyond approved authority.

### Controls and evidence
Required: opportunity record, discovery notes, stakeholder map, capacity/capability assessment, risk log, decision and approver. Do not collect production credentials during qualification. Do not promise coverage or response targets before capacity and contract review.

### SLA/OLA, escalation and closure
Internal pursuit turnaround is set by sales governance, not this SOP. Escalate deadline pressure, capability gaps, material legal/security concern or unapproved commitment to Service Director. Close when decision and rationale are recorded.

### KPIs and records
Qualification cycle time; proceed/decline rate; opportunities accepted with unresolved conditions; commitments later found infeasible. Records: FRM-001, opportunity register, risk register.

---

---

## Document approval record
| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone process SOP extracted from lifecycle SOP pack | Pending | Pending | Pending | Draft |

**Operational use condition:** this SOP becomes effective only after the process owner approves it, customer-specific scope/authority/SLA are configured, the designated system of record is identified and affected staff are trained.

## Related forms and records
FRM-001 — Customer Qualification; opportunity register; decision approval record.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.
## Exit gate
Qualification closes when the Proceed / Conditional / Decline decision, rationale, approver, unresolved conditions, owners and due dates are recorded and communicated.
