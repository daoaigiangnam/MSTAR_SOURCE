# PRE-03 — IT Infrastructure Assessment

**Document ID:** MSTAR-ITOS-PRE-03-SOP-001  
**Version:** 1.0.0 | **Status:** Draft for controlled review  
**Process owner:** Refer to the process RACI and customer-specific service pack.  
**Framework:** [SOP Governance Standard](../00-SOP-GOVERNANCE-STANDARD.md) | [Process-Level RACI](../06-PROCESS-RACI-MATRIX.md)

### Purpose, scope and trigger
Establish a factual current-state baseline, operational risks and transition effort. Trigger: before proposal where access is authorized, or before onboarding baseline.

### RACI
| Activity | Service Manager | Technical Lead | Engineer | Security Owner | Customer System Owner |
|---|---|---|---|---|---|
| Approve assessment scope | A | R | I | C | A* |
| Perform discovery | I | A | R | C | C |
| Assess security/control gaps | C | R | C | A | C |
| Validate findings | A | R | C | C | A* |

### Inputs and prerequisites
Written authorization; scope/ROE; customer contacts; architecture/inventory; maintenance windows; safe discovery method; data-handling instructions; NDA/contract where applicable.

### Workflow
```mermaid
flowchart TD
 A[Authorization and scope] --> B[Collect existing documentation]
 B --> C[Approved discovery and interviews]
 C --> D[Validate assets and dependencies]
 D --> E[Assess lifecycle, capacity, resilience and security]
 E --> F[Rate findings and remediation]
 F --> G[Customer fact-check]
 G --> H[Issue baseline and risk register]
```

### Work instructions
1. Confirm written authorization, permitted systems, source IPs/tools, methods, time windows, prohibited tests, data handling and emergency stop contact.
2. Collect existing network diagrams, asset lists, contracts, warranties, cloud subscriptions, backup reports, monitoring and known issue logs.
3. Inventory WAN/ISP, routers/firewalls, switches, Wi-Fi, VLAN/IP, DNS/DHCP, servers, virtualization, storage, endpoints, MDM, cloud/SaaS, identity, applications, databases and security tools.
4. Record CI ID, hostname, IP/FQDN, site, owner, model/version, lifecycle, warranty/support, criticality, business service and source/date/confidence.
5. Map dependencies: user → endpoint → network → identity → application → database/compute/storage → provider/supplier.
6. Review capacity, EOL/EOS, patch posture, configuration backup, redundancy, single points of failure, privileged access, logging, endpoint protection and monitoring.
7. Review backup scope, retention, offsite/immutable design where applicable, restore test evidence, RPO/RTO and DR dependencies.
8. Classify findings by impact, likelihood, exposure, evidence confidence and remediation urgency; separate fact from assumption.
9. Estimate transition effort, unsupported components, supplier dependencies and mandatory remediation before service acceptance.
10. Review factual accuracy and limitations with customer system owner; record disagreements without silently changing evidence.
11. Issue baseline report, diagrams, inventory, risk/gap register and recommended actions.

### Controls and evidence
No scanning, penetration testing, exploit validation, password testing, configuration changes or disruptive discovery without explicit authorization. Use read-only methods where possible. Do not export secrets or unnecessary personal data. Evidence: FRM-003/006, authorization, discovery log, sanitized outputs, diagrams, risk register and customer review record.

### SLA/OLA, escalation and closure
Assessment schedule is agreed per engagement. Stop and escalate if scope/authorization is unclear, service stability is threatened or sensitive data is encountered. Closure requires findings review and limitations acknowledgement.

### KPIs and records
Asset verification coverage; critical dependency coverage; high-risk findings with owners; assessment rework due to inaccurate baseline. Records: inventory, topology, assessment report, risk register.

---

---

## Document approval record
| Version | Date | Change | Process Owner | Reviewer | Approver | Status |
|---|---|---|---|---|---|---|
| 1.0.0 | 2026-12-13 | Initial standalone process SOP extracted from lifecycle SOP pack | Pending | Pending | Pending | Draft |

**Operational use condition:** this SOP becomes effective only after the process owner approves it, customer-specific scope/authority/SLA are configured, the designated system of record is identified and affected staff are trained.

## Related forms and records
FRM-003 — Infrastructure Assessment; FRM-008 — Risk & Gap Register.

All completed records must be retained in the designated system of record with the customer classification and retention rules applied.
## Exit gate
Assessment closes when findings are fact-checked with the customer, evidence and limitations are recorded, critical risks have owners/treatment, and the baseline report is delivered and acknowledged.
